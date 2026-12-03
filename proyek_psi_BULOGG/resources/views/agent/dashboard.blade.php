@extends('layouts.agent')

@section('title', 'Dashboard Toko Agen')
@section('page_title', 'Selamat Datang, ' . ($agent->store_name ?? 'Mitra BULOG'))
@section('page_subtitle', 'Pantau status permohonan beras, jadwal armada pengiriman, dan tanda terima fisik toko Anda')

@section('header_actions')
<a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-navy shadow-sm">
    <i class="bi bi-send-plus me-1"></i> Ajukan Permohonan Beras
</a>
@endsection

@section('content')
<!-- Incoming Delivery Alert Banner -->
@if($inTransitDeliveries->count() > 0)
    <div class="alert alert-info border-0 shadow-sm mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="p-2 bg-info bg-opacity-25 rounded-circle text-info fs-4">
                <i class="bi bi-truck"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0 text-dark">Ada {{ $inTransitDeliveries->count() }} Pengiriman Beras Sedang Menuju Toko Anda!</h6>
                <small class="text-muted">Kode: {{ $inTransitDeliveries->pluck('distribution_code')->join(', ') }}. Silakan periksa muatan dan lakukan konfirmasi penerimaan saat armada tiba.</small>
            </div>
        </div>
        <a href="{{ route('agent.receipts.index') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-clipboard-check me-1"></i> Konfirmasi Penerimaan
        </a>
    </div>
@endif

<!-- Top Stat Boxes (Mockup Gambar B.11) -->
<div class="row g-4 mb-4">
    <!-- Pengajuan Aktif -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pengajuan Aktif</div>
                <div class="stat-sub">Sedang diproses</div>
                <div class="stat-value text-primary">{{ $stats['active_applications'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
        </div>
    </div>

    <!-- Distribusi Berjalan -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Dalam Pengiriman</div>
                <div class="stat-sub">Armada bergerak</div>
                <div class="stat-value text-warning">{{ $stats['in_transit_distributions'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-truck"></i>
            </div>
        </div>
    </div>

    <!-- Riwayat Diterima -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pengiriman Selesai</div>
                <div class="stat-sub">Tanda terima sah</div>
                <div class="stat-value text-success">{{ $stats['completed_receipts'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>

    <!-- Total Beras Diterima -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Beras Diterima</div>
                <div class="stat-sub">Pasokan akumulasi</div>
                <div class="stat-value text-dark">{{ number_format($stats['total_received_kg'], 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">kg</span></div>
            </div>
            <div class="stat-icon-wrapper" style="background: #f3e8ff; color: #9333ea;">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
</div>

<!-- Middle Row: Status Pengajuan Terbaru & Profil Toko -->
<div class="row g-4 mb-4">
    <!-- Status Pengajuan Terbaru -->
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-list-task fs-5 text-primary"></i>
                    <h3 class="card-title mb-0">Status Pengajuan Terbaru</h3>
                </div>
                <a href="{{ route('agent.applications.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive mt-3">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>No. Pengajuan</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentApplications as $app)
                            <tr>
                                <td class="fw-bold text-primary">{{ $app->application_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($app->created_at)->translatedFormat('d-m-Y') }}</td>
                                <td class="fw-bold">{{ number_format($app->quantity_requested_kg, 0) }} kg</td>
                                <td>
                                    @if($app->status === 'approved')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">Disetujui</span>
                                    @elseif($app->status === 'pending')
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Menunggu</span>
                                    @elseif($app->status === 'rejected')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">{{ ucfirst($app->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('agent.applications.show', $app->id) }}" class="btn btn-xs btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada permohonan beras yang diajukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Informasi Mitra -->
    <div class="col-lg-5">
        <div class="custom-card h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded bg-primary text-white p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-handshake-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-0" style="font-size: 16px;">Informasi Mitra Resmi</h4>
                </div>

                <div class="bg-light p-3 rounded-4 mb-3">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-circle bg-white text-primary p-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-shop fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $agent->store_name ?? 'Toko Agen Resmi' }}</h5>
                            <span class="text-muted small">Kode Agen: {{ $agent->agent_code ?? 'AG-001' }}</span>
                        </div>
                    </div>
                    <div class="small text-muted mb-2">
                        <i class="bi bi-geo-alt"></i> {{ $agent->address ?? '-' }}, Kec. {{ $agent->subdistrict ?? 'Soreang' }}
                    </div>
                    <div class="d-inline-flex align-items-center gap-1 text-success fw-bold small bg-success-subtle px-3 py-1 rounded-pill">
                        <i class="bi bi-check-circle-fill"></i> Status: Mitra Terverifikasi
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-primary justify-content-center py-2 fs-6">
                    <i class="bi bi-send-fill me-1"></i> Ajukan Kebutuhan Baru <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('agent.distribution.index') }}" class="btn btn-outline-primary justify-content-center py-2 fs-6">
                    <i class="bi bi-box me-1"></i> Lihat Status Kuota & Penyaluran
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
