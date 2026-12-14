@extends('layouts.app')

@section('title', 'Detail OB')
@section('topbar-title', 'Detail OB')

@section('content')
    <div class="st-page-shell">

    <div class="mb-5">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    {{ $officeBoy->name }}
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Detail informasi Office Boy.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ route('operator.office-boys.index') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('operator.office-boys.edit', $officeBoy) }}"
                    class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Edit Data OB
                </a>
            </div>
        </div>
    </div>

    @include('office-boys.partials.alerts')

    <div class="st-detail-summary-grid grid gap-3 sm:grid-cols-2">
        <div class="st-detail-summary-card rounded-xl border border-slate-200 bg-white shadow-sm p-3">
            <p class="text-sm text-slate-500">Status OB</p>
            <p class="mt-3">
                @if ($officeBoy->is_active)
                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-600">
                        Nonaktif
                    </span>
                @endif
            </p>
        </div>

        <div class="st-detail-summary-card rounded-xl border border-slate-200 bg-white shadow-sm p-3">
            <p class="text-sm text-slate-500">Terdaftar Sejak</p>
            <p class="mt-2 text-lg font-bold text-slate-900">
                {{ $officeBoy->created_at?->format('d M Y') ?? '—' }}
            </p>
        </div>
    </div>

    <section class="st-detail-info-card rounded-xl mt-4 border border-slate-200 bg-white shadow-sm p-4 sm:p-5">
        <h2 class="font-semibold text-slate-900">Informasi Office Boy</h2>

        <div class="st-detail-fields mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2 xl:grid-cols-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama OB</p>
                <p class="mt-1 font-medium text-slate-800">{{ $officeBoy->name }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor Telepon</p>
                <p class="mt-1 font-medium text-slate-800">
                    @if ($officeBoy->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $officeBoy->phone) }}" class="hover:text-blue-700">{{ $officeBoy->phone }}</a>
                    @else
                        —
                    @endif
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Lantai / Unit</p>
                <p class="mt-1 font-medium text-slate-800">{{ $officeBoy->unit ?: '—' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Terakhir Diperbarui</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $officeBoy->updated_at?->format('d M Y H:i') ?? '—' }}
                </p>
            </div>
        </div>
    </section>

    </div>
@endsection
