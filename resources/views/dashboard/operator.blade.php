@extends('layouts.app')

@section('title', 'Dashboard Operator')
@section('topbar-title', 'Dashboard Operator')

@section('content')

    @include('dashboard.partials.overview', [
        'eyebrow' => 'RINGKASAN',
        'heading' => 'Dashboard',
        'description' => 'Ringkasan status kiriman, distribusi surat dan paket, serta aktivitas terbaru.',
        'showCreateAction' => true,
    ])

@endsection
