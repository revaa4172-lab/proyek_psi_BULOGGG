@extends('layouts.admin')

@section('title', 'Detail Evaluasi CSAT & Dokumentasi')
@section('page_title', 'Detail Evaluasi CSAT & Dokumentasi')
@section('page_subtitle', 'Rincian penilaian layanan serta bukti foto/video penerimaan agen resmi')

@section('header_actions')
<a href="{{ route('admin.csat.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
                <div>
                    <span class="badge bg-primary-subtle text-primary mb-1">Evaluasi Kepuasan Layanan</span>
                    <h4 class="card-title mb-0">{{ $csat->agen->nama_toko ?? '-' }}</h4>
                    <small class="text-muted">{{ $csat->agen->nama_pemilik ?? '' }} &bull; {{ $csat->agen->nomor_telepon ?? '' }}</small>
                </div>
                <div class="text-end">
                    <span class="fs-3 fw-bold text-warning"><i class="bi bi-star-fill me-1"></i>{{ number_format($csat->skor_rata_rata, 2, ',', '.') }}</span>
                    <small class="text-muted d-block">Rata-Rata / 5,00</small>
                </div>
            </div>

            <div class="p-3 bg-light rounded-3 mb-4 small">
                <div class="row g-2">
                    <div class="col-sm-6"><strong>Kode Distribusi:</strong> {{ $csat->distribusi->kode_distribusi ?? '-' }}</div>
                    <div class="col-sm-6"><strong>Tanggal Isi:</strong> {{ $csat->tanggal_isi ? $csat->tanggal_isi->translatedFormat('d F Y H:i') : '-' }}</div>
                    <div class="col-sm-6"><strong>Batch Beras:</strong> {{ $csat->distribusi->batchBeras->kode_batch ?? '-' }}</div>
                    <div class="col-sm-6"><strong>Kuantitas Diterima:</strong> {{ number_format($csat->distribusi->penerimaan->jumlah_diterima ?? 0, 0, ',', '.') }} kg</div>
                </div>
            </div>

            <div class="list-group mb-4">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>1. Ketepatan Waktu Pengiriman</span>
                    <span class="badge bg-primary rounded-pill">{{ $csat->skor_ketepatan_waktu }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>2. Kesesuaian Jumlah Beras</span>
                    <span class="badge bg-success rounded-pill">{{ $csat->skor_kesesuaian_jumlah }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>3. Kondisi / Kualitas Beras</span>
                    <span class="badge bg-info rounded-pill">{{ $csat->skor_kondisi_beras }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <span>4. Kemudahan Proses Distribusi</span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $csat->skor_kemudahan }} / 5</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="fw-bold small text-muted d-block mb-1">Ulasan Agen:</label>
                <div class="p-3 bg-light rounded fst-italic">"{{ $csat->ulasan ?: 'Tidak ada ulasan tambahan.' }}"</div>
            </div>

            @if($csat->distribusi?->dokumentasi)
                @php $dok = $csat->distribusi->dokumentasi; @endphp
                <div>
                    <label class="fw-bold small text-muted d-block mb-2">Dokumentasi Pesanan ({{ strtoupper($dok->tipe_media) }}):</label>
                    <div class="p-3 bg-light rounded border">
                        @if($dok->tipe_media === 'foto')
                            <img src="{{ $dok->url_bukti }}" class="img-fluid rounded mb-2" style="max-height: 320px;" alt="Dokumentasi">
                        @else
                            <video controls class="w-100 rounded mb-2" style="max-height: 320px;">
                                <source src="{{ $dok->url_bukti }}" type="video/mp4">
                            </video>
                        @endif
                        <div class="small text-dark"><strong>Keterangan:</strong> {{ $dok->keterangan_dokumentasi }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
