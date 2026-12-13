@extends('layouts.agent')

@section('title', 'Traceability ' . $code)
@section('page_title', 'Perjalanan Rantai Pasok Beras')
@section('page_subtitle', 'Penelusuran transparan batch beras BULOG, pengiriman armada, dokumentasi, dan integritas HMAC-SHA256')

@section('header_actions')
<a href="{{ route('agent.traceability.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
</a>
@endsection

@section('content')
<div class="custom-card mb-4">
    <div class="p-4 bg-light rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">{{ $distribution->agen->nama_toko ?? '-' }}</h4>
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="badge bg-primary-subtle text-primary fw-bold font-monospace">{{ $distribution->kode_distribusi }}</span>
                <span class="badge bg-secondary-subtle text-secondary font-monospace">Batch: {{ $distribution->batchBeras->kode_batch ?? '-' }}</span>
            </div>
        </div>
        <div>
            @if($audit && $audit['overall_valid'])
                <span class="badge-status badge-hmac-valid fs-6 py-2 px-3 shadow-sm">
                    <i class="bi bi-shield-check me-1"></i> Integritas: Valid (HMAC-SHA256)
                </span>
            @else
                <span class="badge-status badge-hmac-invalid fs-6 py-2 px-3 shadow-sm">
                    <i class="bi bi-shield-slash me-1"></i> Integritas: Tidak valid (diduga berubah)
                </span>
            @endif
        </div>
    </div>
</div>

<div class="custom-card">
    <div class="position-relative ps-4 ms-3 border-start border-3 border-primary-subtle py-2">
        <div class="mb-4 position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-building-check"></i></span>
            <div class="ms-3">
                <h6 class="fw-bold text-dark mb-1">1. Batch Beras Gudang Perum BULOG Parepare</h6>
                <div class="p-3 bg-light rounded-3 small">
                    <strong>Batch:</strong> {{ $distribution->batchBeras->kode_batch ?? '-' }} &bull;
                    <strong>Produk:</strong> {{ $distribution->batchBeras->nama_produk ?? '-' }} &bull;
                    <strong>Kadar Air:</strong> {{ $distribution->batchBeras->kadar_air_persen ?? '-' }}%
                </div>
            </div>
        </div>

        <div class="mb-4 position-relative">
            <span class="position-absolute top-0 start-0 translate-middle p-2 bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-truck"></i></span>
            <div class="ms-3">
                <h6 class="fw-bold text-dark mb-1">2. Pengiriman Armada ({{ $distribution->status }})</h6>
                <div class="p-3 bg-light rounded-3 small">
                    <strong>Kuantitas:</strong> {{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg &bull;
                    <strong>Tanggal:</strong> {{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : '-' }} &bull;
                    <strong>Supir:</strong> {{ $distribution->nama_supir ?? '-' }} ({{ $distribution->plat_kendaraan ?? '-' }})
                </div>
            </div>
        </div>

        <div class="mb-4 position-relative">
            @php $adaTerima = $distribution->sudahDikonfirmasiLengkap(); @endphp
            <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $adaTerima ? 'bg-success' : 'bg-secondary' }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-check2-circle"></i></span>
            <div class="ms-3">
                <h6 class="fw-bold text-dark mb-1">3. Penerimaan &amp; Dokumentasi Pesanan</h6>
                @if($adaTerima)
                    <div class="p-3 bg-light rounded-3 small border-start border-success border-3">
                        <div><strong>Diterima:</strong> {{ number_format($distribution->penerimaan?->jumlah_diterima ?? 0, 0, ',', '.') }} kg ({{ $distribution->penerimaan?->status ?? $distribution->status }}) pada {{ $distribution->penerimaan?->tanggal_terima ? $distribution->penerimaan->tanggal_terima->translatedFormat('d F Y H:i') : '-' }}</div>
                        @if($distribution->dokumentasi)
                            <div class="mt-2"><strong>Dokumentasi:</strong> {{ $distribution->dokumentasi->keterangan_dokumentasi }}</div>
                        @endif
                    </div>
                @elseif($distribution->status === 'Ditolak')
                    <div class="p-3 bg-light rounded-3 small text-danger">
                        Distribusi berstatus <strong>Ditolak</strong>.
                    </div>
                @else
                    <div class="p-3 bg-light rounded-3 small text-muted">
                        Belum dikonfirmasi lengkap (menunggu dokumentasi &amp; penilaian CSAT).
                        <a href="{{ route('agent.receipts.show', $distribution->id_distribusi) }}" class="fw-bold">Klik untuk Dokumentasi, CSAT &amp; Konfirmasi Pesanan</a>.
                    </div>
                @endif
            </div>
        </div>

        <div class="position-relative">
            @php $csat = $distribution->csat; @endphp
            <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $csat ? 'bg-warning text-white' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-star-fill"></i></span>
            <div class="ms-3">
                <h6 class="fw-bold text-dark mb-1">4. Penilaian Layanan CSAT</h6>
                @if($csat)
                    <div class="p-3 bg-light rounded-3 small">
                        <strong class="text-warning">Skor Rata-Rata: {{ number_format($csat->skor_rata_rata, 2, ',', '.') }} / 5,00</strong>
                        <div class="fst-italic text-muted mt-1">"{{ $csat->ulasan ?: '-' }}"</div>
                    </div>
                @else
                    <div class="p-3 bg-light rounded-3 small text-muted">Akan terisi otomatis saat konfirmasi pesanan.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
