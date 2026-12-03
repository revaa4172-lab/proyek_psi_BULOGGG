@extends('layouts.admin')

@section('title', 'Rekomendasi Kuota MOORA')
@section('page_title', 'Rekomendasi Kuota MOORA')
@section('page_subtitle', 'Rekomendasi alokasi kuota beras berdasarkan metode MOORA dan stok tersedia gudang BULOG Parepare')

@section('header_actions')
<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.spk.detail', ['period' => $period]) }}" class="btn btn-outline-info btn-sm">
        <i class="bi bi-calculator me-1"></i> Detail Rumus &amp; Perhitungan ROC-MOORA
    </a>
    <form action="{{ route('admin.spk.calculate') }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="period" value="{{ $period }}">
        <button type="submit" class="btn btn-bulog-navy btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang MOORA
        </button>
    </form>
</div>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Stok Beras Tersedia</div>
                <div class="stat-sub"><code>SUM(batch_beras.stok_tersisa)</code></div>
                <div class="stat-value text-primary">{{ number_format($mooraData['available_stock'] ?? 0, 0, ',', '.') }} kg</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-boxes fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Kebutuhan Terverifikasi</div>
                <div class="stat-sub">Dari pengajuan berstatus Diverifikasi</div>
                <div class="stat-value text-warning">{{ number_format($mooraData['total_needed'] ?? 0, 0, ',', '.') }} kg</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-cart-check fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Sisa Stok Setelah Alokasi</div>
                <div class="stat-sub">Estimasi sisa stok gudang</div>
                <div class="stat-value text-success">{{ number_format($mooraData['remaining_surplus'] ?? 0, 0, ',', '.') }} kg</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-pie-chart-fill fs-4"></i>
            </div>
        </div>
    </div>
