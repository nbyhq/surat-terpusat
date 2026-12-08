@extends('layouts.app')

@section('title', 'Monitoring Surat')
@section('topbar-title', 'Monitoring Surat')

@section('content')

@php
    $monitoringRoute = 'operator.incoming-items.index';
@endphp

<div class="mb-7">
    <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">
        OPERASIONAL
    </p>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Monitoring Surat Datang
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Lihat dan cari seluruh surat serta paket yang diterima perusahaan.
            </p>
        </div>


            <a
                href="{{ route('operator.incoming-items.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Input Surat Datang
            </a>
    </div>
</div>

<!-- Ringkasan -->
<div class="mb-7 grid gap-4 sm:grid-cols-3">

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Transaksi</p>
        <p class="mt-2 text-3xl font-bold text-slate-900">
            {{ number_format($stats['total']) }}
        </p>
    </div>

    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Belum Diambil</p>
        <p class="mt-2 text-3xl font-bold text-amber-600">
            {{ number_format($stats['pending']) }}
        </p>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Sudah Diambil</p>
        <p class="mt-2 text-3xl font-bold text-emerald-600">
            {{ number_format($stats['picked_up']) }}
        </p>
    </div>

</div>

<!-- Filter dan pencarian -->
<section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

    <form action="{{ route($monitoringRoute) }}" method="GET">

        <div class="grid gap-4 lg:grid-cols-12">

            <div class="lg:col-span-6">
                <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                    Cari Transaksi
                </label>

                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Nama penerima, pengirim, nomor resi, atau referensi..."
                        maxlength="100"
                        class="w-full rounded-xl border border-slate-300 py-3 pl-10 pr-4 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>
            </div>

            <div class="lg:col-span-3">
                <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>
                        Belum Diambil
                    </option>
                    <option value="picked_up" @selected(($filters['status'] ?? '') === 'picked_up')>
                        Sudah Diambil
                    </option>
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="item_type" class="mb-2 block text-sm font-medium text-slate-700">
                    Jenis Kiriman
                </label>

                <select
                    id="item_type"
                    name="item_type"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >
                    <option value="">Semua Jenis</option>
                    <option value="letter" @selected(($filters['item_type'] ?? '') === 'letter')>
                        Surat
                    </option>
                    <option value="package" @selected(($filters['item_type'] ?? '') === 'package')>
                        Paket
                    </option>
                </select>
            </div>

        </div>

        <div class="mt-4 flex flex-wrap justify-end gap-3">

            <a
                href="{{ route($monitoringRoute) }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
            >
                Reset Filter
            </a>

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
            >
                Cari Data
            </button>

        </div>

    </form>

</section>

<!-- Tabel transaksi -->
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-semibold text-slate-900">
                Daftar Surat dan Paket
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
                dari {{ number_format($items->total()) }} transaksi
            </p>
        </div>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[1050px] text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-4 font-semibold">Tanggal Masuk</th>
                    <th class="px-5 py-4 font-semibold">Referensi</th>
                    <th class="px-5 py-4 font-semibold">Jenis</th>
                    <th class="px-5 py-4 font-semibold">Pengirim</th>
                    <th class="px-5 py-4 font-semibold">Penerima</th>
                    <th class="px-5 py-4 font-semibold">Nomor Resi</th>
                    <th class="px-5 py-4 font-semibold">Status</th>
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

                    <tr class="transition hover:bg-slate-50">

                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                            {{ $item->arrived_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-medium text-slate-700">
                            {{ $item->reference_no ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            <p class="font-medium text-slate-800">
                                {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                            </p>
                        </td>

                        <td class="max-w-44 truncate px-5 py-4 text-slate-600">
                            {{ $item->sender_name }}
                        </td>

                        <td class="max-w-48 px-5 py-4">
                            <p class="truncate font-medium text-slate-800">
                                {{ $recipient }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $item->recipient_type === 'tenant' ? 'Tenant' : ($item->recipient_type === 'employee' ? 'Pegawai' : 'Belum teridentifikasi') }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-600">
                            {{ $item->tracking_number ?: '-' }}
                        </td>

                        <td class="whitespace-nowrap px-5 py-4">
                            @if ($item->status === 'pending')
                                <span class="inline-flex rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    Belum Diambil
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    Sudah Diambil
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">

                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                <svg class="h-6 w-6 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </div>

                            <p class="mt-4 font-medium text-slate-700">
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
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $items->links() }}
        </div>
    @endif

</section>

@endsection
