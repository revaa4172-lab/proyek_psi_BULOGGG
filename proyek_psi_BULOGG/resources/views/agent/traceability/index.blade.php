@extends('layouts.agent')

@section('title', 'Traceability Beras')
@section('page_title', 'Traceability Rantai Pasok Beras')
@section('page_subtitle', 'Pelacakan asal usul beras BULOG, pengiriman armada, dan verifikasi segel keamanan digital')

@section('content')
<!-- Search Box Card (Mockup Gambar B.17) -->
<div class="custom-card mb-4">
    <label class="form-label fw-bold text-dark mb-2"><i class="bi bi-search me-1 text-primary"></i> Cari Kode Pengiriman atau Batch Beras</label>
    <form action="{{ route('agent.traceability.index') }}" method="GET" class="d-flex gap-2">
        <div class="position-relative flex-grow-1">
            <i class="bi bi-upc-scan position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text" name="code" class="form-control ps-5 py-2 rounded-3" placeholder="Masukkan nomor kode pengiriman (DST-...) atau batch (BTH-...)" value="{{ request('code') }}" required>
        </div>
        <button type="submit" class="btn btn-bulog-navy px-4">
            <i class="bi bi-search me-1"></i> Lacak
        </button>
    </form>
</div>

<!-- List of Distributions for this Agent -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Penyaluran ke Toko Anda</h4>
            <p class="card-subtitle mb-0">Klik pada salah satu pengiriman untuk melihat timeline lengkap dari gudang BULOG</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas (kg)</th>
                    <th>Tanggal Kirim</th>
                    <th>Status Pengiriman</th>
                    <th>Integritas Data</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributions as $dist)
                    @php
                        $isValid = $dist->isIntegrityValid();
                    @endphp
                    <tr>
                        <td class="fw-bold text-primary">{{ $dist->distribution_code }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span>
                            <div class="small text-muted">{{ $dist->riceBatch->product_name ?? 'Beras SPHP' }}</div>
                        </td>
                        <td class="fw-bold text-dark">{{ number_format($dist->quantity_kg, 0, ',', '.') }} kg</td>
                        <td>{{ $dist->departure_date ? \Carbon\Carbon::parse($dist->departure_date)->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            @if($dist->status === 'delivered')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-check-circle me-1"></i> Diterima</span>
                            @elseif($dist->status === 'in_transit')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info"><i class="bi bi-truck me-1"></i> Dalam Perjalanan</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($dist->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($isValid)
                                <span class="badge bg-success text-white"><i class="bi bi-shield-check"></i> Valid (HMAC)</span>
                            @else
                                <span class="badge bg-danger text-white"><i class="bi bi-shield-slash"></i> Rusak / Tampered</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('agent.traceability.track', $dist->distribution_code) }}" class="btn btn-sm btn-outline-info shadow-sm">
                                <i class="bi bi-diagram-3 me-1"></i> Lacak Riwayat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada riwayat distribusi beras untuk toko Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
