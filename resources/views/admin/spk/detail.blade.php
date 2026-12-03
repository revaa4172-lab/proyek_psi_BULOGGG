@extends('layouts.admin')

@section('title', 'Detail Rumus & Perhitungan ROC-MOORA')
@section('page_title', 'Detail Rumus & Perhitungan ROC-MOORA')
@section('page_subtitle', 'Transparansi menyeluruh asal data mentah, penjabaran rumus bobot ROC, normalisasi, dan perhitungan alokasi kuota MOORA (Non-Black-Box)')

@section('header_actions')
<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.spk.roc', ['period' => $period]) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-award me-1"></i> Peringkat ROC
    </a>
    <a href="{{ route('admin.spk.moora', ['period' => $period]) }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-bar-chart-line me-1"></i> Rekomendasi MOORA
    </a>
    <form action="{{ route('admin.spk.calculate') }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="period" value="{{ $period }}">
        <button type="submit" class="btn btn-bulog-navy btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang SPK
        </button>
    </form>
</div>
@endsection

@section('content')
<!-- Filter Periode & Info Isolasi CSAT -->
<div class="custom-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="GET" action="{{ route('admin.spk.detail') }}" class="d-flex flex-wrap align-items-center gap-2 responsive-filter-form">
            <label class="small fw-bold text-dark mb-0">Periode Perhitungan:</label>
            <select name="period" class="form-select form-select-sm" style="max-width: 190px;" onchange="this.form.submit()">
                @forelse($availablePeriods as $p)
                    <option value="{{ $p }}" {{ $period === $p ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($p . '-01')->translatedFormat('F Y') }} ({{ $p }})
                    </option>
                @empty
                    <option value="{{ $period }}">{{ $period }}</option>
                @endforelse
            </select>
            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2">
                Sumber Pengajuan: Status <strong>{{ $rocData['sumber_status'] ?? 'Diverifikasi' }}</strong>
            </span>
        </form>
        <div class="small text-muted">
            <i class="bi bi-shield-check text-success me-1"></i>
            Nilai <strong>CSAT</strong> diisolasi dan <strong>tidak memengaruhi</strong> perhitungan ROC maupun MOORA.
        </div>
    </div>
</div>

@if(empty($rocData['rankings']))
    <div class="custom-card text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
        <h5 class="fw-bold text-dark">Belum Ada Pengajuan Berstatus Diverifikasi</h5>
        <p class="text-muted mb-3">Silakan verifikasi pengajuan agen terlebih dahulu pada menu Pengajuan Kebutuhan Beras agar matriks keputusan ROC-MOORA dapat dihitung.</p>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-bulog-navy">Ke Halaman Pengajuan Kebutuhan</a>
    </div>
@else

