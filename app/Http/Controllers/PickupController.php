<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\IncomingItem;
use App\Models\OfficeBoy;
use App\Models\PickupRecord;
use App\Services\MailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PickupController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'picked_up'])],
        ]);

        // Secara default, tampilkan antrean yang belum diambil.
        $status = $validated['status'] ?? 'pending';

        $query = IncomingItem::with([
            'employee',
            'tenant',
            'pickupRecord.officeBoy',
        ])->where('status', $status);

        if (! empty($validated['search'])) {
            $keyword = '%' . $validated['search'] . '%';

            $query->where(function ($builder) use ($keyword) {
                $builder
                    ->where('reference_no', 'like', $keyword)
                    ->orWhere('tracking_number', 'like', $keyword)
                    ->orWhere('sender_name', 'like', $keyword)
                    ->orWhere('recipient_name_snapshot', 'like', $keyword)
                    ->orWhere('title', 'like', $keyword);
            });
        }

        return view('handovers.index', [
            'items' => $query
                ->orderByDesc('arrived_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),

            'stats' => [
                'total' => IncomingItem::count(),
                'pending' => IncomingItem::where('status', 'pending')->count(),
                'picked_up' => IncomingItem::where('status', 'picked_up')->count(),
            ],

            'filters' => [
                'search' => $validated['search'] ?? '',
                'status' => $status,
            ],
        ]);
    }

    public function show(IncomingItem $incomingItem)
    {
        $incomingItem->load([
            'employee',
            'tenant',
            'pickupRecord.officeBoy',
            'pickupRecord.processedBy',
        ]);

        $officeBoys = OfficeBoy::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('handovers.show', compact(
            'incomingItem',
            'officeBoys'
        ));
    }

    public function store(Request $request, IncomingItem $incomingItem, MailNotificationService $mailNotificationService): RedirectResponse
    {
        $validated = $request->validate([
            'actual_picker_type' => [
                'required',
                Rule::in(['recipient', 'office_boy', 'other']),
            ],

            'office_boy_id' => [
                'exclude_unless:actual_picker_type,office_boy',
                'required',
                'integer',
                Rule::exists('office_boys', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'other_picker_name' => [
                'exclude_unless:actual_picker_type,other',
                'required',
                'string',
                'max:150',
            ],

            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($incomingItem->status !== 'pending') {
            throw ValidationException::withMessages([
                'incoming_item' => 'Surat atau paket ini sudah diserahkan sebelumnya.',
            ]);
        }

        $officeBoy = null;

        if ($validated['actual_picker_type'] === 'recipient') {
            $actualPickerName = trim(
                (string) $incomingItem->recipient_name_snapshot
            );

            if ($actualPickerName === '') {
                throw ValidationException::withMessages([
                    'actual_picker_type' => 'Nama penerima tidak tersedia pada transaksi ini.',
                ]);
            }
        } elseif ($validated['actual_picker_type'] === 'office_boy') {
            $officeBoy = OfficeBoy::query()
                ->where('is_active', true)
                ->findOrFail($validated['office_boy_id']);

            $actualPickerName = $officeBoy->name;
        } else {
            $actualPickerName = trim($validated['other_picker_name']);
        }

        // Simpan bukti foto pada disk private, bukan folder public.
        $photoPath = Storage::disk('local')->putFile(
            'pickup-proofs',
            $request->file('photo')
        );

        if (! is_string($photoPath) || $photoPath === '') {
            return back()
                ->withErrors([
                    'photo' => 'Foto bukti serah terima gagal disimpan. Silakan ambil foto kembali.',
                ])
                ->withInput();
        }

        try {
            $pickupRecord = DB::transaction(function () use (
                $incomingItem,
                $validated,
                $officeBoy,
                $actualPickerName,
                $photoPath,
                $request
            ) {
                // Mengunci transaksi agar tidak diproses dua kali secara bersamaan.
                $lockedItem = IncomingItem::query()
                    ->lockForUpdate()
                    ->findOrFail($incomingItem->id);

                if (
                    $lockedItem->status !== 'pending'
                    || $lockedItem->pickupRecord()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'incoming_item' => 'Transaksi ini sudah memiliki catatan serah terima.',
                    ]);
                }

                $pickupRecord = PickupRecord::create([
                    'incoming_item_id' => $lockedItem->id,
                    'actual_picker_name' => $actualPickerName,
                    'actual_picker_type' => $validated['actual_picker_type'],
                    'office_boy_id' => $officeBoy?->id,
                    'processed_by_user_id' => $request->user()->id,
                    'photo_path' => $photoPath,
                    'picked_up_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                    'is_legacy_record' => false,
                ]);

                $lockedItem->update([
                    'status' => 'picked_up',
                ]);

                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'action' => 'pickup.completed',
                    'subject_type' => IncomingItem::class,
                    'subject_id' => $lockedItem->id,
                    'details' => [
                        'reference_no' => $lockedItem->reference_no,
                        'recipient_name' => $lockedItem->recipient_name_snapshot,
                        'actual_picker_name' => $actualPickerName,
                        'actual_picker_type' => $validated['actual_picker_type'],
                        'office_boy_id' => $officeBoy?->id,
                        'pickup_record_id' => $pickupRecord->id,
                    ],
                    'ip_address' => $request->ip(),
                ]);

                return $pickupRecord;
            });
        } catch (Throwable $exception) {
            // Hapus foto jika transaksi database gagal.
            Storage::disk('local')->delete($photoPath);

            throw $exception;
        }

        // Kirim pemberitahuan setelah status dan catatan serah terima tersimpan.
        $incomingItem->refresh();

        $mailNotificationService->sendPickupCompleted(
            $incomingItem,
            $pickupRecord
        );

        return redirect()
            ->route('operator.handovers.index')
            ->with('success', 'Serah terima berhasil dikonfirmasi dan bukti foto tersimpan.');
    }

    public function photo(PickupRecord $pickupRecord): StreamedResponse
    {
        abort_unless(
            str_starts_with((string) $pickupRecord->photo_path, 'pickup-proofs/'),
            404
        );

        abort_unless(
            Storage::disk('local')->exists($pickupRecord->photo_path),
            404
        );

        return Storage::disk('local')->response(
            $pickupRecord->photo_path,
            basename($pickupRecord->photo_path),
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
