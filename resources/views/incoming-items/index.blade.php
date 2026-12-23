@extends('layouts.app')

@section('title', 'Surat & Paket')
@section('topbar-title', 'Surat & Paket')

@section('content')

<div class="st-page-shell">

    {{-- Header --}}
    <section class="st-page-header st-report-like-header">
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
{{-- Tab status kiriman --}}
    @php
        $activeStatus = $filters['status'] ?? '';
        $tabQuery = request()->except(['status', 'page']);

        $baseTabClass = 'st-status-tab inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition';

        // Biru lembut (sama seperti gaya tab "Semua" sebelumnya)
        $activeTabClass = 'is-active border-blue-600 bg-blue-50 text-blue-700';

        // Alternatif biru solid (lebih menonjol):
        //$activeTabClass = 'is-active border-blue-600 bg-blue-600 text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700';

        $inactiveTabClass = 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50';
    @endphp

    <nav class="st-status-tabs flex flex-wrap items-center gap-2" aria-label="Filter status kiriman">

        <a href="{{ route('operator.incoming-items.index', $tabQuery) }}"
            @if ($activeStatus === '') aria-current="page" @endif
            class="{{ $baseTabClass }} {{ $activeStatus === '' ? $activeTabClass : $inactiveTabClass }}">
            Semua
        </a>

        <a href="{{ route('operator.incoming-items.index', array_merge($tabQuery, ['status' => 'pending'])) }}"
            @if ($activeStatus === 'pending') aria-current="page" @endif
            class="{{ $baseTabClass }} {{ $activeStatus === 'pending' ? $activeTabClass : $inactiveTabClass }}">
            Menunggu Pengambilan
        </a>

        <a href="{{ route('operator.incoming-items.index', array_merge($tabQuery, ['status' => 'picked_up'])) }}"
            @if ($activeStatus === 'picked_up') aria-current="page" @endif
            class="{{ $baseTabClass }} {{ $activeStatus === 'picked_up' ? $activeTabClass : $inactiveTabClass }}">
            Sudah Diserahkan
        </a>

    </nav>

    {{-- Pencarian dan filter --}}
    <x-inline-stat-summary :items="[
            ['label' => 'Surat', 'value' => number_format($stats['letters']), 'icon' => 'mail', 'tone' => 'blue'],
            ['label' => 'Paket', 'value' => number_format($stats['packages']), 'icon' => 'package', 'tone' => 'slate'],
            ['label' => 'Belum Diambil', 'value' => number_format($stats['pending']), 'icon' => 'clock', 'tone' => 'amber'],
            ['label' => 'Sudah Diambil', 'value' => number_format($stats['picked_up']), 'icon' => 'check', 'tone' => 'emerald'],
        ]" />

    <section class="st-filter-panel st-inline-summary-panel rounded-xl border border-slate-200 bg-white shadow-sm p-5">





        <form action="{{ route('operator.incoming-items.index') }}" method="GET">
            <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
            <div class="st-filter-grid st-filter-grid--items">

                {{-- Search --}}
                <div>
                    <label for="search" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Cari Kiriman
                    </label>

                    <div class="st-search-control relative">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 text-slate-400"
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

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar Surat & Paket</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
                    dari {{ number_format($items->total()) }} transaksi
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2">
                @if (collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())
                    <span class="inline-flex items-center rounded-md border border-blue-100 bg-blue-50 px-2.5 py-1.5 text-[11px] font-medium text-blue-700">
                        Filter aktif
                    </span>
                @endif

                <span
                    id="bulk-selection-count"
                    class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] font-medium tabular-nums text-slate-600"
                >
                    0/2 minimal
                </span>

                <button
                    type="submit"
                    form="bulk-selection-form"
                    id="bulk-submit-button"
                    disabled
                    class="inline-flex h-9 items-center justify-center gap-2 rounded-lg bg-blue-600 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/15 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <span id="bulk-selection-label">Proses massal</span>
                </button>
            </div>
        </div>


        {{-- Form terpisah agar checkbox di dalam tabel dapat mengirim data --}}
        <form
            id="bulk-selection-form"
            method="POST"
            action="{{ route('operator.handovers.bulk.prepare') }}"
            class="hidden"
        >
            @csrf
        </form>

