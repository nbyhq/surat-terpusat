@extends('layouts.app')

@section('title', 'Penerimaan Surat & Paket')
@section('topbar-title', 'Penerimaan Surat & Paket')

@section('content')

<div class="st-page-shell st-incoming-create-page">

    {{-- Header --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-blue-600">
                OPERASIONAL
            </p>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Penerimaan Surat & Paket
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Catat informasi kedatangan dan tentukan penerima kiriman dengan benar.
            </p>
        </div>

        <a href="{{ route('operator.incoming-items.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali ke Monitoring
        </a>
    </section>

    @include('incoming-items.partials.form', ['returnTo' => 'create'])

</div>

@endsection
