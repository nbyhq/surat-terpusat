@extends('layouts.app')

@section('title', 'Dashboard Operator')

@section('topbar-title', 'Dashboard Operator')

@section('content')

    @include('dashboard.partials.overview', [
        'eyebrow' => 'OPERATOR',
        'heading' => 'Ringkasan Operasional',
        'description' => 'Pantau surat dan paket masuk serta status pengambilannya.'
    ])

@endsection
