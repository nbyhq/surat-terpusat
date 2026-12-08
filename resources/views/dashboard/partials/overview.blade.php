
<div class="mb-8">
    <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">
        {{ $eyebrow }}
    </p>

    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
        {{ $heading }}
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        {{ $description }}
    </p>
</div>

<!-- Statistik utama -->
<div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Total Surat & Paket</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
            </span>
        </div>

        <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
            {{ number_format($stats['total']) }}
        </p>

        <p class="mt-2 text-xs text-slate-500">
            {{ number_format($stats['letters']) }} surat · {{ number_format($stats['packages']) }} paket
        </p>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Belum Diambil</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </span>
        </div>

        <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
            {{ number_format($stats['pending']) }}
        </p>

        <p class="mt-2 text-xs text-slate-500">
            Menunggu pengambilan
        </p>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Sudah Diambil</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m5 12 4 4L19 6"/>
                    <circle cx="12" cy="12" r="10"/>
                </svg>
            </span>
        </div>

        <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
            {{ number_format($stats['picked_up']) }}
        </p>

        <p class="mt-2 text-xs text-slate-500">
            Telah diserahkan kepada penerima
        </p>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Masuk Hari Ini</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                    <path d="M8 14h3M8 17h6"/>
                </svg>
            </span>
        </div>

        <p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">
            {{ number_format($stats['today']) }}
        </p>

        <p class="mt-2 text-xs text-slate-500">
            Transaksi berdasarkan tanggal kedatangan
        </p>
    </article>

</div>

<!-- Komposisi transaksi -->
<div class="mb-8 grid gap-6 lg:grid-cols-3">

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
        <div>
            <h2 class="font-semibold text-slate-900">Komposisi Transaksi</h2>
            <p class="mt-1 text-sm text-slate-500">Berdasarkan jenis kiriman</p>
        </div>

        @php
            $typeTotal = $stats['letters'] + $stats['packages'];

            $letterPercent = $typeTotal > 0
                ? round(($stats['letters'] / $typeTotal) * 100)
                : 0;

            $packagePercent = $typeTotal > 0
                ? 100 - $letterPercent
                : 0;
        @endphp

        <div class="mt-7 space-y-6">

            <div>
                <div class="mb-2 flex items-center justify-between text-sm">
                    <span class="font-medium text-slate-700">Surat</span>
                    <span class="font-semibold text-slate-900">
                        {{ number_format($stats['letters']) }}
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-blue-600 transition-all"
                        style="width: {{ $letterPercent }}%"
                    ></div>
                </div>

                <p class="mt-1.5 text-xs text-slate-400">
                    {{ $letterPercent }}% dari seluruh transaksi
                </p>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between text-sm">
                    <span class="font-medium text-slate-700">Paket</span>
                    <span class="font-semibold text-slate-900">
                        {{ number_format($stats['packages']) }}
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-emerald-500 transition-all"
                        style="width: {{ $packagePercent }}%"
                    ></div>
                </div>

                <p class="mt-1.5 text-xs text-slate-400">
                    {{ $packagePercent }}% dari seluruh transaksi
                </p>
            </div>

        </div>
    </section>

    <section class="rounded-2xl bg-slate-950 p-6 text-white shadow-sm lg:col-span-2">
        <p class="text-sm font-medium text-blue-300">
            INFORMASI SISTEM
        </p>

        <h2 class="mt-3 text-xl font-semibold">
            Selamat datang, {{ auth()->user()->name }}.
        </h2>

        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">
            Pantau penerimaan surat dan paket perusahaan melalui dashboard
            SURAT TERPUSAT. Informasi statistik diperbarui berdasarkan data
            yang tersimpan di database.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-xs text-slate-300">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <span class="rounded-lg border border-emerald-400/20 bg-emerald-400/10 px-3 py-2 text-xs text-emerald-300">
                Development Environment
            </span>
        </div>
    </section>

</div>

<!-- Transaksi terbaru -->
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-semibold text-slate-900">Transaksi Terbaru</h2>
            <p class="mt-1 text-sm text-slate-500">
                Delapan surat dan paket yang terakhir diterima
            </p>
        </div>

        <span class="w-fit rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">
            {{ $latestItems->count() }} transaksi ditampilkan
        </span>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[850px] text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-4 font-semibold">Tanggal Masuk</th>
                    <th class="px-6 py-4 font-semibold">Jenis</th>
                    <th class="px-6 py-4 font-semibold">Pengirim</th>
                    <th class="px-6 py-4 font-semibold">Penerima</th>
                    <th class="px-6 py-4 font-semibold">Nomor Resi</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($latestItems as $item)

                    @php
                        $recipient = $item->recipient_name_snapshot
                            ?? $item->employee?->name
                            ?? $item->tenant?->name
                            ?? 'Belum ditentukan';
                    @endphp

                    <tr class="transition hover:bg-slate-50">

                        <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                            {{ $item->arrived_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-800">
                                {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                            </div>

                            <div class="mt-1 text-xs text-slate-400">
                                {{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                            </div>
                        </td>

                        <td class="max-w-48 truncate px-6 py-4 text-slate-600">
                            {{ $item->sender_name }}
                        </td>

                        <td class="max-w-48 truncate px-6 py-4">
                            <p class="font-medium text-slate-800">
                                {{ $recipient }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $item->recipient_type === 'tenant' ? 'Tenant' : ($item->recipient_type === 'employee' ? 'Pegawai' : 'Belum teridentifikasi') }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 font-mono text-xs text-slate-600">
                            {{ $item->tracking_number ?: '-' }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">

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
                        <td colspan="6" class="px-6 py-14 text-center">

                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                <svg class="h-6 w-6 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </div>

                            <p class="mt-4 font-medium text-slate-700">
                                Belum ada transaksi
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Surat dan paket yang dicatat akan muncul di bagian ini.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="border-t border-slate-100 px-6 py-4">
        <p class="text-xs text-slate-400">
            Data ditampilkan berdasarkan tanggal kedatangan terbaru.
        </p>
    </div>

</section>
