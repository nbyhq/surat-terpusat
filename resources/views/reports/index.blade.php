@extends('reports.layout')

@php
    $letterTotal = ($totals['letter.official'] ?? 0) + ($totals['letter.non_official'] ?? 0);
    $packageTotal = ($totals['package.official'] ?? 0) + ($totals['package.non_official'] ?? 0);
    $unitCount = $rows->count();
@endphp

@section('report-kpi')
<x-inline-stat-summary :items="[
    ['label' => 'Total Kiriman', 'value' => number_format($total, 0, ',', '.'), 'icon' => 'activity', 'tone' => 'blue'],
    ['label' => 'Surat Masuk', 'value' => number_format($letterTotal, 0, ',', '.'), 'icon' => 'mail', 'tone' => 'indigo'],
    ['label' => 'Paket Masuk', 'value' => number_format($packageTotal, 0, ',', '.'), 'icon' => 'package', 'tone' => 'emerald'],
    ['label' => 'Divisi / Tenant', 'value' => number_format($unitCount, 0, ',', '.'), 'icon' => 'building', 'tone' => 'amber'],
]" />
@endsection

@section('report')
<section class="st-report-panel">
    <div class="st-report-panel-header">
        <div>
            <h2>Distribusi Kiriman</h2>
            <p>Perbandingan jumlah surat dan paket berdasarkan divisi atau tenant penerima.</p>
        </div>
        <span class="st-report-panel-badge">{{ number_format($total, 0, ',', '.') }} dokumen</span>
    </div>

    @if ($total)
        <div class="st-report-chart-scroll">
            <div class="st-report-chart-area st-report-chart-area--wide" style="height: {{ max(360, $rows->count() * 42 + 110) }}px;">
                <canvas data-chart-axis="x" data-report-chart="distribution" data-chart="{{ json_encode($chart) }}"></canvas>
            </div>
        </div>
    @else
        <div class="st-report-empty">
            <span class="st-report-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path d="M4 19.5h16M6.5 16V10m5.5 6V5m5.5 11v-8" stroke-linecap="round"/>
                </svg>
            </span>
            <strong>Belum ada data laporan</strong>
            <span>Tidak ditemukan kiriman pada periode yang dipilih.</span>
        </div>
    @endif
</section>
@endsection
