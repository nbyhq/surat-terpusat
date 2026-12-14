@extends('layouts.app')

@section('title', 'Edit Tenant')
@section('topbar-title', 'Edit Tenant')

@section('content')
    <div class="st-page-shell">

    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">MASTER DATA</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Tenant</h1>
        <p class="mt-2 text-sm text-slate-500">
            Perbarui informasi {{ $tenant->name }}.
        </p>
    </div>

    @include('tenants.partials.alerts')
    @include('tenants.partials.form', ['tenant' => $tenant])

    </div>
@endsection
