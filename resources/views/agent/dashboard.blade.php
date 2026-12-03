@extends('layouts.agent')

@section('title', 'Dashboard Toko Agen')
@section('page_title', 'Selamat Datang, ' . ($agent->nama_toko ?? 'Mitra BULOG'))
@section('page_subtitle', 'Pantau pengajuan beras, jadwal pengiriman armada, dan konfirmasi penerimaan beserta dokumentasi & CSAT')

@section('header_actions')
@if(auth()->user()->memilikiHakAkses('agen.pengajuan'))
<a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-navy shadow-sm">
    <i class="bi bi-send-plus me-1"></i> Ajukan Kebutuhan Beras
</a>
@endif
@endsection

@section('content')
@if($inTransitDeliveries->count() > 0)
    <div class="alert alert-info border-0 shadow-sm mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="p-2 bg-info bg-opacity-25 rounded-circle text-info fs-4"><i class="bi bi-truck"></i></div>
            <div>
                <h6 class="fw-bold mb-0 text-dark">Ada {{ $inTransitDeliveries->count() }} Pengiriman Beras Berstatus Dikirim Menuju Toko Anda!</h6>
                <small class="text-muted">Kode: {{ $inTransitDeliveries->pluck('kode_distribusi')->join(', ') }}. Unggah dokumentasi bukti foto/video dan isi penilaian CSAT untuk konfirmasi pesanan.</small>
            </div>
        </div>
        <a href="{{ route('agent.receipts.index') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-clipboard-check me-1"></i> Konfirmasi Pesanan
        </a>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pengajuan Aktif</div>
                <div class="stat-sub">Diajukan / Diverifikasi</div>
                <div class="stat-value text-primary">{{ $stats['active_applications'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;"><i class="bi bi-file-earmark-text-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Sedang Dikirim</div>
                <div class="stat-sub">Menunggu konfirmasi</div>
                <div class="stat-value text-warning">{{ $stats['in_transit_distributions'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;"><i class="bi bi-truck"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Pengiriman Selesai</div>
                <div class="stat-sub">Diterima &amp; terdokumentasi</div>
                <div class="stat-value text-success">{{ $stats['completed_receipts'] }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;"><i class="bi bi-check-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Beras Diterima</div>
                <div class="stat-sub">Akumulasi penerimaan</div>
                <div class="stat-value text-dark">{{ number_format($stats['total_received_kg'], 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">kg</span></div>
            </div>
            <div class="stat-icon-wrapper" style="background: #f3e8ff; color: #9333ea;"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h3 class="card-title mb-0">Status Pengajuan Terbaru</h3>
                <a href="{{ route('agent.applications.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua &raquo;</a>
            </div>
            <div class="table-responsive overflow-x-auto">
                <table class="custom-table align-middle">
                    <thead>
                        <tr>
                            <th>No. Pengajuan</th>
                            <th>Periode</th>
                            <th>Kebutuhan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentApplications as $app)
                            <tr>
                                <td class="fw-bold font-monospace text-primary">{{ $app->nomor_pengajuan }}</td>
                                <td>{{ $app->periode }}</td>
                                <td class="fw-bold">{{ number_format($app->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</td>
                                <td><span class="badge {{ $app->status_badge_class }}">{{ $app->status }}</span></td>
                                <td class="text-end"><a href="{{ route('agent.applications.show', $app->id_pengajuan) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pengajuan beras.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="custom-card h-100 d-flex flex-column justify-content-between">
            <div>
                <h4 class="fw-bold mb-3">Informasi Mitra Resmi</h4>
                <div class="bg-light p-3 rounded-4 mb-3">
                    <h5 class="fw-bold mb-0 text-dark">{{ $agent->nama_toko ?? 'Toko Agen Resmi' }}</h5>
                    <div class="text-muted small mb-2">Kode Agen: {{ $agent->kode_agen ?? '-' }} &bull; Pelanggan: {{ number_format($agent->jumlah_pelanggan ?? 0, 0, ',', '.') }} jiwa</div>
                    <div class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> {{ $agent->alamat ?? '-' }}</div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">Status: {{ $agent->status ?? 'Aktif' }}</span>
                </div>
            </div>
            <div class="d-grid gap-2">
                @if(auth()->user()->memilikiHakAkses('agen.pengajuan'))
                    <a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-primary justify-content-center py-2">Ajukan Kebutuhan Baru</a>
                @endif
                @if(auth()->user()->memilikiHakAkses('agen.penerimaan'))
                    <a href="{{ route('agent.receipts.index') }}" class="btn btn-outline-primary justify-content-center py-2">Konfirmasi Penerimaan Pesanan</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
