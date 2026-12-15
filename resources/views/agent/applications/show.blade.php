@extends('layouts.agent')

@section('title', 'Detail Pengajuan')
@section('page_title', 'Detail Pengajuan Kebutuhan Beras')
@section('page_subtitle', 'Informasi lengkap status pengajuan pasokan beras SPHP')

@section('header_actions')
<a href="{{ route('agent.applications.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3">
                <div>
                    <span class="text-muted small">Nomor Pengajuan</span>
                    <h3 class="font-monospace text-primary mb-0">{{ $application->nomor_pengajuan }}</h3>
                </div>
                <span class="badge {{ $application->status_badge_class }} px-3 py-2 fs-6">{{ $application->status }}</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Jumlah Kebutuhan Diajukan</small>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($application->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Sisa Stok di Toko</small>
                        <h4 class="fw-bold text-secondary mb-0">{{ number_format($application->stok_tersisa, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
            </div>

            @if($application->kuota_disetujui)
                <div class="p-3 bg-success-subtle border border-success-subtle rounded mb-4">
                    <small class="text-success fw-bold d-block text-uppercase">Kuota Akhir yang Disetujui Admin BULOG</small>
                    <h3 class="fw-bolder text-success mb-0">{{ number_format($application->kuota_disetujui, 0, ',', '.') }} kg</h3>
                </div>
            @endif

            <div class="table-responsive overflow-x-auto mb-4">
                <table class="table table-borderless small mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted" style="width: 40%; max-width: 200px;">Periode:</td>
                            <td class="fw-semibold">{{ $application->periode }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Dibutuhkan:</td>
                            <td class="fw-semibold">{{ $application->tanggal_dibutuhkan ? $application->tanggal_dibutuhkan->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        @if($application->verifikator)
                        <tr>
                            <td class="text-muted">Diverifikasi Oleh:</td>
                            <td class="fw-semibold">{{ $application->verifikator->nama_lengkap }} ({{ $application->waktu_verifikasi ? $application->waktu_verifikasi->translatedFormat('d F Y H:i') : '-' }} WITA)</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if($application->catatan_verifikasi)
                <div class="alert alert-info py-2 small mb-3"><strong>Catatan Verifikasi Admin:</strong> {{ $application->catatan_verifikasi }}</div>
            @endif
            @if($application->alasan_penolakan)
                <div class="alert alert-danger py-2 small mb-3"><strong>Alasan Penolakan:</strong> {{ $application->alasan_penolakan }}</div>
            @endif
            @if($application->catatan_agen)
                <div class="p-3 bg-light rounded small mb-3"><strong>Catatan Tambahan Anda:</strong> {{ $application->catatan_agen }}</div>
            @endif

            @php
                $distribusiAktif = $application->distribusi
                    ->where('status', '!=', 'Ditolak')
                    ->sortByDesc('id_distribusi');
                $distribusiMenunggu = $distribusiAktif->first(fn ($d) => !$d->sudahDikonfirmasiLengkap());
                $distribusiTerakhir = $distribusiAktif->first();
            @endphp

            @if(auth()->user()->memilikiHakAkses('agen.penerimaan'))
                @if($distribusiMenunggu)
                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small text-muted">
                            <i class="bi bi-truck text-primary me-1"></i>
                            Pengiriman <strong class="font-monospace text-dark">{{ $distribusiMenunggu->kode_distribusi }}</strong>
                            ({{ number_format($distribusiMenunggu->jumlah_kg, 0, ',', '.') }} kg) menunggu konfirmasi penerimaan, dokumentasi, &amp; penilaian CSAT.
                        </div>
                        <a href="{{ route('agent.receipts.show', $distribusiMenunggu->id_distribusi) }}" class="btn btn-warning text-dark fw-semibold shadow-sm">
                            <i class="bi bi-check2-square me-1"></i> Konfirmasi
                        </a>
                    </div>
                @elseif($distribusiTerakhir && $distribusiTerakhir->sudahDikonfirmasiLengkap())
                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small text-success fw-medium">
                            <i class="bi bi-patch-check-fill me-1"></i>
                            Penerimaan distribusi <span class="font-monospace">{{ $distribusiTerakhir->kode_distribusi }}</span> telah dikonfirmasi lengkap beserta dokumentasi &amp; CSAT.
                        </div>
                        <a href="{{ route('agent.receipts.show', $distribusiTerakhir->id_distribusi) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-eye me-1"></i> Lihat Konfirmasi
                        </a>
                    </div>
                @elseif($application->status === 'Disetujui')
                    <div class="mt-4 pt-3 border-top small text-muted">
                        <i class="bi bi-clock-history text-primary me-1"></i>
                        Kuota telah disetujui. Menunggu pencatatan jadwal pengiriman armada dari Gudang Perum BULOG Parepare sebelum konfirmasi penerimaan dapat dilakukan.
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
