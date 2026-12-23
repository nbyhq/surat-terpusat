<?php

namespace App\Http\Controllers;
use App\Http\Requests\ReportPeriodRequest;
use App\Models\IncomingItem;
use App\Services\DocumentReportService;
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

    public function index(ReportPeriodRequest $request): View
    {
        $data = $this->data($request, false);
        $rows = $data['rows']->sortBy(fn ($r, $name) => ($name === 'TENANT' ? '1' : '0').$name);
        $chart = $this->barChart($rows, true);

        return view('reports.index', $data + compact('chart'));
    }

    public function documents(ReportPeriodRequest $request): View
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

    public function units(ReportPeriodRequest $request): View
    {
        $data = $this->data($request, true);
        $data['rows'] = $data['rows']->sortByDesc(fn ($r) => array_sum($r));
        $chart = $this->barChart($data['rows'], false);

        return view('reports.units', $data + compact('chart'));
    }

        private function data(ReportPeriodRequest $request, bool $splitTenant): array
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        // Penjumlahan dilakukan di database; PHP hanya menerima satu baris per kelompok.
        $groups = IncomingItem::query()
            ->leftJoin('tenants', 'tenants.id', '=', 'incoming_items.tenant_id')
            ->whereBetween('incoming_items.arrived_at', [$from, $to])
            ->groupBy(
                'incoming_items.recipient_type',
                'incoming_items.unit_name',
                'incoming_items.tenant_id',
                'tenants.name',
                'incoming_items.item_type',
                'incoming_items.category',
            )
            ->selectRaw(
                'incoming_items.recipient_type, incoming_items.unit_name, incoming_items.tenant_id, '
                .'tenants.name as tenant_name, MAX(incoming_items.recipient_name_snapshot) as snapshot_name, '
                .'incoming_items.item_type, incoming_items.category, COUNT(*) as total'
            )
            ->get();

        $rows = [];
        $totals = array_fill_keys(array_keys(self::TYPES), 0);

        foreach ($groups as $group) {
            $name = $group->unit_name ?: 'Tanpa unit';

            if ($group->recipient_type === 'tenant') {
                $name = $splitTenant
                    ? ($group->tenant_name ?? $group->snapshot_name).' (Tenant)'
                    : 'TENANT';
            }

            $key = $group->item_type.'.'.$group->category;
            $count = (int) $group->total;

            $rows[$name] ??= array_fill_keys(array_keys(self::TYPES), 0);
            $rows[$name][$key] += $count;
            $totals[$key] += $count;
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

    public function preview(ReportPeriodRequest $request, DocumentReportService $documents): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $rows = $documents->query($from, $to)->paginate(50)->withQueryString();
        $offset = ($rows->currentPage() - 1) * $rows->perPage();

        // Nomor urut berlanjut antarhalaman.
        $rows->through(
            fn (IncomingItem $item, int $index) => $documents->row($item, $offset + $index + 1)
        );

        return view('reports.preview', [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'rows' => $rows,
        ]);
    }
}
