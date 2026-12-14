<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\OfficeBoy;
use Illuminate\Http\Request;

class OfficeBoyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = OfficeBoy::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $officeBoys = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => OfficeBoy::count(),
            'active' => OfficeBoy::where('is_active', true)->count(),
            'inactive' => OfficeBoy::where('is_active', false)->count(),
            'unit_assigned' => OfficeBoy::whereNotNull('unit')
                ->where('unit', '!=', '')
                ->count(),
        ];

        return view('office-boys.index', [
            'officeBoys' => $officeBoys,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('office-boys.create', [
            'officeBoy' => new OfficeBoy(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->validationRules());

        $officeBoy = OfficeBoy::create($data);

        $this->recordActivity(
            $request,
            'office_boy.created',
            $officeBoy
        );

        return redirect()
            ->route('operator.office-boys.show', $officeBoy)
            ->with('success', 'Data OB berhasil ditambahkan.');
    }

    public function show(OfficeBoy $officeBoy)
    {
        return view('office-boys.show', compact('officeBoy'));
    }

    public function edit(OfficeBoy $officeBoy)
    {
        return view('office-boys.edit', compact('officeBoy'));
    }

    public function update(Request $request, OfficeBoy $officeBoy)
    {
        $data = $request->validate($this->validationRules());

        $officeBoy->update($data);

        $this->recordActivity(
            $request,
            'office_boy.updated',
            $officeBoy
        );

        return redirect()
            ->route('operator.office-boys.show', $officeBoy)
            ->with('success', 'Data OB berhasil diperbarui.');
    }

    public function destroy(Request $request, OfficeBoy $officeBoy)
    {
        $this->recordActivity(
            $request,
            'office_boy.deleted',
            $officeBoy
        );

        $officeBoy->delete();

        return redirect()
            ->route('operator.office-boys.index')
            ->with('success', 'Data OB berhasil dihapus.');
    }

    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s().-]{6,28}$/'],
            'unit' => ['nullable', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function recordActivity(
        Request $request,
        string $action,
        OfficeBoy $officeBoy
    ): void {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => OfficeBoy::class,
            'subject_id' => $officeBoy->id,
            'details' => [
                'name' => $officeBoy->name,
                'unit' => $officeBoy->unit,
            ],
            'ip_address' => $request->ip(),
        ]);
    }
}
