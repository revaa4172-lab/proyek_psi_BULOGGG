@extends('layouts.admin')

@section('title', 'Peringkat Agen ROC')
@section('page_title', 'Peringkat Agen ROC')
@section('page_subtitle', 'Hasil Pembobotan Kriteria dan Urutan Prioritas Agen (Perum BULOG / Parepare)')

@section('header_actions')
<button type="button" class="btn btn-outline-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modalUrutanKriteria">
    <i class="bi bi-sliders me-1"></i> Atur Urutan Kriteria
</button>
<form action="{{ route('admin.spk.calculate') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="period" value="{{ $period }}">
    <button type="submit" class="btn btn-bulog-navy btn-sm">
        <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang ROC
    </button>
</form>
@endsection

@section('content')
<!-- Pembobotan Kriteria ROC Card (Mockup Gambar B.5) -->
<div class="custom-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="card-title mb-0">Pembobotan Kriteria ROC</h3>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">
            Metode: Rank Order Centroid
        </span>
    </div>
    <p class="text-muted small mb-3">Bobot dihitung berdasarkan urutan tingkat kepentingan kriteria penilaian (FR-022 s.d. FR-025)</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 11px;">KODE</th>
                    <th scope="col" style="font-size: 11px;">KRITERIA</th>
                    <th scope="col" style="font-size: 11px;">JENIS</th>
                    <th scope="col" style="font-size: 11px;">URUTAN KEPENTINGAN</th>
                    <th scope="col" style="font-size: 11px;" class="text-end">BOBOT ROC</th>
                </tr>
            </thead>
            <tbody>
                @php $sumWeight = 0; @endphp
                @foreach($rocData['criteria'] as $criterion)
                    @php 
                        $w = $rocData['weights'][$criterion->code] ?? (float)$criterion->weight_roc;
                        $sumWeight += $w;
                    @endphp
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $criterion->code }}</td>
                        <td class="fw-semibold text-dark">
                            {{ $criterion->name }}
                            <small class="text-muted d-block" style="font-size: 11px;">{{ $criterion->description }}</small>
                        </td>
                        <td>
                            @if($criterion->type === 'benefit')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Benefit (Maksimal)</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Cost (Minimal)</span>
                            @endif
                        </td>
                        <td class="fw-bold text-center">#{{ $criterion->importance_rank }}</td>
                        <td class="fw-bolder text-end text-dark font-monospace fs-6">
                            {{ number_format($w, 4, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="4" class="text-end fw-bold">TOTAL BOBOT ROC (&Sigma; W):</th>
                    <th class="text-end fw-bolder text-success font-monospace fs-6">
                        {{ number_format($sumWeight, 4, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Hasil Pemeringkatan Agen Card (Mockup Gambar B.5) -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="card-title mb-0">Hasil Pemeringkatan Agen</h3>
        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1">
            Periode: {{ \Carbon\Carbon::parse($period . '-01')->translatedFormat('F Y') }}
        </span>
    </div>
    <p class="text-muted small mb-3">Urutan prioritas sebagai bahan pertimbangan petugas BULOG Parepare sebelum penetapan alokasi kuota</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 11px;" class="text-center">PERINGKAT</th>
                    <th scope="col" style="font-size: 11px;">NAMA AGEN / TOKO</th>
                    <th scope="col" style="font-size: 11px;">KODE AGEN</th>
                    <th scope="col" style="font-size: 11px;">NILAI AKHIR</th>
                    <th scope="col" style="font-size: 11px;">STATUS PRIORITAS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rocData['rankings'] as $item)
                <tr>
                    <td class="text-center">
                        @if($item['rank'] == 1)
                            <span class="badge rounded-circle bg-warning text-dark p-2" style="width: 28px; height: 28px; font-weight: bold;">1</span>
                        @elseif($item['rank'] == 2)
                            <span class="badge rounded-circle bg-secondary text-white p-2" style="width: 28px; height: 28px; font-weight: bold;">2</span>
                        @elseif($item['rank'] == 3)
                            <span class="badge rounded-circle bg-dark text-white p-2" style="width: 28px; height: 28px; font-weight: bold;">3</span>
                        @else
                            <span class="text-muted fw-bold">#{{ $item['rank'] }}</span>
                        @endif
                    </td>
                    <td class="fw-semibold text-primary">
                        {{ $item['agent']->store_name }}
                        <small class="text-muted d-block" style="font-size: 11px;">{{ $item['agent']->address }}</small>
                    </td>
                    <td class="font-monospace fw-bold">{{ $item['agent']->agent_code }}</td>
                    <td class="font-monospace fw-bold text-dark fs-6">
                        {{ number_format($item['final_score'], 3, ',', '.') }}
                    </td>
                    <td>
                        @if($item['priority_level'] === 'Prioritas tinggi')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold">
                                Prioritas tinggi
                            </span>
                        @elseif($item['priority_level'] === 'Prioritas sedang')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 fw-bold">
                                Prioritas sedang
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1">
                                Prioritas rendah
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada data pemeringkatan. Silakan verifikasi pengajuan agen terlebih dahulu.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(!empty($rocData['rankings']))
        <div class="mt-4 pt-3 border-top d-flex justify-content-end">
            <a href="{{ route('admin.spk.moora', ['period' => $period]) }}" class="btn btn-bulog-primary">
                Lanjut ke Rekomendasi Kuota MOORA <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    @endif
</div>

<!-- Modal Atur Urutan Kriteria (FR-022, FR-023) -->
<div class="modal fade" id="modalUrutanKriteria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.spk.criteria.rank') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Atur Urutan Kepentingan Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Tentukan urutan kepentingan kriteria dari 1 (terpenting) sampai 4. Sistem akan otomatis menghitung ulang bobot ROC.
                    </p>
                    @foreach($rocData['criteria'] as $c)
                    <div class="mb-3 d-flex align-items-center justify-content-between p-2 bg-light rounded">
                        <div>
                            <strong class="font-monospace text-primary">{{ $c->code }}</strong> - {{ $c->name }}
                            <small class="text-muted d-block">Jenis: {{ ucfirst($c->type) }}</small>
                        </div>
                        <div style="width: 90px;">
                            <input type="number" name="ranks[{{ $c->id }}]" class="form-control form-control-sm text-center fw-bold" value="{{ $c->importance_rank }}" min="1" max="4" required>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-primary">Simpan & Hitung Ulang Bobot</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
