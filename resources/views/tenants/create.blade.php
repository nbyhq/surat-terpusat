@extends('layouts.app')

@section('title', 'Tambah Tenant')
@section('topbar-title', 'Tambah Tenant')

@section('content')
    <div class="st-page-shell">

    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Tenant</h1>
        <p class="mt-2 text-sm text-slate-500">
            Tambahkan tenant baru beserta informasi penanggung jawabnya.
        </p>
    </div>

    @include('tenants.partials.alerts')
    @include('tenants.partials.form', ['tenant' => $tenant])

    </div>
@endsection
