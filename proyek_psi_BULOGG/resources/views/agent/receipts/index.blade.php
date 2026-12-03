@extends('layouts.agent')

@section('title', 'Konfirmasi Penerimaan Beras')
@section('page_title', 'Konfirmasi Penerimaan Beras')
@section('page_subtitle', 'Pencatatan tanda terima pengiriman beras SPHP dan verifikasi fisik gudang toko')

@section('content')
<!-- Metric Cards (Mockup Gambar B.15) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div class="stat-value text-warning">{{ $pendingReceipts->count() }}</div>
                <div class="stat-label">Menunggu Konfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="stat-value text-success">{{ $completedReceipts->count() }}</div>
                <div class="stat-label">Pengiriman Diterima</div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div class="stat-value text-primary">{{ number_format($totalReceivedKg, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">kg</span></div>
                <div class="stat-label">Total Beras Diterima</div>
            </div>
        </div>
    </div>
</div>

<!-- Section 1: Pending Confirmations -->
<div class="custom-card mb-4 border-start border-warning border-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title text-warning-emphasis mb-1"><i class="bi bi-truck me-2"></i>Pengiriman Dalam Perjalanan / Menunggu Konfirmasi</h4>
            <p class="card-subtitle mb-0">Silakan periksa muatan fisik saat armada tiba, lalu lakukan konfirmasi penerimaan di bawah ini</p>
        </div>
        <span class="badge bg-warning text-dark">{{ $pendingReceipts->count() }} Menunggu</span>
    </div>

    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas Kirim</th>
                    <th>Driver & Armada</th>
                    <th>Tgl Berangkat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingReceipts as $dist)
                    <tr>
                        <td class="fw-bold text-primary">{{ $dist->distribution_code }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span>
                            <div class="small text-muted">{{ $dist->riceBatch->product_name ?? 'Beras SPHP' }}</div>
                        </td>
                        <td class="fw-bold fs-6 text-dark">{{ number_format($dist->quantity_kg, 0, ',', '.') }} kg</td>
                        <td>
                            <div class="fw-medium text-dark"><i class="bi bi-person"></i> {{ $dist->driver_name ?? '-' }}</div>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ $dist->vehicle_plate_number ?? '-' }}</span>
                        </td>
                        <td>{{ $dist->departure_date ? \Carbon\Carbon::parse($dist->departure_date)->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                <i class="bi bi-truck me-1"></i> Dalam Pengiriman
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('agent.receipts.show', $dist->id) }}" class="btn btn-sm btn-bulog-navy shadow-sm">
                                <i class="bi bi-clipboard-check me-1"></i> Konfirmasi Penerimaan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-check-circle fs-3 text-success d-block mb-1"></i>
                            Tidak ada pengiriman beras yang sedang dalam perjalanan menuju toko Anda saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Section 2: Completed Receipts History -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pengiriman yang Telah Diterima</h4>
            <p class="card-subtitle mb-0">Catatan riil penerimaan fisik dan umpan balik kepuasan layanan BULOG (CSAT)</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas Diterima</th>
                    <th>Tgl Terima Fisik</th>
                    <th>Kondisi Fisik</th>
                    <th>Integritas HMAC</th>
                    <th>Survei CSAT</th>
                    <th class="text-end">Traceability</th>
                </tr>
            </thead>
            <tbody>
                @forelse($completedReceipts as $dist)
                    @php
                        $receipt = $dist->receipt;
                    @endphp
                    <tr>
                        <td class="fw-bold text-primary">{{ $dist->distribution_code }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span>
                        </td>
                        <td class="fw-bold text-success">{{ number_format($receipt->received_quantity_kg ?? $dist->quantity_kg, 0, ',', '.') }} kg</td>
                        <td>{{ $receipt && $receipt->received_date ? \Carbon\Carbon::parse($receipt->received_date)->translatedFormat('d M Y H:i') : '-' }}</td>
                        <td>
                            @if($receipt)
                                @if($receipt->status === 'full_received')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Lengkap & Utuh</span>
                                @elseif($receipt->status === 'partial_received')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Diterima Sebagian</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Ada Kerusakan</span>
                                @endif
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($dist->isIntegrityValid())
                                <span class="badge bg-success text-white"><i class="bi bi-shield-check"></i> Valid</span>
                            @else
                                <span class="badge bg-danger text-white"><i class="bi bi-shield-slash"></i> Tampered</span>
                            @endif
                        </td>
                        <td>
                            @if($receipt && $receipt->csat)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                    <i class="bi bi-star-fill text-warning me-1"></i> Skor: {{ number_format($receipt->csat->total_score, 1) }}
                                </span>
                            @elseif($receipt)
                                <a href="{{ route('agent.csat.create', ['receipt_id' => $receipt->id]) }}" class="btn btn-xs btn-outline-warning text-dark fw-medium">
                                    <i class="bi bi-pencil-square"></i> Isi CSAT
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('agent.traceability.track', $dist->distribution_code) }}" class="btn btn-sm btn-outline-info" title="Lacak Rantai Pasok">
                                <i class="bi bi-diagram-3"></i> Lacak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Belum ada riwayat penerimaan beras yang tercatat selesai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
