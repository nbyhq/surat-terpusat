<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Tenant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function operator(): View
    {
        return view('dashboard.operator', $this->dashboardData());
    }

    private function dashboardData(): array
    {
        $total = IncomingItem::count();
        $pending = IncomingItem::where('status', 'pending')->count();
        $pickedUp = IncomingItem::where('status', 'picked_up')->count();

        $letters = IncomingItem::where('item_type', 'letter')->count();
        $packages = IncomingItem::where('item_type', 'package')->count();

        $official = IncomingItem::where('category', 'official')->count();
        $nonOfficial = IncomingItem::where('category', 'non_official')->count();

        return [
            'stats' => [
                'total' => $total,
                'pending' => $pending,
                'picked_up' => $pickedUp,
                'today' => IncomingItem::whereDate('arrived_at', today())->count(),

                'letters' => $letters,
                'packages' => $packages,
                'official' => $official,
                'non_official' => $nonOfficial,

                'active_tenants' => Tenant::where('is_active', true)->count(),

                'pickup_rate' => $total > 0
                    ? (int) round(($pickedUp / $total) * 100)
                    : 0,
            ],

            'employees' => Employee::active()
                ->orderBy('name')
                ->get(),

            'tenants' => Tenant::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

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