<div class="overflow-x-auto">
            <table class="st-data-table st-data-table--compact w-full min-w-[1080px] text-left text-sm">

                <thead class="bg-slate-50 text-[11px] text-slate-500">
                    <tr>
                        <th class="px-3 py-2 font-semibold">Kiriman</th>
                        <th class="px-3 py-2 font-semibold">Pengirim</th>
                        <th class="px-3 py-2 font-semibold">Penerima</th>
                        <th class="px-3 py-2 font-semibold">Tanggal Masuk</th>
                        <th class="px-3 py-2 font-semibold">Nomor Resi</th>
                        <th class="px-3 py-2 text-center font-semibold">Status</th>
                        <th class="whitespace-nowrap px-3 py-2 text-center align-middle font-semibold">Aksi</th>
                        <th class="w-[88px] min-w-[88px] px-2 py-2 text-center align-middle">
                            <div class="flex items-center justify-center">

                                <input
                                    type="checkbox"
                                    id="select-all-pending"
                                    class="m-0 h-4 w-4 shrink-0 cursor-pointer rounded border-slate-300 accent-blue-600 focus:ring-2 focus:ring-blue-500"
                                    aria-label="Pilih semua kiriman yang belum diambil"
                                >
                            </div>
                        </th>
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

                            <td class="px-3 py-2">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->reference_no ?? '-' }}
                                </p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                                    <span>{{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}</span>
                                </div>
                            </td>

                            <td class="max-w-44 px-3 py-2">
                                <p class="truncate font-medium text-slate-700">
                                    {{ $item->sender_name }}
                                </p>
                            </td>

                            <td class="max-w-48 px-3 py-2">
                                <p class="truncate font-medium text-slate-800">
                                    {{ $recipient }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-3 py-2 text-xs text-slate-500">
                                {{ $item->arrived_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-slate-600">
                                {{ $item->tracking_number ?: '-' }}
                            </td>
                            <td class="st-status-cell whitespace-nowrap px-3 py-2 text-center">
                                @if ($item->status === 'pending')
                                    <span class="st-status-badge st-status-badge--pending">
                                        <span class="st-status-indicator" aria-hidden="true"></span>
                                        <span>Belum Diambil</span>
                                    </span>
                                @else
                                    <span class="st-status-badge st-status-badge--picked-up">
                                        <span class="st-status-indicator" aria-hidden="true"></span>
                                        <span>Sudah Diambil</span>
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-3 py-2 text-center align-middle">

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

                            </td>                       </td>                       </td>


                            <td class="w-[88px] min-w-[88px] px-2 py-2 text-center align-middle">
                                @if ($item->status === 'pending')
                                    <input
                                        type="checkbox"
                                        form="bulk-selection-form"
                                        name="incoming_item_ids[]"
                                        value="{{ $item->id }}"
                                        data-bulk-item
                                        aria-label="Pilih kiriman {{ $item->reference_no }}"
                                        class="h-4 w-4 cursor-pointer rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    >
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
</tr>
                    @empty
                        <tr>
                            <td colspan="8" class="w-[88px] min-w-[88px] px-3 py-2 text-center align-middle">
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


<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectionForm = document.getElementById('bulk-selection-form');
    const selectAll = document.getElementById('select-all-pending');
    const submitButton = document.getElementById('bulk-submit-button');
    const selectionLabel = document.getElementById('bulk-selection-label');
    const selectionCount = document.getElementById('bulk-selection-count');

    if (!selectionForm || !selectAll || !submitButton || !selectionLabel || !selectionCount) {
        return;
    }

    const checkboxes = Array.from(
        document.querySelectorAll('[data-bulk-item]')
    );

    const updateSelection = () => {
        const selected = checkboxes.filter(checkbox => checkbox.checked);
        const count = selected.length;

        submitButton.disabled = count < 2;

        selectionCount.textContent = count < 2
            ? `${count}/2 minimal`
            : `${count} dipilih`;

        selectionLabel.textContent = 'Proses massal';

        selectAll.checked =
            checkboxes.length > 0 && count === checkboxes.length;

        selectAll.indeterminate =
            count > 0 && count < checkboxes.length;
    };

    selectAll.addEventListener('change', () => {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });

        updateSelection();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelection);
    });

    selectionForm.addEventListener('submit', event => {
        const count = checkboxes.filter(
            checkbox => checkbox.checked
        ).length;

        if (count < 2) {
            event.preventDefault();
            alert('Pilih minimal dua kiriman untuk serah terima massal.');
        }
    });

    selectAll.disabled = checkboxes.length === 0;
    updateSelection();
});
</script>

@endsection