<!-- ========================================================================= -->
<!-- BAGIAN A: SUMBER DATA MENTAH (MATRIKS KEPUTUSAN X)                        -->
<!-- ========================================================================= -->
<div class="custom-card mb-4 border-start border-primary border-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge bg-primary mb-1">TAHAP A</span>
            <h4 class="card-title mb-0">Sumber Data Mentah (Matriks Keputusan X)</h4>
            <p class="card-subtitle mb-0">Nilai awal setiap agen diambil langsung dari database pengajuan berstatus <strong>Diverifikasi</strong> beserta asal tabel dan kolomnya</p>
        </div>
    </div>

    <!-- Keterangan Asal Tabel & Kolom Kriteria -->
    <div class="row g-2 mb-3">
        <div class="col-md-6 col-xl-3">
            <div class="p-2 bg-light rounded border h-100 small">
                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">C1 &bull; Benefit</span>
                <div class="fw-bold text-dark">Jumlah Kebutuhan Diajukan (kg)</div>
                <div class="text-muted">Sumber: <code>pengajuan_beras.jumlah_kebutuhan_kg</code></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="p-2 bg-light rounded border h-100 small">
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1">C2 &bull; Cost</span>
                <div class="fw-bold text-dark">Stok Beras Tersisa di Agen (kg)</div>
                <div class="text-muted">Sumber: <code>pengajuan_beras.stok_tersisa</code></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="p-2 bg-light rounded border h-100 small">
                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">C3 &bull; Benefit</span>
                <div class="fw-bold text-dark">Tingkat Penyerapan Periode Lalu (%)</div>
                <div class="text-muted">Rumus: <code>(SUM(penerimaan.jumlah_diterima) / pengajuan_beras.kuota_disetujui) &times; 100%</code></div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="p-2 bg-light rounded border h-100 small">
                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">C4 &bull; Benefit</span>
                <div class="fw-bold text-dark">Jumlah Pelanggan / Cakupan Layanan</div>
                <div class="text-muted">Sumber: <code>agen.jumlah_pelanggan</code></div>
            </div>
        </div>
    </div>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Kode &amp; Nama Agen</th>
                    <th>No. Pengajuan &amp; Status</th>
                    <th class="text-end">C1: Kebutuhan (kg)<br><small class="text-success fw-normal">Benefit</small></th>
                    <th class="text-end">C2: Stok Tersisa (kg)<br><small class="text-warning-emphasis fw-normal">Cost</small></th>
                    <th class="text-end">C3: Penyerapan (%)<br><small class="text-success fw-normal">Benefit</small></th>
                    <th class="text-end">C4: Pelanggan (Jiwa)<br><small class="text-success fw-normal">Benefit</small></th>
                </tr>
            </thead>
            <tbody>
                @foreach($rocData['matrix'] as $row)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $row['agen']->nama_toko }}</strong>
                        <div class="small text-muted font-monospace">{{ $row['agen']->kode_agen }}</div>
                    </td>
                    <td>
                        <div class="font-monospace fw-semibold">{{ $row['pengajuan']->nomor_pengajuan ?? '-' }}</div>
                        <span class="badge {{ $row['pengajuan']->status_badge_class ?? 'bg-info-subtle text-info' }}">
                            {{ $row['pengajuan']->status ?? 'Diverifikasi' }}
                        </span>
                    </td>
                    <td class="text-end font-monospace fw-bold">{{ number_format($row['values']['C1'], 2, ',', '.') }}</td>
                    <td class="text-end font-monospace fw-bold">{{ number_format($row['values']['C2'], 2, ',', '.') }}</td>
                    <td class="text-end">
                        <div class="font-monospace fw-bold">{{ number_format($row['values']['C3'], 2, ',', '.') }}%</div>
                        <small class="text-muted d-block" style="font-size: 11px;">{{ $row['detail_c3']['rumus_teks'] ?? '' }}</small>
                    </td>
                    <td class="text-end font-monospace fw-bold">{{ number_format($row['values']['C4'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="2" class="text-end">Nilai Pembanding ROC (X<sub>max</sub> Benefit / X<sub>min</sub> Cost):</th>
                    <th class="text-end font-monospace text-success">X<sub>max</sub> = {{ number_format($rocData['col_max']['C1'] ?? 0, 2, ',', '.') }}</th>
                    <th class="text-end font-monospace text-warning-emphasis">X<sub>min</sub> = {{ number_format($rocData['col_min']['C2'] ?? 0, 2, ',', '.') }}</th>
                    <th class="text-end font-monospace text-success">X<sub>max</sub> = {{ number_format($rocData['col_max']['C3'] ?? 0, 2, ',', '.') }}%</th>
                    <th class="text-end font-monospace text-success">X<sub>max</sub> = {{ number_format($rocData['col_max']['C4'] ?? 0, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- ========================================================================= -->
<!-- BAGIAN B: TAHAPAN PERHITUNGAN ROC (RANK ORDER CENTROID)                   -->
<!-- ========================================================================= -->
<div class="custom-card mb-4 border-start border-info border-4">
    <span class="badge bg-info text-dark mb-1">TAHAP B</span>
    <h4 class="card-title mb-1">Tahapan Perhitungan ROC (Rank Order Centroid)</h4>
    <p class="card-subtitle mb-3">Pembobotan kriteria berdasarkan peringkat kepentingan serta pemeringkatan prioritas agen</p>

    <!-- B.1 Rumus & Penjabaran Bobot ROC -->
    <div class="p-3 bg-light rounded-3 border mb-3">
        <div class="fw-bold text-dark mb-1"><i class="bi bi-function me-1 text-primary"></i> B.1 Rumus Pembobotan ROC:</div>
        <div class="font-monospace fs-6 text-primary fw-bold">
            W(k) = (1 / n) &times; &Sigma;<sub>i=k..n</sub> (1 / i) &nbsp;&nbsp; dengan n = {{ count($rocData['criteria']) }} kriteria
        </div>
    </div>

    <div class="table-responsive overflow-x-auto mb-4">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Urutan (k)</th>
                    <th>Kode &amp; Nama Kriteria</th>
                    <th>Jenis</th>
                    <th>Penjabaran Pecahan ROC</th>
                    <th class="text-end">Hasil Pecahan</th>
                    <th class="text-end">Bobot Akhir (W<sub>k</sub>)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rocData['weight_details'] as $wd)
                <tr>
                    <td class="text-center fw-bold">#{{ $wd['urutan_kepentingan'] }}</td>
                    <td>
                        <strong class="font-monospace text-primary">{{ $wd['kode_kriteria'] }}</strong> - {{ $wd['nama_kriteria'] }}
                    </td>
                    <td>
                        @if($wd['jenis_kriteria'] === 'Benefit')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Benefit</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Cost</span>
                        @endif
                    </td>
                    <td class="font-monospace small">{{ $wd['rumus_penjabaran'] }}</td>
                    <td class="text-end font-monospace">{{ number_format($wd['bobot_mentah'], 4, ',', '.') }}</td>
                    <td class="text-end font-monospace fw-bold text-dark fs-6">
                        {{ number_format($wd['bobot_akhir'], 4, ',', '.') }}
                        @if(!empty($wd['catatan_pembulatan']))
                            <small class="d-block text-muted fw-normal" style="font-size: 10px;">{{ $wd['catatan_pembulatan'] }}</small>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="5" class="text-end">VALIDASI TOTAL BOBOT (&Sigma; W<sub>k</sub>):</th>
                    <th class="text-end font-monospace text-success fs-6">
                        {{ number_format($rocData['total_bobot'] ?? 1, 4, ',', '.') }}
                        <span class="badge bg-success ms-1">Valid = 1,0000</span>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- B.2 Matriks Normalisasi ROC (r_ij) -->
    <h5 class="fw-bold text-dark mb-2">B.2 Matriks Normalisasi ROC (r<sub>ij</sub>)</h5>
    <p class="small text-muted mb-2">
        Rumus: <strong>Benefit</strong>: r<sub>ij</sub> = X<sub>ij</sub> / X<sub>max</sub> &nbsp;|&nbsp;
        <strong>Cost</strong>: r<sub>ij</sub> = X<sub>min</sub> / X<sub>ij</sub>
    </p>
    <div class="table-responsive overflow-x-auto mb-4">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Agen</th>
                    @foreach($rocData['criteria'] as $c)
                        <th class="text-end">r<sub>{{ $c->kode_kriteria }}</sub> ({{ $c->jenis_kriteria }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rocData['rankings'] as $item)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $item['agen']->nama_toko }}</strong>
                        <small class="text-muted d-block font-monospace">{{ $item['agen']->kode_agen }}</small>
                    </td>
                    @foreach($rocData['criteria'] as $c)
                        <td class="text-end">
                            <div class="font-monospace fw-bold">{{ number_format($item['normalized'][$c->kode_kriteria] ?? 0, 4, ',', '.') }}</div>
                            <small class="text-muted font-monospace" style="font-size: 10px;">{{ $item['normalized_formulas'][$c->kode_kriteria] ?? '' }}</small>
                        </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- B.3 Perkalian Terbobot (W_j * r_ij), Skor Prioritas Akhir & Peringkat -->
    <h5 class="fw-bold text-dark mb-2">B.3 Perkalian Terbobot (W<sub>j</sub> &times; r<sub>ij</sub>), Skor Prioritas Akhir &amp; Peringkat ROC</h5>
    <div class="table-responsive overflow-x-auto">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th class="text-center">Peringkat</th>
                    <th>Agen</th>
                    @foreach($rocData['criteria'] as $c)
                        <th class="text-end">
                            W<sub>{{ $c->kode_kriteria }}</sub> &times; r<sub>{{ $c->kode_kriteria }}</sub><br>
                            <small class="text-muted fw-normal">(W = {{ number_format($rocData['weights'][$c->kode_kriteria] ?? 0, 4, ',', '.') }})</small>
                        </th>
                    @endforeach
                    <th class="text-end">Skor Prioritas Akhir<br><small class="fw-normal">&Sigma;(W<sub>j</sub> &times; r<sub>ij</sub>)</small></th>
                    <th class="text-center">Tingkat Prioritas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rocData['rankings'] as $item)
                <tr>
                    <td class="text-center">
                        <span class="badge rounded-pill {{ $item['peringkat'] == 1 ? 'bg-warning text-dark' : 'bg-primary' }} px-3 py-2 fw-bold">
                            #{{ $item['peringkat'] }}
                        </span>
                    </td>
                    <td class="fw-semibold text-primary">{{ $item['agen']->nama_toko }}</td>
                    @foreach($rocData['criteria'] as $c)
                        <td class="text-end font-monospace">{{ number_format($item['weighted'][$c->kode_kriteria] ?? 0, 4, ',', '.') }}</td>
                    @endforeach
                    <td class="text-end font-monospace fw-bolder text-dark fs-6">{{ number_format($item['final_score'], 4, ',', '.') }}</td>
                    <td class="text-center">
                        @if($item['tingkat_prioritas'] === 'Prioritas Tinggi')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">{{ $item['tingkat_prioritas'] }}</span>
                        @elseif($item['tingkat_prioritas'] === 'Prioritas Sedang')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">{{ $item['tingkat_prioritas'] }}</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">{{ $item['tingkat_prioritas'] }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================================================= -->
<!-- BAGIAN C: TAHAPAN PERHITUNGAN MOORA & KONVERSI ALOKASI KUOTA              -->
<!-- ========================================================================= -->
<div class="custom-card border-start border-success border-4">
    <span class="badge bg-success mb-1">TAHAP C</span>
    <h4 class="card-title mb-1">Tahapan Perhitungan MOORA &amp; Konversi Rekomendasi Kuota Beras</h4>
    <p class="card-subtitle mb-3">Normalisasi vektor, matriks terbobot, nilai preferensi y<sub>i</sub>, pergeseran nilai negatif (&varepsilon; = 0,001), hingga alokasi kuota kelipatan 10 kg</p>

    <!-- C.1 Pembagi Akar Kuadrat Tiap Kolom -->
    <h5 class="fw-bold text-dark mb-2">C.1 Pembagi Akar Kuadrat Tiap Kolom (&radic;&Sigma;x<sub>ij</sub>&sup2;)</h5>
    <div class="table-responsive overflow-x-auto mb-4">
        <table class="table table-bordered align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Parameter Kolom</th>
                    @foreach($mooraData['criteria'] as $c)
                        <th class="text-end">{{ $c->kode_kriteria }} ({{ $c->nama_kriteria }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">&Sigma; x<sub>ij</sub>&sup2; (Jumlah Kuadrat)</td>
                    @foreach($mooraData['criteria'] as $c)
                        <td class="text-end font-monospace">{{ number_format($mooraData['sum_squares'][$c->kode_kriteria] ?? 0, 2, ',', '.') }}</td>
                    @endforeach
                </tr>
                <tr class="table-primary">
                    <td class="fw-bold">&radic;(&Sigma; x<sub>ij</sub>&sup2;) (Pembagi Vektor)</td>
                    @foreach($mooraData['criteria'] as $c)
                        <td class="text-end font-monospace fw-bold text-primary">{{ number_format($mooraData['sqrt_divisors'][$c->kode_kriteria] ?? 0, 4, ',', '.') }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

    <!-- C.2 Matriks Normalisasi Vektor (x*_ij) -->
    <h5 class="fw-bold text-dark mb-2">C.2 Matriks Normalisasi Vektor MOORA (x*<sub>ij</sub> = x<sub>ij</sub> / &radic;&Sigma;x<sub>ij</sub>&sup2;)</h5>
    <div class="table-responsive overflow-x-auto mb-4">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Agen</th>
                    @foreach($mooraData['criteria'] as $c)
                        <th class="text-end">x*<sub>{{ $c->kode_kriteria }}</sub> ({{ $c->jenis_kriteria }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($mooraData['recommendations'] as $row)
                <tr>
                    <td class="fw-semibold text-primary">{{ $row['agen']->nama_toko }}</td>
                    @foreach($mooraData['criteria'] as $c)
                        <td class="text-end font-monospace">{{ number_format($row['vector_norm'][$c->kode_kriteria] ?? 0, 4, ',', '.') }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- C.3 Matriks Normalisasi Terbobot (W_j * x*_ij) & Nilai Preferensi y_i -->
    <h5 class="fw-bold text-dark mb-2">C.3 Matriks Normalisasi Terbobot (W<sub>j</sub> &times; x*<sub>ij</sub>) &amp; Nilai Preferensi y<sub>i</sub></h5>
    <div class="table-responsive overflow-x-auto mb-4">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Agen</th>
                    @foreach($mooraData['criteria'] as $c)
                        <th class="text-end">W<sub>{{ $c->kode_kriteria }}</sub> &times; x*<sub>{{ $c->kode_kriteria }}</sub></th>
                    @endforeach
                    <th class="text-end text-success">&Sigma; Benefit</th>
                    <th class="text-end text-danger">&Sigma; Cost</th>
                    <th class="text-end text-primary">y<sub>i</sub> = &Sigma;Benefit &minus; &Sigma;Cost</th>
                    <th class="text-end text-dark">Nilai Geser (s<sub>i</sub>)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mooraData['recommendations'] as $row)
                <tr>
                    <td class="fw-semibold text-primary">{{ $row['agen']->nama_toko }}</td>
                    @foreach($mooraData['criteria'] as $c)
                        <td class="text-end font-monospace">{{ number_format($row['weighted_norm'][$c->kode_kriteria] ?? 0, 4, ',', '.') }}</td>
                    @endforeach
                    <td class="text-end font-monospace text-success fw-semibold">{{ number_format($row['sum_benefit'], 4, ',', '.') }}</td>
                    <td class="text-end font-monospace text-danger fw-semibold">{{ number_format($row['sum_cost'], 4, ',', '.') }}</td>
                    <td class="text-end font-monospace fw-bold text-primary">{{ number_format($row['preference_rounded'], 4, ',', '.') }}</td>
                    <td class="text-end font-monospace fw-bold text-dark">{{ number_format($row['shifted_rounded'], 4, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="{{ count($mooraData['criteria']) + 3 }}" class="text-end">
                        y<sub>min</sub> = {{ number_format($mooraData['y_min'], 4, ',', '.') }} &nbsp;|&nbsp;
                        &varepsilon; = {{ number_format($mooraData['epsilon'], 3, ',', '.') }} &nbsp;|&nbsp;
                        Status Pergeseran:
                        @if($mooraData['perlu_pergeseran'])
                            <span class="badge bg-warning text-dark">Digeser: s<sub>i</sub> = y<sub>i</sub> &minus; y<sub>min</sub> + 0,001</span>
                        @else
                            <span class="badge bg-success">Semua y<sub>i</sub> &gt; 0 (s<sub>i</sub> = y<sub>i</sub>)</span>
                        @endif
                    </th>
                    <th class="text-end font-monospace text-dark">&Sigma; s<sub>i</sub> = {{ number_format($mooraData['total_shifted'], 4, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- C.4 Total Stok Beras Tersedia dari SUM(batch_beras.stok_tersisa) -->
    <div class="p-3 bg-primary-subtle border border-primary-subtle rounded-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div>
                <h6 class="fw-bold text-primary mb-0"><i class="bi bi-boxes me-1"></i> C.4 Total Stok Beras Tersedia di Gudang BULOG Parepare</h6>
                <small class="text-muted">Dihitung langsung dari query <code>SUM(batch_beras.stok_tersisa)</code></small>
            </div>
            <div class="fs-4 fw-bolder text-primary font-monospace">
                {{ number_format($mooraData['available_stock'], 0, ',', '.') }} kg
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-2">
            @foreach($mooraData['active_batches'] as $b)
                <span class="badge bg-white text-dark border px-2 py-1 small">
                    <strong>{{ $b->kode_batch }}</strong> ({{ $b->nama_produk }}): {{ number_format($b->stok_tersisa, 0, ',', '.') }} kg
                </span>
            @endforeach
        </div>
    </div>

    <!-- C.5 Tabel Konversi Alokasi Kuota Akhir -->
    <h5 class="fw-bold text-dark mb-2">C.5 Tabel Konversi Alokasi &amp; Rekomendasi Kuota Akhir (Kelipatan 10 kg ke Bawah)</h5>
    <div class="table-responsive overflow-x-auto">
        <table class="table table-bordered table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>Agen</th>
                    <th class="text-end">Proporsi<br><small class="fw-normal">s<sub>i</sub> / &Sigma;s<sub>i</sub></small></th>
                    <th class="text-end">Kuota Awal (kg)<br><small class="fw-normal">Proporsi &times; Stok</small></th>
                    <th class="text-end">Batas Kebutuhan Terverifikasi (kg)</th>
                    <th class="text-end">Redistribusi Sisa Stok (kg)</th>
                    <th class="text-end">Rekomendasi Kuota Akhir (kg)<br><small class="fw-normal">Floor Kelipatan 10 kg</small></th>
                </tr>
            </thead>
            <tbody>
                @foreach($mooraData['recommendations'] as $row)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $row['agen']->nama_toko }}</strong>
                        <small class="text-muted d-block font-monospace">{{ $row['agen']->kode_agen }} &bull; ROC #{{ $row['roc_rank'] }}</small>
                    </td>
                    <td class="text-end font-monospace">{{ number_format($row['proportion'] * 100, 2, ',', '.') }}%<br><small class="text-muted">({{ number_format($row['proportion'], 4, ',', '.') }})</small></td>
                    <td class="text-end font-monospace">{{ number_format($row['initial_quota_kg'], 2, ',', '.') }} kg</td>
                    <td class="text-end font-monospace fw-semibold">{{ number_format($row['needed_quantity_kg'], 0, ',', '.') }} kg</td>
                    <td class="text-end font-monospace text-info">+{{ number_format($row['redistribution_kg'], 2, ',', '.') }} kg</td>
                    <td class="text-end font-monospace fw-bolder text-success fs-6">
                        {{ number_format($row['recommended_quota_kg'], 0, ',', '.') }} kg
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">TOTAL KEBUTUHAN TERVERIFIKASI &amp; REKOMENDASI:</th>
                    <th class="text-end font-monospace">{{ number_format($mooraData['total_needed'], 0, ',', '.') }} kg</th>
                    <th class="text-end small text-muted">Sisa Stok: {{ number_format($mooraData['remaining_surplus'], 0, ',', '.') }} kg</th>
                    <th class="text-end font-monospace text-success fs-6">{{ number_format($mooraData['total_recommended'], 0, ',', '.') }} kg</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif
@endsection

