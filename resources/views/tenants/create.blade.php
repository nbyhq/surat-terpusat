@extends('layouts.app')

@section('title', 'Tambah Tenant')
@section('topbar-title', 'Tambah Tenant')

@section('content')
    <div class="st-page-shell">

    <section class="st-page-header st-page-header--form">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">MASTER DATA</p>
            <h1 class="st-page-title">Tambah Tenant</h1>
            <p class="st-page-description">Tambahkan tenant baru beserta informasi penanggung jawabnya.</p>
        </div>

        <a href="{{ route('operator.tenants.index') }}" class="st-page-header-action">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Kembali ke Data Tenant
        </a>
    </section>

    @include('tenants.partials.alerts')
    @include('tenants.partials.form', ['tenant' => $tenant])

    </div>
@endsection
