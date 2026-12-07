@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-blue-700">
            ADMINISTRATOR
        </p>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Dashboard Admin
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola sistem surat dan paket perusahaan dari sini.
        </p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                <span class="font-bold">01</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Manajemen Surat & Paket
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Pengelolaan transaksi surat dan paket yang diterima perusahaan.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <span class="font-bold">02</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Master Data
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Pengelolaan tenant dan referensi data pegawai perusahaan.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                <span class="font-bold">03</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Administrasi Pengguna
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Pengaturan akun Admin dan Operator aplikasi.
            </p>
        </div>

    </div>

    <div class="mt-8 rounded-2xl bg-slate-900 p-6 text-white">
        <p class="text-sm font-medium text-blue-300">
            STATUS PENGEMBANGAN
        </p>

        <h2 class="mt-2 text-xl font-semibold">
            Autentikasi berhasil disiapkan
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-300">
            Modul dashboard dan pengelolaan transaksi akan dikembangkan
            pada tahap berikutnya.
        </p>
    </div>

@endsection
