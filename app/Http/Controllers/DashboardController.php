<?php

namespace App\Http\Controllers;

use App\Models\IncomingItem;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function operator(): View
    {
        return view('dashboard.operator', $this->dashboardData());
    }

    private function dashboardData(): array
    {
        return [
            'stats' => [
                'total' => IncomingItem::count(),

                'pending' => IncomingItem::where(
                    'status',
                    'pending'
                )->count(),

                'picked_up' => IncomingItem::where(
                    'status',
                    'picked_up'
                )->count(),

                'today' => IncomingItem::whereDate(
                    'arrived_at',
                    today()
                )->count(),

                'letters' => IncomingItem::where(
                    'item_type',
                    'letter'
                )->count(),

                'packages' => IncomingItem::where(
                    'item_type',
                    'package'
                )->count(),
            ],

            'latestItems' => IncomingItem::with([
                    'employee',
                    'tenant',
                ])
                ->orderByDesc('arrived_at')
                ->orderByDesc('id')
                ->limit(8)
                ->get(),
        ];
    }
}
