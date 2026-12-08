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

    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">
            ADMINISTRASI
        </p>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Activity Log
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Riwayat aktivitas pengguna dalam aplikasi SURAT TERPUSAT.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="mb-7 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Aktivitas</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ number_format($stats['total']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">Seluruh riwayat tercatat</p>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Aktivitas Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ number_format($stats['today']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">Berdasarkan tanggal hari ini</p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Aktivitas Bulan Ini</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($stats['this_month']) }}
            </p>
            <p class="mt-1 text-xs text-slate-400">Bulan berjalan</p>
        </div>
    </div>

    {{-- Pencarian dan Filter --}}
    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('operator.activity-logs.index') }}" method="GET">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-5">
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Pencarian
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        maxlength="100"
                        placeholder="Nama pengguna, detail, aktivitas, atau IP..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div class="md:col-span-3">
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

                <div class="md:col-span-2">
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

                <div class="md:col-span-2">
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
            </div>

            <div class="mt-4 flex flex-wrap justify-end gap-3">
                <a
                    href="{{ route('operator.activity-logs.index') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                >
                    Reset
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    Terapkan Filter
                </button>
            </div>
        </form>
    </section>

    {{-- Tabel Aktivitas --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">Riwayat Aktivitas</h2>

            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }}
                dari {{ number_format($logs->total()) }} aktivitas
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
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
                {{ $logs->links() }}
            </div>
        @endif
    </section>
@endsection
