@extends('layouts.app')

@section('title', 'Dashboard Operator')

@section('content')

    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-emerald-700">
            OPERATOR
        </p>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Dashboard Operator
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola penerimaan dan serah terima surat/paket di sini.
        </p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                <span class="font-bold">01</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Input Surat Datang
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Mencatat surat dan paket yang diterima dari kurir.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                <span class="font-bold">02</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Monitoring
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Memantau status surat dan paket berdasarkan nomor resi atau penerima.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <span class="font-bold">03</span>
            </div>

            <h2 class="font-semibold text-slate-900">
                Serah Terima
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Melakukan konfirmasi pengambilan dengan dokumentasi foto penerima.
            </p>
        </div>

    </div>

    <div class="mt-8 rounded-2xl bg-slate-900 p-6 text-white">
        <p class="text-sm font-medium text-emerald-300">
            STATUS PENGEMBANGAN
        </p>

        <h2 class="mt-2 text-xl font-semibold">
            Sistem Operator siap diuji
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-300">
            Modul operasional akan dikembangkan setelah autentikasi selesai.
        </p>
    </div>

@endsection
