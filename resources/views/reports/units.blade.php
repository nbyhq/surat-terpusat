@extends('reports.layout')

@section('report')
<div class="st-report-metrics-two">
    <x-inline-stat-summary :items="[
        ['label' => 'Total Kiriman', 'value' => number_format($total, 0, ',', '.'), 'icon' => 'activity', 'tone' => 'blue'],
        ['label' => 'Divisi / Tenant', 'value' => number_format($rows->count(), 0, ',', '.'), 'icon' => 'building', 'tone' => 'emerald'],
    ]" />
</div>

<section class="st-report-panel">
    <div class="st-report-panel-header">
        <div>
            <h2>Kiriman per Divisi / Tenant</h2>
            <p>Urutan unit berdasarkan jumlah dokumen yang diterima pada periode terpilih.</p>
        </div>
        <span class="st-report-panel-badge">{{ $rows->count() }} unit</span>
    </div>

    @if ($total)
        <div class="st-report-chart-scroll">
            <div class="st-report-chart-area st-report-chart-area--units" style="height: {{ max(320, $rows->count() * 34 + 90) }}px;">
                <canvas data-chart-axis="y" data-report-chart="units" data-chart="{{ json_encode($chart) }}"></canvas>
            </div>
        </div>
    @else
        <div class="st-report-empty">
            <span class="st-report-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M4 19.5h16M6.5 16V10m5.5 6V5m5.5 11v-8" stroke-linecap="round"/>
                </svg>
            </span>
            <strong>Belum ada data per divisi atau tenant</strong>
            <span>Tidak ditemukan kiriman pada periode yang dipilih.</span>
        </div>
    @endif
</section>
@endsection
