@extends('reports.layout')

@section('report')
<section class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-slate-800">Report Surat Masuk ({{ $total }} dokumen)</h2>
        <a href="{{ route('operator.reports.preview', compact('from', 'to')) }}" class="rounded-lg border border-slate-300 px-3 py-1 text-sm font-semibold">Ekspor Excel</a>
    </div>
    <div class="mt-2 overflow-x-auto">
        <div style="height: 320px; min-width: 700px"><canvas data-chart="{{ json_encode($chart) }}"></canvas></div>
    </div>
</section>
@endsection
