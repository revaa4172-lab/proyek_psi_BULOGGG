@extends('layouts.admin')

@section('title', 'Traceability Beras & Verifikasi Integritas')
@section('page_title', 'Traceability Beras')
@section('page_subtitle', 'Penelusuran rantai pasok beras dari gudang BULOG hingga toko agen dan verifikasi HMAC-SHA256')

@section('content')
<div class="custom-card mb-4">
    <label class="form-label fw-bold text-dark mb-2"><i class="bi bi-search me-1 text-primary"></i> Lacak Riwayat Rantai Pasok Beras</label>
    <form action="{{ route('admin.traceability.index') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2">
        <div class="position-relative flex-grow-1">
            <i class="bi bi-upc-scan position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" name="code" class="form-control ps-5 py-2 rounded-3" placeholder="Masukkan Kode Distribusi (DST-...) atau Kode Batch (BTH-...)" value="{{ request('code') }}" required>
        </div>
        <button type="submit" class="btn btn-bulog-navy px-4"><i class="bi bi-search me-1"></i> Lacak Sekarang</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <h4 class="card-title mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Daftar Distribusi Terakhir</h4>
            <div class="table-responsive overflow-x-auto">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Kode DST</th>
                            <th>Toko Agen</th>
                            <th>Batch</th>
                            <th>Kuantitas</th>
                            <th>Status</th>
                            <th>Integritas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDistributions as $dist)
                        <tr>
                            <td class="fw-bold font-monospace">
                                <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="text-decoration-none text-primary">{{ $dist->kode_distribusi }}</a>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $dist->agen->nama_toko ?? '-' }}</div>
                                <small class="text-muted">{{ $dist->agen->kecamatan ?? '' }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span></td>
                            <td class="fw-bold">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                            <td><span class="badge bg-info-subtle text-info-emphasis border">{{ $dist->status }}</span></td>
                            <td>
                                @if($dist->isIntegrityValid())
                                    <span class="badge bg-success text-white"><i class="bi bi-shield-check me-1"></i>Valid</span>
                                @else
                                    <span class="badge bg-danger text-white"><i class="bi bi-shield-slash me-1"></i>Tidak valid (diduga berubah)</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="btn btn-sm btn-outline-primary">Lacak</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat distribusi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-3"><i class="bi bi-boxes me-2 text-primary"></i>Batch Beras Aktif</h4>
            <div class="list-group list-group-flush">
                @forelse($batches as $b)
                    <a href="{{ route('admin.traceability.track', $b->kode_batch) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-bold font-monospace text-dark">{{ $b->kode_batch }}</div>
                            <small class="text-muted">{{ $b->nama_produk }} &bull; Sisa: {{ number_format($b->stok_tersisa, 0, ',', '.') }} kg</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $b->distribusi_count }} Pengiriman</span>
                    </a>
                @empty
                    <div class="text-muted small py-3">Belum ada data batch beras.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
