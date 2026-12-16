@extends('layouts.app')

@section('title', 'Serah Terima')
@section('topbar-title', 'Serah Terima')

@section('content')

<div class="st-page-shell">

    {{-- Header --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">
                OPERASIONAL
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Serah Terima Surat & Paket
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Kelola pengambilan surat dan paket serta dokumentasi bukti penyerahan.
            </p>
        </div>
    </section>

    {{-- Success message --}}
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

    {{-- Statistics --}}
    <section class="grid gap-4 sm:grid-cols-3">

        <article class="rounded-xl border border-slate-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Kiriman</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                </span>
            </div>
            <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
                {{ number_format($stats['total']) }}
            </p>
            <p class="mt-2 text-xs text-slate-400">
                Semua transaksi yang tercatat
            </p>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Belum Diserahkan</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </div>
            <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
                {{ number_format($stats['pending']) }}
            </p>
            <p class="mt-2 text-xs text-slate-400">
                Menunggu proses pengambilan
            </p>
        </article>

        <article class="rounded-xl border border-slate-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Sudah Diserahkan</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <path d="m16 16 2 2 4-4"/>
                        <path d="M21 12V7.5a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 7.5v9a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                </span>
            </div>
            <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
                {{ number_format($stats['picked_up']) }}
            </p>
            <p class="mt-2 text-xs text-slate-400">
                Telah dikonfirmasi oleh Operator
            </p>
        </article>

    </section>

    {{-- Search and filter --}}
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm sm:p-6 p-5">

        <div class="mb-5">
            <h2 class="font-semibold text-slate-900">Pencarian & Filter</h2>
            <p class="mt-1 text-sm text-slate-500">
                Cari kiriman berdasarkan referensi, resi, pengirim, atau penerima.
            </p>
        </div>

        <form action="{{ route('operator.handovers.index') }}" method="GET">
            <div class="grid gap-4 md:grid-cols-3">

                <div class="md:col-span-2">
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Kiriman
                    </label>

                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            maxlength="100"
                            placeholder="Nomor referensi, resi, pengirim, atau penerima..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                    </div>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                        Status Serah Terima
                    </label>

                    <div class="relative">
                        <select
                            id="status"
                            name="status"
                            class="w-full appearance-none rounded-xl border border-slate-200 bg-white py-3 pl-3.5 pr-10 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="pending" @selected($filters['status'] === 'pending')>
                                Belum Diserahkan
                            </option>
                            <option value="picked_up" @selected($filters['status'] === 'picked_up')>
                                Sudah Diserahkan
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>
                </div>

            </div>

            <div class="mt-5 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-400">
                    Antrean dan riwayat dapat dilihat berdasarkan status penyerahan.
                </p>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('operator.handovers.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

    </section>

    {{-- Handover table --}}
    <section class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">
                    {{ $filters['status'] === 'picked_up' ? 'Riwayat Serah Terima' : 'Antrean Belum Diserahkan' }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
                    dari {{ number_format($items->total()) }} kiriman
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg {{ $filters['status'] === 'picked_up' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} px-3 py-2 text-xs font-semibold">
                {{ $filters['status'] === 'picked_up' ? 'Riwayat selesai' : 'Antrean aktif' }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kiriman</th>
                        <th class="px-5 py-4 font-semibold">Pengirim</th>
                        <th class="px-5 py-4 font-semibold">Penerima Tujuan</th>
                        <th class="px-5 py-4 font-semibold">Kedatangan</th>
                        <th class="px-5 py-4 font-semibold">Pengambil Aktual</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr class="transition hover:bg-slate-50/70">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->reference_no ?: '—' }}
                                </p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}</span>
                                </div>
                                <p class="mt-1 font-mono text-sm text-slate-400">
                                    {{ $item->tracking_number ?: 'Tanpa nomor resi' }}
                                </p>
                            </td>

                            <td class="max-w-40 px-5 py-4">
                                <p class="truncate font-medium text-slate-700">
                                    {{ $item->sender_name }}
                                </p>
                            </td>

                            <td class="max-w-48 px-5 py-4">
                                <p class="truncate font-medium text-slate-800">
                                    {{ $item->recipient_name_snapshot ?: 'Tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">
                                {{ $item->arrived_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>

                            <td class="max-w-40 px-5 py-4">
                                @if ($item->status === 'picked_up' && $item->pickupRecord)
                                    <p class="truncate font-medium text-slate-800">
                                        {{ $item->pickupRecord->actual_picker_name ?: 'Tidak tercatat' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        @switch($item->pickupRecord->actual_picker_type)
                                            @case('recipient')
                                                Penerima sendiri
                                                @break
                                            @case('office_boy')
                                                Office Boy
                                                @break
                                            @case('other')
                                                Perwakilan lain
                                                @break
                                            @default
                                                Tidak diketahui
                                        @endswitch
                                    </p>
                                @elseif ($item->status === 'picked_up')
                                    <span class="text-xs text-slate-400">Data historis</span>
                                @else
                                    <span class="text-xs text-slate-400">Belum diambil</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($item->status === 'picked_up')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Sudah Diserahkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Belum Diserahkan
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('operator.handovers.show', $item) }}"
                                    class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-semibold transition {{ $item->status === 'pending' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                                    {{ $item->status === 'pending' ? 'Proses' : 'Lihat Detail' }}
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </div>

                                <p class="mt-4 font-semibold text-slate-700">
                                    {{ $filters['status'] === 'picked_up' ? 'Belum ada riwayat serah terima' : 'Tidak ada antrean serah terima' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Coba ubah kata kunci atau periksa status kiriman.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs text-slate-400">
                    Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
                </p>
                {{ $items->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
