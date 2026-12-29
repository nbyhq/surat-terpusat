@extends('layouts.app')

@section('title', 'Detail Tenant')
@section('topbar-title', 'Detail Tenant')

@section('content')
    <div class="st-page-shell">

    <div class="mb-5">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $tenant->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Detail informasi dan riwayat transaksi tenant.</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ route('operator.tenants.index') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('operator.tenants.edit', $tenant) }}"
                    class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Edit Tenant
                </a>
            </div>
        </div>
    </div>

    @include('tenants.partials.alerts')

    <section class="st-view-card">
        <div class="st-view-head">
            <div class="st-view-identity">
                <span class="st-view-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                <h2>Informasi Tenant</h2>
            </div>
            <span class="st-view-badge {{ $tenant->is_active ? 'is-active' : '' }}">{{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
        <dl class="st-view-grid st-view-grid--4">
            <div><dt>Nama Tenant</dt><dd>{{ $tenant->name }}</dd></div>
            <div><dt>Lokasi</dt><dd>{{ $tenant->location }}</dd></div>
            <div><dt>Nama PIC</dt><dd>{{ $tenant->pic_name }}</dd></div>
            <div><dt>WhatsApp PIC</dt><dd>{{ $tenant->pic_whatsapp ?: '—' }}</dd></div>
            <div><dt>Email PIC</dt><dd>{{ $tenant->pic_email ?: '—' }}</dd></div>
            <div><dt>Total Transaksi</dt><dd>{{ number_format($tenant->incoming_items_count) }}</dd></div>
            <div><dt>Terdaftar Sejak</dt><dd>{{ $tenant->created_at?->format('d M Y') ?? '—' }}</dd></div>
            <div><dt>Terakhir Diperbarui</dt><dd>{{ $tenant->updated_at?->format('d M Y H:i') ?? '—' }}</dd></div>
        </dl>
    </section>

    <section class="st-view-history rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold text-slate-900">Riwayat Surat dan Paket</h2>
            <p class="mt-1 text-sm text-slate-500">
                Transaksi yang tercatat untuk tenant ini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Referensi</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Pengirim</th>
                        <th class="px-4 py-3 font-semibold">Jenis</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($incomingItems as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">
                                {{ $item->reference_no ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->arrived_at?->format('d M Y H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->sender_name }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'picked_up')
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Sudah Diambil
                                    </span>
                                @else
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Belum Diambil
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                Belum ada transaksi untuk tenant ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($incomingItems->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $incomingItems->links() }}
            </div>
        @endif
    </section>

    </div>
@endsection
