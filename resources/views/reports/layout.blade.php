@extends('layouts.app')

@section('title', 'Laporan')
@section('topbar-title', 'Laporan')

@section('content')
<div class="st-page-shell space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
        <nav class="flex flex-wrap gap-1">
            @foreach (['index' => 'Ringkasan', 'documents' => 'Jumlah Dokumen', 'units' => 'Per Divisi/Tenant'] as $page => $label)
                <a href="{{ route('operator.reports.'.$page, compact('from', 'to')) }}"
                   class="rounded-lg px-3 py-1.5 text-sm font-semibold {{ request()->routeIs('operator.reports.'.$page) ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="GET" class="flex flex-wrap items-center gap-2 text-sm">
            <input type="date" name="from" value="{{ $from }}" required aria-label="Dari tanggal" class="rounded-lg border border-slate-300 px-2 py-1">
            <span class="text-slate-500">s.d.</span>
            <input type="date" name="to" value="{{ $to }}" required aria-label="Sampai tanggal" class="rounded-lg border border-slate-300 px-2 py-1">
            <button class="rounded-lg bg-blue-700 px-3 py-1.5 font-semibold text-white">Terapkan</button>
        </form>
    </div>

    @if ($errors->any())
        <p class="text-sm text-red-600">{{ $errors->first() }}</p>
    @endif

    @yield('report')
</div>
@endsection
