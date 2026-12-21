@extends('layouts.app')

@section('title', 'Verifikasi Serah Terima Barang')
@section('topbar-title', 'Verifikasi Serah Terima Barang')

@section('content')
    <div class="st-page-shell">


    <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
        <div>
            <p class="mb-1 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">
                OPERASIONAL
            </p>
            <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                {{ $incomingItem->status === 'picked_up' ? 'Detail Serah Terima Barang' : 'Verifikasi Serah Terima Barang' }}
            </h1>
            <p class="mt-1 text-xs text-slate-500">
                Dokumentasikan proses pengambilan surat atau paket.
            </p>
        </div>

        @if ($incomingItem->status === 'picked_up')
            <a href="{{ route('operator.handovers.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                Kembali ke Antrean
            </a>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="mb-2 font-semibold">Serah terima belum dapat diproses:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

@if ($incomingItem->status === 'picked_up')
<div class="mb-6 grid gap-4 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm p-5">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Informasi Kiriman</h2>

                @if ($incomingItem->status === 'picked_up')
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Sudah Diserahkan
                    </span>
                @else
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        Belum Diserahkan
                    </span>
                @endif
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor Referensi</dt>
                    <dd class="mt-1 font-semibold text-slate-800">{{ $incomingItem->reference_no ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor Resi</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->tracking_number ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Tanggal Kedatangan</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->arrived_at?->format('d M Y H:i') ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengirim</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->sender_name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenis Kiriman</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->item_type === 'letter' ? 'Surat' : 'Paket' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Kategori</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Judul / Keterangan</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->title }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm p-5">
            <h2 class="mb-5 font-semibold text-slate-900">Penerima Tujuan</h2>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                    {{ $incomingItem->recipient_type === 'tenant' ? 'Tenant / PIC Tujuan' : 'Pegawai Tujuan' }}
                </p>
                <p class="mt-1 text-lg font-semibold text-slate-900">
                    {{ $incomingItem->recipient_name_snapshot ?: 'Nama penerima tidak tersedia' }}
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $incomingItem->unit_name ?: 'Unit tidak tercatat' }}
                </p>
                @if ($incomingItem->recipient_email_snapshot)
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $incomingItem->recipient_email_snapshot }}
                    </p>
                @endif
            </div>

            <div class="mt-6 rounded-xl bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Penting</p>
                <p class="mt-1 text-sm leading-6 text-slate-500">
                    Penerima tujuan adalah pihak yang memiliki kiriman. Pengambil aktual adalah orang yang
                    secara fisik menerima barang dari Operator. Keduanya dicatat secara terpisah.
                </p>
            </div>
        </section>
    </div>

        @php
            $pickup = $incomingItem->pickupRecord;
        @endphp

        <section class="rounded-xl border border-emerald-200 bg-white shadow-sm p-5">
            <div class="mb-5">
                <h2 class="font-semibold text-slate-900">Bukti Serah Terima</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi pengambilan yang sudah tercatat.
                </p>
            </div>

            @if ($pickup)
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengambil Aktual</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $pickup->actual_picker_name ?: 'Tidak tercatat' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenis Pengambil</p>
                        <p class="mt-1 font-medium text-slate-800">
                            @switch($pickup->actual_picker_type)
                                @case('recipient')
                                    Penerima sendiri
                                    @break
                                @case('office_boy')
                                    Office Boy / OB
                                    @break
                                @case('other')
                                    Perwakilan lain
                                    @break
                                @default
                                    Data historis / belum ditentukan
                            @endswitch
                        </p>
                    </div>

                    @if ($pickup->officeBoy)
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Data Office Boy</p>
                            <p class="mt-1 font-medium text-slate-800">{{ $pickup->officeBoy->name }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Waktu Penyerahan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pickup->picked_up_at?->format('d M Y H:i:s') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Diproses Oleh</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pickup->processedBy?->name ?? 'Tidak tercatat' }}
                        </p>
                    </div>

                    @if ($pickup->notes)
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Catatan</p>
                            <p class="mt-1 text-sm text-slate-700">{{ $pickup->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h3 class="mb-3 text-sm font-semibold text-slate-800">Foto Bukti</h3>

                    @if ($pickup->photo_path || $pickup->handoverBatch?->photo_path)
                        <a
                            href="{{ route('operator.pickup-records.photo', $pickup) }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-block"
                        >
                            <img
                                src="{{ route('operator.pickup-records.photo', $pickup) }}"
                                alt="Foto bukti serah terima"
                                class="max-h-[480px] w-full rounded-xl border border-slate-200 object-contain sm:w-auto"
                            >
                        </a>
                    @else
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            Tidak ada foto bukti pada catatan ini. Kemungkinan merupakan data historis dari sistem lama.
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Status transaksi menunjukkan sudah diambil, tetapi catatan serah terima tidak ditemukan.
                </div>
            @endif
        </section>
@else


<style>
    /* Indikator pilihan pengambil */
    [data-picker-option]:checked + div > span:first-child {
        border-color: #2563eb;
        background-color: #2563eb;
    }

    [data-picker-option]:checked + div > span:first-child > span {
        background-color: #ffffff;
    }

    [data-picker-option]:focus-visible + div {
        outline: 3px solid rgb(37 99 235 / 20%);
        outline-offset: 2px;
    }

    /* Konsistensi transisi kartu pilihan */
    [data-picker-option] + div {
        transition: border-color 150ms ease, background-color 150ms ease;
    }
</style>

<form
    id="handover-form"
    action="{{ route('operator.handovers.store', $incomingItem) }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-3"
>
    @csrf

    {{-- Ringkasan referensi dan status --}}
    <div class="rounded-xl flex flex-wrap items-center justify-between gap-3 border border-slate-200 bg-white px-4 py-3 shadow-sm">

        <div class="flex items-center gap-3">
            <a href="{{ route('operator.handovers.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-blue-600">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5m7 7-7-7 7-7"/>
                </svg>
                Kembali
            </a>

            <div class="h-8 w-px bg-slate-200"></div>

            <div>
                <p class="text-xs font-medium text-slate-400">
                    Nomor Referensi
                </p>
                <p class="text-sm font-bold tracking-wide text-slate-900">
                    {{ $incomingItem->reference_no ?: '—' }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Status Saat Ini:</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                Belum Diambil
            </span>
        </div>
    </div>

    {{-- Dua kolom utama --}}
    <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.2fr)]">

        {{-- KIRI: informasi barang dan identitas pengambil --}}
        <div class="min-w-0 space-y-3">

            {{-- Informasi Barang dan Penerima --}}
            <section class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 bg-slate-50/70 py-3 px-5">
                    <h2 class="text-sm font-semibold text-slate-900">
                        Informasi Barang & Penerima
                    </h2>
                </div>

                <div class="p-4">
                    <dl class="grid grid-cols-2 gap-x-4 gap-y-3">

                        <div>
                            <dt class="text-xs text-slate-500">Jenis & Kategori</dt>
                            <dd class="mt-1 text-sm font-medium text-slate-800">
                                {{ $incomingItem->item_type === 'letter' ? 'Surat' : 'Paket' }}
                                ·
                                {{ $incomingItem->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-slate-500">Nomor Resi</dt>
                            <dd class="mt-1 break-all text-sm font-medium text-slate-800">
                                {{ $incomingItem->tracking_number ?: '—' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-slate-500">Tanggal Masuk</dt>
                            <dd class="mt-1 text-sm text-slate-800">
                                {{ $incomingItem->arrived_at?->format('d M Y, H:i') ?? '—' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs text-slate-500">Pengirim</dt>
                            <dd class="mt-1 break-words text-sm text-slate-800">
                                {{ $incomingItem->sender_name }}
                            </dd>
                        </div>

                        <div class="col-span-2">
                            <dt class="text-xs text-slate-500">Deskripsi Barang</dt>
                            <dd class="mt-1 break-words text-sm font-medium text-slate-800">
                                {{ $incomingItem->title }}
                            </dd>
                        </div>

                    </dl>

                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                            Penerima Terdaftar
                        </p>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">
                                    {{ $incomingItem->recipient_name_snapshot ?: 'Nama penerima tidak tersedia' }}
                                </p>
                                <p class="truncate text-xs text-slate-500">
                                    {{ $incomingItem->recipient_type === 'tenant' ? 'Tenant' : 'Pegawai' }}
                                    ·
                                    {{ $incomingItem->unit_name ?: 'Unit tidak tercatat' }}
                                </p>
                                @if ($incomingItem->recipient_email_snapshot)
                                    <p class="truncate text-xs text-slate-500">
                                        {{ $incomingItem->recipient_email_snapshot }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Identitas Pengambil --}}
            <section class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 bg-slate-50/70 py-3 px-5">
                    <h2 class="text-sm font-semibold text-slate-900">
                        Identitas Pengambil Aktual
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Pilih pihak yang menerima barang secara fisik.
                    </p>
                </div>

                <div class="space-y-3 p-4">

                    {{-- Select backend tersembunyi untuk kompatibilitas dengan kamera dan validasi --}}
                    <select
                        id="actual_picker_type"
                        name="actual_picker_type"
                        class="sr-only"
                        tabindex="-1"
                        aria-hidden="true"
                        required
                    >
                        <option value="recipient" @selected(old('actual_picker_type', 'recipient') === 'recipient')>
                            Penerima
                        </option>
                        <option value="office_boy" @selected(old('actual_picker_type') === 'office_boy')>
                            Office Boy
                        </option>
                        <option value="other" @selected(old('actual_picker_type') === 'other')>
                            Perwakilan lain
                        </option>
                    </select>

                    {{-- Radio cards --}}
                    <div class="grid gap-2">

                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="actual_picker_choice"
                                value="recipient"
                                data-picker-option
                                class="peer sr-only"
                                @checked(old('actual_picker_type', 'recipient') === 'recipient')
                            >
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white peer-checked:border-blue-600 peer-checked:bg-blue-600">
                                    <span class="h-2 w-2 rounded-full bg-transparent peer-checked:bg-white"></span>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-800">
                                        Penerima Sendiri
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Diambil langsung oleh {{ $incomingItem->recipient_name_snapshot ?: 'penerima terdaftar' }}
                                    </p>
                                </div>
                            </div>
                        </label>

                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="actual_picker_choice"
                                value="office_boy"
                                data-picker-option
                                class="peer sr-only"
                                @checked(old('actual_picker_type') === 'office_boy')
                            >
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white peer-checked:border-blue-600 peer-checked:bg-blue-600">
                                    <span class="h-2 w-2 rounded-full bg-transparent peer-checked:bg-white"></span>
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-slate-800">Office Boy</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Diambil atau diantarkan oleh Office Boy terdaftar.
                                    </p>
                                </div>
                            </div>
                        </label>

                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="actual_picker_choice"
                                value="other"
                                data-picker-option
                                class="peer sr-only"
                                @checked(old('actual_picker_type') === 'other')
                            >
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white peer-checked:border-blue-600 peer-checked:bg-blue-600">
                                    <span class="h-2 w-2 rounded-full bg-transparent peer-checked:bg-white"></span>
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-slate-800">
                                        Orang Lain / Perwakilan
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Rekan kerja atau perwakilan yang ditunjuk.
                                    </p>
                                </div>
                            </div>
                        </label>

                    </div>

                    @error('actual_picker_type')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    {{-- Field Office Boy --}}
                    <div id="office-boy-field" class="hidden">
                        <label for="office_boy_id" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Pilih Office Boy <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="office_boy_id"
                            name="office_boy_id"
                            disabled
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="">Pilih Office Boy</option>
                            @foreach ($officeBoys as $officeBoy)
                                <option
                                    value="{{ $officeBoy->id }}"
                                    @selected((string) old('office_boy_id') === (string) $officeBoy->id)
                                >
                                    {{ $officeBoy->name }}{{ $officeBoy->unit ? ' — '.$officeBoy->unit : '' }}
                                </option>
                            @endforeach
                        </select>

                        @if ($officeBoys->isEmpty())
                            <p class="mt-1 text-xs text-amber-700">
                                Belum ada Office Boy aktif.
                            </p>
                        @endif

                        @error('office_boy_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Field perwakilan --}}
                    <div id="other-picker-field" class="hidden">
                        <label for="other_picker_name" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Nama Perwakilan <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="other_picker_name"
                            name="other_picker_name"
                            value="{{ old('other_picker_name') }}"
                            maxlength="150"
                            disabled
                            placeholder="Masukkan nama perwakilan"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >

                        @error('other_picker_name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan opsional --}}
                    <details class="group">
                        <summary class="cursor-pointer text-xs font-medium text-slate-500 hover:text-blue-600">
                            Tambahkan catatan (opsional)
                        </summary>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            maxlength="1000"
                            placeholder="Catatan tambahan..."
                            class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </details>

                </div>
            </section>

        </div>

        {{-- KANAN: verifikasi kamera --}}
        <section class="rounded-xl min-w-0 overflow-hidden border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 py-3 px-5">
                <h2 class="text-sm font-semibold text-slate-900">
                    Verifikasi Foto Kamera
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Dokumentasi wajib sebelum mengubah status menjadi Sudah Diambil.
                </p>

                <div class="mt-3 flex items-start gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2.5">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="6" width="18" height="14" rx="2"/>
                        <path d="M8 6l1.5-3h5L16 6"/>
                        <circle cx="12" cy="13" r="3"/>
                    </svg>
                    <p class="text-xs leading-5 text-blue-800">
                        <strong>Panduan Foto:</strong>
                        Pastikan wajah pengambil aktual dan paket atau surat terlihat jelas dalam satu bingkai kamera.
                    </p>
                </div>
            </div>

            {{-- Camera viewport --}}
            <div class="bg-[#182653] p-3">
                <div class="relative flex h-[clamp(250px,38vh,350px)] min-h-[250px] items-center justify-center overflow-hidden rounded-xl bg-[#182653]">

                    <video
                        id="camera-video"
                        class="hidden h-full w-full object-contain"
                        autoplay
                        muted
                        playsinline
                    ></video>

                    <img
                        id="photo-preview"
                        alt="Preview foto bukti serah terima"
                        class="hidden h-full w-full object-contain"
                    >

                    <div id="camera-placeholder"
                        class="flex h-full w-full items-center justify-center px-5 py-5 text-center text-white">

                        <div class="w-full max-w-sm rounded-xl border border-dashed border-white/30 px-5 py-8">
                            <svg class="mx-auto mb-4 h-10 w-10 text-slate-300"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M14 5h-4l-2 3H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>

                            <p class="text-sm font-semibold">
                                Pratinjau Kamera Langsung
                            </p>
                            <p class="mt-2 text-xs leading-5 text-slate-300">
                                Aktifkan kamera, posisikan wajah pengambil dan barang di dalam area bingkai, lalu ambil foto.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- File, status, dan aksi --}}
            <div class="space-y-3 p-3">

                <p id="camera-status"
                    class="text-xs leading-5 text-slate-500"
                    aria-live="polite">
                    Kamera belum diaktifkan. Izinkan akses kamera pada browser untuk melanjutkan.
                </p>

                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                >

                <canvas id="photo-canvas" class="hidden"></canvas>

                @error('photo')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            id="start-camera"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <path d="M14 5h-4l-2 3H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-3z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                            Aktifkan Kamera
                        </button>

                        <button
                            type="button"
                            id="capture-photo"
                            class="hidden items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-800"
                        >
                            Ambil Foto
                        </button>

                        <button
                            type="button"
                            id="retake-photo"
                            class="hidden items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            Ambil Ulang
                        </button>
                    </div>

                    <button
                        type="submit"
                        id="submit-handover"
                        disabled
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>
                        Konfirmasi Serah Terima
                    </button>

                </div>
            </div>

        </section>

    </div>
</form>


<script>
            (() => {
                const form = document.getElementById('handover-form');
                if (!form) return;

                const pickerType = document.getElementById('actual_picker_type');
                const officeBoyField = document.getElementById('office-boy-field');
                const officeBoySelect = document.getElementById('office_boy_id');
                const otherPickerField = document.getElementById('other-picker-field');
                const otherPickerInput = document.getElementById('other_picker_name');

                const video = document.getElementById('camera-video');
                const preview = document.getElementById('photo-preview');
                const placeholder = document.getElementById('camera-placeholder');
                const canvas = document.getElementById('photo-canvas');
                const photoInput = document.getElementById('photo');

                const startButton = document.getElementById('start-camera');
                const captureButton = document.getElementById('capture-photo');
                const retakeButton = document.getElementById('retake-photo');
                const submitButton = document.getElementById('submit-handover');
                const cameraStatus = document.getElementById('camera-status');

                let cameraStream = null;
                let previewUrl = null;

                function updatePickerFields() {
                    const type = pickerType.value;

                    officeBoyField.classList.toggle('hidden', type !== 'office_boy');
                    officeBoySelect.disabled = type !== 'office_boy';
                    officeBoySelect.required = type === 'office_boy';

                    otherPickerField.classList.toggle('hidden', type !== 'other');
                    otherPickerInput.disabled = type !== 'other';
                    otherPickerInput.required = type === 'other';
                }

                function stopCamera() {
                    if (cameraStream) {
                        cameraStream.getTracks().forEach(track => track.stop());
                        cameraStream = null;
                    }

                    video.srcObject = null;
                }

                async function startCamera() {
                    if (!navigator.mediaDevices?.getUserMedia) {
                        cameraStatus.textContent =
                            'Browser tidak mendukung akses kamera. Buka aplikasi melalui localhost atau koneksi HTTPS dan gunakan browser yang mendukung kamera.';
                        return;
                    }

                    try {
                        stopCamera();

                        cameraStatus.textContent = 'Meminta akses kamera...';
                        startButton.disabled = true;

                        cameraStream = await navigator.mediaDevices.getUserMedia({
                            audio: false,
                            video: {
                                facingMode: 'user',
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            }
                        });

                        video.srcObject = cameraStream;
                        await video.play();

                        placeholder.classList.add('hidden');
                        preview.classList.add('hidden');
                        video.classList.remove('hidden');

                        startButton.classList.add('hidden');
                        captureButton.classList.remove('hidden');
                        retakeButton.classList.add('hidden');

                        cameraStatus.textContent =
                            'Kamera aktif. Pastikan wajah pengambil dan barang terlihat dalam satu frame.';
                    } catch (error) {
                        stopCamera();

                        if (error.name === 'NotAllowedError') {
                            cameraStatus.textContent =
                                'Akses kamera ditolak. Izinkan kamera melalui pengaturan izin situs di browser.';
                        } else if (error.name === 'NotFoundError') {
                            cameraStatus.textContent =
                                'Kamera tidak ditemukan. Periksa apakah webcam tersedia dan terhubung.';
                        } else {
                            cameraStatus.textContent =
                                'Kamera tidak dapat digunakan. Tutup aplikasi lain yang mungkin sedang memakai webcam, lalu coba kembali.';
                        }
                    } finally {
                        startButton.disabled = false;
                        startButton.textContent = 'Coba Aktifkan Kamera';
                    }
                }

                function clearCapturedPhoto() {
                    photoInput.value = '';
                    submitButton.disabled = true;

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = null;
                    }
                }

                function capturePhoto() {
                    if (!video.videoWidth || !video.videoHeight) {
                        cameraStatus.textContent = 'Kamera belum siap. Tunggu beberapa saat lalu coba lagi.';
                        return;
                    }

                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;

                    const context = canvas.getContext('2d');
                    context.drawImage(video, 0, 0, canvas.width, canvas.height);

                    canvas.toBlob(blob => {
                        if (!blob) {
                            cameraStatus.textContent = 'Foto gagal dibuat. Silakan coba kembali.';
                            return;
                        }

                        const file = new File(
                            [blob],
                            'bukti-serah-terima.jpg',
                            { type: 'image/jpeg' }
                        );

                        const transfer = new DataTransfer();
                        transfer.items.add(file);
                        photoInput.files = transfer.files;

                        previewUrl = URL.createObjectURL(file);
                        preview.src = previewUrl;

                        stopCamera();

                        video.classList.add('hidden');
                        placeholder.classList.add('hidden');
                        preview.classList.remove('hidden');

                        captureButton.classList.add('hidden');
                        startButton.classList.add('hidden');
                        retakeButton.classList.remove('hidden');

                        submitButton.disabled = false;
                        cameraStatus.textContent =
                            'Foto berhasil diambil. Periksa preview sebelum mengonfirmasi serah terima.';
                    }, 'image/jpeg', 0.9);
                }

                pickerType.addEventListener('change', updatePickerFields);
                startButton.addEventListener('click', startCamera);
                captureButton.addEventListener('click', capturePhoto);

                retakeButton.addEventListener('click', () => {
                    clearCapturedPhoto();
                    preview.classList.add('hidden');
                    startButton.classList.remove('hidden');
                    retakeButton.classList.add('hidden');
                    cameraStatus.textContent = 'Silakan ambil foto ulang.';
                    startCamera();
                });

                // Custom confirmation modal for handover.
                let handoverConfirmed = false;

                const confirmationModal = document.createElement('div');
                confirmationModal.id = 'handover-confirmation-modal';
                confirmationModal.className =
                    'fixed inset-0 z-[100] hidden grid-cols-1 place-items-center bg-slate-950/50 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-200';
                confirmationModal.setAttribute('aria-hidden', 'true');

                confirmationModal.innerHTML = `
                    <button
                        type="button"
                        class="absolute inset-0 h-full w-full cursor-default"
                        data-modal-backdrop
                        aria-label="Tutup dialog"
                    ></button>

                    <section
                        class="relative z-10 w-full max-w-md translate-y-3 scale-[0.98] rounded-2xl border border-slate-200 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200 sm:p-7"
                        data-modal-panel
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="handover-modal-title"
                        aria-describedby="handover-modal-description"
                    >
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m21 8-9-5-9 5v8l9 5 9-5V8Z"/>
                                    <path d="m3.3 7.8 8.7 5 8.7-5"/>
                                    <path d="M12 22v-9.2"/>
                                    <path d="m8.5 5.2 9 5"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1 pt-0.5">
                                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-blue-700">
                                    Konfirmasi Serah Terima
                                </p>
                                <h2 id="handover-modal-title" class="mt-1.5 text-lg font-bold tracking-tight text-slate-900">
                                    Barang sudah diserahkan?
                                </h2>
                            </div>
                        </div>

                        <p id="handover-modal-description" class="mt-5 text-sm leading-6 text-slate-600">
                            Pastikan barang fisik benar-benar telah diserahkan kepada pengambil sebelum melanjutkan proses konfirmasi.
                        </p>

                        <div class="mt-4 flex gap-3 rounded-xl border border-amber-100 bg-amber-50 p-3.5">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4m0 4h.01"/>
                            </svg>
                            <p class="text-xs leading-5 text-amber-800">
                                Setelah dikonfirmasi, status kiriman akan berubah menjadi sudah diambil.
                            </p>
                        </div>

                        <div class="mt-7 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                            <button
                                type="button"
                                data-modal-cancel
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200"
                            >
                                Batal
                            </button>

                            <button
                                type="button"
                                data-modal-confirm
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                                Ya, Konfirmasi
                            </button>
                        </div>
                    </section>
                `;

                document.body.appendChild(confirmationModal);

                const modalPanel = confirmationModal.querySelector('[data-modal-panel]');
                const modalCancelButton = confirmationModal.querySelector('[data-modal-cancel]');
                const modalConfirmButton = confirmationModal.querySelector('[data-modal-confirm]');
                let previouslyFocusedElement = null;
                let modalCloseTimer = null;

                function openHandoverConfirmation() {
                    window.clearTimeout(modalCloseTimer);
                    previouslyFocusedElement = document.activeElement;

                    confirmationModal.classList.remove('hidden');
                    confirmationModal.classList.add('grid');
                    confirmationModal.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('overflow-hidden');

                    requestAnimationFrame(() => {
                        confirmationModal.classList.remove('opacity-0');
                        confirmationModal.classList.add('opacity-100');
                        modalPanel.classList.remove('translate-y-3', 'scale-[0.98]', 'opacity-0');
                        modalPanel.classList.add('translate-y-0', 'scale-100', 'opacity-100');
                    });

                    modalCancelButton.focus();
                }

                function closeHandoverConfirmation() {
                    confirmationModal.classList.remove('opacity-100');
                    confirmationModal.classList.add('opacity-0');
                    modalPanel.classList.remove('translate-y-0', 'scale-100', 'opacity-100');
                    modalPanel.classList.add('translate-y-3', 'scale-[0.98]', 'opacity-0');
                    confirmationModal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('overflow-hidden');

                    window.clearTimeout(modalCloseTimer);
                    modalCloseTimer = window.setTimeout(() => {
                        confirmationModal.classList.add('hidden');
                        confirmationModal.classList.remove('grid');

                        if (previouslyFocusedElement && previouslyFocusedElement.isConnected) {
                            previouslyFocusedElement.focus();
                        }
                    }, 200);
                }

                modalCancelButton.addEventListener('click', closeHandoverConfirmation);

                confirmationModal.querySelector('[data-modal-backdrop]')
                    .addEventListener('click', closeHandoverConfirmation);

                confirmationModal.addEventListener('keydown', event => {
                    if (event.key === 'Escape') {
                        event.preventDefault();
                        closeHandoverConfirmation();
                        return;
                    }

                    if (event.key === 'Tab') {
                        const focusable = [modalCancelButton, modalConfirmButton]
                            .filter(button => !button.disabled);

                        if (event.shiftKey && document.activeElement === focusable[0]) {
                            event.preventDefault();
                            focusable[focusable.length - 1].focus();
                        } else if (!event.shiftKey &&
                            document.activeElement === focusable[focusable.length - 1]) {
                            event.preventDefault();
                            focusable[0].focus();
                        }
                    }
                });

                modalConfirmButton.addEventListener('click', () => {
                    // Run native form validation before allowing final submission.
                    if (!form.reportValidity()) {
                        return;
                    }

                    handoverConfirmed = true;
                    modalConfirmButton.disabled = true;
                    modalCancelButton.disabled = true;
                    modalConfirmButton.textContent = 'Memproses...';

                    closeHandoverConfirmation();

                    // Resubmit the same form so the existing backend flow is preserved.
                    form.requestSubmit();
                });

                form.addEventListener('submit', event => {
                    if (!photoInput.files.length) {
                        event.preventDefault();
                        cameraStatus.textContent =
                            'Ambil foto bukti terlebih dahulu sebelum mengonfirmasi serah terima.';
                        return;
                    }

                    if (!handoverConfirmed) {
                        event.preventDefault();
                        openHandoverConfirmation();
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.textContent = 'Menyimpan serah terima...';
                });

                updatePickerFields();

                window.addEventListener('beforeunload', () => {
                    stopCamera();

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    }
                });
            })();
        </script>


<script>
    document.querySelectorAll('[data-picker-option]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (!radio.checked) return;

            const pickerSelect = document.getElementById('actual_picker_type');
            pickerSelect.value = radio.value;
            pickerSelect.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
</script>

@endif

    </div>
@endsection
