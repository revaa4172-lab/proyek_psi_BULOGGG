@extends('layouts.admin')

@section('title', 'Detail Distribusi ' . $distribution->kode_distribusi)
@section('page_title', 'Detail Distribusi Beras')
@section('page_subtitle', 'Informasi surat jalan pengiriman, data armada, dan status penerimaan agen resmi')

@section('header_actions')
<a href="{{ route('admin.distributions.surat_jalan_pdf', $distribution->id_distribusi) }}" target="_blank" class="btn btn-danger shadow-sm" title="Unduh PDF Surat Jalan">
    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh PDF Surat Jalan
</a>
@if(auth()->user()->memilikiHakAkses('admin.traceability'))
<a href="{{ route('admin.traceability.track', $distribution->kode_distribusi) }}" class="btn btn-primary">
    <i class="bi bi-diagram-3 me-1"></i> Lacak Traceability
</a>
@endif
<a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="custom-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-2">Surat Jalan Penyaluran</span>
                    <h3 class="card-title mb-0 font-monospace">{{ $distribution->kode_distribusi }}</h3>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge {{ $distribution->status === 'Dikirim' ? 'bg-info' : 'bg-success' }} fs-6">{{ $distribution->status }}</span>
                    <a href="{{ route('admin.distributions.surat_jalan_pdf', $distribution->id_distribusi) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Unduh PDF Surat Jalan">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF Surat Jalan
                    </a>
                </div>
            </div>

            <div class="row g-3 py-3 border-top border-bottom my-2 small">
                <div class="col-12 col-sm-6">
                    <small class="text-muted d-block">Toko Agen Penerima</small>
                    <span class="fw-bold fs-6 text-dark">{{ $distribution->agen->nama_toko ?? '-' }}</span>
                    <div class="text-muted">{{ $distribution->agen->nama_pemilik ?? '' }} &bull; {{ $distribution->agen->nomor_telepon ?? '' }}</div>
                    <div class="text-muted">{{ $distribution->agen->alamat ?? '' }}</div>
                </div>
                <div class="col-12 col-sm-6">
                    <small class="text-muted d-block">Batch Beras Gudang</small>
                    <span class="fw-bold fs-6 font-monospace text-dark">{{ $distribution->batchBeras->kode_batch ?? '-' }}</span>
                    <div class="text-muted">{{ $distribution->batchBeras->nama_produk ?? '' }}</div>
                    <div class="text-muted">Kadar Air: {{ $distribution->batchBeras->kadar_air_persen ?? '-' }}% &bull; {{ $distribution->batchBeras->mutu_kualitas ?? '' }}</div>
                </div>
            </div>

            <div class="row g-3 mt-1 small">
                <div class="col-12 col-sm-4">
                    <small class="text-muted d-block">Kuantitas Dikirim</small>
                    <div class="fs-5 fw-bold text-primary">{{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-12 col-sm-4">
                    <small class="text-muted d-block">Tanggal Distribusi</small>
                    <div class="fw-semibold text-dark">{{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : '-' }}</div>
                </div>
                <div class="col-12 col-sm-4">
                    <small class="text-muted d-block">Armada Pengantar</small>
                    <div class="fw-semibold text-dark">{{ $distribution->nama_supir ?? '-' }}</div>
                    <span class="badge bg-light text-dark border">{{ $distribution->plat_kendaraan ?? '-' }}</span>
                </div>
                @if($distribution->catatan)
                <div class="col-12 mt-2">
                    <small class="text-muted d-block">Catatan Penyaluran</small>
                    <div class="p-2 bg-light rounded border text-dark">{{ $distribution->catatan }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($distribution->penerimaan)
        <div class="custom-card border-success">
            <h4 class="card-title text-success mb-3"><i class="bi bi-patch-check-fill me-2"></i>Konfirmasi Penerimaan &amp; Dokumentasi Agen</h4>
            <div class="row g-3 small mb-3">
                <div class="col-12 col-sm-4">
                    <small class="text-muted d-block">Waktu Terima</small>
                    <div class="fw-bold">{{ $distribution->penerimaan->tanggal_terima ? $distribution->penerimaan->tanggal_terima->translatedFormat('d F Y H:i') : '-' }}</div>
                </div>
                <div class="col-12 col-sm-4">
                    <small class="text-muted d-block">Jumlah Diterima</small>
                    <div class="fw-bold text-success fs-5">{{ number_format($distribution->penerimaan->jumlah_diterima, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-12 col-sm-4">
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

    <div class="col-12 col-lg-4">
        <div class="custom-card">
            <h5 class="card-title mb-3"><i class="bi bi-clipboard-data text-primary me-2"></i>Ringkasan Pengiriman</h5>
            <div class="list-group list-group-flush small">
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Petugas Pencatat:</span>
                    <strong class="text-dark">{{ $distribution->petugas->nama_lengkap ?? 'Admin BULOG' }}</strong>
                </div>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">No. Pengajuan:</span>
                    <strong class="font-monospace">{{ $distribution->pengajuan->nomor_pengajuan ?? '-' }}</strong>
                </div>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Tanggal Berangkat:</span>
                    <strong>{{ $distribution->tanggal_berangkat ? $distribution->tanggal_berangkat->translatedFormat('d M Y') : '-' }}</strong>
                </div>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Status Dokumentasi:</span>
                    <span class="badge {{ $distribution->dokumentasi ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ $distribution->dokumentasi ? 'Tersedia' : 'Belum diunggah' }}
                    </span>
                </div>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Penilaian CSAT:</span>
                    @if($distribution->csat)
                        <span class="fw-bold text-warning"><i class="bi bi-star-fill me-1"></i>{{ number_format($distribution->csat->skor_rata_rata, 2, ',', '.') }} / 5,00</span>
                    @else
                        <span class="text-muted">Belum dinilai</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
