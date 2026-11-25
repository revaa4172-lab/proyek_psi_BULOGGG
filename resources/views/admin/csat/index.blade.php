@extends('layouts.admin')

@section('title', 'Evaluasi CSAT & Pemantauan Penerimaan')
@section('page_title', 'Evaluasi CSAT & Pemantauan Penerimaan')
@section('page_subtitle', 'Analisis kepuasan mitra agen, pratinjau bukti dokumentasi foto/video penerimaan, dan unduh laporan resmi PDF')

@section('header_actions')
<a href="{{ route('admin.csat.pdf', request()->only(['id_agen', 'tanggal_mulai', 'tanggal_selesai'])) }}" class="btn btn-danger shadow-sm">
    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh Laporan PDF
</a>
@endsection

@section('content')
<!-- Kartu Statistik CSAT -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Indeks CSAT Kepuasan</div>
                <div class="stat-sub">Persentase skor &ge; 4 bintang</div>
                <div class="stat-value text-success">{{ number_format($csatPercentage, 1, ',', '.') }}%</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Rata-rata Skor Bintang</div>
                <div class="stat-sub">Skala 1,00 s.d. 5,00</div>
                <div class="stat-value text-warning">{{ number_format($overallAverage, 2, ',', '.') }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-star-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Evaluasi Masuk</div>
                <div class="stat-sub">Terverifikasi dokumentasi</div>
                <div class="stat-value text-primary">{{ $totalResponses }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-chat-heart-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Mitra Puas (&ge; 4,0)</div>
                <div class="stat-sub">Dari {{ $totalResponses }} pesanan</div>
                <div class="stat-value text-info">{{ $star5Count + $star4Count }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0e7ff; color: #4f46e5;">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Dimensi & Distribusi Rating -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <h4 class="card-title mb-3"><i class="bi bi-bar-chart-line text-primary me-2"></i>Rata-Rata Skor per Aspek Layanan</h4>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="fw-semibold text-dark">1. Ketepatan Waktu Pengiriman</span>
                    <span class="fw-bold text-primary">{{ number_format($avgTimeliness, 2, ',', '.') }} / 5,00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-primary" style="width: {{ ($avgTimeliness / 5) * 100 }}%"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="fw-semibold text-dark">2. Kesesuaian Jumlah Beras</span>
                    <span class="fw-bold text-success">{{ number_format($avgQuantity, 2, ',', '.') }} / 5,00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: {{ ($avgQuantity / 5) * 100 }}%"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="fw-semibold text-dark">3. Kondisi / Kualitas Beras</span>
                    <span class="fw-bold text-info">{{ number_format($avgQuality, 2, ',', '.') }} / 5,00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-info" style="width: {{ ($avgQuality / 5) * 100 }}%"></div>
                </div>
            </div>
            <div class="mb-0">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="fw-semibold text-dark">4. Kemudahan Proses Distribusi</span>
                    <span class="fw-bold text-warning">{{ number_format($avgEase, 2, ',', '.') }} / 5,00</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-warning" style="width: {{ ($avgEase / 5) * 100 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="custom-card h-100">
            <h4 class="card-title mb-3"><i class="bi bi-pie-chart text-primary me-2"></i>Distribusi Rating Bintang</h4>
            @php
                $distList = [
                    ['label' => '5 Bintang', 'count' => $star5Count, 'color' => 'bg-success'],
                    ['label' => '4 Bintang', 'count' => $star4Count, 'color' => 'bg-primary'],
                    ['label' => '3 Bintang', 'count' => $star3Count, 'color' => 'bg-warning'],
                    ['label' => '≤ 2 Bintang', 'count' => $starLowCount, 'color' => 'bg-danger'],
                ];
            @endphp
            @foreach($distList as $d)
            <div class="d-flex align-items-center mb-2">
                <span class="text-nowrap me-2 small fw-semibold" style="width: 85px;">{{ $d['label'] }}:</span>
                <div class="progress flex-grow-1" style="height: 8px;">
                    <div class="progress-bar {{ $d['color'] }}" style="width: {{ $totalResponses > 0 ? ($d['count'] / $totalResponses) * 100 : 0 }}%"></div>
                </div>
                <span class="ms-2 small text-muted text-end" style="width: 35px;">{{ $d['count'] }}</span>
            </div>
            @endforeach

            <div class="p-2 bg-light rounded small text-muted mt-3 border">
                <i class="bi bi-info-circle me-1 text-primary"></i> Nilai CSAT tidak memengaruhi perhitungan peringkat ROC maupun rekomendasi kuota MOORA.
            </div>
        </div>
    </div>
</div>

<!-- Filter Rentang Tanggal & Nama Agen -->
<div class="custom-card mb-4">
    <form method="GET" action="{{ route('admin.csat.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-bold">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control form-control-sm" value="{{ request('tanggal_mulai') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control form-control-sm" value="{{ request('tanggal_selesai') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Nama Agen / Toko</label>
            <select name="id_agen" class="form-select form-select-sm">
                <option value="">Semua Agen Resmi</option>
                @foreach($agents as $a)
                    <option value="{{ $a->id_agen }}" {{ (string) request('id_agen') === (string) $a->id_agen ? 'selected' : '' }}>
                        {{ $a->kode_agen }} - {{ $a->nama_toko }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-bulog-primary flex-grow-1">
                <i class="bi bi-funnel me-1"></i> Terapkan Filter
            </button>
            @if(request()->hasAny(['id_agen', 'tanggal_mulai', 'tanggal_selesai']))
                <a href="{{ route('admin.csat.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Terpadu Evaluasi CSAT & Dokumentasi Penerimaan -->
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="card-title mb-1">Tabel Terpadu Dokumentasi Pesanan &amp; Evaluasi CSAT</h4>
            <p class="card-subtitle mb-0">Klik pratinjau foto atau tombol putar video untuk melihat bukti penerimaan secara penuh</p>
        </div>
        <a href="{{ route('admin.csat.pdf', request()->only(['id_agen', 'tanggal_mulai', 'tanggal_selesai'])) }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Cetak / Unduh PDF Sesuai Filter
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th>ID Pesanan / Distribusi</th>
                    <th>Nama Agen</th>
                    <th class="text-center">Preview Dokumentasi</th>
                    <th>Keterangan Dokumentasi</th>
                    <th>Rating Bintang (1–5)</th>
                    <th>Ulasan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allCsat as $c)
                    @php
                        $dist = $c->distribusi;
                        $dok = $dist?->dokumentasi;
                    @endphp
                    <tr>
                        <td>
                            @if($dist)
                                <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                    {{ $dist->kode_distribusi }}
                                </a>
                                <div class="small text-muted">{{ $dist->batchBeras->kode_batch ?? '-' }} &bull; {{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</div>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $c->agen->nama_toko ?? '-' }}</div>
                            <small class="text-muted">{{ $c->agen->kode_agen ?? '' }}</small>
                        </td>
                        <td class="text-center">
                            @if($dok)
                                @if($dok->tipe_media === 'foto')
                                    <button type="button"
                                            class="btn p-0 border-0 bg-transparent"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalMedia{{ $c->id_csat }}"
                                            title="Klik untuk memperbesar foto">
                                        <img src="{{ $dok->url_bukti }}"
                                             alt="Bukti {{ $dist->kode_distribusi ?? '' }}"
                                             class="rounded shadow-sm border"
                                             style="width: 72px; height: 54px; object-fit: cover;">
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalMedia{{ $c->id_csat }}">
                                        <i class="bi bi-play-circle-fill me-1"></i> Putar Video
                                    </button>
                                @endif
                            @else
                                <span class="badge bg-light text-muted border">Tidak ada media</span>
                            @endif
                        </td>
                        <td class="small" style="max-width: 220px;">
                            {{ $dok->keterangan_dokumentasi ?? '-' }}
                        </td>
                        <td>
                            <div class="text-warning text-nowrap">
                                @for($s = 1; $s <= 5; $s++)
                                    @if($s <= round($c->skor_rata_rata))
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star text-muted"></i>
                                    @endif
                                @endfor
                                <strong class="text-dark ms-1">{{ number_format($c->skor_rata_rata, 2, ',', '.') }}</strong>
                            </div>
                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                W:{{ $c->skor_ketepatan_waktu }} &bull; J:{{ $c->skor_kesesuaian_jumlah }} &bull; K:{{ $c->skor_kondisi_beras }} &bull; M:{{ $c->skor_kemudahan }}
                            </div>
                        </td>
                        <td class="small fst-italic text-secondary" style="max-width: 220px;">
                            "{{ $c->ulasan ?: 'Tidak ada ulasan tambahan.' }}"
                        </td>
                        <td class="small text-nowrap">
                            {{ $c->tanggal_isi ? $c->tanggal_isi->translatedFormat('d M Y') : '-' }}
                            <div class="text-muted">{{ $c->tanggal_isi ? $c->tanggal_isi->format('H:i') : '' }}</div>
                            <a href="{{ route('admin.csat.show', $c->id_csat) }}" class="btn btn-xs btn-outline-primary mt-1">Detail</a>
                        </td>
                    </tr>

                    <!-- Modal Popup Perbesar Foto / Putar Video -->
                    @if($dok)
                    <div class="modal fade" id="modalMedia{{ $c->id_csat }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">
                                        Dokumentasi Pesanan {{ $dist->kode_distribusi ?? '' }} - {{ $c->agen->nama_toko ?? '' }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body text-center bg-light">
                                    @if($dok->tipe_media === 'foto')
                                        <img src="{{ $dok->url_bukti }}" alt="Foto Dokumentasi" class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                                    @else
                                        <video controls class="w-100 rounded shadow-sm" style="max-height: 70vh;">
                                            <source src="{{ $dok->url_bukti }}" type="video/mp4">
                                            Browser Anda tidak mendukung pemutaran video MP4.
                                        </video>
                                    @endif
                                    <div class="text-start mt-3 p-3 bg-white rounded border small">
                                        <div class="mb-1"><strong>Keterangan Dokumentasi:</strong> {{ $dok->keterangan_dokumentasi }}</div>
                                        <div class="mb-0 text-muted">Diunggah pada: {{ $dok->waktu_upload ? $dok->waktu_upload->translatedFormat('d F Y H:i') . ' WITA' : '-' }}</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data evaluasi CSAT dan dokumentasi pesanan sesuai filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
