@extends('reports.layout')

@section('report')
@php
    $documentCards = [
        ['key' => 'letter.official', 'label' => 'Surat Dinas', 'description' => 'Surat kategori dinas', 'tone' => 'blue'],
        ['key' => 'letter.non_official', 'label' => 'Surat Non Dinas', 'description' => 'Surat kategori non dinas', 'tone' => 'amber'],
        ['key' => 'package.official', 'label' => 'Paket Dinas', 'description' => 'Paket kategori dinas', 'tone' => 'teal'],
        ['key' => 'package.non_official', 'label' => 'Paket Non Dinas', 'description' => 'Paket kategori non dinas', 'tone' => 'rose'],
    ];
@endphp

@php
    $documentCards = [
        ['key' => 'letter.official', 'label' => 'Surat Dinas', 'icon' => 'mail', 'tone' => 'blue'],
        ['key' => 'letter.non_official', 'label' => 'Surat Non Dinas', 'icon' => 'mail', 'tone' => 'amber'],
        ['key' => 'package.official', 'label' => 'Paket Dinas', 'icon' => 'package', 'tone' => 'emerald'],
        ['key' => 'package.non_official', 'label' => 'Paket Non Dinas', 'icon' => 'package', 'tone' => 'indigo'],
    ];

    $documentItems = collect($documentCards)->map(fn ($card) => [
        'label' => $card['label'],
        'value' => number_format($totals[$card['key']] ?? 0, 0, ',', '.'),
        'icon' => $card['icon'],
        'tone' => $card['tone'],
    ])->all();
@endphp

<x-inline-stat-summary :items="$documentItems" />

<section class="st-report-panel">
    <div class="st-report-panel-header">
        <div>
            <h2>Komposisi Jenis Dokumen</h2>
            <p>Proporsi setiap kategori surat dan paket dari total kiriman.</p>
        </div>
        <span class="st-report-panel-badge">{{ number_format($total, 0, ',', '.') }} dokumen</span>
    </div>

    @if ($total)
        <div class="st-report-chart-area st-report-chart-area--donut">
            <canvas data-report-chart="documents" data-chart="{{ json_encode($chart) }}"></canvas>
        </div>
    @else
        <div class="st-report-empty">
            <span class="st-report-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="8.5"/><path d="M12 3.5v8.5h8.5" stroke-linejoin="round"/>
                </svg>
            </span>
            <strong>Belum ada data dokumen</strong>
            <span>Tidak ditemukan kiriman pada periode yang dipilih.</span>
        </div>
    @endif
</section>
@endsection
