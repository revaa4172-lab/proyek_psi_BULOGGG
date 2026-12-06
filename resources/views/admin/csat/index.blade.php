@extends('layouts.admin')

@section('title', 'Evaluasi CSAT & Pemantauan Penerimaan')
@section('page_title', 'Evaluasi CSAT & Pemantauan Penerimaan')
@section('page_subtitle', 'Rincian perhitungan skor CSAT, interpretasi tingkat kepuasan, dokumentasi foto/video, dan unduh laporan PDF resmi')

@section('header_actions')
<a href="{{ route('admin.csat.pdf', request()->only(['id_agen', 'tanggal_mulai', 'tanggal_selesai'])) }}" class="btn btn-danger shadow-sm">
    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Unduh Laporan PDF
</a>
@endsection

@section('content')
<!-- Kartu Statistik CSAT -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Indeks CSAT Kepuasan</div>
                <div class="stat-sub">Predikat: <strong>{{ $interpretasi['kategori'] }}</strong></div>
                <div class="stat-value text-success">{{ number_format($csatPercentage, 1, ',', '.') }}%</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-patch-check-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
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
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Responden (N)</div>
                <div class="stat-sub">{{ $totalItems }} total item penilaian</div>
                <div class="stat-value text-primary">{{ $totalResponses }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-chat-heart-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Item Puas (Skor &ge; 4)</div>
                <div class="stat-sub">Dari {{ $totalItems }} item evaluasi</div>
                <div class="stat-value text-info">{{ $satisfiedCount }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0e7ff; color: #4f46e5;">
                <i class="bi bi-shield-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Perhitungan Transparan & Deskripsi Indikator CSAT -->
<div class="custom-card mb-4 border-start border-primary border-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-calculator-fill text-primary me-2"></i>Rincian Perhitungan &amp; Interpretasi Skor CSAT</h4>
            <p class="card-subtitle mb-0">Transparansi rumus perhitungan <em>Customer Satisfaction Score</em> (CSAT) berdasarkan data aktual kuesioner agen</p>
        </div>
        <span class="badge {{ $interpretasi['badge_class'] }} px-3 py-2 fs-6">
            Kategori Aktual: {{ $interpretasi['kategori'] }} ({{ number_format($csatPercentage, 1, ',', '.') }}%)
        </span>
    </div>

    <div class="row g-3 mb-3">
        <!-- Rumus 1: Rata-Rata Skor Bintang -->
        <div class="col-12 col-lg-6">
            <div class="p-3 bg-light rounded-3 border h-100">
                <div class="fw-bold text-dark mb-2"><i class="bi bi-star-half text-warning me-1"></i> 1. Rumus Rata-Rata Skor Bintang (Skala 1–5)</div>
                <div class="small text-muted mb-2">
                    Setiap responden menilai 4 indikator layanan pada skala 1–5. Skor rata-rata per responden dan keseluruhan dihitung sebagai:
                </div>
                <div class="p-2 bg-white rounded border font-monospace small mb-2">
                    <div>Skor Responden = (S<sub>waktu</sub> + S<sub>jumlah</sub> + S<sub>kondisi</sub> + S<sub>kemudahan</sub>) / 4</div>
                    <div>Rata-Rata Keseluruhan = &Sigma;(Skor Responden) / N</div>
                </div>
                <div class="small text-dark">
                    <strong>Perhitungan Aktual Database:</strong><br>
                    Jumlah Responden (N) = <strong>{{ $totalResponses }}</strong><br>
                    &Sigma;(Skor Responden) = <strong>{{ number_format($sumRataRata, 2, ',', '.') }}</strong><br>
                    Rata-Rata Skor =
                    @if($totalResponses > 0)
                        <code>{{ number_format($sumRataRata, 2, ',', '.') }} / {{ $totalResponses }}</code> =
                        <strong class="text-primary">{{ number_format($overallAverage, 2, ',', '.') }} / 5,00</strong>
                    @else
                        <strong>0,00 / 5,00</strong>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rumus 2: Persentase Kepuasan CSAT -->
        <div class="col-12 col-lg-6">
            <div class="p-3 bg-light rounded-3 border h-100">
                <div class="fw-bold text-dark mb-2"><i class="bi bi-percent text-success me-1"></i> 2. Rumus Persentase Tingkat Kepuasan (CSAT %)</div>
                <div class="small text-muted mb-2">
                    CSAT mengukur proporsi penilaian positif (skor <strong>4 = Puas</strong> dan <strong>5 = Sangat Puas</strong>) terhadap seluruh item evaluasi (N &times; 4 aspek):
                </div>
                <div class="p-2 bg-white rounded border font-monospace small mb-2">
                    CSAT (%) = (Jumlah Item Skor &ge; 4 / Total Item Penilaian) &times; 100%
                </div>
                <div class="small text-dark">
                    <strong>Perhitungan Aktual Database:</strong><br>
                    Total Item Penilaian = <code>{{ $totalResponses }} responden &times; 4 aspek</code> = <strong>{{ $totalItems }} item</strong><br>
                    Jumlah Item Puas (Skor 4 &amp; 5) = <strong>{{ $satisfiedCount }} item</strong><br>
                    Indeks CSAT =
                    @if($totalItems > 0)
                        <code>({{ $satisfiedCount }} / {{ $totalItems }}) &times; 100%</code> =
                        <strong class="text-success">{{ number_format($csatPercentage, 1, ',', '.') }}%</strong>
                    @else
                        <strong>0,0%</strong>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Deskripsi Indikator & Interpretasi Hasil -->
    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="p-3 bg-white rounded-3 border h-100">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-list-check text-primary me-1"></i> Penjelasan 4 Indikator &amp; Skala Penilaian CSAT</h6>
                <ul class="small text-secondary mb-2 ps-3">
                    <li class="mb-1"><strong>Ketepatan Waktu Pengiriman:</strong> Kesesuaian kedatangan armada pengangkut beras dengan jadwal yang ditetapkan.</li>
                    <li class="mb-1"><strong>Kesesuaian Jumlah Beras:</strong> Akurasi kuantitas fisik (karung/kg) yang diterima dibandingkan surat jalan distribusi.</li>
                    <li class="mb-1"><strong>Kondisi / Kualitas Beras:</strong> Keutuhan kemasan karung, kebersihan, segel, serta mutu bulir beras SPHP.</li>
                    <li class="mb-1"><strong>Kemudahan Proses Distribusi:</strong> Kelancaran koordinasi, sikap pelayanan petugas/supir, dan kemudahan serah terima.</li>
                </ul>
                <div class="small bg-light p-2 rounded border">
                    <strong>Skala Bintang:</strong>
                    <span class="badge bg-danger-subtle text-danger border">1: Sangat Tidak Puas</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis border">2: Tidak Puas</span>
                    <span class="badge bg-secondary-subtle text-secondary border">3: Cukup Puas</span>
                    <span class="badge bg-primary-subtle text-primary border">4: Puas</span>
                    <span class="badge bg-success-subtle text-success border">5: Sangat Puas</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="p-3 bg-white rounded-3 border h-100">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-journal-check text-success me-1"></i> Tabel Interpretasi Persentase Kepuasan CSAT</h6>
                <div class="table-responsive overflow-x-auto">
                    <table class="table table-sm table-bordered mb-2 small align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Rentang CSAT</th>
                                <th>Predikat</th>
                                <th>Interpretasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tabelInterpretasi as $ti)
                                <tr class="{{ $interpretasi['kategori'] === $ti['kategori'] ? 'table-success fw-semibold' : '' }}">
                                    <td class="text-nowrap font-monospace">{{ $ti['rentang'] }}</td>
                                    <td class="text-nowrap">{{ $ti['kategori'] }}</td>
                                    <td>{{ $ti['makna'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="small p-2 rounded bg-success-subtle text-dark border border-success-subtle">
                    <strong>Kesimpulan Aktual:</strong> {{ $interpretasi['deskripsi'] }}
                    @if($aspekTertinggi && $aspekTerendah)
                        Aspek tertinggi saat ini adalah <strong>{{ $aspekTertinggi['nama'] }}</strong> ({{ number_format($aspekTertinggi['avg'], 2, ',', '.') }}/5,00),
                        sedangkan aspek yang perlu dijaga/ditingkatkan adalah <strong>{{ $aspekTerendah['nama'] }}</strong> ({{ number_format($aspekTerendah['avg'], 2, ',', '.') }}/5,00).
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Dimensi & Distribusi Rating -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="custom-card h-100">
            <h4 class="card-title mb-1"><i class="bi bi-bar-chart-line text-primary me-2"></i>Rata-Rata Skor per Aspek &amp; Rekomendasi Perbaikan Layanan</h4>
            <p class="card-subtitle mb-3">Ringkasan skor aktual tiap dimensi penilaian disertai rekomendasi perbaikan layanan distribusi</p>

            <div class="pb-3 mb-3 border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1 small">
                    <span class="fw-semibold text-dark">1. Ketepatan Waktu Pengiriman</span>
                    <span class="fw-bold text-primary">{{ number_format($avgTimeliness, 2, ',', '.') }} / 5,00 ({{ $satisfiedPerAspek['waktu'] }}/{{ $totalResponses }} puas)</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-primary" style="width: {{ ($avgTimeliness / 5) * 100 }}%"></div>
                </div>
                <div class="mt-2 ps-2 border-start border-2" style="border-color: #0c2b54 !important;">
                    <div class="text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.06em; color: #0c2b54;">REKOMENDASI</div>
                    <p class="mb-0 mt-1" style="font-size: 12px; line-height: 1.5; color: #475569;">
                        Meningkatkan ketepatan jadwal pengiriman melalui pemantauan distribusi secara berkala agar beras diterima agen sesuai waktu yang ditentukan.
                    </p>
                </div>
            </div>

            <div class="pb-3 mb-3 border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1 small">
                    <span class="fw-semibold text-dark">2. Kesesuaian Jumlah Beras</span>
                    <span class="fw-bold text-success">{{ number_format($avgQuantity, 2, ',', '.') }} / 5,00 ({{ $satisfiedPerAspek['jumlah'] }}/{{ $totalResponses }} puas)</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-success" style="width: {{ ($avgQuantity / 5) * 100 }}%"></div>
                </div>
                <div class="mt-2 ps-2 border-start border-2" style="border-color: #0c2b54 !important;">
                    <div class="text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.06em; color: #0c2b54;">REKOMENDASI</div>
                    <p class="mb-0 mt-1" style="font-size: 12px; line-height: 1.5; color: #475569;">
                        Mempertahankan akurasi jumlah beras melalui proses verifikasi sebelum pengiriman untuk menghindari ketidaksesuaian jumlah.
                    </p>
                </div>
            </div>

            <div class="pb-3 mb-3 border-bottom">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1 small">
                    <span class="fw-semibold text-dark">3. Kondisi / Kualitas Beras</span>
                    <span class="fw-bold text-info">{{ number_format($avgQuality, 2, ',', '.') }} / 5,00 ({{ $satisfiedPerAspek['kondisi'] }}/{{ $totalResponses }} puas)</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-info" style="width: {{ ($avgQuality / 5) * 100 }}%"></div>
                </div>
                <div class="mt-2 ps-2 border-start border-2" style="border-color: #0c2b54 !important;">
                    <div class="text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.06em; color: #0c2b54;">REKOMENDASI</div>
                    <p class="mb-0 mt-1" style="font-size: 12px; line-height: 1.5; color: #475569;">
                        Melakukan pemeriksaan kualitas beras secara konsisten sebelum didistribusikan untuk memastikan beras diterima agen dalam kondisi baik.
                    </p>
                </div>
            </div>

            <div class="mb-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1 small">
                    <span class="fw-semibold text-dark">4. Kemudahan Proses Distribusi</span>
                    <span class="fw-bold text-warning">{{ number_format($avgEase, 2, ',', '.') }} / 5,00 ({{ $satisfiedPerAspek['kemudahan'] }}/{{ $totalResponses }} puas)</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-warning" style="width: {{ ($avgEase / 5) * 100 }}%"></div>
                </div>
                <div class="mt-2 ps-2 border-start border-2" style="border-color: #0c2b54 !important;">
                    <div class="text-uppercase fw-semibold" style="font-size: 10px; letter-spacing: 0.06em; color: #0c2b54;">REKOMENDASI</div>
                    <p class="mb-0 mt-1" style="font-size: 12px; line-height: 1.5; color: #475569;">
                        Menyederhanakan prosedur pengajuan dan meningkatkan transparansi informasi status distribusi agar proses pelayanan lebih mudah bagi agen.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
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
                <i class="bi bi-info-circle me-1 text-primary"></i> Nilai CSAT bersifat independen dan tidak memengaruhi perhitungan peringkat ROC maupun rekomendasi kuota MOORA.
            </div>
        </div>
    </div>
</div>

<!-- Filter Rentang Tanggal & Nama Agen -->
<div class="custom-card mb-4">
    <form method="GET" action="{{ route('admin.csat.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label small fw-bold">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control form-control-sm" value="{{ request('tanggal_mulai') }}">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label small fw-bold">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control form-control-sm" value="{{ request('tanggal_selesai') }}">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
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
        <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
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

    <div class="table-responsive overflow-x-auto">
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
                                @if(auth()->user()->memilikiHakAkses('admin.traceability'))
                                    <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                        {{ $dist->kode_distribusi }}
                                    </a>
                                @else
                                    <span class="fw-bold font-monospace text-primary">{{ $dist->kode_distribusi }}</span>
                                @endif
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
                        <td class="small" style="min-width: 180px; max-width: 240px;">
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
                            <div class="small text-muted mt-1 text-nowrap" style="font-size: 11px;">
                                W:{{ $c->skor_ketepatan_waktu }} &bull; J:{{ $c->skor_kesesuaian_jumlah }} &bull; K:{{ $c->skor_kondisi_beras }} &bull; M:{{ $c->skor_kemudahan }}
                            </div>
                        </td>
                        <td class="small fst-italic text-secondary" style="min-width: 160px; max-width: 220px;">
                            "{{ $c->ulasan ?: 'Tidak ada ulasan tambahan.' }}"
                        </td>
                        <td class="small text-nowrap">
                            {{ $c->tanggal_isi ? $c->tanggal_isi->translatedFormat('d M Y') : '-' }}
                            <div class="text-muted">{{ $c->tanggal_isi ? $c->tanggal_isi->format('H:i') : '' }}</div>
                            <a href="{{ route('admin.csat.show', $c->id_csat) }}" class="btn btn-xs btn-outline-primary mt-1">Detail</a>
                        </td>
                    </tr>

                    @if($dok)
                    <div class="modal fade" id="modalMedia{{ $c->id_csat }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">
                                        Dokumentasi Pesanan {{ $dist->kode_distribusi ?? '' }} - {{ $c->agen->nama_toko ?? '' }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body text-center bg-light">
                                    @if($dok->tipe_media === 'foto')
                                        <img src="{{ $dok->url_bukti }}" alt="Foto Dokumentasi" class="img-fluid rounded shadow-sm" style="max-height: 65vh;">
                                    @else
                                        <video controls class="w-100 rounded shadow-sm" style="max-height: 65vh;">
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
