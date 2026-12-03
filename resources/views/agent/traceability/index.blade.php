@extends('layouts.agent')

@section('title', 'Traceability Beras')
@section('page_title', 'Traceability Rantai Pasok Beras')
@section('page_subtitle', 'Pelacakan asal usul batch beras BULOG, pengiriman armada, dan verifikasi integritas HMAC-SHA256')

@section('content')
<div class="custom-card mb-4">
    <label class="form-label fw-bold text-dark mb-2"><i class="bi bi-search me-1 text-primary"></i> Cari Kode Distribusi atau Batch Beras</label>
    <form action="{{ route('agent.traceability.index') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2">
        <input type="text" name="code" class="form-control" placeholder="Masukkan kode distribusi (DST-...) atau kode batch (BTH-...)" value="{{ request('code') }}" required>
        <button type="submit" class="btn btn-bulog-navy px-4">Lacak</button>
    </form>
</div>

<div class="custom-card">
    <h4 class="card-title mb-3">Riwayat Penyaluran ke Toko Anda</h4>
    <div class="table-responsive overflow-x-auto">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas</th>
                    <th>Tanggal Distribusi</th>
                    <th>Status</th>
                    <th>Integritas HMAC</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributions as $dist)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $dist->kode_distribusi }}</td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span></td>
                        <td class="fw-bold">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                        <td>{{ $dist->tanggal_distribusi ? $dist->tanggal_distribusi->translatedFormat('d M Y') : '-' }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis border">{{ $dist->status }}</span></td>
                        <td>
                            @if($dist->isIntegrityValid())
                                <span class="badge bg-success text-white"><i class="bi bi-shield-check me-1"></i>Valid</span>
                            @else
                                <span class="badge bg-danger text-white"><i class="bi bi-shield-slash me-1"></i>Tidak valid (diduga berubah)</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('agent.traceability.track', $dist->kode_distribusi) }}" class="btn btn-sm btn-outline-info">Lacak Riwayat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat distribusi untuk toko Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
