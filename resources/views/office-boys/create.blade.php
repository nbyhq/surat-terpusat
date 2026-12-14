@extends('layouts.app')

@section('title', 'Tambah Data OB')
@section('topbar-title', 'Tambah Data OB')

@section('content')
    <div class="st-page-shell">

    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Data OB</h1>
        <p class="mt-2 text-sm text-slate-500">
            Tambahkan Office Boy ke dalam daftar petugas pengambil surat dan paket.
        </p>
    </div>

    @include('office-boys.partials.alerts')
    @include('office-boys.partials.form', ['officeBoy' => $officeBoy])

    </div>
@endsection
