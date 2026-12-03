@extends('layouts.admin')

@section('title', 'Evaluasi Kepuasan Layanan (CSAT)')
@section('page_title', 'Evaluasi Layanan CSAT')
@section('page_subtitle', 'Analisis indeks kepuasan mitra toko resmi terhadap ketepatan waktu, kuantitas, kualitas, dan pelayanan BULOG')

@section('content')
<!-- Metric Cards (Mockup Gambar B.9) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-patch-check"></i>
            </div>
            <div>
                <div class="stat-value text-success">{{ number_format($csatPercentage, 1) }}%</div>
                <div class="stat-label">Indeks CSAT Kepuasan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-star-fill"></i>
            </div>
            <div>
                <div class="stat-value text-dark">{{ number_format($overallAverage, 2) }} <span class="fs-6 fw-normal text-muted">/ 5.0</span></div>
                <div class="stat-label">Rata-rata Skor Bintang</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-chat-heart"></i>
            </div>
            <div>
                <div class="stat-value text-primary">{{ number_format($totalResponses, 0) }}</div>
                <div class="stat-label">Total Umpan Balik Masuk</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <div class="stat-value text-info">{{ $star5Count + $star4Count }}</div>
                <div class="stat-label">Toko Puas (Skor &ge; 4.0)</div>
            </div>
        </div>
    </div>
</div>

<!-- Dimension Breakdown & Rating Distribution -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <h4 class="card-title mb-3"><i class="bi bi-bar-chart-line text-primary me-2"></i>Rata-Rata Skor per Dimensi Layanan</h4>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold text-dark">1. Ketepatan Waktu Pengiriman Armada</span>
                    <span class="fw-bold text-primary">{{ number_format($avgTimeliness, 2) }} / 5.00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($avgTimeliness / 5) * 100 }}%"></div>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold text-dark">2. Kesesuaian Kuantitas Fisik Beras</span>
                    <span class="fw-bold text-success">{{ number_format($avgQuantity, 2) }} / 5.00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($avgQuantity / 5) * 100 }}%"></div>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold text-dark">3. Kualitas Fisik & Kemasan Karung SPHP</span>
                    <span class="fw-bold text-info">{{ number_format($avgQuality, 2) }} / 5.00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ ($avgQuality / 5) * 100 }}%"></div>
                </div>
            </div>

            <div class="mb-2">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold text-dark">4. Sikap Pelayanan & Komunikasi Petugas</span>
                    <span class="fw-bold text-warning">{{ number_format($avgService, 2) }} / 5.00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($avgService / 5) * 100 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="custom-card h-100">
            <h4 class="card-title mb-3"><i class="bi bi-pie-chart text-primary me-2"></i>Distribusi Rating Responden</h4>
            
            <div class="d-flex align-items-center mb-2">
                <span class="text-nowrap me-2 small fw-semibold" style="width: 80px;">5 Bintang:</span>
                <div class="progress flex-grow-1" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: {{ $totalResponses > 0 ? ($star5Count / $totalResponses) * 100 : 0 }}%"></div>
                </div>
                <span class="ms-2 small text-muted text-end" style="width: 45px;">{{ $star5Count }}</span>
            </div>

            <div class="d-flex align-items-center mb-2">
                <span class="text-nowrap me-2 small fw-semibold" style="width: 80px;">4 Bintang:</span>
                <div class="progress flex-grow-1" style="height: 8px;">
                    <div class="progress-bar bg-primary" style="width: {{ $totalResponses > 0 ? ($star4Count / $totalResponses) * 100 : 0 }}%"></div>
                </div>
                <span class="ms-2 small text-muted text-end" style="width: 45px;">{{ $star4Count }}</span>
            </div>

            <div class="d-flex align-items-center mb-2">
                <span class="text-nowrap me-2 small fw-semibold" style="width: 80px;">3 Bintang:</span>
                <div class="progress flex-grow-1" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: {{ $totalResponses > 0 ? ($star3Count / $totalResponses) * 100 : 0 }}%"></div>
                </div>
                <span class="ms-2 small text-muted text-end" style="width: 45px;">{{ $star3Count }}</span>
            </div>

            <div class="d-flex align-items-center mb-3">
                <span class="text-nowrap me-2 small fw-semibold" style="width: 80px;">&le; 2 Bintang:</span>
                <div class="progress flex-grow-1" style="height: 8px;">
                    <div class="progress-bar bg-danger" style="width: {{ $totalResponses > 0 ? ($starLowCount / $totalResponses) * 100 : 0 }}%"></div>
                </div>
                <span class="ms-2 small text-muted text-end" style="width: 45px;">{{ $starLowCount }}</span>
            </div>

            <div class="p-2 bg-light rounded small text-muted">
                <i class="bi bi-info-circle me-1"></i> Data CSAT diisolasi secara ketat dan tidak mempengaruhi kalkulasi bobot SPK alokasi kuota.
            </div>
        </div>
    </div>
</div>

<!-- Table of Responses -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title mb-1">Daftar Tanggapan & Ulasan Toko Agen</h4>
            <p class="card-subtitle mb-0">Umpan balik riil pasca-penerimaan beras SPHP</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>Tanggal Isi</th>
                    <th>Toko Agen</th>
                    <th>Kode Pengiriman</th>
                    <th>Waktu</th>
                    <th>Jumlah</th>
                    <th>Kualitas</th>
                    <th>Layanan</th>
                    <th>Rata-Rata</th>
                    <th>Ulasan / Komentar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allCsat as $c)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($c->filled_at)->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $c->agent->store_name ?? '-' }}</div>
                            <small class="text-muted">{{ $c->agent->owner_name ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $c->receipt->distribution->distribution_code ?? '-' }}</span>
                        </td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $c->score_timeliness }}</span></td>
                        <td><span class="badge bg-success bg-opacity-10 text-success">{{ $c->score_quantity_accuracy }}</span></td>
                        <td><span class="badge bg-info bg-opacity-10 text-info">{{ $c->score_quality }}</span></td>
                        <td><span class="badge bg-warning bg-opacity-10 text-warning">{{ $c->score_service }}</span></td>
                        <td>
                            <span class="fw-bold text-dark fs-6">{{ number_format($c->total_score, 2) }}</span>
                        </td>
                        <td>
                            <div class="small text-muted font-italic">{{ $c->comments ? '"' . $c->comments . '"' : '-' }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            Belum ada umpan balik kuesioner CSAT yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
