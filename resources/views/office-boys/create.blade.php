@extends('layouts.app')

@section('title', 'Tambah Data OB')
@section('topbar-title', 'Tambah Data OB')

@section('content')
    <div class="st-page-shell">

    <section class="st-page-header st-page-header--form">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">MASTER DATA</p>
            <h1 class="st-page-title">Tambah Data OB</h1>
            <p class="st-page-description">Tambahkan Office Boy ke dalam daftar petugas pengambil surat dan paket.</p>
        </div>

        <a href="{{ route('operator.office-boys.index') }}" class="st-page-header-action">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Kembali ke Data OB
        </a>
    </section>

    @include('office-boys.partials.alerts')
    @include('office-boys.partials.form', ['officeBoy' => $officeBoy])

    </div>
@endsection
