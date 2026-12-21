<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Tenant;
use App\Services\MailNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class IncomingItemController extends Controller
{

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['pending', 'picked_up']),
            ],
            'item_type' => [
                'nullable',
                Rule::in(['letter', 'package']),
            ],
            'category' => [
                'nullable',
                Rule::in(['official', 'non_official']),
            ],
        ],[
            'arrived_at.before_or_equal' => 'Tanggal dan waktu masuk tidak boleh di masa depan.',
        ]);

        $query = IncomingItem::with(['employee', 'tenant',
            'pickupRecord.officeBoy',
        ]);

        if (! empty($validated['search'])) {
            $keyword = '%' . $validated['search'] . '%';

            $query->where(function ($builder) use ($keyword) {
                $builder
                    ->where('reference_no', 'like', $keyword)
                    ->orWhere('tracking_number', 'like', $keyword)
                    ->orWhere('sender_name', 'like', $keyword)
                    ->orWhere('recipient_name_snapshot', 'like', $keyword)
                    ->orWhere('title', 'like', $keyword)
                    ->orWhereHas('employee', function ($employeeQuery) use ($keyword) {
                        $employeeQuery
                            ->where('name', 'like', $keyword)
                            ->orWhere('nipeg', 'like', $keyword);
                    })
                    ->orWhereHas('tenant', function ($tenantQuery) use ($keyword) {
                        $tenantQuery->where('name', 'like', $keyword);
                    });
            });
        }

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (! empty($validated['item_type'])) {
            $query->where('item_type', $validated['item_type']);
        }

        if (! empty($validated['category'])) {
            $query->where('category', $validated['category']);
        }

        return view('incoming-items.index', [
            'items' => $query
                ->orderByDesc('arrived_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),

            'stats' => IncomingItem::overviewStats(),

            'filters' => [
                'search' => $validated['search'] ?? '',
                'status' => $validated['status'] ?? '',
                'item_type' => $validated['item_type'] ?? '',
                'category' => $validated['category'] ?? '',
            ],
        ]);
    }

    public function create(): View
    {
        $employees = Employee::active()
            ->orderBy('name')
            ->get(['nipeg', 'name', 'division']);


        $divisions = $employees
            ->pluck('division')
            ->map(fn ($division) => trim((string) $division))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('incoming-items.create', [
            'employees' => $employees,
            'divisions' => $divisions,
            'tenants' => Tenant::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'location']),
        ]);
    }

    public function store(Request $request, MailNotificationService $mailNotificationService): RedirectResponse
    {
        $validated = $request->validate([
            'arrived_at' => ['required', 'date', 'before_or_equal:now'],
            'sender_name' => ['required', 'string', 'max:255'],

            'recipient_type' => [
                'required',
                Rule::in(['employee', 'tenant']),
            ],

            'employee_nipeg' => [
                'exclude_unless:recipient_type,employee',
                'required',
                'string',
                Rule::exists('employees', 'nipeg')->where('is_active', true),
            ],

            'tenant_id' => [
                'exclude_unless:recipient_type,tenant',
                'required',
                'integer',
                Rule::exists('tenants', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'item_type' => [
                'required',
                Rule::in(['letter', 'package']),
            ],

            'category' => [
                'required',
                Rule::in(['official', 'non_official']),
            ],

            'title' => ['required', 'string', 'max:255'],

            'tracking_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'notes' => ['nullable', 'string', 'max:1000'],

            'return_to' => [
                'nullable',
                Rule::in(['dashboard', 'create']),
            ],
        ],[
            'arrived_at.before_or_equal' => 'Tanggal dan waktu masuk tidak boleh di masa depan.',
        ]);

        // Peringatan resi ganda: bisa diabaikan operator dengan mencentang "Tetap simpan".
        if (filled($validated['tracking_number'] ?? null) && ! $request->boolean('confirm_duplicate')) {
            $existing = IncomingItem::query()
                ->where('tracking_number', $validated['tracking_number'])
                ->first(['reference_no']);

            if ($existing) {
                throw ValidationException::withMessages([
                    'duplicate_tracking' => "Nomor resi ini sudah tercatat pada {$existing->reference_no}. "
                        .'Centang "Tetap simpan" bila memang transaksi yang berbeda.',
                ]);
            }
        }

        $returnTo = $validated['return_to'] ?? 'create';

        $arrivedAt = Carbon::parse($validated['arrived_at']);

        $employee = null;
        $tenant = null;

        if ($validated['recipient_type'] === 'employee') {
            $employee = Employee::active()->findOrFail(
                $validated['employee_nipeg']
            );

            $recipientName = $employee->name;
            $recipientEmail = $employee->email;
            $unitName = $employee->division;
        } else {
            $tenant = Tenant::query()
                ->where('is_active', true)
                ->findOrFail($validated['tenant_id']);

            $recipientName = $tenant->name;
            $recipientEmail = $tenant->pic_email;
            $unitName = $tenant->location;
        }

        $item = DB::transaction(function () use (
            $validated,
            $arrivedAt,
            $employee,
            $tenant,
            $recipientName,
            $recipientEmail,
            $unitName,
            $request
        ) {
            $item = IncomingItem::create([
                'arrived_at' => $arrivedAt,
                'sender_name' => $validated['sender_name'],
                'recipient_type' => $validated['recipient_type'],
                'employee_nipeg' => $employee?->nipeg,
                'tenant_id' => $tenant?->id,
                'recipient_name_snapshot' => $recipientName,
                'recipient_email_snapshot' => $recipientEmail,
                'unit_name' => $unitName,
                'item_type' => $validated['item_type'],
                'category' => $validated['category'],
                'title' => $validated['title'],
                'tracking_number' => $validated['tracking_number'] ?? null,
                'notes' => filled($validated['notes'] ?? null) ? trim($validated['notes']) : null,
                'status' => 'pending',
                'created_by_user_id' => auth()->id(),
                'recorded_at' => now(),
            ]);

            // Nomor referensi internal yang unik berdasarkan ID transaksi.
            $item->reference_no = sprintf(
                'ST-%s-%06d',
                $arrivedAt->format('Ymd'),
                $item->id
            );

            $item->save();

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'incoming_item.created',
                'subject_type' => IncomingItem::class,
                'subject_id' => $item->id,
                'details' => [
                    'reference_no' => $item->reference_no,
                    'item_type' => $item->item_type,
                    'category' => $item->category,
                    'recipient' => $recipientName,
                ],
                'ip_address' => $request->ip(),
            ]);

            return $item;
        });

        // Email dikirim setelah transaksi database berhasil di-commit.
        $mailResult = $mailNotificationService->sendIncomingItemReceived($item);

        $redirect = $returnTo === 'dashboard'
            ? redirect()->route('operator.dashboard', ['tab' => 'create'])
            : redirect()->route('operator.incoming-items.create');

        return $redirect
            ->with('status', 'Surat atau paket berhasil dicatat.')
            ->with('mail_warning', $mailNotificationService->warningFor($mailResult, 'kedatangan', $item));
    }
}
