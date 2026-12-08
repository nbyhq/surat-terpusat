@extends('layouts.app')

@section('title', 'Detail OB')
@section('topbar-title', 'Detail OB')

@section('content')
    <div class="mb-7">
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
                    class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('operator.office-boys.edit', $officeBoy) }}"
                    class="rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Edit Data OB
                </a>
            </div>
        </div>
    </div>

    @include('office-boys.partials.alerts')

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Terdaftar Sejak</p>
            <p class="mt-2 text-lg font-bold text-slate-900">
                {{ $officeBoy->created_at?->format('d M Y') ?? '—' }}
            </p>
        </div>
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-semibold text-slate-900">Informasi Office Boy</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama OB</p>
                <p class="mt-1 font-medium text-slate-800">{{ $officeBoy->name }}</p>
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
@endsection
