@extends('layouts.app')

@section('title', 'Data Tenant')
@section('topbar-title', 'Data Tenant')

@section('content')
    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Tenant</h1>
                <p class="mt-2 text-sm text-slate-500">
                    Kelola data tenant dan informasi penanggung jawabnya.
                </p>
            </div>

            <a
                href="{{ route('operator.tenants.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Tenant
            </a>
        </div>
    </div>

    @include('tenants.partials.alerts')

    <div class="mb-7 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Tenant</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ number_format($stats['total']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Tenant Aktif</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ number_format($stats['active']) }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Tenant Nonaktif</p>
            <p class="mt-2 text-3xl font-bold text-slate-600">
                {{ number_format($stats['inactive']) }}
            </p>
        </div>
    </div>

    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('operator.tenants.index') }}" method="GET">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <label for="search" class="mb-2 block text-sm font-medium text-slate-700">
                        Cari Tenant
                    </label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        maxlength="100"
                        placeholder="Nama tenant, lokasi, PIC, WhatsApp, atau email..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                </div>

                <div class="md:col-span-4">
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">
                        Status Tenant
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >
                        <option value="">Semua Status</option>
                        <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap justify-end gap-3">
                <a
                    href="{{ route('operator.tenants.index') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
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
            <h2 class="font-semibold text-slate-900">Daftar Tenant</h2>
            <p class="mt-1 text-sm text-slate-500">
                Menampilkan {{ $tenants->firstItem() ?? 0 }}–{{ $tenants->lastItem() ?? 0 }}
                dari {{ number_format($tenants->total()) }} tenant
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Tenant</th>
                        <th class="px-6 py-4 font-semibold">Lokasi</th>
                        <th class="px-6 py-4 font-semibold">Penanggung Jawab</th>
                        <th class="px-6 py-4 font-semibold">Kontak</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($tenants as $tenant)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $tenant->name }}</p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $tenant->incoming_items_count }} transaksi
                                </p>
                            </td>

                            <td class="px-6 py-4 text-slate-600">{{ $tenant->location }}</td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $tenant->pic_name }}</p>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                <p>{{ $tenant->pic_whatsapp ?: '—' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $tenant->pic_email ?: '—' }}</p>
                            </td>

                            <td class="px-6 py-4">
                                @if ($tenant->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('operator.tenants.show', $tenant) }}"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                                    >
                                        Detail
                                    </a>
                                    <a
                                        href="{{ route('operator.tenants.edit', $tenant) }}"
                                        class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('operator.tenants.destroy', $tenant) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus tenant {{ $tenant->name }}? Data akan dipindahkan ke arsip dan tidak muncul dalam daftar aktif.')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">Data tenant tidak ditemukan</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Coba ubah kata kunci pencarian atau tambahkan tenant baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tenants->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $tenants->links() }}
            </div>
        @endif
    </section>
@endsection
