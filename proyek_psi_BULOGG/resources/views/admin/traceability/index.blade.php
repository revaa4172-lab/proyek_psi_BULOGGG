@extends('layouts.admin')

@section('title', 'Traceability Beras & Verifikasi Integritas')
@section('page_title', 'Traceability Beras')
@section('page_subtitle', 'Penelusuran rantai pasok beras dari gudang BULOG hingga toko agen dan verifikasi HMAC-SHA256')

@section('content')
<!-- Search Box Card (Mockup Gambar B.8) -->
<div class="custom-card mb-4">
    <label class="form-label fw-bold text-dark mb-2"><i class="bi bi-search me-1 text-primary"></i> Lacak Riwayat Rantai Pasok Beras</label>
    <form action="{{ route('admin.traceability.index') }}" method="GET" class="d-flex gap-2">
        <div class="position-relative flex-grow-1">
            <i class="bi bi-upc-scan position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" name="code" class="form-control ps-5 py-2 rounded-3" placeholder="Masukkan Kode Distribusi (DST-...) atau Kode Batch (BTH-...)" value="{{ request('code') }}" required>
        </div>
        <button type="submit" class="btn btn-bulog-navy px-4">
            <i class="bi bi-search me-1"></i> Lacak Sekarang
        </button>
    </form>
</div>

<!-- Recent Distributions to Track -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Daftar Distribusi Terakhir</h4>
                <small class="text-muted">Pilih pengiriman untuk melihat timeline riwayat lengkap</small>
            </div>

            <div class="table-responsive">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Kode DST</th>
                            <th>Toko Agen</th>
                            <th>Batch Beras</th>
                            <th>Kuantitas</th>
                            <th>Status Pengiriman</th>
                            <th>Integritas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDistributions as $dist)
                            @php
                                $isValid = $dist->isIntegrityValid();
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="text-decoration-none text-primary">
                                        {{ $dist->distribution_code }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $dist->agent->store_name ?? '-' }}</div>
                                    <small class="text-muted">{{ $dist->agent->subdistrict ?? '-' }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span></td>
                                <td class="fw-bold">{{ number_format($dist->quantity_kg, 0, ',', '.') }} kg</td>
                                <td>
                                    @if($dist->status === 'delivered')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Diterima</span>
                                    @elseif($dist->status === 'in_transit')
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">Dalam Perjalanan</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($dist->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isValid)
                                        <span class="badge bg-success text-white"><i class="bi bi-shield-check"></i> Valid</span>
                                    @else
                                        <span class="badge bg-danger text-white"><i class="bi bi-shield-slash"></i> Tampered</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-diagram-3 me-1"></i> Lacak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat distribusi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Batch Quick Tracking -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-3"><i class="bi bi-boxes me-2 text-primary"></i>Batch Beras Aktif</h4>
            <div class="list-group list-group-flush">
                @forelse($batches as $b)
                    <a href="{{ route('admin.traceability.track', $b->batch_code) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold text-dark">{{ $b->batch_code }}</div>
                            <small class="text-muted">{{ $b->product_name }} &bull; Sisa: {{ number_format($b->remaining_quantity_kg, 0) }} kg</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $b->distributions_count }} Pengiriman</span>
                    </a>
                @empty
                    <div class="text-muted small py-3">Belum ada data batch beras.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
