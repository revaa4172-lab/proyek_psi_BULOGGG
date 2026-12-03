@extends('layouts.admin')

@section('title', 'Detail Umpan Balik CSAT')
@section('page_title', 'Detail Umpan Balik CSAT')
@section('page_subtitle', 'Rincian evaluasi layanan dari mitra agen toko resmi')

@section('header_actions')
<a href="{{ route('admin.csat.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Evaluasi
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-1">Survei Kepuasan</span>
                    <h4 class="card-title mb-0">{{ $csat->agent->store_name }}</h4>
                    <small class="text-muted">{{ $csat->agent->owner_name }} &bull; {{ $csat->agent->phone_number }}</small>
                </div>
                <div class="text-end">
                    <span class="fs-3 fw-bold text-warning">
                        <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($csat->total_score, 2) }}
                    </span>
                    <small class="text-muted d-block">Skor Rata-Rata / 5.0</small>
                </div>
            </div>

            <div class="p-3 bg-light rounded-4 mb-4">
                <div class="row g-2 small">
                    <div class="col-sm-6">
                        <strong>Nomor Pengiriman Terkait:</strong> 
                        <a href="{{ route('admin.traceability.track', $csat->receipt->distribution->distribution_code) }}" class="fw-bold text-decoration-none">
                            {{ $csat->receipt->distribution->distribution_code }}
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <strong>Tanggal Mengisi:</strong> {{ \Carbon\Carbon::parse($csat->filled_at)->translatedFormat('d F Y H:i') }}
                    </div>
                    <div class="col-sm-6">
                        <strong>Batch Beras:</strong> {{ $csat->receipt->distribution->riceBatch->batch_code }} ({{ $csat->receipt->distribution->riceBatch->product_name }})
                    </div>
                    <div class="col-sm-6">
                        <strong>Kuantitas Diterima:</strong> {{ number_format($csat->receipt->received_quantity_kg, 0) }} kg
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Rincian Penilaian Dimensi</h5>

            <div class="list-group mb-4">
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="fw-semibold text-dark">1. Ketepatan Waktu Pengiriman Armada</div>
                        <small class="text-muted">Kesesuaian kedatangan armada dengan estimasi kebutuhan toko</small>
                    </div>
                    <span class="badge bg-primary rounded-pill fs-6 px-3">{{ $csat->score_timeliness }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="fw-semibold text-dark">2. Kesesuaian Kuantitas Fisik Beras</div>
                        <small class="text-muted">Ketepatan timbangan karung dan jumlah fisik dari surat jalan</small>
                    </div>
                    <span class="badge bg-success rounded-pill fs-6 px-3">{{ $csat->score_quantity_accuracy }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="fw-semibold text-dark">3. Kualitas Fisik & Kondisi Kemasan Karung SPHP</div>
                        <small class="text-muted">Kondisi segel karung 50kg, kebersihan, dan mutu bulir beras</small>
                    </div>
                    <span class="badge bg-info rounded-pill fs-6 px-3">{{ $csat->score_quality }} / 5</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <div>
                        <div class="fw-semibold text-dark">4. Sikap Pelayanan & Komunikasi Petugas / Driver</div>
                        <small class="text-muted">Keramahan, kesopanan, dan bantuan pembongkaran muatan</small>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill fs-6 px-3">{{ $csat->score_service }} / 5</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="fw-bold small text-muted d-block mb-1">Komentar & Ulasan Agen:</label>
                <div class="p-3 bg-light rounded text-dark fst-italic">
                    "{{ $csat->comments ?: 'Tidak ada komentar khusus.' }}"
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

