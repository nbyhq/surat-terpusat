<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        // Periode bawaan sama seperti halaman Laporan
        $validated['date_to'] ??= now()->toDateString();
        $validated['date_from'] ??= Carbon::parse($validated['date_to'])->startOfMonth()->toDateString();

        $query = ActivityLog::with('user');

        if (! empty($validated['search'])) {
            $term = trim($validated['search']);

            $query->where(function ($builder) use ($term) {
                Like::anyColumn($builder, ['action', 'ip_address', 'subject_type', 'details'], $term);

                // Subquery tidak berkorelasi: dijalankan sekali, bukan sekali per baris log.
                $builder->orWhereIn('user_id', function ($users) use ($term) {
                    $users->select('id')
                        ->from('users')
                        ->where(function ($userQuery) use ($term) {
                            Like::anyColumn($userQuery, ['name', 'username', 'email'], $term);
                        });
                });

                if (ctype_digit($term)) {
                    $builder->orWhere('subject_id', (int) $term);
                }
            });
        }

        if (! empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        if (! empty($validated['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse($validated['date_from'])->startOfDay());
        }

        if (! empty($validated['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse($validated['date_to'])->endOfDay());
        }

        $logs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $today = now()->toDateString();

        return view('activity-logs.index', [
            'logs' => $logs,
            'actions' => $actions,

            'filters' => [
                'search' => $validated['search'] ?? '',
                'action' => $validated['action'] ?? '',
                'date_from' => $validated['date_from'] ?? '',
                'date_to' => $validated['date_to'] ?? '',
            ],

            'stats' => [
                'total' => ActivityLog::count(),

                'today' => ActivityLog::query()
                    ->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])
                    ->count(),

                'last_7_days' => ActivityLog::query()
                    ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                    ->count(),

                'this_month' => ActivityLog::query()
                    ->whereBetween('created_at', [
                        now()->startOfMonth(),
                        now()->endOfMonth(),
                    ])
                    ->count(),
            ],
        ]);
    }
}
