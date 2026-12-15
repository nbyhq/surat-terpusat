@extends('reports.layout')

@section('report')
<section class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
    <h2 class="text-sm font-semibold text-slate-800">Total {{ $total }} dokumen</h2>
    @if ($total)
        <div style="height: {{ max(260, $rows->count() * 26 + 70) }}px"><canvas data-chart="{{ json_encode($chart) }}"></canvas></div>
    @else
        <p class="mt-2 text-center text-sm text-slate-500">Tidak ada data pada periode ini.</p>
    @endif
</section>
@endsection
