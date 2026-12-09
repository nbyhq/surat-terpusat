@extends('layouts.app')

@section('title', 'Data OB')
@section('topbar-title', 'Data OB')

@section('content')
    <div class="st-page-shell">
    <section class="st-page-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">MASTER DATA</p>
            <h1 class="st-page-title">Data Office Boy</h1>
            <p class="st-page-description">
                Kelola daftar Office Boy yang bertugas mengambil surat dan paket.
            </p>
        </div>

        <a
            href="{{ route('operator.office-boys.create') }}"
            class="st-primary-action inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
        >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah OB
        </a>
    </section>

    @include('office-boys.partials.alerts')

    <section class="st-stats-grid grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Statistik Office Boy">
        <x-stat-card label="Total OB" :value="number_format($stats['total'])" icon-background="bg-blue-50" icon-color="text-blue-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21a8 8 0 0 1 16 0"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="OB Aktif" :value="number_format($stats['active'])" icon-background="bg-emerald-50" icon-color="text-emerald-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m5 12 4 4L19 6"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="OB Nonaktif" :value="number_format($stats['inactive'])" icon-background="bg-slate-100" icon-color="text-slate-500">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8 12h8"/>
            </svg>
        </x-stat-card>
    </section>

    <section class="st-filter-panel rounded-xl mb-6 border border-slate-200 bg-white shadow-sm p-5">
        <form action="{{ route('operator.office-boys.index') }}" method="GET">
            <div class="st-filter-grid st-filter-grid--master">
                <div>
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Office Boy
                    </label>
                    <div class="st-search-control relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            maxlength="100"
                            placeholder="Nama OB atau lantai/unit..."
                            class="st-search-input w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10">
                    </div>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                        Status OB
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                        <option value="">Semua Status</option>
                        <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
                    </select>
                </div>

                <div class="st-filter-actions">
                    <a href="{{ route('operator.office-boys.index') }}" class="st-filter-reset">
                        Reset
                    </a>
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

    <section class="st-panel st-table-panel rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Daftar Office Boy</h2>
            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $officeBoys->firstItem() ?? 0 }}–{{ $officeBoys->lastItem() ?? 0 }}
                dari {{ number_format($officeBoys->total()) }} OB
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nama OB</th>
                        <th class="px-6 py-4 font-semibold">Lantai / Unit</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($officeBoys as $officeBoy)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $officeBoy->name }}</p>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $officeBoy->unit ?: '—' }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($officeBoy->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('operator.office-boys.show', $officeBoy) }}"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('operator.office-boys.edit', $officeBoy) }}"
                                        class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('operator.office-boys.destroy', $officeBoy) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus data OB {{ $officeBoy->name }}? Data akan dipindahkan ke arsip.')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">Data OB belum tersedia</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan data Office Boy untuk mulai mengelolanya.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($officeBoys->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $officeBoys->links() }}
            </div>
        @endif
    </section>
    </div>
@endsection
