@extends('layouts.app')

@section('title', 'Penerimaan Surat & Paket')
@section('topbar-title', 'Penerimaan Surat & Paket')

@section('content')

<div class="st-page-shell st-incoming-create-page">

    {{-- Header --}}
    <section class="st-page-header st-report-like-header">
        <div class="st-page-heading">
            <p class="st-page-eyebrow">OPERASIONAL</p>
            <h1 class="st-page-title">Penerimaan Surat & Paket</h1>
            <p class="st-page-description">
                Catat kedatangan kiriman dan tentukan penerimanya.
            </p>
        </div>

        <a href="{{ route('operator.incoming-items.index') }}" class="st-primary-action">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke Monitoring
        </a>
    </section>

    @include('incoming-items.partials.form', ['returnTo' => 'create'])

</div>

@endsection
