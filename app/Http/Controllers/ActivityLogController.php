<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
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

        $query = ActivityLog::with('user');

        if (! empty($validated['search'])) {
            $keyword = '%' . trim($validated['search']) . '%';

            $query->where(function ($builder) use (
                $keyword,
                $validated
            ) {
                $builder
                    ->where('action', 'like', $keyword)
                    ->orWhere('ip_address', 'like', $keyword)
                    ->orWhere('subject_type', 'like', $keyword)
                    ->orWhere('details', 'like', $keyword)
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery
                            ->where('name', 'like', $keyword)
                            ->orWhere('username', 'like', $keyword)
                            ->orWhere('email', 'like', $keyword);
                    });

                if (ctype_digit(trim($validated['search']))) {
                    $builder->orWhere(
                        'subject_id',
                        (int) trim($validated['search'])
                    );
                }
            });
        }

        if (! empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        if (! empty($validated['date_from'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $validated['date_from']
            );
        }

        if (! empty($validated['date_to'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $validated['date_to']
            );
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
                    ->whereDate('created_at', $today)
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
