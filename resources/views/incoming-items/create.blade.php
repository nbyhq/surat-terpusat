@extends('layouts.app')

@section('title', 'Input Surat Datang')
@section('topbar-title', 'Input Surat Datang')

@section('content')

<div class="mb-7">
    <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">
        OPERASIONAL
    </p>

    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Input Surat Datang
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Catat informasi surat atau paket yang diterima perusahaan.
    </p>
</div>

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
        <p class="font-semibold text-red-800">
            Data belum dapat disimpan.
        </p>

        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    action="{{ route('operator.incoming-items.store') }}"
    method="POST"
    class="space-y-6"
>
    @csrf

    <!-- Informasi kiriman -->
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">
                Informasi Kiriman
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan informasi dasar surat atau paket yang diterima.
            </p>
        </div>

        <div class="grid gap-5 p-6 md:grid-cols-2">

            <div>
                <label for="arrived_at" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal dan Waktu Masuk <span class="text-red-500">*</span>
                </label>

                <input
                    type="datetime-local"
                    id="arrived_at"
                    name="arrived_at"
                    value="{{ old('arrived_at', now()->format('Y-m-d\TH:i')) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >

                @error('arrived_at')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sender_name" class="mb-2 block text-sm font-medium text-slate-700">
                    Nama Pengirim <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="sender_name"
                    name="sender_name"
                    value="{{ old('sender_name') }}"
                    placeholder="Contoh: PT Pos Indonesia"
                    maxlength="255"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >

                @error('sender_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="item_type" class="mb-2 block text-sm font-medium text-slate-700">
                    Jenis Kiriman <span class="text-red-500">*</span>
                </label>

                <select
                    id="item_type"
                    name="item_type"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >
                    <option value="letter" @selected(old('item_type', 'letter') === 'letter')>
                        Surat
                    </option>

                    <option value="package" @selected(old('item_type') === 'package')>
                        Paket
                    </option>
                </select>
            </div>

            <div>
                <label for="category" class="mb-2 block text-sm font-medium text-slate-700">
                    Kategori <span class="text-red-500">*</span>
                </label>

                <select
                    id="category"
                    name="category"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >
                    <option value="official" @selected(old('category', 'official') === 'official')>
                        Dinas
                    </option>

                    <option value="non_official" @selected(old('category') === 'non_official')>
                        Non Dinas
                    </option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                    Perihal / Nama Kiriman <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Surat Undangan Rapat atau Paket Perlengkapan Kantor"
                    maxlength="255"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >

                @error('title')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="tracking_number" class="mb-2 block text-sm font-medium text-slate-700">
                    Nomor Resi <span class="text-slate-400">(Opsional)</span>
                </label>

                <input
                    type="text"
                    id="tracking_number"
                    name="tracking_number"
                    value="{{ old('tracking_number') }}"
                    placeholder="Masukkan nomor resi jika tersedia"
                    maxlength="100"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                >

                @error('tracking_number')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </section>

    <!-- Informasi penerima -->
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">
                Informasi Penerima
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Tentukan apakah kiriman ditujukan kepada pegawai atau tenant.
            </p>
        </div>

        <div class="space-y-5 p-6">

            <div>
                <label for="recipient_type" class="mb-2 block text-sm font-medium text-slate-700">
                    Jenis Penerima <span class="text-red-500">*</span>
                </label>

                <select
                    id="recipient_type"
                    name="recipient_type"
                    data-recipient-type
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 md:max-w-md"
                >
                    <option value="employee" @selected(old('recipient_type', 'employee') === 'employee')>
                        Pegawai
                    </option>

                    <option value="tenant" @selected(old('recipient_type') === 'tenant')>
                        Tenant
                    </option>
                </select>
            </div>

            <div
                data-recipient-section="employee"
                @if (old('recipient_type', 'employee') !== 'employee') hidden @endif
            >
                <label for="employee_nipeg" class="mb-2 block text-sm font-medium text-slate-700">
                    Pilih Pegawai <span class="text-red-500">*</span>
                </label>

                <select
                    id="employee_nipeg"
                    name="employee_nipeg"
                    @if (old('recipient_type', 'employee') !== 'employee') disabled @endif
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 md:max-w-md"
                >
                    <option value="">Pilih pegawai</option>

                    @foreach ($employees as $employee)
                        <option
                            value="{{ $employee->nipeg }}"
                            @selected(old('employee_nipeg') === $employee->nipeg)
                        >
                            {{ $employee->name }} — {{ $employee->nipeg }}
                        </option>
                    @endforeach
                </select>

                @error('employee_nipeg')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                @if ($employees->isEmpty())
                    <p class="mt-2 text-xs text-amber-600">
                        Belum ada data pegawai yang tersedia.
                    </p>
                @endif
            </div>

            <div
                data-recipient-section="tenant"
                @if (old('recipient_type', 'employee') !== 'tenant') hidden @endif
            >
                <label for="tenant_id" class="mb-2 block text-sm font-medium text-slate-700">
                    Pilih Tenant <span class="text-red-500">*</span>
                </label>

                <select
                    id="tenant_id"
                    name="tenant_id"
                    @if (old('recipient_type', 'employee') !== 'tenant') disabled @endif
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 md:max-w-md"
                >
                    <option value="">Pilih tenant</option>

                    @foreach ($tenants as $tenant)
                        <option
                            value="{{ $tenant->id }}"
                            @selected((string) old('tenant_id') === (string) $tenant->id)
                        >
                            {{ $tenant->name }} — {{ $tenant->location }}
                        </option>
                    @endforeach
                </select>

                @error('tenant_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                @if ($tenants->isEmpty())
                    <p class="mt-2 text-xs text-amber-600">
                        Belum ada tenant aktif yang tersedia.
                    </p>
                @endif
            </div>

        </div>
    </section>

    <!-- Informasi status -->
    <div class="flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
        </svg>

        <div>
            <p class="text-sm font-semibold text-blue-900">
                Status awal: Belum Diambil
            </p>

            <p class="mt-1 text-sm leading-5 text-blue-800">
                Setelah dicatat, kiriman akan masuk ke monitoring dengan status Belum Diambil.
                Status berubah setelah proses serah terima dikonfirmasi.
            </p>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

        <a
            href="{{ route('operator.dashboard') }}"
            class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            Kembali
        </a>

        <button
            type="submit"
            class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20"
        >
            Simpan Surat / Paket
        </button>

    </div>

</form>

@endsection