</div>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h3 class="card-title mb-0">Rekomendasi Kuota per Agen (Kelipatan 10 kg)</h3>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">
            Metode: MOORA (&varepsilon; = 0,001 &bull; Floor 10 kg)
        </span>
    </div>
    <p class="text-muted small mb-3">Hasil MOORA sebagai bahan pertimbangan penetapan kuota akhir petugas Perum BULOG Parepare</p>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>AGEN</th>
                    <th class="text-end">NILAI MOORA (y<sub>i</sub>)</th>
                    <th class="text-end">PROPORSI</th>
                    <th class="text-end">KEBUTUHAN</th>
                    <th class="text-end">REKOMENDASI KUOTA</th>
                    <th>STATUS PENETAPAN</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mooraData['recommendations'] ?? [] as $row)
                @php
                    $app = $row['pengajuan'];
                    $isApproved = $app && $app->status === 'Disetujui';
                @endphp
                <tr>
                    <td>
                        <strong class="text-primary">{{ $row['agen']->nama_toko }}</strong>
                        <small class="text-muted d-block font-monospace" style="font-size: 11px;">
                            {{ $row['agen']->kode_agen }} &bull; Peringkat ROC #{{ $row['roc_rank'] }}
                        </small>
                    </td>
                    <td class="text-end font-monospace fw-bold text-dark">{{ number_format($row['preference_rounded'], 4, ',', '.') }}</td>
                    <td class="text-end font-monospace">{{ number_format($row['proportion'] * 100, 2, ',', '.') }}%</td>
                    <td class="text-end fw-semibold text-secondary">{{ number_format($row['needed_quantity_kg'], 0, ',', '.') }} kg</td>
                    <td class="text-end fw-bold text-success fs-6">{{ number_format($row['recommended_quota_kg'], 0, ',', '.') }} kg</td>
                    <td>
                        @if($isApproved)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                Disetujui: {{ number_format($app->kuota_disetujui, 0, ',', '.') }} kg
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                Menunggu Penetapan
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($app)
                            <button type="button"
                                    class="btn btn-sm {{ $isApproved ? 'btn-outline-primary' : 'btn-bulog-navy' }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalApproveQuota{{ $row['id_agen'] }}">
                                {{ $isApproved ? 'Tinjau / Ubah' : 'Setujui Kuota' }}
                            </button>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>

                @if($app)
                @php
                    $availableStock = (float) ($mooraData['available_stock'] ?? 0);
                    $neededQty = (float) $row['needed_quantity_kg'];
                    $currentQuota = (float) ($app->kuota_disetujui ?: $row['recommended_quota_kg']);
                    $isMismatchWithRequest = abs($currentQuota - $neededQty) > 0.01;
                @endphp
                <div class="modal fade" id="modalApproveQuota{{ $row['id_agen'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form action="{{ route('admin.spk.quota.approve') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_pengajuan" value="{{ $app->id_pengajuan }}">
                                <input type="hidden" name="rekomendasi_kuota_kg" value="{{ $row['recommended_quota_kg'] }}">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Penetapan Kuota Akhir Distribusi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="p-3 bg-light rounded mb-3 small">
                                        <p class="mb-1"><strong>Nama Toko:</strong> {{ $row['agen']->nama_toko }} ({{ $row['agen']->kode_agen }})</p>
                                        <p class="mb-1"><strong>Kebutuhan Diajukan:</strong> {{ number_format($neededQty, 0, ',', '.') }} kg</p>
                                        <p class="mb-1"><strong>Rekomendasi Sistem MOORA:</strong> <span class="fw-bold text-primary">{{ number_format($row['recommended_quota_kg'], 0, ',', '.') }} kg</span></p>
                                        <p class="mb-0"><strong>Total Stok Gudang Tersedia:</strong> <span class="fw-bold text-success">{{ number_format($availableStock, 0, ',', '.') }} kg</span></p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kuota Akhir Ditetapkan Admin (kg) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number"
                                                   name="kuota_akhir_kg"
                                                   id="finalQuotaInput{{ $row['id_agen'] }}"
                                                   class="form-control fw-bold"
                                                   value="{{ old('kuota_akhir_kg', $currentQuota) }}"
                                                   min="0"
                                                   max="{{ $availableStock }}"
                                                   step="any"
                                                   required
                                                   oninput="checkQuotaMismatch({{ $row['id_agen'] }}, {{ $neededQty }})">
                                            <span class="input-group-text">kg</span>
                                        </div>
                                        <small class="text-muted">Batas maksimal sesuai stok gudang: {{ number_format($availableStock, 0, ',', '.') }} kg.</small>
                                    </div>

                                    <div class="mb-3" id="adjustmentReasonGroup{{ $row['id_agen'] }}" style="{{ $isMismatchWithRequest ? 'display:block;' : 'display:none;' }}">
                                        <label class="form-label small fw-bold text-danger">Alasan Pengurangan / Penyesuaian Kuota <span class="text-danger">*</span></label>
                                        <textarea name="alasan_penyesuaian"
                                                  id="adjustmentReason{{ $row['id_agen'] }}"
                                                  class="form-control"
                                                  rows="2"
                                                  placeholder="Wajib diisi jika kuota berbeda dari kebutuhan yang diajukan agen..."
                                                  {{ $isMismatchWithRequest ? 'required' : '' }}>{{ old('alasan_penyesuaian') }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-bulog-primary">Simpan &amp; Setujui Kuota</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada rekomendasi kuota. Pastikan terdapat pengajuan berstatus Diverifikasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(!empty($mooraData['recommendations']))
        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('admin.spk.detail', ['period' => $period]) }}" class="btn btn-outline-info">
                <i class="bi bi-calculator me-1"></i> Lihat Detail Rumus &amp; Konversi MOORA
            </a>
            <a href="{{ route('admin.distributions.index') }}" class="btn btn-bulog-navy">
                Lanjut ke Pencatatan Distribusi <i class="bi bi-truck ms-1"></i>
            </a>
        </div>
    @endif
</div>

<script>
function checkQuotaMismatch(agentId, neededQuota) {
    const input = document.getElementById('finalQuotaInput' + agentId);
    const reasonGroup = document.getElementById('adjustmentReasonGroup' + agentId);
    const reasonText = document.getElementById('adjustmentReason' + agentId);
    const currentVal = parseFloat(input.value) || 0;

    if (Math.abs(currentVal - neededQuota) > 0.01) {
        reasonGroup.style.display = 'block';
        reasonText.setAttribute('required', 'required');
    } else {
        reasonGroup.style.display = 'none';
        reasonText.removeAttribute('required');
    }
}
</script>
@endsection