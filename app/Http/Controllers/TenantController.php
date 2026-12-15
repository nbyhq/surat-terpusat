<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $phoneSearchDigits = preg_replace('/\D+/', '', $search) ?? '';

        if (str_starts_with($phoneSearchDigits, '62')) {
            $phoneSearchDigits = substr($phoneSearchDigits, 2);
        }

        if (str_starts_with($phoneSearchDigits, '0')) {
            $phoneSearchDigits = substr($phoneSearchDigits, 1);
        }

        $phoneSearchTerms = $phoneSearchDigits === ''
            ? []
            : array_unique([
                $phoneSearchDigits,
                '0' . $phoneSearchDigits,
                '62' . $phoneSearchDigits,
                '+62' . $phoneSearchDigits,
            ]);

        $status = (string) $request->query('status', '');

        $query = Tenant::query()->withCount('incomingItems');

        if ($search !== '') {
            $query->where(function ($builder) use ($search, $phoneSearchTerms) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('pic_name', 'like', "%{$search}%")
                    ->orWhere('pic_whatsapp', 'like', "%{$search}%")
                    ->orWhere('pic_email', 'like', "%{$search}%");

                foreach ($phoneSearchTerms as $phoneSearchTerm) {
                    $builder->orWhere('pic_whatsapp', 'like', "%{$phoneSearchTerm}%");
                }
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $tenants = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Tenant::count(),
            'active' => Tenant::where('is_active', true)->count(),
            'inactive' => Tenant::where('is_active', false)->count(),
            'email_registered' => Tenant::whereNotNull('pic_email')
                ->where('pic_email', '!=', '')
                ->count(),
        ];

        return view('tenants.index', [
            'tenants' => $tenants,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('tenants.create', [
            'tenant' => new Tenant(),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizePicWhatsapp($request);
        $data = $request->validate($this->validationRules());

        $tenant = Tenant::create($data);

        $this->recordActivity($request, 'tenant.created', $tenant);

        return redirect()
            ->route('operator.tenants.show', $tenant)
            ->with('success', 'Data tenant berhasil ditambahkan.');
    }

    public function show(Tenant $tenant)
    {
        $tenant->loadCount('incomingItems');

        $incomingItems = $tenant->incomingItems()
            ->orderByDesc('arrived_at')
            ->paginate(10);

        return view('tenants.show', compact('tenant', 'incomingItems'));
    }

    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $this->normalizePicWhatsapp($request);
        $data = $request->validate($this->validationRules());

        $tenant->update($data);

        $this->recordActivity($request, 'tenant.updated', $tenant);

        return redirect()
            ->route('operator.tenants.show', $tenant)
            ->with('success', 'Data tenant berhasil diperbarui.');
    }

    public function destroy(Request $request, Tenant $tenant)
    {
        $this->recordActivity($request, 'tenant.deleted', $tenant);

        $tenant->delete();

        return redirect()
            ->route('operator.tenants.index')
            ->with('success', 'Data tenant berhasil dihapus.');
    }

    /**
     * Normalize WhatsApp input to +62 followed by at most 12 national digits.
     * Accepts local (08...), national (8...), and international (+628...) input.
     */
    private function normalizePicWhatsapp(Request $request): void
    {
        $raw = trim((string) $request->input('pic_whatsapp', ''));

        if ($raw === '') {
            $request->merge(['pic_whatsapp' => null]);
            return;
        }

        if (! preg_match('/^\\+?[0-9]+$/', $raw)
            || (str_starts_with($raw, '+') && ! str_starts_with($raw, '+62'))) {
            throw ValidationException::withMessages([
                'pic_whatsapp' => 'Nomor WhatsApp hanya boleh berisi angka dan awalan +62.',
            ]);
        }

        $digits = ltrim($raw, '+');

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        if (! preg_match('/^[1-9][0-9]{0,11}$/', $digits)) {
            throw ValidationException::withMessages([
                'pic_whatsapp' => 'Nomor WhatsApp maksimal 12 digit setelah kode negara +62.',
            ]);
        }

        $request->merge(['pic_whatsapp' => '+62' . $digits]);
    }

    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:150'],
            'pic_whatsapp' => ['nullable', 'string', 'max:15', 'regex:/^\+62[1-9][0-9]{0,11}$/'],
            'pic_email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function recordActivity(
        Request $request,
        string $action,
        Tenant $tenant
    ): void {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => Tenant::class,
            'subject_id' => $tenant->id,
            'details' => [
                'name' => $tenant->name,
            ],
            'ip_address' => $request->ip(),
        ]);
    }
}
