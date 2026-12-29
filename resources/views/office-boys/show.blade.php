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

    <section class="st-view-card">
        <div class="st-view-head">
            <div class="st-view-identity">
                <span class="st-view-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($officeBoy->name, 0, 1)) }}</span>
                <h2>Informasi Office Boy</h2>
            </div>
            <span class="st-view-badge {{ $officeBoy->is_active ? 'is-active' : '' }}">{{ $officeBoy->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
        <dl class="st-view-grid st-view-grid--5">
            <div><dt>Nama OB</dt><dd>{{ $officeBoy->name }}</dd></div>
            <div><dt>Nomor Telepon</dt><dd>@if ($officeBoy->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $officeBoy->phone) }}">{{ $officeBoy->phone }}</a>@else — @endif</dd></div>
            <div><dt>Lantai / Unit</dt><dd>{{ $officeBoy->unit ?: '—' }}</dd></div>
            <div><dt>Terdaftar Sejak</dt><dd>{{ $officeBoy->created_at?->format('d M Y') ?? '—' }}</dd></div>
            <div><dt>Terakhir Diperbarui</dt><dd>{{ $officeBoy->updated_at?->format('d M Y H:i') ?? '—' }}</dd></div>
        </dl>
    </section>

    </div>
@endsection
