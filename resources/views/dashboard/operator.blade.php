@extends('layouts.app')

@section('title', 'Dashboard Operator')
@section('topbar-title', 'Dashboard Operator')

@section('content')
    //isaidthiseandidothise
    @include('dashboard.partials.overview', [
        'eyebrow' => 'OPERASIONAL',
        'heading' => 'Surat & Paket',
        'description' => 'Pantau seluruh kiriman, kelola antrean pengambilan, dan lihat riwayat penyerahan.',
        'showCreateAction' => true,
    ])

@endsection
