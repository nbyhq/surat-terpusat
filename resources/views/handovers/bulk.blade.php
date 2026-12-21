@extends('layouts.app')

@section('title', 'Serah Terima Massal')
@section('topbar-title', 'Serah Terima Massal')

@section('content')

<style>
    /* Scrollbar daftar kiriman */
    .bulk-items-scroll {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .bulk-items-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .bulk-items-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }

    /* DESKTOP: informasi dan kamera sejajar.
       Identitas berada di baris kedua kolom kiri. */
    @media (min-width: 1024px) {
        .bulk-handover-grid {
            display: grid !important;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.2fr);
            grid-template-rows:
                min(620px, max(440px, calc(100dvh - 210px)))
                auto;
            grid-template-areas:
                "items camera"
                "identity .";
            align-items: stretch !important;
            height: auto !important;
            min-height: 0 !important;
            gap: 14px !important;
        }

        /* Angkat card di dalam wrapper kiri menjadi
           item grid langsung tanpa mengubah HTML. */
        .bulk-handover-left {
            display: contents !important;
        }

        /* Card informasi */
        .bulk-items-card {
            grid-area: items;
            display: flex !important;
            flex-direction: column !important;
            width: 100%;
            height: 100% !important;
            min-height: 0 !important;
            overflow: hidden !important;
            margin: 0 !important;
        }

        .bulk-items-card > div:first-child {
            flex: 0 0 auto;
        }

        .bulk-items-scroll {
            flex: 1 1 0% !important;
            min-height: 0 !important;
            height: auto !important;
            max-height: none !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
        }

        /* Card kamera memiliki tinggi sama dengan card informasi. */
        .bulk-camera-card {
            grid-area: camera;
            display: flex !important;
            flex-direction: column !important;
            width: 100%;
            height: 100% !important;
            min-height: 0 !important;
            margin: 0 !important;
            overflow: hidden !important;
        }

        .bulk-camera-card > div:first-child {
            flex: 0 0 auto;
        }

        .bulk-camera-frame-wrap {
            display: flex !important;
            flex: 1 1 0% !important;
            min-height: 0 !important;
        }

        .bulk-camera-viewport {
            display: flex !important;
            flex: 1 1 0% !important;
            width: 100%;
            height: 100% !important;
            min-height: 0 !important;
        }

        .bulk-camera-footer {
            flex: 0 0 auto;
        }

        /* Identitas berada di bawah card informasi. */
        .bulk-identity-card {
            grid-area: identity;
            display: block !important;
            width: 100%;
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            margin: 0 !important;
            overflow: visible !important;
            align-self: start;
        }
    }

    /* Layar desktop yang lebih pendek */
    @media (min-width: 1024px) and (max-height: 700px) {
        .bulk-handover-grid {
            grid-template-rows:
                min(540px, max(380px, calc(100dvh - 190px)))
                auto;
        }
    }

    /* Tablet dan ponsel: susunan vertikal normal. */
    @media (max-width: 1023px) {
        .bulk-handover-grid {
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            min-height: 0 !important;
        }

        .bulk-handover-left {
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            min-height: 0 !important;
            gap: 12px !important;
        }

        .bulk-items-card {
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
        }

        .bulk-items-scroll {
            max-height: 360px !important;
            overflow-y: auto !important;
        }

        .bulk-identity-card {
            display: block !important;
            height: auto !important;
        }

        .bulk-camera-card {
            display: block !important;
            height: auto !important;
        }

        .bulk-camera-frame-wrap {
            display: block !important;
        }

        .bulk-camera-viewport {
            height: clamp(250px, 38vh, 350px) !important;
            min-height: 250px !important;
        }
    }

    /* Pilihan identitas */
    [data-bulk-picker-option]:checked + div > span:first-child {
        border-color: #2563eb;
        background-color: #2563eb;
    }

    [data-bulk-picker-option]:checked + div > span:first-child > span {
        background-color: #ffffff;
    }

    [data-bulk-picker-option]:focus-visible + div {
        outline: 3px solid rgb(37 99 235 / 20%);
        outline-offset: 2px;
    }
</style>


