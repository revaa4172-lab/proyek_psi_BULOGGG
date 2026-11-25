@extends('layouts.agent')

@section('title', 'Konfirmasi Penerimaan Beras')
@section('page_title', 'Konfirmasi Penerimaan Beras')
@section('page_subtitle', 'Lengkapi dokumentasi bukti foto/video dan penilaian CSAT sebelum menyelesaikan konfirmasi pesanan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Menunggu Konfirmasi (Dikirim)</div>
                <div class="stat-value text-warning">{{ $pendingReceipts->count() }}</div>
            </div>
            <div class="stat-icon-wrapper bg-warning-subtle text-warning"><i class="bi bi-clock-history"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pesanan Diterima</div>
                <div class="stat-value text-success">{{ $completedReceipts->count() }}</div>
            </div>
            <div class="stat-icon-wrapper bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Beras Diterima</div>
                <div class="stat-value text-primary">{{ number_format($totalReceivedKg, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">kg</span></div>
            </div>
            <div class="stat-icon-wrapper bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
</div>

<!-- Pengiriman Berstatus Dikirim -->
<div class="custom-card mb-4 border-start border-warning border-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title text-warning-emphasis mb-1"><i class="bi bi-truck me-2"></i>Pengiriman Berstatus Dikirim (Menunggu Konfirmasi)</h4>
            <p class="card-subtitle mb-0">Klik <strong>Konfirmasi Pesanan</strong> untuk mengunggah foto/video bukti, menilai CSAT, dan menyelesaikan penerimaan</p>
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
                    <th>Supir &amp; Plat</th>
                    <th>Tgl Distribusi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingReceipts as $dist)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $dist->kode_distribusi }}</td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span>
                            <div class="small text-muted">{{ $dist->batchBeras->nama_produk ?? '' }}</div>
                        </td>
                        <td class="fw-bold">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                        <td>
                            <div>{{ $dist->nama_supir ?? '-' }}</div>
                            <span class="badge bg-secondary-subtle text-secondary border">{{ $dist->plat_kendaraan ?? '-' }}</span>
                        </td>
                        <td>{{ $dist->tanggal_distribusi ? $dist->tanggal_distribusi->translatedFormat('d M Y') : '-' }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Dikirim</span></td>
                        <td class="text-end">
                            <a href="{{ route('agent.receipts.show', $dist->id_distribusi) }}" class="btn btn-sm btn-bulog-navy shadow-sm">
                                <i class="bi bi-camera me-1"></i> Dokumentasi &amp; Konfirmasi Pesanan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-check-circle fs-3 text-success d-block mb-1"></i>
                            Tidak ada pengiriman berstatus Dikirim yang menunggu konfirmasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Selesai -->
<div class="custom-card">
    <h4 class="card-title mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pesanan yang Telah Dikonfirmasi</h4>
    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch</th>
                    <th>Jumlah Diterima</th>
                    <th>Tgl Terima</th>
                    <th>Status</th>
                    <th>Integritas HMAC</th>
                    <th>Dokumentasi &amp; CSAT</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($completedReceipts as $dist)
                    @php $rec = $dist->penerimaan; @endphp
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $dist->kode_distribusi }}</td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span></td>
                        <td class="fw-bold text-success">{{ number_format($rec->jumlah_diterima ?? $dist->jumlah_kg, 0, ',', '.') }} kg</td>
                        <td>{{ $rec && $rec->tanggal_terima ? $rec->tanggal_terima->translatedFormat('d M Y H:i') : '-' }}</td>
                        <td><span class="badge bg-success-subtle text-success border">{{ $dist->status }}</span></td>
                        <td>
                            @if($dist->isIntegrityValid())
                                <span class="badge bg-success text-white"><i class="bi bi-shield-check me-1"></i>Valid</span>
                            @else
                                <span class="badge bg-danger text-white"><i class="bi bi-shield-slash me-1"></i>Tidak valid (diduga berubah)</span>
                            @endif
                        </td>
                        <td>
                            @if($dist->csat)
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                                    <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($dist->csat->skor_rata_rata, 2, ',', '.') }}
                                </span>
                            @endif
                            @if($dist->dokumentasi)
                                <span class="badge bg-info-subtle text-info-emphasis border">{{ strtoupper($dist->dokumentasi->tipe_media) }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('agent.receipts.show', $dist->id_distribusi) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <a href="{{ route('agent.traceability.track', $dist->kode_distribusi) }}" class="btn btn-sm btn-outline-info">Lacak</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat pesanan selesai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
