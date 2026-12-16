<?php

namespace App\Http\Controllers;

use App\Models\IncomingItem;
use App\Services\DocumentReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReportPageController extends Controller
{
    private const TYPES = [
        'letter.official' => ['Surat Dinas', 'rgb(52, 120, 246)'],
        'package.official' => ['Paket Dinas', 'rgb(20, 184, 166)'],
        'letter.non_official' => ['Surat Non Dinas', 'rgb(245, 178, 66)'],
        'package.non_official' => ['Paket Non Dinas', 'rgb(240, 107, 122)'],
    ];

    public function index(Request $request): View
    {
        $data = $this->data($request, false);
        $rows = $data['rows']->sortBy(fn ($r, $name) => ($name === 'TENANT' ? '1' : '0').$name);
        $chart = $this->barChart($rows, true);

        return view('reports.index', $data + compact('chart'));
    }

    public function documents(Request $request): View
    {
        $data = $this->data($request, false);
        $chart = [
            'type' => 'doughnut',
            'data' => [
                'labels' => array_column(self::TYPES, 0),
                'datasets' => [[
                    'data' => array_values($data['totals']),
                    'backgroundColor' => array_column(self::TYPES, 1),
                ]],
            ],
            'options' => ['maintainAspectRatio' => false],
        ];

        return view('reports.documents', $data + compact('chart'));
    }

    public function units(Request $request): View
    {
        $data = $this->data($request, true);
        $data['rows'] = $data['rows']->sortByDesc(fn ($r) => array_sum($r));
        $chart = $this->barChart($data['rows'], false);

        return view('reports.units', $data + compact('chart'));
    }

    private function data(Request $request, bool $splitTenant): array
    {
        $input = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = Carbon::parse($input['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($input['to'] ?? now())->endOfDay();

        $rows = [];
        $totals = array_fill_keys(array_keys(self::TYPES), 0);
        $items = IncomingItem::query()
            ->with(['tenant' => fn ($q) => $q->withTrashed()])
            ->whereBetween('arrived_at', [$from, $to])
            ->lazyById(500);

        foreach ($items as $item) {
            $name = $item->unit_name ?: 'Tanpa unit';

            if ($item->recipient_type === 'tenant') {
                $name = $splitTenant
                    ? ($item->tenant?->name ?? $item->recipient_name_snapshot).' (Tenant)'
                    : 'TENANT';
            }

            $key = $item->item_type.'.'.$item->category;
            $rows[$name] ??= array_fill_keys(array_keys(self::TYPES), 0);
            $rows[$name][$key]++;
            $totals[$key]++;
        }

        return [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'rows' => collect($rows),
            'totals' => $totals,
            'total' => array_sum($totals),
        ];
    }

    private function barChart(Collection $rows, bool $vertical): array
    {
        $datasets = [];

        foreach (self::TYPES as $key => [$label, $color]) {
            $datasets[] = [
                'label' => $label,
                'backgroundColor' => $color,
                'data' => $rows->pluck($key)->all() ?: [],
                'stack' => $vertical ? Str::after($key, '.') : 'total',
            ];
        }

        // pluck() menganggap titik sebagai nested key, jadi ambil manual.
        foreach (array_keys(self::TYPES) as $i => $key) {
            $datasets[$i]['data'] = $rows->map(fn ($r) => $r[$key])->values()->all();
        }

        return [
            'type' => 'bar',
            'data' => ['labels' => $rows->keys()->all(), 'datasets' => $datasets],
            'options' => [
                'indexAxis' => $vertical ? 'x' : 'y',
                'maintainAspectRatio' => false,
                'interaction' => ['mode' => 'index', 'intersect' => false, 'axis' => $vertical ? 'x' : 'y'],
                'scales' => [
                    'x' => ['stacked' => true, 'ticks' => $vertical ? ['autoSkip' => false] : ['precision' => 0]],
                    'y' => ['stacked' => true, 'ticks' => $vertical ? ['precision' => 0] : ['autoSkip' => false]],
                ],
            ],
        ];
    }

    public function preview(Request $request, DocumentReportService $documents): View
    {
        return view('reports.preview', $documents->get($request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ])));
    }
    }
