@extends('layouts.app')

@section('title', 'Surat & Paket')
@section('topbar-title', 'Surat & Paket')

@section('content')

<div class="st-page-shell">

    {{-- Header --}}
    <section class="st-page-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">
                OPERASIONAL
            </p>

            <h1 class="st-page-title">
                Surat & Paket
            </h1>

            <p class="st-page-description">
                Pantau seluruh kiriman, kelola antrean pengambilan, dan lihat riwayat penyerahan.
            </p>
        </div>

        <a href="{{ route('operator.incoming-items.create') }}"
            class="st-primary-action inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Catat Kiriman
        </a>
    </section>


    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="m5 12 4 4L19 6"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
            <p class="text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </p>
        </div>
    @endif

    {{-- Statistik --}}
    <section class="st-stats-grid grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Statistik surat dan paket">
        <x-stat-card label="Total Transaksi" :value="number_format($stats['total'])" icon-background="bg-blue-50" icon-color="text-blue-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="m3 7 9 6 9-6"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Belum Diambil" :value="number_format($stats['pending'])" icon-background="bg-amber-50" icon-color="text-amber-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Sudah Diambil" :value="number_format($stats['picked_up'])" icon-background="bg-emerald-50" icon-color="text-emerald-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m16 16 2 2 4-4"/>
                <path d="M21 12V7.5a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 7.5v9a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0"/>
                <path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
            </svg>
        </x-stat-card>
    </section>

    {{-- Tab status kiriman --}}
    @php
        $activeStatus = $filters['status'] ?? '';
        $tabQuery = request()->except(['status', 'page']);
    @endphp

    <nav class="st-status-tabs flex flex-wrap items-center gap-2" aria-label="Filter status kiriman">

        <a href="{{ route('operator.incoming-items.index', $tabQuery) }}"
            class="st-status-tab inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition {{ $activeStatus === '' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Semua
            <span class="rounded-full bg-white/80 px-2 py-0.5 text-xs">
                {{ number_format($stats['total']) }}
            </span>
        </a>

        <a href="{{ route('operator.incoming-items.index', array_merge($tabQuery, ['status' => 'pending'])) }}"
            class="st-status-tab inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition {{ $activeStatus === 'pending' ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Menunggu Pengambilan
            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs text-amber-700">
                {{ number_format($stats['pending']) }}
            </span>
        </a>

        <a href="{{ route('operator.incoming-items.index', array_merge($tabQuery, ['status' => 'picked_up'])) }}"
            class="st-status-tab inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition {{ $activeStatus === 'picked_up' ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Sudah Diserahkan
            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs text-emerald-700">
                {{ number_format($stats['picked_up']) }}
            </span>
        </a>

    </nav>

    {{-- Pencarian dan filter --}}
    <section class="st-filter-panel rounded-xl border border-slate-200 bg-white shadow-sm p-5">

        <div class="mb-5">
            <h2 class="font-semibold text-slate-900">Pencarian & Filter</h2>
            <p class="mt-1 text-sm text-slate-500">
                Gunakan kata kunci atau filter untuk menemukan kiriman.
            </p>
        </div>

        <form action="{{ route('operator.incoming-items.index') }}" method="GET">
            <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
            <div class="st-filter-grid st-filter-grid--items">

                {{-- Search --}}
                <div>
                    <label for="search" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Cari Kiriman
                    </label>

                    <div class="st-search-control relative">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Nama, nomor resi, referensi, pengirim..."
                            maxlength="100"
                            class="st-search-input w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                {{-- Jenis --}}
                <div>
                    <label for="item_type" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Jenis Kiriman
                    </label>
                    <div class="relative">
                        <select id="item_type" name="item_type"
                            class="w-full appearance-none rounded-xl border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <option value="">Semua Jenis</option>
                            <option value="letter" @selected(($filters['item_type'] ?? '') === 'letter')>
                                Surat
                            </option>
                            <option value="package" @selected(($filters['item_type'] ?? '') === 'package')>
                                Paket
                            </option>
                        </select>
                        <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Kategori
                    </label>
                    <div class="relative">
                        <select id="category" name="category"
                            class="w-full appearance-none rounded-xl border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <option value="">Semua Kategori</option>
                            <option value="official" @selected(($filters['category'] ?? '') === 'official')>
                                Dinas
                            </option>
                            <option value="non_official" @selected(($filters['category'] ?? '') === 'non_official')>
                                Non Dinas
                            </option>
                        </select>
                        <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>
                </div>

                <div class="st-filter-actions">
                    <a href="{{ route('operator.incoming-items.index') }}" class="st-filter-reset">
                        Reset
                    </a>

                    <button type="submit" class="st-filter-submit st-btn-primary">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

    </section>

    {{-- Tabel kiriman --}}
    <section class="st-panel st-table-panel rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar Surat & Paket</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
                    dari {{ number_format($items->total()) }} transaksi
                </p>
            </div>

            @if (collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())
                <span class="inline-flex w-fit items-center rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700">
                    Filter aktif
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kiriman</th>
                        <th class="px-4 py-3 font-semibold">Pengirim</th>
                        <th class="px-4 py-3 font-semibold">Penerima</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Masuk</th>
                        <th class="px-4 py-3 font-semibold">Nomor Resi</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        @php
                            $recipient = $item->recipient_name_snapshot
                                ?? $item->employee?->name
                                ?? $item->tenant?->name
                                ?? 'Belum ditentukan';
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">

                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->reference_no ?? '-' }}
                                </p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}</span>
                                </div>
                            </td>

                            <td class="max-w-44 px-4 py-3">
                                <p class="truncate font-medium text-slate-700">
                                    {{ $item->sender_name }}
                                </p>
                            </td>

                            <td class="max-w-48 px-4 py-3">
                                <p class="truncate font-medium text-slate-800">
                                    {{ $recipient }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">
                                {{ $item->arrived_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-600">
                                {{ $item->tracking_number ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($item->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Belum Diambil
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Sudah Diambil
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right">

                                @if ($item->status === 'pending')
                                    <a href="{{ route('operator.handovers.show', $item) }}"
                                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                                        Proses Serah Terima
                                    </a>
                                @else
                                    <a href="{{ route('operator.handovers.show', $item) }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                        Lihat Detail
                                    </a>
                                @endif

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </div>

                                <p class="mt-4 font-semibold text-slate-700">
                                    Data tidak ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Coba ubah kata kunci atau filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">
                {{ $items->onEachSide(1)->links('vendor.pagination.surat-terpusat') }}
            </div>
        @endif

    </section>

</div>

@endsection
