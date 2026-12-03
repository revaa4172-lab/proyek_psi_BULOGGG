@extends('layouts.admin')

@section('title', 'Traceability ' . $code)
@section('page_title', 'Perjalanan Rantai Pasok Beras')
@section('page_subtitle', 'Pelacakan riwayat distribusi end-to-end dan pembuktian segel kriptografi HMAC-SHA256')

@section('header_actions')
<a href="{{ route('admin.traceability.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pencarian
</a>
@endsection

@section('content')
<!-- Search Box Card -->
<div class="custom-card mb-4">
    <form action="{{ route('admin.traceability.index') }}" method="GET" class="d-flex gap-2">
        <div class="position-relative flex-grow-1">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" name="code" class="form-control ps-5 py-2 rounded-3" placeholder="Masukkan nomor distribusi (DST-...) atau batch (BTH-...)" value="{{ $code }}">
        </div>
        <button type="submit" class="btn btn-bulog-navy px-4">Lacak</button>
    </form>
</div>

@if($distribution)
    <!-- Header Card (Mockup Gambar B.8) -->
    <div class="custom-card mb-4">
        <div class="p-4 bg-light rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold fs-6 mb-2">{{ $distribution->distribution_code }}</span>
                <h3 class="fw-bold mb-1 text-dark">{{ $distribution->agent->store_name ?? 'Toko Agen Resmi' }}</h3>
                <div class="text-muted small">
                    <i class="bi bi-geo-alt"></i> {{ $distribution->agent->address ?? '' }}, Kec. {{ $distribution->agent->subdistrict ?? '' }}
                    &bull; <span class="badge bg-secondary bg-opacity-10 text-secondary border">Batch: {{ $distribution->riceBatch->batch_code ?? '-' }}</span>
                </div>
            </div>

            <div>
                @if($audit && $audit['overall_valid'])
                    <div class="badge-status badge-hmac-valid fs-6 py-2 px-3 shadow-sm">
                        <i class="bi bi-shield-check me-1 fs-5"></i> Integritas Data Valid (HMAC-SHA256)
                    </div>
                @else
                    <div class="badge-status badge-danger bg-danger text-white fs-6 py-2 px-3 shadow-sm">
                        <i class="bi bi-shield-slash me-1 fs-5"></i> PERINGATAN: Integritas Data Tidak Valid
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cryptographic Verification Details Card -->
    <div class="custom-card mb-4 border-primary">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title mb-0"><i class="bi bi-key-fill text-primary me-2"></i>Verifikasi Kriptografis Segel Digital</h5>
            <small class="text-muted">Algoritma: HMAC-SHA256</small>
        </div>
        <div class="row g-3 small">
            <div class="col-md-6">
                <div class="p-2 bg-light rounded border">
                    <span class="text-muted d-block mb-1">Hash Tercatat di Basis Data:</span>
                    <span class="font-monospace text-dark text-break fw-bold">{{ $distribution->hmac_hash ?? 'N/A' }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-2 bg-light rounded border">
                    <span class="text-muted d-block mb-1">Hash Rekalkulasi Real-Time:</span>
                    <span class="font-monospace {{ ($audit && $audit['distribution_valid']) ? 'text-success' : 'text-danger' }} text-break fw-bold">
                        {{ $audit['calculated_distribution_hash'] ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4-Stage Traceability Timeline (Mockup Gambar B.8) -->
    <div class="custom-card">
        <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Perjalanan Distribusi Rantai Pasok</h4>

        <div class="position-relative ps-4 ms-3 border-start border-3 border-primary-subtle py-2">
            
            <!-- Step 1: Penerimaan Beras di Gudang BULOG -->
            <div class="mb-5 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                    <i class="bi bi-building-check"></i>
                </span>
                <div class="ms-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold text-dark mb-0">1. Penerimaan Beras di Gudang BULOG</h5>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Selesai</span>
                    </div>
                    <p class="text-muted small mb-2">Beras hasil serap panen diterima dan diinspeksi kualitasnya di Gudang BULOG Parepare</p>
                    <div class="p-3 bg-light rounded-3">
                        <div class="row g-2 small">
                            <div class="col-sm-3"><strong>Nomor Batch:</strong> {{ $distribution->riceBatch->batch_code }}</div>
                            <div class="col-sm-3"><strong>Jenis/Produk:</strong> {{ $distribution->riceBatch->product_name }}</div>
                            <div class="col-sm-3"><strong>Kadar Air:</strong> {{ $distribution->riceBatch->moisture_content_pct }}%</div>
                            <div class="col-sm-3"><strong>Kualitas:</strong> {{ $distribution->riceBatch->quality_grade }}</div>
                            <div class="col-sm-6"><strong>Mitra/Petani Pemasok:</strong> {{ $distribution->riceBatch->supplier_source ?? 'Mitra Pengadaan BULOG Wilayah Ajatappareng' }}</div>
                            <div class="col-sm-6"><strong>Tanggal Masuk:</strong> {{ $distribution->riceBatch->received_date ? \Carbon\Carbon::parse($distribution->riceBatch->received_date)->translatedFormat('d F Y') : '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Alokasi & Penetapan Kuota SPK -->
            <div class="mb-5 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                    <i class="bi bi-calculator"></i>
                </span>
                <div class="ms-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold text-dark mb-0">2. Alokasi Kuota & Verifikasi SPK (ROC + MOORA)</h5>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Selesai</span>
                    </div>
                    <p class="text-muted small mb-2">Permohonan kuota beras agen dianalisis melalui pembobotan ROC dan optimasi alokasi MOORA</p>
                    <div class="p-3 bg-light rounded-3">
                        <div class="row g-2 small">
                            <div class="col-sm-4"><strong>Nomor Permohonan:</strong> {{ $distribution->application->application_number ?? '-' }}</div>
                            <div class="col-sm-4"><strong>Kebutuhan Diajukan:</strong> {{ number_format($distribution->application->quantity_requested_kg ?? 0, 0) }} kg</div>
                            <div class="col-sm-4"><strong>Kuota Disetujui:</strong> <span class="text-primary fw-bold">{{ number_format($distribution->application->approved_quota_kg ?? 0, 0) }} kg</span></div>
                            <div class="col-12 text-muted"><strong>Catatan Verifikasi:</strong> {{ $distribution->application->verification_notes ?? 'Sesuai rekomendasi kuota proporsional MOORA.' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Pengeluaran Gudang & Pengiriman Distribusi -->
            <div class="mb-5 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-info text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                    <i class="bi bi-truck"></i>
                </span>
                <div class="ms-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold text-dark mb-0">3. Pengeluaran Gudang & Pengiriman Distribusi</h5>
                        @if($distribution->status === 'delivered')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Selesai</span>
                        @elseif($distribution->status === 'in_transit')
                            <span class="badge bg-info bg-opacity-10 text-info border border-info">Dalam Perjalanan</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Diproses</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-2">Beras dimuat ke armada pengangkut dan diberangkatkan menuju alamat toko agen</p>
                    <div class="p-3 bg-light rounded-3">
                        <div class="row g-2 small">
                            <div class="col-sm-4"><strong>Kode Surat Jalan:</strong> {{ $distribution->distribution_code }}</div>
                            <div class="col-sm-4"><strong>Jumlah Dikirim:</strong> <span class="fw-bold">{{ number_format($distribution->quantity_kg, 0) }} kg</span></div>
                            <div class="col-sm-4"><strong>Tanggal Berangkat:</strong> {{ \Carbon\Carbon::parse($distribution->departure_date)->translatedFormat('d F Y') }}</div>
                            <div class="col-sm-4"><strong>Nama Driver:</strong> {{ $distribution->driver_name }}</div>
                            <div class="col-sm-4"><strong>Nomor Plat Armada:</strong> <span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ $distribution->vehicle_plate_number }}</span></div>
                            <div class="col-sm-4"><strong>Petugas Pengirim:</strong> {{ $distribution->createdBy->name ?? 'Admin Gudang BULOG' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Penerimaan Fisik di Toko / Agen -->
            <div class="mb-5 position-relative">
                @php
                    $isReceived = $distribution->status === 'delivered' && $distribution->receipt;
                @endphp
                <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $isReceived ? 'bg-success' : 'bg-secondary' }} text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                    <i class="bi bi-shop"></i>
                </span>
                <div class="ms-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold text-dark mb-0">4. Penerimaan Fisik di Toko / Agen Resmi</h5>
                        @if($isReceived)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success">Diterima & Ditandatangani</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border">Menunggu Kedatangan</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-2">Pemeriksaan fisik kuantitas beras, kondisi karung, dan konfirmasi berita acara penerimaan</p>
                    
                    @if($isReceived)
                        <div class="p-3 bg-light rounded-3 border-start border-success border-3">
                            <div class="row g-2 small">
                                <div class="col-sm-4"><strong>Waktu Terima Aktual:</strong> {{ \Carbon\Carbon::parse($distribution->receipt->received_date)->translatedFormat('d F Y H:i') }}</div>
                                <div class="col-sm-4"><strong>Kuantitas Riil Diterima:</strong> <span class="fw-bold text-success">{{ number_format($distribution->receipt->received_quantity_kg, 0) }} kg</span></div>
                                <div class="col-sm-4"><strong>Kondisi Kemasan:</strong> {{ ucfirst(str_replace('_', ' ', $distribution->receipt->status)) }}</div>
                                <div class="col-12"><strong>Catatan Agen:</strong> {{ $distribution->receipt->notes ?? 'Kemasan karung utuh dan beras dalam kondisi prima.' }}</div>
                                <div class="col-12">
                                    <strong>HMAC Tanda Terima:</strong> 
                                    <span class="font-monospace text-dark text-break">{{ $distribution->receipt->hmac_hash }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-3 bg-light rounded-3 text-muted small">
                            <i class="bi bi-clock me-1"></i> Beras saat ini sedang dalam perjalanan atau menunggu konfirmasi fisik oleh pemilik toko <strong>{{ $distribution->agent->store_name }}</strong>.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Step 5: Survei Kepuasan Layanan CSAT -->
            <div class="position-relative">
                @php
                    $csat = $distribution->receipt?->csat;
                @endphp
                <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $csat ? 'bg-warning' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; left: -18px !important;">
                    <i class="bi bi-star-fill text-{{ $csat ? 'white' : 'muted' }}"></i>
                </span>
                <div class="ms-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold text-dark mb-0">5. Evaluasi Kepuasan Layanan (CSAT)</h5>
                        @if($csat)
                            <span class="badge bg-warning bg-opacity-25 text-dark border border-warning">
                                <i class="bi bi-star-fill text-warning me-1"></i> Skor: {{ number_format($csat->total_score, 2) }} / 5.0
                            </span>
                        @else
                            <span class="badge bg-light text-muted border">Belum Diisi</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-2">Penilaian kualitas layanan pengiriman, ketepatan kuantitas, dan kepuasan mitra toko resmi</p>

                    @if($csat)
                        <div class="p-3 bg-light rounded-3">
                            <div class="row g-2 small">
                                <div class="col-sm-3">Ketepatan Waktu: <strong>{{ $csat->score_timeliness }}/5</strong></div>
                                <div class="col-sm-3">Kesesuaian Kuantitas: <strong>{{ $csat->score_quantity_accuracy }}/5</strong></div>
                                <div class="col-sm-3">Kualitas Beras: <strong>{{ $csat->score_quality }}/5</strong></div>
                                <div class="col-sm-3">Pelayanan Petugas: <strong>{{ $csat->score_service }}/5</strong></div>
                                <div class="col-12 mt-1"><strong>Ulasan Mitra:</strong> "{{ $csat->comments ?? '-' }}"</div>
                            </div>
                        </div>
                    @else
                        <div class="p-3 bg-light rounded-3 text-muted small">
                            Survei CSAT akan diisi oleh agen setelah proses penerimaan beras selesai dikonfirmasi.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@elseif($batch)
    <!-- If searched by batch code -->
    <div class="custom-card mb-4">
        <h4 class="card-title mb-2">Informasi Batch Beras: {{ $batch->batch_code }}</h4>
        <div class="p-3 bg-light rounded mb-3">
            <div class="row g-2 small">
                <div class="col-md-3"><strong>Produk:</strong> {{ $batch->product_name }}</div>
                <div class="col-md-3"><strong>Kadar Air:</strong> {{ $batch->moisture_content_pct }}%</div>
                <div class="col-md-3"><strong>Total Stok Awal:</strong> {{ number_format($batch->initial_quantity_kg, 0) }} kg</div>
                <div class="col-md-3"><strong>Sisa Stok Gudang:</strong> {{ number_format($batch->remaining_quantity_kg, 0) }} kg</div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Riwayat Penyaluran dari Batch Ini ({{ $batchDistributions->count() }} Pengiriman)</h5>
        <div class="table-responsive">
            <table class="custom-table align-middle">
                <thead>
                    <tr>
                        <th>Kode DST</th>
                        <th>Toko Agen</th>
                        <th>Kuantitas</th>
                        <th>Driver & Plat</th>
                        <th>Tanggal Berangkat</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batchDistributions as $dist)
                        <tr>
                            <td class="fw-bold text-primary">{{ $dist->distribution_code }}</td>
                            <td>{{ $dist->agent->store_name ?? '-' }}</td>
                            <td class="fw-bold">{{ number_format($dist->quantity_kg, 0) }} kg</td>
                            <td>{{ $dist->driver_name }} ({{ $dist->vehicle_plate_number }})</td>
                            <td>{{ \Carbon\Carbon::parse($dist->departure_date)->translatedFormat('d M Y') }}</td>
                            <td><span class="badge bg-primary">{{ ucfirst($dist->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="btn btn-sm btn-primary">Lacak DST</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

