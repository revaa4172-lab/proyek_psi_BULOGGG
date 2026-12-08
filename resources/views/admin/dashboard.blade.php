@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif Admin')
@section('page_title', 'Dashboard Admin BULOG')
@section('page_subtitle', 'Sistem Informasi Traceability Distribusi Beras Perum BULOG Kantor Cabang Parepare')

@section('header_actions')
@if(auth()->user()->memilikiHakAkses('admin.spk_detail'))
    <a href="{{ route('admin.spk.detail') }}" class="btn btn-outline-primary">
        <i class="bi bi-calculator me-1"></i> Detail ROC-MOORA
    </a>
@endif
@if(auth()->user()->memilikiHakAkses('admin.distribusi'))
    <a href="{{ route('admin.distributions.index') }}" class="btn btn-bulog-navy shadow-sm">
        <i class="bi bi-truck me-1"></i> Penyaluran Beras
    </a>
@endif
@endsection

@section('content')
<!-- Kartu Ringkasan Utama -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Agen dan Toko Resmi</div>
                <div class="stat-sub">Status Aktif: {{ $stats['active_agents'] }}</div>
                <div class="stat-value text-dark">{{ $stats['total_agents'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-shop-window"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pengajuan Baru</div>
                <div class="stat-sub">Status: Diajukan</div>
                <div class="stat-value text-warning">{{ $stats['new_applications'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-file-earmark-check-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Distribusi Dikirim</div>
                <div class="stat-sub">Selesai diterima: {{ $stats['completed_distributions'] }}</div>
                <div class="stat-value text-primary">{{ $stats['active_distributions'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #ede9fe; color: #7c3aed;">
                <i class="bi bi-truck"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Indeks Kepuasan (CSAT)</div>
                <div class="stat-sub">Rata-rata: {{ number_format($stats['csat_average'], 2, ',', '.') }} / 5,00</div>
                <div class="stat-value text-success">{{ number_format($stats['csat_percentage'], 1, ',', '.') }}%</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-star-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Banner Stok Gudang -->
<div class="custom-card mb-4 bg-light border-0 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="p-3 bg-white rounded-3 shadow-xs text-primary fs-3">
                <i class="bi bi-boxes"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-1">Stok Beras Tersedia di Gudang BULOG Parepare</h5>
                <p class="text-muted small mb-0">{{ $stats['active_batches'] }} Batch Beras Aktif siap disalurkan ke mitra toko resmi</p>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-baseline gap-2 me-md-2">
                <span class="fs-2 fw-bold text-primary">{{ number_format($stats['total_stock_kg'], 0, ',', '.') }}</span>
                <span class="fs-6 text-muted fw-semibold">kg beras</span>
            </div>
            @if(auth()->user()->memilikiHakAkses('admin.batch'))
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalQuickRestockDashboard">
                        <i class="bi bi-plus-circle me-1"></i> + Tambah Stok
                    </button>
                    <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-outline-primary">Kelola Batch &raquo;</a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Baris Tengah -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-6">
        <div class="custom-card h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h3 class="card-title mb-0">Status Alur Distribusi Beras</h3>
                @if(auth()->user()->memilikiHakAkses('admin.distribusi'))
                    <a href="{{ route('admin.distributions.index') }}" class="small text-decoration-none">Kelola &raquo;</a>
                @endif
            </div>
            <p class="card-subtitle">Perkembangan verifikasi pengajuan hingga penyaluran beras SPHP</p>

            <div class="d-flex flex-column gap-3 mt-4">
                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Pengajuan Menunggu Verifikasi (Diajukan)</span>
                        <span class="text-warning">{{ $stats['new_applications'] }} pengajuan</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-warning" style="width: {{ $stats['total_agents'] > 0 ? min(100, ($stats['new_applications'] / max(1, $stats['total_agents'])) * 100) : 0 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Pengajuan Siap Dihitung ROC-MOORA (Diverifikasi)</span>
                        <span class="text-info">{{ $stats['verified_applications'] }} pengajuan</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-info" style="width: {{ $stats['total_agents'] > 0 ? min(100, ($stats['verified_applications'] / max(1, $stats['total_agents'])) * 100) : 0 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Sedang Dalam Pengiriman (Dikirim)</span>
                        <span class="text-primary">{{ $stats['in_transit_count'] }} pengiriman</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-primary" style="width: {{ ($stats['completed_distributions'] + $stats['in_transit_count']) > 0 ? min(100, ($stats['in_transit_count'] / ($stats['completed_distributions'] + $stats['in_transit_count'])) * 100) : 0 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Selesai Diterima Agen (Diterima / Diterima sebagian)</span>
                        <span class="text-success">{{ $stats['completed_distributions'] }} penyaluran</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-success" style="width: {{ ($stats['completed_distributions'] + $stats['in_transit_count']) > 0 ? min(100, ($stats['completed_distributions'] / ($stats['completed_distributions'] + $stats['in_transit_count'])) * 100) : 0 }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="custom-card h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h3 class="card-title mb-0">Pengajuan Perlu Verifikasi</h3>
                @if(auth()->user()->memilikiHakAkses('admin.pengajuan'))
                    <a href="{{ route('admin.applications.index') }}" class="small text-decoration-none">Lihat Semua &raquo;</a>
                @endif
            </div>
            <p class="card-subtitle">Pengajuan kebutuhan beras berstatus <strong>Diajukan</strong></p>

            <div class="table-responsive overflow-x-auto mt-3">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>No. Pengajuan</th>
                            <th>Toko Agen</th>
                            <th>Kebutuhan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($needActionApplications as $app)
                            <tr>
                                <td class="fw-bold font-monospace text-primary">{{ $app->nomor_pengajuan }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $app->agen->nama_toko ?? '-' }}</div>
                                    <small class="text-muted"><i class="bi bi-geo-alt"></i> Kec. {{ $app->agen->kecamatan ?? 'Parepare' }}</small>
                                </td>
                                <td class="fw-bold text-nowrap">{{ number_format($app->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</td>
                                <td class="text-end">
                                    @if(auth()->user()->memilikiHakAkses('admin.pengajuan'))
                                        <a href="{{ route('admin.applications.show', $app->id_pengajuan) }}" class="btn btn-sm btn-outline-primary">Periksa</a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">
                                    <i class="bi bi-check2-circle text-success me-1"></i> Tidak ada pengajuan berstatus Diajukan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Distribusi Terbaru -->
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div>
            <h3 class="card-title mb-0">Riwayat Penyaluran Terakhir</h3>
            <p class="card-subtitle mb-0">Pemantauan surat jalan dan status pengiriman beras SPHP ke mitra toko</p>
        </div>
        @if(auth()->user()->memilikiHakAkses('admin.distribusi'))
            <a href="{{ route('admin.distributions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Lihat Semua Penyaluran <i class="bi bi-arrow-right"></i>
            </a>
        @endif
    </div>

    <div class="table-responsive overflow-x-auto mt-3">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Agen Tujuan</th>
                    <th>Kuantitas</th>
                    <th>Tanggal Distribusi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentDistributions as $dist)
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $dist->kode_distribusi }}</td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span></td>
                        <td class="fw-semibold text-dark">{{ $dist->agen->nama_toko ?? '-' }}</td>
                        <td class="fw-bold text-nowrap">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                        <td class="text-nowrap">{{ $dist->tanggal_distribusi ? $dist->tanggal_distribusi->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            @if($dist->status === 'Diterima')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Diterima</span>
                            @elseif($dist->status === 'Diterima sebagian')
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Diterima sebagian</span>
                            @elseif($dist->status === 'Dikirim')
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Dikirim</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $dist->status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(auth()->user()->memilikiHakAkses('admin.distribusi'))
                                <a href="{{ route('admin.distributions.show', $dist->id_distribusi) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @elseif(auth()->user()->memilikiHakAkses('admin.traceability'))
                                <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="btn btn-sm btn-outline-info">Lacak</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-3 text-muted">Belum ada data distribusi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->memilikiHakAkses('admin.batch'))
<!-- Modal Cepat Tambah Stok Batch dari Dashboard -->
<div class="modal fade" id="modalQuickRestockDashboard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            @if(isset($activeBatchesList) && $activeBatchesList->isNotEmpty())
                <form action="{{ route('admin.batches.restock', $activeBatchesList->first()->id_batch) }}" method="POST" id="formDashboardRestock">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-plus-circle-fill me-2"></i>Tambah Stok Beras Gudang
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="dashboardSelectBatch" class="form-label small fw-bold">
                                Pilih Batch Beras Aktif <span class="text-danger">*</span>
                            </label>
                            <select id="dashboardSelectBatch" class="form-select" required>
                                @foreach($activeBatchesList as $batchItem)
                                    <option value="{{ route('admin.batches.restock', $batchItem->id_batch) }}">
                                        {{ $batchItem->kode_batch }} — {{ $batchItem->nama_produk }} (Sisa: {{ number_format($batchItem->stok_tersisa, 0, ',', '.') }} kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="dashboardJumlahTambahKg" class="form-label small fw-bold">
                                Jumlah Penambahan Stok (kg) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       id="dashboardJumlahTambahKg"
                                       name="jumlah_tambah_kg"
                                       class="form-control fw-bold"
                                       min="1"
                                       step="1"
                                       placeholder="Contoh: 3000"
                                       required>
                                <span class="input-group-text">kg</span>
                            </div>
                            <small class="text-muted">Penambahan stok akan langsung memperbarui total persediaan gudang BULOG Parepare.</small>
                        </div>

                        <div class="mb-0">
                            <label for="dashboardCatatanRestock" class="form-label small fw-bold">Catatan Penambahan (Opsional)</label>
                            <input type="text"
                                   id="dashboardCatatanRestock"
                                   name="catatan_restock"
                                   class="form-control"
                                   maxlength="255"
                                   placeholder="Contoh: Pengadaan tambahan stok minggu ini">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Simpan Penambahan Stok
                        </button>
                    </div>
                </form>
            @else
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Stok Beras</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted small mb-3">Belum ada batch beras berstatus <strong>Aktif</strong>. Silakan buat batch baru terlebih dahulu pada halaman Data Beras / Batch.</p>
                    <a href="{{ route('admin.batches.index') }}" class="btn btn-bulog-primary">Ke Halaman Data Beras / Batch</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectBatch = document.getElementById('dashboardSelectBatch');
    const restockForm = document.getElementById('formDashboardRestock');
    if (selectBatch && restockForm) {
        selectBatch.addEventListener('change', function () {
            restockForm.action = selectBatch.value;
        });
    }
});
</script>
@endpush
