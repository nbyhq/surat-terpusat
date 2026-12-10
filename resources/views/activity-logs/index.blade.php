@extends('layouts.app')

@section('title', 'Activity Log')
@section('topbar-title', 'Activity Log')

@section('content')
    @php
        $actionLabels = [
            'incoming_item.created' => 'Input surat / paket',
            'tenant.created' => 'Tambah tenant',
            'tenant.updated' => 'Perbarui tenant',
            'tenant.deleted' => 'Hapus tenant',
            'office_boy.created' => 'Tambah Office Boy',
            'office_boy.updated' => 'Perbarui Office Boy',
            'office_boy.deleted' => 'Hapus Office Boy',
            'pickup.completed' => 'Serah terima selesai',
        ];

        $detailLabels = [
            'reference_no' => 'Nomor referensi',
            'name' => 'Nama',
            'unit' => 'Unit',
            'recipient' => 'Penerima',
            'recipient_name' => 'Nama penerima',
            'actual_picker_name' => 'Diambil oleh',
            'actual_picker_type' => 'Jenis pengambil',
            'item_type' => 'Jenis barang',
            'category' => 'Kategori',
        ];
    @endphp

    <div class="st-page-shell">
    <section class="st-page-header">
        <div class="st-page-heading">
        <p class="st-page-eyebrow">
            ADMINISTRASI
        </p>

        <h1 class="st-page-title">
            Activity Log
        </h1>

        <p class="st-page-description">
            Riwayat aktivitas pengguna dalam sistem.
        </p>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="st-stats-grid grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Statistik aktivitas">
        <x-stat-card label="Total Aktivitas" :value="number_format($stats['total'])" icon-background="bg-blue-50" icon-color="text-blue-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 3h7l5 5v13H5V3z"/>
                <path d="M14 3v5h5M8 13h8M8 17h8"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Aktivitas Hari Ini" :value="number_format($stats['today'])" icon-background="bg-emerald-50" icon-color="text-emerald-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M16 3v4M8 3v4M3 10h18m-11 5 2 2 4-4"/>
            </svg>
        </x-stat-card>

        <x-stat-card label="Aktivitas Bulan Ini" :value="number_format($stats['this_month'])" icon-background="bg-indigo-50" icon-color="text-indigo-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M16 3v4M8 3v4M3 10h18M8 14h2M14 14h2M8 18h2"/>
            </svg>
        </x-stat-card>
    </section>

    {{-- Pencarian dan Filter --}}
    <section class="st-filter-panel rounded-xl mb-6 border border-slate-200 bg-white shadow-sm p-5">
        <form action="{{ route('operator.activity-logs.index') }}" method="GET">
            <div class="st-filter-grid st-filter-grid--activity">
                <div>
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Pencarian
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
                        placeholder="Nama pengguna, detail, aktivitas, atau IP..."
                        class="st-search-input w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10">
                    </div>
                </div>

                <div>
                    <label for="action" class="mb-2 block text-sm font-medium text-slate-700">
                        Jenis Aktivitas
                    </label>

                    <select
                        id="action"
                        name="action"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                        <option value="">Semua Aktivitas</option>

                        @foreach ($actions as $action)
                            <option
                                value="{{ $action }}"
                                @selected($filters['action'] === $action)
                            >
                                {{ $actionLabels[$action] ?? ucfirst(str_replace(['.', '_'], ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="mb-2 block text-sm font-medium text-slate-700">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="{{ $filters['date_from'] }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div>
                    <label for="date_to" class="mb-2 block text-sm font-medium text-slate-700">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="{{ $filters['date_to'] }}"
                        min="{{ $filters['date_from'] }}"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>
                <div class="st-filter-actions">
                    <a href="{{ route('operator.activity-logs.index') }}" class="st-filter-reset">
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

    {{-- Tabel Aktivitas --}}
    <section class="st-panel st-table-panel rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Riwayat Aktivitas</h2>

            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}
                dari {{ number_format($logs->total()) }} aktivitas
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Waktu</th>
                        <th class="px-6 py-4 font-semibold">Aktivitas</th>
                        <th class="px-6 py-4 font-semibold">Pengguna</th>
                        <th class="px-6 py-4 font-semibold">Detail</th>
                        <th class="px-6 py-4 font-semibold">Alamat IP</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        @php
                            $actionLabel = $actionLabels[$log->action]
                                ?? ucfirst(str_replace(['.', '_'], ' ', $log->action));
                        @endphp

                        <tr class="align-top transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $log->created_at?->format('d M Y') ?? '—' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $log->created_at?->format('H:i:s') ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                    {{ $actionLabel }}
                                </span>

                                @if ($log->subject_type)
                                    <p class="mt-2 text-xs text-slate-400">
                                        Objek: {{ class_basename($log->subject_type) }}
                                        @if ($log->subject_id)
                                            #{{ $log->subject_id }}
                                        @endif
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">
                                    {{ $log->user?->name ?? 'Pengguna tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $log->user?->username ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @if (is_array($log->details) && count($log->details))
                                    <div class="flex max-w-md flex-wrap gap-2">
                                        @foreach ($log->details as $key => $value)
                                            @continue(in_array($key, ['office_boy_id', 'pickup_record_id'], true))
                                            @continue(! is_scalar($value) || $value === '')

                                            @php
                                                $detailLabel = $detailLabels[$key]
                                                    ?? ucfirst(str_replace('_', ' ', $key));

                                                $detailValue = match ($key) {
                                                    'item_type' => [
                                                        'letter' => 'Surat',
                                                        'package' => 'Paket',
                                                    ][$value] ?? $value,

                                                    'category' => [
                                                        'official' => 'Dinas',
                                                        'non_official' => 'Non-Dinas',
                                                    ][$value] ?? $value,

                                                    'actual_picker_type' => [
                                                        'recipient' => 'Penerima',
                                                        'office_boy' => 'Office Boy',
                                                        'other' => 'Perwakilan',
                                                    ][$value] ?? $value,

                                                    default => is_bool($value)
                                                        ? ($value ? 'Ya' : 'Tidak')
                                                        : $value,
                                                };
                                            @endphp

                                            <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs text-slate-600">
                                                <span class="font-semibold text-slate-700">
                                                    {{ $detailLabel }}:
                                                </span>
                                                {{ $detailValue }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400">Tidak ada detail tambahan</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 font-mono text-xs text-slate-500">
                                {{ $log->ip_address ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">
                                    Tidak ada aktivitas ditemukan
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada riwayat yang sesuai dengan pencarian atau filter.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $logs->links('vendor.pagination.surat-terpusat') }}
            </div>
        @endif
    </section>
    </div>
@endsection
