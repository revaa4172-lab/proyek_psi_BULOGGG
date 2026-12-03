@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif Admin')
@section('page_title', 'Dashboard Admin BULOG')
@section('page_subtitle', 'Sistem Informasi Traceability Distribusi Beras Perum BULOG Cabang Parepare')

@section('header_actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.spk.moora') }}" class="btn btn-outline-primary">
        <i class="bi bi-calculator me-1"></i> SPK Alokasi Kuota
    </a>
    <a href="{{ route('admin.distributions.index') }}" class="btn btn-bulog-navy shadow-sm">
        <i class="bi bi-truck me-1"></i> Penyaluran Beras
    </a>
</div>
@endsection

@section('content')
<!-- Top Stat Boxes (Mockup Gambar B.9) -->
<div class="row g-4 mb-4">
    <!-- Total Agen Terdaftar -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Agen dan Toko Resmi</div>
                <div class="stat-sub">Aktif terverifikasi</div>
                <div class="stat-value text-dark">{{ $stats['total_agents'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-shop-window"></i>
            </div>
        </div>
    </div>

    <!-- Pengajuan Baru / Menunggu Verifikasi -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Permohonan Baru</div>
                <div class="stat-sub">Perlu diverifikasi</div>
                <div class="stat-value text-warning">{{ $stats['new_applications'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-file-earmark-check-fill"></i>
            </div>
        </div>
    </div>

    <!-- Distribusi Berjalan -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Distribusi Aktif</div>
                <div class="stat-sub">Dalam pengiriman</div>
                <div class="stat-value text-primary">{{ $stats['active_distributions'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #ede9fe; color: #7c3aed;">
                <i class="bi bi-truck"></i>
            </div>
        </div>
    </div>

    <!-- Kepuasan Layanan (CSAT) -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Indeks Kepuasan (CSAT)</div>
                <div class="stat-sub">Rata-rata: {{ number_format($stats['csat_average'], 1) }} / 5.0</div>
                <div class="stat-value text-success">{{ $stats['csat_percentage'] }}%</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-star-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stock & Warehouse Overview Banner -->
<div class="custom-card mb-4 bg-light border-0 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="p-3 bg-white rounded-3 shadow-xs text-primary fs-3">
                <i class="bi bi-boxes"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-1">Stok Beras Tersedia di Gudang BULOG Parepare</h5>
                <p class="text-muted small mb-0">{{ $stats['active_batches'] }} Batch Beras Aktif siap disalurkan ke toko agen</p>
            </div>
        </div>
        <div class="d-flex align-items-baseline gap-2">
            <span class="fs-2 fw-bold text-primary">{{ number_format($stats['total_stock_kg'], 0, ',', '.') }}</span>
            <span class="fs-6 text-muted fw-semibold">kg beras</span>
            <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-outline-primary ms-3">Kelola Batch &raquo;</a>
        </div>
    </div>
</div>

<!-- Middle Row: Aktivitas Distribusi & Permohonan Perlu Tindakan -->
<div class="row g-4 mb-4">
    <!-- Aktivitas Distribusi -->
    <div class="col-lg-6">
        <div class="custom-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="card-title mb-0">Status Distribusi Beras</h3>
                <a href="{{ route('admin.distributions.index') }}" class="small text-decoration-none">Kelola &raquo;</a>
            </div>
            <p class="card-subtitle">Perkembangan penyaluran beras SPHP ke mitra toko</p>

            <div class="d-flex flex-column gap-3 mt-4">
                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Menunggu Verifikasi Permohonan</span>
                        <span class="text-warning">{{ $stats['new_applications'] }} toko</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-warning" style="width: {{ $stats['total_agents'] > 0 ? min(100, ($stats['new_applications'] / $stats['total_agents']) * 100) : 10 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Dalam Pengiriman Armada (In Transit)</span>
                        <span class="text-primary">{{ $stats['in_transit_count'] }} pengiriman</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-primary" style="width: {{ $stats['active_distributions'] > 0 ? min(100, ($stats['in_transit_count'] / max(1, $stats['active_distributions'])) * 100) : 25 }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <span>Selesai Diterima Toko Agen</span>
                        <span class="text-success">{{ $stats['completed_distributions'] }} penyaluran</span>
                    </div>
                    <div class="custom-progress">
                        <div class="custom-progress-bar bg-success" style="width: {{ ($stats['completed_distributions'] + $stats['active_distributions']) > 0 ? min(100, ($stats['completed_distributions'] / ($stats['completed_distributions'] + max(1, $stats['active_distributions']))) * 100) : 75 }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permohonan Perlu Tindakan -->
    <div class="col-lg-6">
        <div class="custom-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="card-title mb-0">Permohonan Perlu Verifikasi</h3>
                <a href="{{ route('admin.applications.index') }}" class="small text-decoration-none">Lihat Semua &raquo;</a>
            </div>
            <p class="card-subtitle">Permohonan kebutuhan beras terbaru dari agen resmi</p>

            <div class="table-responsive mt-3">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Nomor Pengajuan</th>
                            <th>Toko Agen</th>
                            <th>Permintaan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($needActionApplications as $app)
                            <tr>
                                <td class="fw-bold text-primary">{{ $app->application_number }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $app->agent->store_name }}</div>
                                    <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $app->agent->subdistrict }}</small>
                                </td>
                                <td class="fw-bold">{{ number_format($app->quantity_requested_kg, 0) }} kg</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-xs btn-outline-primary">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">
                                    <i class="bi bi-check2-circle text-success me-1"></i> Tidak ada permohonan yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Distribusi Terbaru -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h3 class="card-title mb-0">Riwayat Penyaluran Terakhir</h3>
            <p class="card-subtitle mb-0">Pemantauan surat jalan dan verifikasi segel integritas HMAC-SHA256</p>
        </div>
        <a href="{{ route('admin.distributions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            Lihat Semua Penyaluran <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive mt-3">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Kode Distribusi</th>
                    <th>Batch Beras</th>
                    <th>Agen Tujuan</th>
                    <th>Kuantitas</th>
                    <th>Tanggal Berangkat</th>
                    <th>Integritas HMAC</th>
                    <th>Status</th>
                    <th class="text-end">Lacak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentDistributions as $dist)
                    <tr>
                        <td class="fw-bold text-primary">{{ $dist->distribution_code }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span></td>
                        <td class="fw-semibold text-dark">{{ $dist->agent->store_name ?? '-' }}</td>
                        <td class="fw-bold">{{ number_format($dist->quantity_kg, 0) }} kg</td>
                        <td>{{ $dist->departure_date ? \Carbon\Carbon::parse($dist->departure_date)->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            @if($dist->isIntegrityValid())
                                <span class="badge bg-success text-white"><i class="bi bi-shield-check"></i> Valid</span>
                            @else
                                <span class="badge bg-danger text-white"><i class="bi bi-shield-slash"></i> Tampered</span>
                            @endif
                        </td>
                        <td>
                            @if($dist->status === 'delivered')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Diterima</span>
                            @elseif($dist->status === 'in_transit')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">Dalam Pengiriman</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">{{ ucfirst($dist->status) }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="btn btn-xs btn-outline-info">
                                <i class="bi bi-diagram-3"></i> Lacak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-3 text-muted">Belum ada data distribusi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
