@php
    $letterPercent = $stats['total'] > 0
        ? round(($stats['letters'] / $stats['total']) * 100) : 0;

    $packagePercent = $stats['total'] > 0
        ? round(($stats['packages'] / $stats['total']) * 100) : 0;

    $officialPercent = $stats['total'] > 0
        ? round(($stats['official'] / $stats['total']) * 100) : 0;

    $nonOfficialPercent = $stats['total'] > 0
        ? round(($stats['non_official'] / $stats['total']) * 100) : 0;
@endphp

<div class="st-page-shell">

    {{-- Header --}}
    <section class="st-page-header st-report-like-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">
                {{ $eyebrow }}
            </p>

            <h1 class="st-page-title">
                {{ $heading }}
            </h1>

            <p class="st-page-description">
                {{ $description }}
            </p>
        </div>

        @if ($showCreateAction ?? false)
            <a
                href="{{ route('operator.incoming-items.create') }}"
                class="st-primary-action"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Catat Kiriman
            </a>
        @endif
    </section>

    {{-- Filter status --}}
    <nav class="st-status-tabs flex flex-wrap items-center gap-2" aria-label="Filter status kiriman">
        <a
            href="{{ route('operator.incoming-items.index') }}"
            @class([
                'st-status-tab inline-flex h-9 items-center rounded-lg border px-3.5 text-sm font-semibold transition',
                'border-blue-600 bg-blue-50 text-blue-700' => request()->routeIs('operator.dashboard'),
                'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50' => ! request()->routeIs('operator.dashboard'),
            ])
        >
            Semua
        </a>

        <a
            href="{{ route('operator.incoming-items.index', ['status' => 'pending']) }}"
            class="st-status-tab inline-flex h-9 items-center rounded-lg border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
        >
            Menunggu Pengambilan
        </a>

        <a
            href="{{ route('operator.incoming-items.index', ['status' => 'picked_up']) }}"
            class="st-status-tab inline-flex h-9 items-center rounded-lg border border-slate-200 bg-white px-3.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
        >
            Sudah Diserahkan
        </a>
    </nav>

    {{-- Statistik dashboard menggunakan komponen bersama --}}
    <x-inline-stat-summary :items="[
        ['label' => 'Total Transaksi', 'value' => number_format($stats['total']), 'icon' => 'mail', 'tone' => 'blue'],
        ['label' => 'Belum Diambil', 'value' => number_format($stats['pending']), 'icon' => 'clock', 'tone' => 'amber'],
        ['label' => 'Sudah Diambil', 'value' => number_format($stats['picked_up']), 'icon' => 'package', 'tone' => 'emerald'],
        ['label' => 'Kiriman Hari Ini', 'value' => number_format($stats['today']), 'icon' => 'today', 'tone' => 'indigo'],
    ]" />

    <section aria-labelledby="distribution-title">
        <article class="st-panel overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-3 sm:px-5">
                <h2 id="distribution-title" class="font-semibold text-slate-900">
                    Distribusi Kiriman
                </h2>
                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">
                    Ringkasan jumlah dan komposisi surat maupun paket.
                </p>
            </div>



            {{-- Rincian komposisi kiriman --}}
            <div class="grid gap-5 border-t border-slate-100 px-4 py-4 sm:grid-cols-2 sm:gap-8 sm:px-5">
                {{-- Berdasarkan jenis --}}
                <div>
                    <p class="mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Berdasarkan Jenis
                    </p>

                    <div class="space-y-3">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Surat</span>
                                <span class="font-semibold tabular-nums text-slate-900">{{ number_format($stats['letters']) }}</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-blue-600" style="width: {{ $letterPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Paket</span>
                                <span class="font-semibold tabular-nums text-slate-900">{{ number_format($stats['packages']) }}</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-sky-400" style="width: {{ $packagePercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Berdasarkan kategori --}}
                <div>
                    <p class="mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Berdasarkan Kategori
                    </p>

                    <div class="space-y-3">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Dinas</span>
                                <span class="font-semibold tabular-nums text-slate-900">{{ number_format($stats['official']) }}</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $officialPercent }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Non Dinas</span>
                                <span class="font-semibold tabular-nums text-slate-900">{{ number_format($stats['non_official']) }}</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-violet-400" style="width: {{ $nonOfficialPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>

    {{-- Transaksi dan aktivitas --}}
    <section class="grid gap-4 xl:grid-cols-3">

        {{-- Transaksi terbaru --}}
        <article class="st-panel st-table-panel rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 sm:flex-row sm:items-center sm:justify-between py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">
                        Surat & Paket Terbaru
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lima kiriman terakhir yang dicatat
                    </p>
                </div>

                <a href="{{ route('operator.incoming-items.index') }}"
                    class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    Lihat semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="st-data-table w-full min-w-[690px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Kiriman</th>
                            <th class="px-5 py-3.5 font-semibold">Penerima</th>
                            <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-5 py-3.5 font-semibold">Status</th>
                            <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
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

                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $item->reference_no }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                                        ·
                                        {{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="max-w-36 truncate font-medium text-slate-700">
                                        {{ $recipient }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">
                                    {{ $item->arrived_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($item->status === 'pending')
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                            Belum Diambil
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            Sudah Diambil
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    @if ($item->status === 'pending')
                                        <a href="{{ route('operator.handovers.show', $item) }}"
                                            class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                            Proses
                                        </a>
                                    @else
                                        <a href="{{ route('operator.incoming-items.index') }}"
                                            class="text-xs font-semibold text-slate-500 hover:text-blue-600">
                                            Monitoring
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="text-sm font-medium text-slate-700">
                                        Belum ada kiriman
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Kiriman yang dicatat akan muncul di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-3.5">
                <p class="text-xs text-slate-400">
                    Menampilkan maksimal lima transaksi terbaru.
                </p>
            </div>
        </article>

        {{-- Aktivitas terbaru --}}
        <article class="st-panel rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">
                    Aktivitas Terbaru
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Riwayat aktivitas sistem
                </p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($latestActivities as $activity)
                    @php
                        $details = $activity->details ?? [];
                        $action = $activity->action;
                        $parts = explode('.', $action);
                        $verb = end($parts);

                        $subject = class_basename((string) $activity->subject_type);

                        $tone = 'slate';

                        if ($action === 'incoming_item.created') {
                            $activityTitle = 'Kiriman baru diterima';
                            $activityDescription = trim(
                                ($details['reference_no'] ?? '')
                                .' · '.($details['recipient'] ?? '')
                            );
                            $tone = 'blue';

                        } elseif ($action === 'pickup.completed') {
                            $activityTitle = 'Serah terima selesai';
                            $activityDescription = 'Diambil oleh '
                                .($details['actual_picker_name'] ?? 'Pengambil')
                                .' · '.($details['reference_no'] ?? '');
                            $tone = 'green';

                        } elseif ($action === 'employee.synced') {
                            $activityTitle = 'Sinkronisasi pegawai berhasil';
                            $activityDescription = number_format($details['erp_rows'] ?? 0)
                                .' data ERP diproses';
                            $tone = 'blue';

                        } elseif ($action === 'employee.sync_failed') {
                            $activityTitle = 'Sinkronisasi pegawai gagal';
                            $activityDescription = $details['message'] ?? 'Terjadi kesalahan';
                            $tone = 'red';

                        } elseif ($subject === 'Tenant' || $subject === 'OfficeBoy') {
                            $subjectLabel = $subject === 'Tenant' ? 'Tenant' : 'Office Boy';

                            $verbLabel = match ($verb) {
                                'created' => 'ditambahkan',
                                'updated' => 'diperbarui',
                                'deleted' => 'dihapus',
                                default => 'dikelola',
                            };

                            $activityTitle = $subjectLabel.' '.$verbLabel;
                            $activityDescription = $details['name'] ?? 'Data '.$subjectLabel;
                            $tone = $subject === 'Tenant' ? 'indigo' : 'violet';

                        } else {
                            $activityTitle = \Illuminate\Support\Str::headline(
                                str_replace('.', ' ', $action)
                            );
                            $activityDescription = $details['name']
                                ?? $details['reference_no']
                                ?? 'Aktivitas tercatat';
                        }

                        $toneClass = match ($tone) {
                            'blue' => 'bg-blue-50 text-blue-600',
                            'green' => 'bg-emerald-50 text-emerald-600',
                            'red' => 'bg-red-50 text-red-600',
                            'indigo' => 'bg-indigo-50 text-indigo-600',
                            'violet' => 'bg-violet-50 text-violet-600',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp

                    <div class="flex gap-3 px-5 py-4">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $toneClass }}">
                            <span class="h-2 w-2 rounded-full bg-current"></span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $activityTitle }}
                            </p>

                            <p class="mt-1 truncate text-xs text-slate-500">
                                {{ $activityDescription }}
                            </p>

                            <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-400">
                                <span>{{ $activity->user?->name ?? 'Sistem' }}</span>
                                <span>·</span>
                                <span>{{ $activity->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center">
                        <p class="text-sm font-medium text-slate-700">
                            Belum ada aktivitas
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            Aktivitas sistem akan muncul di sini.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                <a href="{{ route('operator.activity-logs.index') }}"
                    class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    Lihat semua aktivitas →
                </a>
            </div>
        </article>

    </section>

</div>
