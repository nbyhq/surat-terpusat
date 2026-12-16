@extends('layouts.app')

@section('title', 'Laporan')
@section('topbar-title', 'Laporan')

@section('content')
<div class="st-page-shell st-report-page">
    <section class="st-report-hero">
        <div class="st-report-hero-copy">
            <p class="st-report-kicker">PUSAT INFORMASI OPERASIONAL</p>
            <h1 class="st-report-title">Laporan</h1>
            <p class="st-report-description">
                Pantau ringkasan surat dan paket masuk berdasarkan periode, jenis, dan kategori dokumen.
            </p>
        </div>

        <div class="st-report-hero-actions">
            <div class="st-report-period">
                <span>Periode laporan</span>
                <strong>{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</strong>
            </div>
            <a href="{{ route('operator.reports.preview', compact('from', 'to')) }}" class="st-report-export">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 3v11m0 0 4-4m-4 4-4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M4.5 16.5v2A2 2 0 0 0 6.5 20.5h11a2 2 0 0 0 2-2v-2" stroke-linecap="round"/>
                </svg>
                Pratinjau & Ekspor
            </a>
        </div>
    </section>

    <nav class="st-status-tabs flex flex-wrap items-center gap-2 st-report-dashboard-tabs" aria-label="Navigasi laporan">
            @foreach (['index' => 'Ringkasan', 'documents' => 'Jumlah Dokumen'] as $page => $label)
                <a href="{{ route('operator.reports.'.$page, compact('from', 'to')) }}"
                   @if (request()->routeIs('operator.reports.'.$page)) aria-current="page" @endif
                   class="st-status-tab inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('operator.reports.'.$page) ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
    </nav>

    @yield('report-kpi')

    <section class="st-filter-panel st-inline-summary-panel st-report-filter-panel rounded-xl border border-slate-200 bg-white shadow-sm">
        <form method="GET" action="{{ url()->current() }}" class="st-report-date-form">
            <div class="st-filter-grid st-filter-grid--report">
                <div>
                    <label for="report-from" class="mb-2 block text-sm font-medium text-slate-700">
                        Dari Tanggal
                    </label>
                    <input
                        type="date"
                        id="report-from"
                        name="from"
                        value="{{ $from }}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div>
                    <label for="report-to" class="mb-2 block text-sm font-medium text-slate-700">
                        Sampai Tanggal
                    </label>
                    <input
                        type="date"
                        id="report-to"
                        name="to"
                        value="{{ $to }}"
                        min="{{ $from }}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div class="st-filter-actions">
                    <a href="{{ url()->current() }}" class="st-filter-reset">Reset</a>
                    <button type="submit" class="st-filter-submit st-btn-primary">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </section>

    @if ($errors->any())
        <div class="st-report-error" role="alert">
            <strong>Periode laporan tidak valid.</strong>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @yield('report')
</div>
@endsection
