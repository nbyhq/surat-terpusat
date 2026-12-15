@extends('reports.layout')

@section('report')
<div class="grid gap-3 lg:grid-cols-3">
    <div class="grid grid-cols-2 content-start gap-2 lg:grid-cols-1">
        @foreach (['letter.official' => 'Surat Dinas', 'letter.non_official' => 'Surat Non Dinas', 'package.official' => 'Paket Dinas', 'package.non_official' => 'Paket Non Dinas'] as $key => $label)
            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2 shadow-sm">
                <span class="text-sm text-slate-500">{{ $label }}</span>
                <strong class="text-lg text-slate-800">{{ $totals[$key] }}</strong>
            </div>
        @endforeach
    </div>
    <section class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm lg:col-span-2">
        @if ($total)
            <div style="height: 280px"><canvas data-chart="{{ json_encode($chart) }}"></canvas></div>
        @else
            <p class="text-center text-sm text-slate-500">Tidak ada data pada periode ini.</p>
        @endif
    </section>
</div>
@endsection
