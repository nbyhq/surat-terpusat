@extends('layouts.app')

@section('title', 'Pratinjau Laporan')
@section('topbar-title', 'Pratinjau Laporan')

@section('content')
<div class="st-page-shell st-report-page st-report-preview">
    <section class="st-report-hero">
        <div class="st-report-hero-copy">
            <p class="st-report-kicker">DOKUMENTASI OPERASIONAL</p>
            <h1 class="st-report-title">Pratinjau Laporan</h1>
            <p class="st-report-description">
                Periksa daftar surat dan paket sebelum mengunduh rekap dalam format Excel.
            </p>
        </div>
        <div class="st-report-hero-actions">
            <div class="st-report-period">
                <span>Periode laporan</span>
                <strong>{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</strong>
            </div>
            <a href="{{ route('operator.reports.export', compact('from', 'to')) }}" class="st-report-export">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 3v11m0 0 4-4m-4 4-4-4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M4.5 16.5v2A2 2 0 0 0 6.5 20.5h11a2 2 0 0 0 2-2v-2" stroke-linecap="round"/>
                </svg>
                Unduh Excel
            </a>
        </div>
    </section>

    @if ($errors->any())
        <div class="st-report-error" role="alert">
            <strong>Ekspor tidak dapat diproses.</strong>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="st-report-panel st-report-preview-panel">
        <div class="st-report-panel-header">
            <div>
                <h2>Daftar Dokumen Masuk</h2>
                <p>Menampilkan {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} dari {{ number_format($rows->total(), 0, ',', '.') }} dokumen. File Excel memuat seluruh data pada periode ini.</p>
            </div>
            <span class="st-report-panel-badge">{{ number_format($rows->total(), 0, ',', '.') }} dokumen</span>
        </div>

        <div class="st-report-table-scroll">
            <table class="st-report-table">
                <thead>
                    <tr>
                        <th>Dokumen</th>
                        <th>Isi Kiriman</th>
                        <th>Pengirim</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Petugas & Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php
                            [$no, $ref, $datang, $jenis, $kategori, $judul, $resi, $pengirim, $tipe,
                                $penerima, $unit, $status, $diambil, $pengambil, $penginput, $penyerah, $catatan] = $row;
                        @endphp
                        <tr>
                            <td>
                                <strong class="st-report-table-primary">{{ $ref }}</strong>
                                <span class="st-report-table-secondary">{{ $datang }}</span>
                            </td>
                            <td>
                                <strong class="st-report-table-primary">{{ $judul }}</strong>
                                <span class="st-report-table-secondary">{{ $jenis }} · {{ $kategori }}</span>
                                @if ($resi)
                                    <span class="st-report-table-secondary">Resi: {{ $resi }}</span>
                                @endif
                            </td>
                            <td>{{ $pengirim }}</td>
                            <td>
                                <strong class="st-report-table-primary">{{ $penerima }}</strong>
                                <span class="st-report-table-secondary">{{ $tipe }}{{ $unit ? ' · '.$unit : '' }}</span>
                            </td>
                            <td>
                                <span class="st-report-status {{ $status === 'Sudah diambil' ? 'is-complete' : 'is-pending' }}">{{ $status }}</span>
                                @if ($diambil)
                                    <span class="st-report-table-secondary">{{ $diambil }}</span>
                                @endif
                                @if ($pengambil)
                                    <span class="st-report-table-secondary">Oleh: {{ $pengambil }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="st-report-table-secondary">Input: {{ $penginput ?: '-' }}</span>
                                <span class="st-report-table-secondary">Serah: {{ $penyerah ?: '-' }}</span>
                                @if ($catatan)
                                    <span class="st-report-table-secondary">{{ $catatan }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="st-report-table-empty">Tidak ada data pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rows->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $rows->links('vendor.pagination.surat-terpusat') }}
            </div>
        @endif

        <div class="st-report-preview-footer">
            <a href="{{ route('operator.reports.index', compact('from', 'to')) }}" class="st-report-back-link">
                Kembali ke Laporan
            </a>
            <span>Ekspor Excel memuat seluruh dokumen pada periode ini.</span>
        </div>
    </section>
</div>
@endsection
