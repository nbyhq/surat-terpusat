@extends('layouts.app')

@section('title', 'Pratinjau Laporan')
@section('topbar-title', 'Pratinjau Laporan')

@section('content')
<div class="st-page-shell space-y-3">
    <div class="flex justify-between gap-2 text-sm">
        <a href="{{ route('operator.reports.index', compact('from', 'to')) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 font-semibold">Kembali</a>
        <a href="{{ route('operator.reports.export', compact('from', 'to')) }}" class="rounded-lg bg-blue-700 px-3 py-1.5 font-semibold text-white">Unduh Excel</a>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
        <h2 class="font-bold text-slate-800">Daftar Dokumen Masuk {{ $from }} s.d. {{ $to }}</h2>
        <p class="mb-2 text-xs text-slate-500">Menampilkan {{ min(100, $rows->count()) }} dari {{ $rows->count() }} dokumen. File Excel memuat semuanya.</p>
        <table class="w-full table-fixed border-collapse break-words text-xs">
            <thead class="bg-slate-100 text-left">
                <tr>
                    @foreach (['Dokumen' => 'w-[17%]', 'Isi' => 'w-[20%]', 'Pengirim' => 'w-[13%]', 'Penerima' => 'w-[18%]', 'Status' => 'w-[17%]', 'Petugas & Catatan' => 'w-[15%]'] as $label => $width)
                        <th class="{{ $width }} border border-slate-300 px-2 py-1">{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="align-top">
                @forelse ($rows->take(100) as $row)
                    @php
                        [$no, $ref, $datang, $jenis, $kategori, $judul, $resi, $pengirim, $tipe,
                            $penerima, $unit, $status, $diambil, $pengambil, $penginput, $penyerah, $catatan] = $row;
                    @endphp
                    <tr>
                        <td class="border border-slate-300 px-2 py-1">
                            <strong>{{ $no }}. {{ $ref }}</strong>
                            <div class="text-slate-500">{{ $datang }}</div>
                        </td>
                        <td class="border border-slate-300 px-2 py-1">
                            <strong>{{ $judul }}</strong>
                            <div class="text-slate-500">{{ $jenis }} · {{ $kategori }}</div>
                            @if ($resi)<div class="text-slate-500">Resi: {{ $resi }}</div>@endif
                        </td>
                        <td class="border border-slate-300 px-2 py-1">{{ $pengirim }}</td>
                        <td class="border border-slate-300 px-2 py-1">
                            <strong>{{ $penerima }}</strong>
                            <div class="text-slate-500">{{ $tipe }}{{ $unit ? ' · '.$unit : '' }}</div>
                        </td>
                        <td class="border border-slate-300 px-2 py-1">
                            <strong>{{ $status }}</strong>
                            @if ($diambil)<div class="text-slate-500">{{ $diambil }}</div>@endif
                            @if ($pengambil)<div class="text-slate-500">Oleh: {{ $pengambil }}</div>@endif
                        </td>
                        <td class="border border-slate-300 px-2 py-1">
                            <div>Input: {{ $penginput ?: '-' }}</div>
                            <div>Serah: {{ $penyerah ?: '-' }}</div>
                            @if ($catatan)<div class="text-slate-500">{{ $catatan }}</div>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border border-slate-300 py-4 text-center text-slate-500">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
