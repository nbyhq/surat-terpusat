<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = Tenant::query()->withCount('incomingItems');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('pic_name', 'like', "%{$search}%")
                    ->orWhere('pic_whatsapp', 'like', "%{$search}%")
                    ->orWhere('pic_email', 'like', "%{$search}%");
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

    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:150'],
            'pic_whatsapp' => ['nullable', 'string', 'max:20'],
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
