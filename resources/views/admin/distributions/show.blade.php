@extends('layouts.admin')

@section('title', 'Detail Distribusi ' . $distribution->kode_distribusi)
@section('page_title', 'Detail Distribusi Beras')
@section('page_subtitle', 'Surat jalan pengiriman, dokumentasi penerimaan agen, dan verifikasi integritas HMAC-SHA256')

@section('header_actions')
<a href="{{ route('admin.traceability.track', $distribution->kode_distribusi) }}" class="btn btn-primary me-2">
    <i class="bi bi-diagram-3 me-1"></i> Lacak Traceability
</a>
<a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-2">Surat Jalan Penyaluran</span>
                    <h3 class="card-title mb-0 font-monospace">{{ $distribution->kode_distribusi }}</h3>
                </div>
                <span class="badge {{ $distribution->status === 'Dikirim' ? 'bg-info' : 'bg-success' }} fs-6">{{ $distribution->status }}</span>
            </div>

            <div class="row g-3 py-2 border-top border-bottom my-2 small">
                <div class="col-sm-6">
                    <small class="text-muted d-block">Toko Agen Penerima</small>
                    <span class="fw-bold fs-6 text-dark">{{ $distribution->agen->nama_toko ?? '-' }}</span>
                    <div class="text-muted">{{ $distribution->agen->nama_pemilik ?? '' }} &bull; {{ $distribution->agen->nomor_telepon ?? '' }}</div>
                    <div class="text-muted">{{ $distribution->agen->alamat ?? '' }}</div>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted d-block">Batch Beras Gudang</small>
                    <span class="fw-bold fs-6 font-monospace text-dark">{{ $distribution->batchBeras->kode_batch ?? '-' }}</span>
                    <div class="text-muted">{{ $distribution->batchBeras->nama_produk ?? '' }}</div>
                    <div class="text-muted">Kadar Air: {{ $distribution->batchBeras->kadar_air_persen ?? '-' }}% &bull; {{ $distribution->batchBeras->mutu_kualitas ?? '' }}</div>
                </div>
            </div>

            <div class="row g-3 mt-1 small">
                <div class="col-sm-4">
                    <small class="text-muted d-block">Kuantitas Dikirim</small>
                    <div class="fs-5 fw-bold text-primary">{{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Tanggal Distribusi</small>
                    <div class="fw-semibold text-dark">{{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Armada Pengantar</small>
                    <div class="fw-semibold text-dark">{{ $distribution->nama_supir ?? '-' }}</div>
                    <span class="badge bg-light text-dark border">{{ $distribution->plat_kendaraan ?? '-' }}</span>
                </div>
            </div>
        </div>

        @if($distribution->penerimaan)
        <div class="custom-card border-success">
            <h4 class="card-title text-success mb-3"><i class="bi bi-patch-check-fill me-2"></i>Konfirmasi Penerimaan &amp; Dokumentasi Agen</h4>
            <div class="row g-3 small mb-3">
                <div class="col-sm-4">
                    <small class="text-muted d-block">Waktu Terima</small>
                    <div class="fw-bold">{{ $distribution->penerimaan->tanggal_terima ? $distribution->penerimaan->tanggal_terima->translatedFormat('d F Y H:i') : '-' }}</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Jumlah Diterima</small>
                    <div class="fw-bold text-success fs-5">{{ number_format($distribution->penerimaan->jumlah_diterima, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Status Penerimaan</small>
                    <span class="badge bg-success-subtle text-success border">{{ $distribution->penerimaan->status }}</span>
                </div>
            </div>
            @if($distribution->dokumentasi)
                <div class="p-3 bg-light rounded border">
                    <div class="fw-bold small mb-2">Bukti Dokumentasi ({{ strtoupper($distribution->dokumentasi->tipe_media) }}):</div>
                    @if($distribution->dokumentasi->tipe_media === 'foto')
                        <img src="{{ $distribution->dokumentasi->url_bukti }}" class="img-fluid rounded mb-2" style="max-height: 260px;" alt="Bukti Dokumentasi">
                    @else
                        <video controls class="w-100 rounded mb-2" style="max-height: 280px;">
                            <source src="{{ $distribution->dokumentasi->url_bukti }}" type="video/mp4">
                        </video>
                    @endif
                    <div class="small text-dark">{{ $distribution->dokumentasi->keterangan_dokumentasi }}</div>
                </div>
            @endif
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-3"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Integritas Data HMAC</h4>
            @if($audit['distribution_valid'])
                <div class="alert alert-success py-2 small mb-3">
                    <strong>Status: Valid</strong><br>Data distribusi asli dan terverifikasi HMAC-SHA256.
                </div>
            @else
                <div class="alert alert-danger py-2 small mb-3">
                    <strong>Status: Tidak valid (diduga berubah)</strong><br>Terdeteksi ketidaksesuaian tanda tangan digital.
                </div>
            @endif
            <div class="mb-3">
                <small class="text-muted d-block mb-1">Hash Tersimpan:</small>
                <div class="p-2 bg-dark text-success font-monospace rounded small text-break">{{ $distribution->hmac_hash ?? '-' }}</div>
            </div>
            <div class="mb-0">
                <small class="text-muted d-block mb-1">Hash Terhitung (Real-Time):</small>
                <div class="p-2 bg-dark text-info font-monospace rounded small text-break">{{ $audit['calculated_distribution_hash'] }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
