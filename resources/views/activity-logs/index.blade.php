@extends('layouts.app')

@section('title', 'Activity Log')
@section('topbar-title', 'Activity Log')

@section('content')
    @php
        $actionLabels = [
            'auth.login' => 'Login',
            'auth.logout' => 'Logout',
            'auth.login_failed' => 'Login gagal',
            'auth.password_changed' => 'Ganti password',
            'incoming_item.created' => 'Input surat / paket',
            'tenant.created' => 'Tambah tenant',
            'tenant.updated' => 'Perbarui tenant',
            'tenant.deleted' => 'Hapus tenant',
            'office_boy.created' => 'Tambah Office Boy',
            'office_boy.updated' => 'Perbarui Office Boy',
            'office_boy.deleted' => 'Hapus Office Boy',
            'pickup.completed' => 'Serah terima selesai',
            'report.exported' => 'Ekspor laporan',
        ];

        $detailLabels = [
            'reference_no' => 'Nomor referensi',
            'name' => 'Nama',
            'username' => 'Username',
            'unit' => 'Unit',
            'recipient' => 'Penerima',
            'recipient_name' => 'Nama penerima',
            'actual_picker_name' => 'Diambil oleh',
            'actual_picker_type' => 'Jenis pengambil',
            'item_type' => 'Jenis barang',
            'category' => 'Kategori',
            'from' => 'Dari tanggal',
            'to' => 'Sampai tanggal',
            'rows' => 'Jumlah dokumen',
        ];
    @endphp

    <div class="st-page-shell">
    <section class="st-page-header st-report-like-header">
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
{{-- Pencarian dan Filter --}}
    <x-inline-stat-summary :items="[
            ['label' => 'Total Aktivitas', 'value' => number_format($stats['total']), 'icon' => 'activity', 'tone' => 'blue'],
            ['label' => 'Hari Ini', 'value' => number_format($stats['today']), 'icon' => 'today', 'tone' => 'emerald'],
            ['label' => '7 Hari Terakhir', 'value' => number_format($stats['last_7_days']), 'icon' => 'clock', 'tone' => 'amber'],
            ['label' => 'Bulan Ini', 'value' => number_format($stats['this_month']), 'icon' => 'calendar', 'tone' => 'indigo'],
        ]" />

    <section class="st-filter-panel st-inline-summary-panel rounded-xl mb-6 border border-slate-200 bg-white shadow-sm p-5">


        <form action="{{ route('operator.activity-logs.index') }}" method="GET">
            <div class="st-filter-grid st-filter-grid--activity">
                <div>
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Pencarian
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
        <div class="st-master-head border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Riwayat Aktivitas</h2>

            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}
                dari {{ number_format($logs->total()) }} aktivitas
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="st-data-table st-log-table w-full min-w-[1050px] text-left text-sm">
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
                                @php
                                    $tone = match (true) {
                                        str_contains($log->action, 'fail'), str_contains($log->action, 'delete') => 'danger',
                                        str_contains($log->action, 'pickup') => 'success',
                                        str_contains($log->action, 'created'), str_contains($log->action, 'updated') => 'info',
                                        default => 'neutral',
                                    };
                                    $objectLabel = [
                                        'IncomingItem' => 'Surat/Paket',
                                        'User' => 'Pengguna',
                                        'Tenant' => 'Tenant',
                                        'OfficeBoy' => 'Office Boy',
                                    ][class_basename((string) $log->subject_type)] ?? class_basename((string) $log->subject_type);
                                @endphp

                                <div class="st-activity st-activity--{{ $tone }}">
                                    <p class="st-activity-name">{{ $actionLabel === 'Mail failed' ? 'Email gagal' : $actionLabel }}</p>
                                    @if ($log->subject_type)
                                        <p class="st-activity-object">{{ $objectLabel }}{{ $log->subject_id ? ' #'.$log->subject_id : '' }}</p>
                                    @endif
                                </div>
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
                                    <div class="st-log-details flex flex-wrap">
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

                                            <span class="text-xs text-slate-600">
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
