@extends('layouts.agent')

@section('title', 'Traceability ' . $code)
@section('page_title', 'Perjalanan Rantai Pasok Beras')
@section('page_subtitle', 'Penelusuran transparan asal batch beras BULOG, armada pengiriman, dan segel integritas digital')

@section('header_actions')
<a href="{{ route('agent.traceability.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
</a>
@endsection

@section('content')
<!-- Search Box Card -->
<div class="custom-card mb-4">
    <form action="{{ route('agent.traceability.index') }}" method="GET" class="d-flex gap-2">
        <div class="position-relative flex-grow-1">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" name="code" class="form-control ps-5 py-2 rounded-3" placeholder="Masukkan nomor kode batch atau nomor pengiriman..." value="{{ $code }}">
        </div>
        <button type="submit" class="btn btn-bulog-navy px-4">Lacak</button>
    </form>
</div>

<!-- Header Card (Mockup Gambar B.17) -->
<div class="custom-card mb-4">
    <div class="p-4 bg-light rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">{{ $distribution->agent->store_name }}</h4>
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="badge bg-primary-subtle text-primary fw-bold">{{ $distribution->distribution_code }}</span>
                <span class="badge bg-secondary-subtle text-secondary">Batch: {{ $distribution->riceBatch->batch_code }}</span>
            </div>
        </div>
        <div>
            @if($audit && $audit['overall_valid'])
                <span class="badge-status badge-hmac-valid fs-6 py-2 px-3 shadow-sm">
                    <i class="bi bi-shield-check me-1 fs-5"></i> Integritas Data Valid (HMAC-SHA256)
                </span>
            @else
                <span class="badge-status badge-danger bg-danger text-white fs-6 py-2 px-3 shadow-sm">
                    <i class="bi bi-shield-slash me-1 fs-5"></i> Integritas Data Tidak Valid
                </span>
            @endif
        </div>
    </div>
</div>

<!-- Timeline Card (Mockup Gambar B.17) -->
<h4 class="fw-bold mb-3 text-dark">Perjalanan Distribusi</h4>

