@extends('layouts.app')

@section('title', 'Data Tenant')
@section('topbar-title', 'Data Tenant')

@section('content')

<div class="st-page-shell">

    {{-- Header --}}
    <section class="st-page-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">
                MASTER DATA
            </p>

            <h1 class="st-page-title">
                Data Tenant
            </h1>

            <p class="st-page-description">
                Kelola tenant dan informasi penanggung jawabnya.
            </p>
        </div>

        <a href="{{ route('operator.tenants.create') }}"
            class="st-primary-action inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Tenant
        </a>
    </section>

    @include('tenants.partials.alerts')

    {{-- Statistik --}}
    <section class="st-stats-grid grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Statistik tenant">
        <x-stat-card label="Total Tenant" :value="number_format($stats['total'])" icon-background="bg-blue-50" icon-color="text-blue-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Tenant Aktif" :value="number_format($stats['active'])" icon-background="bg-emerald-50" icon-color="text-emerald-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m5 12 4 4L19 6"/>
                <circle cx="12" cy="12" r="9"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Tenant Nonaktif" :value="number_format($stats['inactive'])" icon-background="bg-slate-100" icon-color="text-slate-500">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8 12h8"/>
            </svg>
        </x-stat-card>
    </section>

    {{-- Search dan filter dalam satu baris --}}
    <section class="st-filter-panel rounded-xl border border-slate-200 bg-white shadow-sm p-5">

        <form action="{{ route('operator.tenants.index') }}" method="GET">

            <div class="st-filter-grid st-filter-grid--master">

                <div>
                    <label for="search"
                        class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Cari Tenant
                    </label>

                    <div class="st-search-control relative">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            maxlength="100"
                            placeholder="Nama, lokasi, PIC, WhatsApp, atau email..."
                            class="st-search-input w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                <div>
                    <label for="status"
                        class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Status Tenant
                    </label>

                    <div class="relative">
                        <select
                            id="status"
                            name="status"
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="">Semua Status</option>
                            <option value="active" @selected($filters['status'] === 'active')>
                                Aktif
                            </option>
                            <option value="inactive" @selected($filters['status'] === 'inactive')>
                                Nonaktif
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>
                </div>

                <div class="st-filter-actions">
                    <a href="{{ route('operator.tenants.index') }}" class="st-filter-reset">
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

    {{-- Tabel Tenant --}}
    <section class="st-panel st-table-panel rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 py-3.5 px-5">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">
                    Daftar Tenant
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    {{ $tenants->firstItem() ?? 0 }}–{{ $tenants->lastItem() ?? 0 }}
                    dari {{ number_format($tenants->total()) }} tenant
                </p>
            </div>

            @if (filled($filters['search']) || filled($filters['status']))
                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-sm font-semibold text-blue-700">
                    Filter aktif
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table w-full min-w-[900px] text-left text-sm">

                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tenant</th>
                        <th class="px-4 py-3 font-semibold">Lokasi</th>
                        <th class="px-4 py-3 font-semibold">Penanggung Jawab</th>
                        <th class="px-4 py-3 font-semibold">Kontak</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($tenants as $tenant)
                        <tr class="transition hover:bg-slate-50/70">

                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">
                                    {{ $tenant->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ number_format($tenant->incoming_items_count) }} transaksi
                                </p>
                            </td>

                            <td class="max-w-44 px-4 py-3 text-slate-600">
                                <span class="block truncate">
                                    {{ $tenant->location }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-800">
                                    {{ $tenant->pic_name }}
                                </p>
                            </td>

                            <td class="px-4 py-3">
                                <p class="text-slate-600">
                                    {{ $tenant->pic_whatsapp ?: '—' }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $tenant->pic_email ?: '—' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($tenant->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center justify-end gap-1.5">

                                    <a href="{{ route('operator.tenants.show', $tenant) }}"
                                        class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                        Detail
                                    </a>

                                    <a href="{{ route('operator.tenants.edit', $tenant) }}"
                                        class="rounded-lg border border-blue-100 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('operator.tenants.destroy', $tenant) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin mengarsipkan tenant {{ $tenant->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg border border-red-100 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/>
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-slate-700">
                                    Data tenant tidak ditemukan
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Ubah pencarian atau tambahkan tenant baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($tenants->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">
                {{ $tenants->onEachSide(1)->links('vendor.pagination.surat-terpusat') }}
            </div>
        @endif

    </section>

</div>

@endsection
