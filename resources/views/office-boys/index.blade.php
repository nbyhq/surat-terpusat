@extends('layouts.app')

@section('title', 'Data OB')
@section('topbar-title', 'Data OB')

@section('content')
    <div class="st-page-shell">
    <section class="st-page-header st-report-like-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">MASTER DATA</p>
            <h1 class="st-page-title">Data Office Boy</h1>
            <p class="st-page-description">
                Kelola daftar Office Boy yang bertugas mengambil surat dan paket.
            </p>
        </div>

        <a
            href="{{ route('operator.office-boys.create') }}"
            class="st-primary-action"
        >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah OB
        </a>
    </section>

    @include('office-boys.partials.alerts')
<x-inline-stat-summary :items="[
            ['label' => 'Total OB', 'value' => number_format($stats['total']), 'icon' => 'user', 'tone' => 'blue'],
            ['label' => 'OB Aktif', 'value' => number_format($stats['active']), 'icon' => 'check', 'tone' => 'emerald'],
            ['label' => 'OB Nonaktif', 'value' => number_format($stats['inactive']), 'icon' => 'minus', 'tone' => 'slate'],
            ['label' => 'Unit Terisi', 'value' => number_format($stats['unit_assigned']), 'icon' => 'building', 'tone' => 'indigo'],
        ]" />

    <section class="st-filter-panel st-inline-summary-panel rounded-xl mb-6 border border-slate-200 bg-white shadow-sm p-5">


        <form action="{{ route('operator.office-boys.index') }}" method="GET">
            <div class="st-filter-grid st-filter-grid--master">
                <div>
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Office Boy
                    </label>
                    <div class="st-search-control relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            maxlength="100"
                            placeholder="Nama, nomor telepon, atau lantai/unit..."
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
        <div class="st-master-head border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Daftar Office Boy</h2>
            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $officeBoys->firstItem() ?? 0 }}–{{ $officeBoys->lastItem() ?? 0 }}
                dari {{ number_format($officeBoys->total()) }} OB
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table st-master-table st-ob-table w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nama OB</th>
                        <th class="px-6 py-4 font-semibold">Nomor Telepon</th>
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

                            <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                                {{ $officeBoy->phone_international ?: '—' }}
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
                                        data-confirm="Hapus data OB {{ $officeBoy->name }}? Data akan dipindahkan ke arsip."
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
                            <td colspan="5" class="px-6 py-14 text-center">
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
                {{ $officeBoys->onEachSide(1)->links('vendor.pagination.surat-terpusat') }}
            </div>
        @endif
    </section>
    </div>
@endsection