<div class="custom-card">
    <div class="position-relative ps-4 ms-3 border-start border-3 border-primary-subtle py-2">
        
        <!-- Step 1: Penerimaan di Gudang BULOG -->
        <div class="mb-5 position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                <i class="bi bi-building-check"></i>
            </span>
            <div class="ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold text-dark mb-0">1. Asal Usul Beras & Gudang BULOG Parepare</h6>
                    <span class="badge-status badge-success">Terverifikasi</span>
                </div>
                <p class="text-muted small mb-2">Beras dipanen dari petani mitra lokal dan disimpan di Gudang BULOG dengan kontrol kualitas ketat</p>
                <div class="p-3 bg-light rounded-3 small">
                    <div class="row g-2">
                        <div class="col-sm-4"><strong>Nomor Batch:</strong> {{ $distribution->riceBatch->batch_code }}</div>
                        <div class="col-sm-4"><strong>Jenis Beras:</strong> {{ $distribution->riceBatch->product_name }}</div>
                        <div class="col-sm-4"><strong>Kadar Air:</strong> {{ $distribution->riceBatch->moisture_content_pct }}% (Standar SNI)</div>
                        <div class="col-sm-6"><strong>Kualitas:</strong> {{ $distribution->riceBatch->quality_grade }}</div>
                        <div class="col-sm-6"><strong>Tanggal Masuk Gudang:</strong> {{ $distribution->riceBatch->received_date ? \Carbon\Carbon::parse($distribution->riceBatch->received_date)->translatedFormat('d F Y') : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Proses & Alokasi Kuota Permohonan -->
        <div class="mb-5 position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                <i class="bi bi-clock-history"></i>
            </span>
            <div class="ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold text-dark mb-0">2. Sedang Di Proses (Penyusunan Batch di Gudang)</h6>
                    <span class="badge-status badge-success">Selesai</span>
                </div>
                <p class="text-muted small mb-2">{{ $distribution->agent->store_name }} - Pesanan dengan Kode {{ $distribution->distribution_code }}</p>
                <div class="p-3 bg-light rounded-3 small">
                    <div class="row g-2">
                        <div class="col-sm-6"><strong>Pengajuan Terkait:</strong> {{ $distribution->application->application_number ?? '-' }}</div>
                        <div class="col-sm-6"><strong>Alokasi Disetujui:</strong> {{ number_format($distribution->application->approved_quota_kg ?? $distribution->quantity_kg, 0) }} kg</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Sedang Di Kirim -->
        <div class="mb-5 position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-info text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                <i class="bi bi-truck"></i>
            </span>
            <div class="ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold text-dark mb-0">3. Sedang Di Kirim (Armada Pengantaran Keluar Gudang)</h6>
                    @if($distribution->status === 'delivered')
                        <span class="badge-status badge-success">Selesai</span>
                    @else
                        <span class="badge-status badge-info">Berjalan</span>
                    @endif
                </div>
                <p class="text-muted small mb-2">{{ $distribution->agent->store_name }} - Pesanan dengan Kode {{ $distribution->distribution_code }}</p>
                <div class="p-3 bg-light rounded-3 small">
                    <div class="row g-2">
                        <div class="col-sm-4"><strong>Tanggal Kirim:</strong> {{ \Carbon\Carbon::parse($distribution->departure_date)->translatedFormat('d F Y') }}</div>
                        <div class="col-sm-4"><strong>Driver Armada:</strong> {{ $distribution->driver_name }}</div>
                        <div class="col-sm-4"><strong>Nomor Kendaraan:</strong> {{ $distribution->vehicle_plate_number }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Distribusi Selesai / Penerimaan -->
        <div class="mb-5 position-relative">
            @php
                $isReceived = $distribution->status === 'delivered' && $distribution->receipt;
            @endphp
            <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $isReceived ? 'bg-success' : 'bg-secondary' }} text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                <i class="bi bi-calendar-check"></i>
            </span>
            <div class="ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold text-dark mb-0">4. Distribusi Selesai (Beras Sampai di Lokasi Toko)</h6>
                    @if($isReceived)
                        <span class="badge-status badge-success">Selesai</span>
                    @else
                        <span class="badge-status badge-warning">Menunggu</span>
                    @endif
                </div>
                <p class="text-muted small mb-2">{{ $distribution->agent->store_name }} - Pesanan dengan Kode {{ $distribution->distribution_code }}</p>
                @if($isReceived)
                    <div class="p-3 bg-light rounded-3 small border-start border-success border-3">
                        <div class="row g-2">
                            <div class="col-sm-4"><strong>Waktu Diterima:</strong> {{ \Carbon\Carbon::parse($distribution->receipt->received_date)->translatedFormat('d F Y H:i') }}</div>
                            <div class="col-sm-4"><strong>Kuantitas Riil:</strong> {{ number_format($distribution->receipt->received_quantity_kg, 0) }} kg</div>
                            <div class="col-sm-4"><strong>Kondisi Karung:</strong> {{ ucfirst(str_replace('_', ' ', $distribution->receipt->status)) }}</div>
                            <div class="col-12"><strong>Catatan:</strong> {{ $distribution->receipt->notes ?? 'Sesuai pesanan.' }}</div>
                        </div>
                    </div>
                @else
                    <div class="p-2 bg-light rounded text-muted small">
                        Beras belum dikonfirmasi sampai. <a href="{{ route('agent.receipts.show', $distribution->id) }}" class="fw-bold text-primary">Klik di sini untuk konfirmasi penerimaan</a> saat armada tiba.
                    </div>
                @endif
            </div>
        </div>

        <!-- Step 5: Evaluasi CSAT -->
        <div class="position-relative">
            @php
                $csat = $distribution->receipt?->csat;
            @endphp
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-warning text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                <i class="bi bi-star"></i>
            </span>
            <div class="ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">5. Lihat Penilaian Distribusi (CSAT)</h6>
                        <p class="text-muted small mb-0">{{ $distribution->agent->store_name }} - Pesanan dengan Kode {{ $distribution->distribution_code }}</p>
                    </div>
                    <div>
                        @if($csat)
                            <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-3 py-2 fw-bold">
                                <i class="bi bi-star-fill text-warning me-1"></i> Skor: {{ number_format($csat->total_score, 1) }} / 5.0
                            </span>
                        @elseif($isReceived)
                            <a href="{{ route('agent.csat.create', ['receipt_id' => $distribution->receipt->id]) }}" class="btn btn-sm btn-bulog-navy">
                                Isi Evaluasi CSAT
                            </a>
                        @else
                            <span class="badge bg-light text-muted border">Belum Tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