<div class="st-page-shell">

    {{-- Header halaman --}}
    <section class="st-page-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">OPERASIONAL</p>
            <h1 class="st-page-title">Serah Terima Massal</h1>
            <p class="st-page-description">
                Proses penyerahan beberapa surat dan paket sekaligus kepada Office Boy.
            </p>
        </div>
    </section>

    {{-- Ringkasan batch --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm sm:px-5">

        <div class="flex items-center gap-3">
            <a href="{{ route('operator.incoming-items.index') }}"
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
                    Jumlah Kiriman
                </p>
                <p class="text-sm font-bold tracking-wide text-slate-900">
                    {{ $items->count() }} Kiriman Terpilih
                </p>
            </div>
        </div>

        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            Belum Diserahkan
        </span>
    </div>

    {{-- Validasi --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Serah terima belum dapat diproses.</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="bulk-handover-form"
        action="{{ route('operator.handovers.bulk.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-3"
    >
        @csrf

        @foreach ($items as $item)
            <input
                type="hidden"
                name="incoming_item_ids[]"
                value="{{ $item->id }}"
            >
        @endforeach

        {{-- Dua kolom utama, sama dengan halaman serah terima biasa --}}
        <div class="bulk-handover-grid grid items-start gap-4 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.2fr)]">

            {{-- KIRI: informasi kiriman dan identitas OB --}}
            <div class="bulk-handover-left min-w-0 space-y-3">

                {{-- Informasi kiriman --}}
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm bulk-items-card">

                    <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-3">
                        <h2 class="text-sm font-semibold text-slate-900">
                            Informasi Barang & Penerima
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Daftar surat dan paket yang akan diserahkan.
                        </p>
                    </div>

                    <div class="bulk-items-scroll space-y-3 p-4 pr-3">

                        @foreach ($items as $index => $item)
                            <article class="bulk-item-card rounded-lg border border-slate-200 bg-white px-3 py-2.5">

                                {{-- Referensi dan jenis kiriman --}}
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-400">
                                        Kiriman {{ $index + 1 }}
                                    </span>

                                    <span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-700">
                                        {{ $item->item_type === 'letter' ? 'Surat' : 'Paket' }}
                                        ·
                                        {{ $item->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                                    </span>
                                </div>

                                <p class="mt-1 text-xs font-bold text-slate-900">
                                    {{ $item->reference_no ?: '—' }}
                                </p>

                                {{-- Informasi penerima dan barang --}}
                                <div class="mt-2 grid grid-cols-2 gap-x-3 gap-y-2">

                                    <div class="min-w-0">
                                        <p class="text-[10px] text-slate-400">
                                            Penerima
                                        </p>
                                        <p class="truncate text-xs font-semibold text-slate-800">
                                            {{ $item->recipient_name_snapshot ?: 'Belum ditentukan' }}
                                        </p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[10px] text-slate-400">
                                            Pengirim
                                        </p>
                                        <p class="truncate text-xs text-slate-700">
                                            {{ $item->sender_name }}
                                        </p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[10px] text-slate-400">
                                            Nomor Resi
                                        </p>
                                        <p class="truncate font-mono text-xs text-slate-700">
                                            {{ $item->tracking_number ?: '—' }}
                                        </p>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[10px] text-slate-400">
                                            Tanggal Masuk
                                        </p>
                                        <p class="text-xs text-slate-700">
                                            {{ $item->arrived_at?->format('d/m/Y H:i') ?? '—' }}
                                        </p>
                                    </div>

                                    <div class="col-span-2 min-w-0">
                                        <p class="text-[10px] text-slate-400">
                                            Deskripsi Barang
                                        </p>
                                        <p class="break-words text-xs font-medium text-slate-800">
                                            {{ $item->title }}
                                        </p>
                                    </div>

                                </div>
                            </article>
                        @endforeach

                    </div>
                </section>

                {{-- Identitas pengambil --}}
                @php
                    $defaultPickerType = old(
                        'actual_picker_type',
                        $sameRecipient ? 'recipient' : 'office_boy'
                    );

                    if (! $sameRecipient && $defaultPickerType === 'recipient') {
                        $defaultPickerType = 'office_boy';
                    }
                @endphp

                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm bulk-identity-card">

                    <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-3">
                        <h2 class="text-sm font-semibold text-slate-900">
                            Identitas Pengambil Aktual
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Pilih pihak yang menerima seluruh kiriman secara fisik.
                        </p>
                    </div>

                    <div class="space-y-3 p-4">

                        {{-- Select backend --}}
                        <select
                            id="bulk_actual_picker_type"
                            name="actual_picker_type"
                            class="sr-only"
                            tabindex="-1"
                            aria-hidden="true"
                        >
                            <option value="recipient" @selected($defaultPickerType === 'recipient')>
                                Penerima
                            </option>
                            <option value="office_boy" @selected($defaultPickerType === 'office_boy')>
                                Office Boy
                            </option>
                            <option value="other" @selected($defaultPickerType === 'other')>
                                Perwakilan lain
                            </option>
                        </select>

                        {{-- Radio cards seperti halaman serah terima biasa --}}
                        <div class="grid gap-2">

                            {{-- Penerima sendiri --}}
                            @if ($sameRecipient)
                                <label class="block cursor-pointer">
                                    <input
                                        type="radio"
                                        name="actual_picker_choice"
                                        value="recipient"
                                        data-bulk-picker-option
                                        class="peer sr-only"
                                        required
                                        @checked($defaultPickerType === 'recipient')
                                    >
                                    <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white">
                                            <span class="h-2 w-2 rounded-full bg-transparent"></span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-slate-800">
                                                Penerima Sendiri
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Diambil langsung oleh {{ $items->first()->recipient_name_snapshot }}
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            @else
                                <label class="block cursor-not-allowed">
                                    <input
                                        type="radio"
                                        name="actual_picker_choice"
                                        value="recipient"
                                        data-bulk-picker-option
                                        class="peer sr-only"
                                        disabled
                                    >
                                    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 opacity-60">
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white"></span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-slate-800">
                                                Penerima Sendiri
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Hanya tersedia jika semua kiriman memiliki penerima yang sama.
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            @endif

                            {{-- Office Boy --}}
                            <label class="block cursor-pointer">
                                <input
                                    type="radio"
                                    name="actual_picker_choice"
                                    value="office_boy"
                                    data-bulk-picker-option
                                    class="peer sr-only"
                                    required
                                    @checked($defaultPickerType === 'office_boy')
                                >
                                <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white">
                                        <span class="h-2 w-2 rounded-full bg-transparent"></span>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-800">
                                            Office Boy
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            Diambil atau diantarkan oleh Office Boy terdaftar.
                                        </p>
                                    </div>
                                </div>
                            </label>

                            {{-- Orang lain / perwakilan --}}
                            <label class="block cursor-pointer">
                                <input
                                    type="radio"
                                    name="actual_picker_choice"
                                    value="other"
                                    data-bulk-picker-option
                                    class="peer sr-only"
                                    required
                                    @checked($defaultPickerType === 'other')
                                >
                                <div class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50/70 hover:bg-slate-50">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-slate-300 bg-white">
                                        <span class="h-2 w-2 rounded-full bg-transparent"></span>
                                    </span>
                                    <div class="min-w-0">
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
                        <div
                            id="bulk-office-boy-field"
                            class="{{ $defaultPickerType === 'office_boy' ? '' : 'hidden' }}"
                        >
                            <label for="bulk_office_boy_id" class="mb-1.5 block text-xs font-medium text-slate-700">
                                Pilih Office Boy <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="bulk_office_boy_id"
                                name="office_boy_id"
                                {{ $defaultPickerType === 'office_boy' ? 'required' : 'disabled' }}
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
                                    Belum tersedia Office Boy aktif.
                                </p>
                            @endif

                            @error('office_boy_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Field perwakilan --}}
                        <div
                            id="bulk-other-picker-field"
                            class="{{ $defaultPickerType === 'other' ? '' : 'hidden' }}"
                        >
                            <label for="bulk_other_picker_name" class="mb-1.5 block text-xs font-medium text-slate-700">
                                Nama Perwakilan <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="bulk_other_picker_name"
                                name="other_picker_name"
                                value="{{ old('other_picker_name') }}"
                                maxlength="150"
                                {{ $defaultPickerType === 'other' ? 'required' : 'disabled' }}
                                placeholder="Masukkan nama perwakilan"
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            >

                            @error('other_picker_name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Catatan --}}
                        <details class="group">
                            <summary class="cursor-pointer text-xs font-medium text-slate-500 transition hover:text-blue-600">
                                Tambahkan catatan (opsional)
                            </summary>

                            <textarea
                                id="bulk-notes"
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

            {{-- KANAN: verifikasi foto --}}
            <section class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm bulk-camera-card">

                <div class="border-b border-slate-100 px-5 py-3">
                    <h2 class="text-sm font-semibold text-slate-900">
                        Verifikasi Foto Kamera
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Satu foto digunakan sebagai bukti seluruh kiriman dalam batch.
                    </p>

                    <div class="mt-3 flex items-start gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="6" width="18" height="14" rx="2"/>
                            <path d="M8 6l1.5-3h5L16 6"/>
                            <circle cx="12" cy="13" r="3"/>
                        </svg>

                        <p class="text-xs leading-5 text-blue-800">
                            <strong>Panduan Foto:</strong>
                            Pastikan wajah Office Boy dan kiriman yang dibawa terlihat jelas dalam satu bingkai kamera.
                        </p>
                    </div>
                </div>

                {{-- Camera viewport --}}
                <div class="bulk-camera-frame-wrap bg-[#182653] p-3">
                    <div class="bulk-camera-viewport relative flex h-full min-h-0 flex-1 items-center justify-center overflow-hidden rounded-xl bg-[#182653]">

                        <video
                            id="bulk-camera-video"
                            class="hidden h-full w-full object-contain"
                            autoplay
                            muted
                            playsinline
                        ></video>

                        <img
                            id="bulk-photo-preview"
                            alt="Preview foto bukti serah terima massal"
                            class="hidden h-full w-full object-contain"
                        >

                        <div
                            id="bulk-camera-placeholder"
                            class="flex h-full w-full items-center justify-center px-5 py-5 text-center text-white"
                        >
                            <div class="w-full max-w-sm rounded-xl border border-dashed border-white/30 px-5 py-8">

                                <svg class="mx-auto mb-4 h-10 w-10 text-slate-300"
                                    viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path d="M14 5h-4l-2 3H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-3z"/>
                                    <circle cx="12" cy="13" r="3"/>
                                </svg>

                                <p class="text-sm font-semibold">
                                    Pratinjau Kamera Langsung
                                </p>

                                <p class="mt-2 text-xs leading-5 text-slate-300">
                                    Aktifkan kamera, posisikan wajah Office Boy dan barang di dalam area bingkai, lalu ambil foto.
                                </p>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- Status dan aksi kamera --}}
                <div class="bulk-camera-footer space-y-3 p-3">

                    <p
                        id="bulk-camera-status"
                        class="text-xs leading-5 text-slate-500"
                        aria-live="polite"
                    >
                        Kamera belum diaktifkan. Izinkan akses kamera pada browser untuk melanjutkan.
                    </p>

                    <input
                        type="file"
                        id="bulk-photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                    >

                    <canvas id="bulk-photo-canvas" class="hidden"></canvas>

                    @error('photo')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">

                        <div class="flex flex-wrap gap-2">

                            <button
                                type="button"
                                id="bulk-start-camera"
                                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M14 5h-4l-2 3H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-3z"/>
                                    <circle cx="12" cy="13" r="3"/>
                                </svg>
                                Aktifkan Kamera
                            </button>

                            <button
                                type="button"
                                id="bulk-capture-photo"
                                class="hidden items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-800"
                            >
                                Ambil Foto
                            </button>

                            <button
                                type="button"
                                id="bulk-retake-photo"
                                class="hidden items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                Ambil Ulang
                            </button>

                        </div>

                        <button
                            type="submit"
                            id="bulk-submit"
                            disabled
                            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                            Konfirmasi Serah Terima
                        </button>

                    </div>
                </div>

            </section>

        </div>

    </form>

</div>

{{-- Modal konfirmasi, mengikuti halaman serah terima biasa --}}
<div
    id="bulk-confirmation-modal"
    class="fixed inset-0 z-[100] hidden grid-cols-1 place-items-center bg-slate-950/50 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-200"
    aria-hidden="true"
>
    <button
        type="button"
        class="absolute inset-0 h-full w-full cursor-default"
        data-bulk-modal-backdrop
        aria-label="Tutup dialog"
    ></button>

    <section
        class="relative z-10 w-full max-w-md translate-y-3 scale-[0.98] rounded-2xl border border-slate-200 bg-white p-6 opacity-0 shadow-2xl transition-all duration-200 sm:p-7"
        data-bulk-modal-panel
        role="dialog"
        aria-modal="true"
        aria-labelledby="bulk-modal-title"
    >

        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-blue-100">
                <svg class="h-6 w-6" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m21 8-9-5-9 5v8l9 5 9-5V8Z"/>
                    <path d="m3.3 7.8 8.7 5 8.7-5"/>
                    <path d="M12 22v-9.2"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1 pt-0.5">
                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-blue-700">
                    Konfirmasi Serah Terima
                </p>
                <h2 id="bulk-modal-title" class="mt-1.5 text-lg font-bold tracking-tight text-slate-900">
                    Konfirmasi {{ $items->count() }} kiriman?
                </h2>
            </div>
        </div>

        <p class="mt-5 text-sm leading-6 text-slate-600">
            Pastikan seluruh surat dan paket telah diserahkan secara fisik kepada Office Boy yang dipilih.
        </p>

        <div class="mt-4 flex gap-3 rounded-xl border border-amber-100 bg-amber-50 p-3.5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4m0 4h.01"/>
            </svg>

            <p class="text-xs leading-5 text-amber-800">
                Setelah dikonfirmasi, status setiap kiriman akan berubah menjadi Sudah Diambil. Satu foto akan digunakan untuk seluruh batch.
            </p>
        </div>

        <div class="mt-7 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">

            <button
                type="button"
                data-bulk-modal-cancel
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                Batal
            </button>

            <button
                type="button"
                data-bulk-modal-confirm
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
            >
                Ya, Konfirmasi
            </button>

        </div>

    </section>
</div>

<script>
(() => {
    const form = document.getElementById('bulk-handover-form');
    if (!form) return;

    const officeBoySelect = document.getElementById('bulk_office_boy_id');
    const photoInput = document.getElementById('bulk-photo');

    const video = document.getElementById('bulk-camera-video');
    const preview = document.getElementById('bulk-photo-preview');
    const placeholder = document.getElementById('bulk-camera-placeholder');
    const canvas = document.getElementById('bulk-photo-canvas');

    const startButton = document.getElementById('bulk-start-camera');
    const captureButton = document.getElementById('bulk-capture-photo');
    const retakeButton = document.getElementById('bulk-retake-photo');
    const submitButton = document.getElementById('bulk-submit');
    const cameraStatus = document.getElementById('bulk-camera-status');

    const modal = document.getElementById('bulk-confirmation-modal');
    const modalPanel = modal.querySelector('[data-bulk-modal-panel]');
    const modalCancel = modal.querySelector('[data-bulk-modal-cancel]');
    const modalConfirm = modal.querySelector('[data-bulk-modal-confirm]');
    const modalBackdrop = modal.querySelector('[data-bulk-modal-backdrop]');

    let cameraStream = null;
    let previewUrl = null;

    const pickerTypeSelect = document.getElementById('bulk_actual_picker_type');
    const officeBoyField = document.getElementById('bulk-office-boy-field');
    const otherPickerField = document.getElementById('bulk-other-picker-field');
    const otherPickerInput = document.getElementById('bulk_other_picker_name');

    function updatePickerFields() {
        const type = pickerTypeSelect.value;

        officeBoyField.classList.toggle('hidden', type !== 'office_boy');
        officeBoySelect.disabled = type !== 'office_boy';
        officeBoySelect.required = type === 'office_boy';

        otherPickerField.classList.toggle('hidden', type !== 'other');
        otherPickerInput.disabled = type !== 'other';
        otherPickerInput.required = type === 'other';

        updateSubmitState();
    }

    document.querySelectorAll('[data-bulk-picker-option]').forEach(radio => {
        radio.addEventListener('change', () => {
            if (!radio.checked) return;

            pickerTypeSelect.value = radio.value;
            updatePickerFields();
        });
    });


    let handoverConfirmed = false;
    let previousFocus = null;

    function updateSubmitState() {
        const type = pickerTypeSelect.value;

        const pickerValid =
            type === 'recipient'
            || (type === 'office_boy' && Boolean(officeBoySelect.value))
            || (type === 'other' && Boolean(otherPickerInput.value.trim()));

        submitButton.disabled =
            !pickerValid || !photoInput.files.length;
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
                'Browser tidak mendukung kamera. Gunakan localhost atau HTTPS.';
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
                'Kamera aktif. Pastikan wajah OB dan semua kiriman terlihat jelas.';
        } catch (error) {
            stopCamera();

            cameraStatus.textContent =
                error.name === 'NotAllowedError'
                    ? 'Akses kamera ditolak. Izinkan akses kamera di browser.'
                    : 'Kamera tidak dapat digunakan. Periksa webcam dan coba kembali.';
        } finally {
            startButton.disabled = false;
        }
    }

    function clearPhoto() {
        photoInput.value = '';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        updateSubmitState();
    }

    function capturePhoto() {
        if (!video.videoWidth || !video.videoHeight) {
            cameraStatus.textContent =
                'Kamera belum siap. Tunggu beberapa saat lalu coba kembali.';
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(blob => {
            if (!blob) {
                cameraStatus.textContent =
                    'Foto gagal dibuat. Silakan coba kembali.';
                return;
            }

            const file = new File(
                [blob],
                'bukti-serah-terima-massal.jpg',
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

            cameraStatus.textContent =
                'Foto berhasil diambil. Periksa pratinjau sebelum konfirmasi.';

            updateSubmitState();
        }, 'image/jpeg', 0.9);
    }

    function openModal() {
        previousFocus = document.activeElement;

        modal.classList.remove('hidden');
        modal.classList.add('grid');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            modalPanel.classList.remove(
                'translate-y-3',
                'scale-[0.98]',
                'opacity-0'
            );
            modalPanel.classList.add(
                'translate-y-0',
                'scale-100',
                'opacity-100'
            );
        });

        modalCancel.focus();
    }

    function closeModal() {
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');

        modalPanel.classList.remove(
            'translate-y-0',
            'scale-100',
            'opacity-100'
        );

        modalPanel.classList.add(
            'translate-y-3',
            'scale-[0.98]',
            'opacity-0'
        );

        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        window.setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('grid');

            if (previousFocus?.isConnected) {
                previousFocus.focus();
            }
        }, 200);
    }

    officeBoySelect.addEventListener('change', updateSubmitState);
    otherPickerInput.addEventListener('input', updateSubmitState);
    updatePickerFields();

    startButton.addEventListener('click', startCamera);
    captureButton.addEventListener('click', capturePhoto);

    retakeButton.addEventListener('click', () => {
        clearPhoto();

        preview.classList.add('hidden');
        retakeButton.classList.add('hidden');
        startButton.classList.remove('hidden');

        cameraStatus.textContent = 'Silakan ambil foto ulang.';
        startCamera();
    });

    modalCancel.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', closeModal);

    modal.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
        }
    });

    modalConfirm.addEventListener('click', () => {
        if (!form.reportValidity()) return;

        handoverConfirmed = true;
        modalConfirm.disabled = true;
        modalCancel.disabled = true;
        modalConfirm.textContent = 'Memproses...';

        closeModal();
        form.requestSubmit();
    });

    form.addEventListener('submit', event => {
        if (!photoInput.files.length) {
            event.preventDefault();
            cameraStatus.textContent =
                'Ambil foto bukti terlebih dahulu sebelum mengonfirmasi.';
            return;
        }

        if (!handoverConfirmed) {
            event.preventDefault();
            openModal();
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan serah terima...';
    });

    updateSubmitState();

    window.addEventListener('beforeunload', () => {
        stopCamera();

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });
})();
</script>

@endsection
