@extends('layouts.app')

@section('title', 'Serah Terima')
@section('topbar-title', 'Serah Terima')

@section('content')
    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">OPERASIONAL</p>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Serah Terima Surat dan Paket
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Proses penyerahan kiriman dengan dokumentasi foto pengambil dan paket.
                </p>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-7 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Kiriman</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ number_format($stats['total']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Belum Diserahkan</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ number_format($stats['pending']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sudah Diserahkan</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($stats['picked_up']) }}
            </p>
        </div>
    </div>

    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('operator.handovers.index') }}" method="GET">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Kiriman
                    </label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        maxlength="100"
                        placeholder="Nomor referensi, resi, pengirim, atau penerima..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div class="md:col-span-4">
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                        Status Serah Terima
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                        <option value="pending" @selected($filters['status'] === 'pending')>
                            Belum Diserahkan
                        </option>
                        <option value="picked_up" @selected($filters['status'] === 'picked_up')>
                            Sudah Diserahkan
                        </option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-3">
                <a
                    href="{{ route('operator.handovers.index') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                >
                    Reset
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

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">
                {{ $filters['status'] === 'picked_up' ? 'Riwayat Serah Terima' : 'Antrean Belum Diserahkan' }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
                dari {{ number_format($items->total()) }} kiriman
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Referensi</th>
                        <th class="px-6 py-4 font-semibold">Kedatangan</th>
                        <th class="px-6 py-4 font-semibold">Pengirim</th>
                        <th class="px-6 py-4 font-semibold">Penerima Tujuan</th>
                        <th class="px-6 py-4 font-semibold">Jenis</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">
                                    {{ $item->reference_no ?: '—' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->tracking_number ?: 'Tanpa nomor resi' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->arrived_at?->format('d M Y H:i') ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->sender_name }}
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">
                                    {{ $item->recipient_name_snapshot }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($item->status === 'picked_up')
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Sudah Diserahkan
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Belum Diserahkan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    href="{{ route('operator.handovers.show', $item) }}"
                                    class="inline-flex items-center justify-center rounded-lg {{ $item->status === 'pending' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'border border-slate-200 text-slate-600 hover:bg-slate-100' }} px-3 py-2 text-xs font-semibold transition"
                                >
                                    {{ $item->status === 'pending' ? 'Proses Serah Terima' : 'Lihat Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">
                                    {{ $filters['status'] === 'picked_up' ? 'Belum ada riwayat serah terima' : 'Tidak ada antrean serah terima' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Coba ubah pencarian atau periksa status kiriman.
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
