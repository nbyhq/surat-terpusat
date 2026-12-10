<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function operator(Request $request): View
    {
        return view('dashboard.operator', $this->dashboardData(
            withFormOptions: $request->query('tab') === 'create'
        ));
    }

    private function dashboardData(bool $withFormOptions = false): array
    {
        // Seluruh angka ringkasan diambil dalam satu query.
        $stats = IncomingItem::overviewStats();

        return [
            'stats' => $stats + [
                'active_tenants' => Tenant::where('is_active', true)->count(),

                'pickup_rate' => $stats['total'] > 0
                    ? (int) round(($stats['picked_up'] / $stats['total']) * 100)
                    : 0,
            ],

            // Hanya kolom yang dipakai form (incoming-items/partials/form).
            // Tambahkan kolom di sini bila form butuh lebih.
            'employees' => $withFormOptions
                ? Employee::active()->orderBy('name')->get(['nipeg', 'name'])
                : collect(),

            'tenants' => $withFormOptions
                ? Tenant::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'location'])
                : collect(),

            'latestItems' => IncomingItem::with([
                    'employee',
                    'tenant',
                ])
                ->orderByDesc('arrived_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),

            'latestActivities' => ActivityLog::with('user')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
        ];
    }
}
