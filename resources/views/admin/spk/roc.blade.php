@extends('layouts.admin')

@section('title', 'Peringkat Agen ROC')
@section('page_title', 'Peringkat Agen ROC')
@section('page_subtitle', 'Pembobotan Kriteria Rank Order Centroid (ROC) dan Urutan Prioritas Agen (Perum BULOG Parepare)')

@section('header_actions')
<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.spk.detail', ['period' => $period]) }}" class="btn btn-outline-info btn-sm">
        <i class="bi bi-calculator me-1"></i> Detail Rumus &amp; Perhitungan ROC-MOORA
    </a>
    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUrutanKriteria">
        <i class="bi bi-sliders me-1"></i> Atur Urutan Kriteria
    </button>
    <form action="{{ route('admin.spk.calculate') }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="period" value="{{ $period }}">
        <button type="submit" class="btn btn-bulog-navy btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang ROC
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="custom-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h3 class="card-title mb-0">Pembobotan Kriteria ROC</h3>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">
            Metode: Rank Order Centroid
        </span>
    </div>
    <p class="text-muted small mb-3">Bobot dihitung dari urutan kepentingan kriteria menggunakan rumus W(k) = (1/n) &times; &Sigma;(1/i)</p>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>KODE</th>
                    <th>KRITERIA</th>
                    <th>JENIS</th>
                    <th class="text-center">URUTAN</th>
                    <th>PENJABARAN ROC</th>
                    <th class="text-end">BOBOT ROC</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rocData['criteria'] as $criterion)
                    @php
                        $detail = $rocData['weight_details'][$criterion->kode_kriteria] ?? null;
                        $w = $rocData['weights'][$criterion->kode_kriteria] ?? (float) $criterion->bobot_roc;
                    @endphp
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $criterion->kode_kriteria }}</td>
                        <td class="fw-semibold text-dark">
                            {{ $criterion->nama_kriteria }}
                            <small class="text-muted d-block" style="font-size: 11px;">Sumber: <code>{{ $criterion->sumber_data }}</code></small>
                        </td>
                        <td>
                            @if($criterion->isBenefit())
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Benefit</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Cost</span>
                            @endif
                        </td>
                        <td class="fw-bold text-center">#{{ $criterion->urutan_kepentingan }}</td>
                        <td class="small font-monospace text-muted">{{ $detail['rumus_penjabaran'] ?? '-' }}</td>
                        <td class="fw-bolder text-end text-dark font-monospace fs-6">
                            {{ number_format($w, 4, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="5" class="text-end fw-bold">TOTAL BOBOT ROC (&Sigma; W):</th>
                    <th class="text-end fw-bolder text-success font-monospace fs-6">
                        {{ number_format($rocData['total_bobot'] ?? 1, 4, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h3 class="card-title mb-0">Hasil Pemeringkatan Agen Prioritas</h3>
        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1">
            Periode: {{ \Carbon\Carbon::parse($period . '-01')->translatedFormat('F Y') }}
        </span>
    </div>
    <p class="text-muted small mb-3">Urutan prioritas agen dari pengajuan berstatus <strong>{{ $rocData['sumber_status'] ?? 'Diverifikasi' }}</strong></p>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th class="text-center">PERINGKAT</th>
                    <th>NAMA AGEN / TOKO</th>
                    <th>KODE AGEN</th>
                    <th class="text-end">SKOR AKHIR ROC</th>
                    <th>TINGKAT PRIORITAS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rocData['rankings'] as $item)
                <tr>
                    <td class="text-center">
                        <span class="badge rounded-pill {{ $item['peringkat'] == 1 ? 'bg-warning text-dark' : 'bg-secondary' }} px-3 py-2 fw-bold">
                            #{{ $item['peringkat'] }}
                        </span>
                    </td>
                    <td class="fw-semibold text-primary">
                        {{ $item['agen']->nama_toko }}
                        <small class="text-muted d-block" style="font-size: 11px;">{{ $item['agen']->alamat }}</small>
                    </td>
                    <td class="font-monospace fw-bold">{{ $item['agen']->kode_agen }}</td>
                    <td class="text-end font-monospace fw-bold text-dark fs-6">
                        {{ number_format($item['final_score'], 4, ',', '.') }}
                    </td>
                    <td>
                        @if($item['tingkat_prioritas'] === 'Prioritas Tinggi')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold">{{ $item['tingkat_prioritas'] }}</span>
                        @elseif($item['tingkat_prioritas'] === 'Prioritas Sedang')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 fw-bold">{{ $item['tingkat_prioritas'] }}</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1">{{ $item['tingkat_prioritas'] }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Belum ada data pemeringkatan. Pastikan terdapat pengajuan berstatus Diverifikasi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(!empty($rocData['rankings']))
        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between gap-2">
            <a href="{{ route('admin.spk.detail', ['period' => $period]) }}" class="btn btn-outline-info">
                <i class="bi bi-calculator me-1"></i> Telusuri Detail Rumus &amp; Matriks ROC-MOORA
            </a>
            <a href="{{ route('admin.spk.moora', ['period' => $period]) }}" class="btn btn-bulog-primary">
                Lanjut ke Rekomendasi Kuota MOORA <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    @endif
</div>

<!-- Modal Atur Urutan Kriteria -->
<div class="modal fade" id="modalUrutanKriteria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('admin.spk.criteria.rank') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Atur Urutan Kepentingan Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Tentukan urutan 1 (terpenting) hingga 4 secara unik. Bobot ROC akan dihitung ulang otomatis.</p>
                    @foreach($rocData['criteria'] as $c)
                    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 bg-light rounded">
                        <div>
                            <strong class="font-monospace text-primary">{{ $c->kode_kriteria }}</strong> - {{ $c->nama_kriteria }}
                            <small class="text-muted d-block">Jenis: {{ $c->jenis_kriteria }}</small>
                        </div>
                        <div style="width: 90px;">
                            <input type="number" name="ranks[{{ $c->id_kriteria }}]" class="form-control form-control-sm text-center fw-bold" value="{{ $c->urutan_kepentingan }}" min="1" max="4" required>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-primary">Simpan &amp; Hitung Ulang Bobot</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
