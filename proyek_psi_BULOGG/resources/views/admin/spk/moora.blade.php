@extends('layouts.admin')

@section('title', 'Rekomendasi Kuota MOORA')
@section('page_title', 'Rekomendasi Kuota MOORA')
@section('page_subtitle', 'Simulasi rekomendasi alokasi berdasarkan kriteria dan stok tersedia (Perum BULOG / Parepare)')

@section('header_actions')
<form action="{{ route('admin.spk.calculate') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="period" value="{{ $period }}">
    <button type="submit" class="btn btn-bulog-navy btn-sm">
        <i class="bi bi-arrow-repeat me-1"></i> Hitung Ulang MOORA
    </button>
</form>
@endsection

@section('content')
<div class="mb-3">
    <span class="badge bg-warning text-dark px-3 py-2 fw-semibold rounded-pill">
        <i class="bi bi-calculator me-1"></i> SIMULASI PERHITUNGAN SPK
    </span>
</div>

<!-- 3 Top Stat Boxes (Mockup Gambar B.6) -->
<div class="row g-4 mb-4">
    <!-- Stat 1: Stok Siap Distribusi -->
    <div class="col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Stok Siap Distribusi</div>
                <div class="stat-sub">Total stok tersedia di gudang</div>
                <div class="stat-value text-primary">
                    {{ number_format($mooraData['available_stock'] ?? 12000, 0, ',', '.') }} kg
                </div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-boxes fs-4"></i>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Kebutuhan -->
    <div class="col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Kebutuhan</div>
                <div class="stat-sub">Dari pengajuan terverifikasi</div>
                <div class="stat-value text-warning">
                    {{ number_format($mooraData['total_needed'] ?? 8500, 0, ',', '.') }} kg
                </div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                <i class="bi bi-cart-check fs-4"></i>
            </div>
        </div>
    </div>

    <!-- Stat 3: Sisa Setelah Alokasi -->
    <div class="col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Sisa Setelah Alokasi</div>
                <div class="stat-sub">Estimasi sisa stok gudang</div>
                <div class="stat-value text-success">
                    {{ number_format($mooraData['remaining_surplus'] ?? 3500, 0, ',', '.') }} kg
                </div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-pie-chart-fill fs-4"></i>
            </div>
        </div>
    </div>
</div>

<!-- Rekomendasi Kuota per Agen Card (Mockup Gambar B.6) -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="card-title mb-0">Rekomendasi Kuota per Agen</h3>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">
            Metode: Multi-Objective Optimization on the basis of Ratio Analysis (MOORA)
        </span>
    </div>
    <p class="text-muted small mb-3">Hasil MOORA menjadi bahan pertimbangan petugas BULOG sebelum penetapan final (FR-030 s.d. FR-041)</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 11px;">AGEN</th>
                    <th scope="col" style="font-size: 11px;">NILAI MOORA</th>
                    <th scope="col" style="font-size: 11px;">KEBUTUHAN</th>
                    <th scope="col" style="font-size: 11px;">REKOMENDASI KUOTA</th>
                    <th scope="col" style="font-size: 11px;">STATUS PENETAPAN</th>
                    <th scope="col" style="font-size: 11px;" class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mooraData['recommendations'] ?? [] as $row)
                @php
                    $isApproved = $row['application'] && $row['application']->status === 'approved';
                @endphp
                <tr>
                    <td>
                        <strong class="text-primary">{{ $row['agent']->store_name }}</strong>
                        <small class="text-muted d-block font-monospace" style="font-size: 11px;">
                            {{ $row['agent']->agent_code }} • Peringkat ROC #{{ $row['roc_rank'] }}
                        </small>
                    </td>
                    <td class="font-monospace fw-bold text-dark fs-6">
                        {{ number_format($row['preference_raw'], 3, ',', '.') }}
                    </td>
                    <td class="fw-semibold text-secondary">
                        {{ number_format($row['needed_quantity_kg'], 0, ',', '.') }} kg
                    </td>
                    <td class="fw-bold text-dark fs-6">
                        {{ number_format($row['recommended_quota_kg'], 0, ',', '.') }} kg
                    </td>
                    <td>
                        @if($isApproved)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                Disetujui: {{ number_format($row['application']->approved_quota_kg, 0, ',', '.') }} kg
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                Menunggu Penetapan
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row['application'])
                            <button type="button" 
                                    class="btn btn-sm {{ $isApproved ? 'btn-outline-primary' : 'btn-bulog-navy' }}" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalApproveQuota{{ $row['agent_id'] }}">
                                {{ $isApproved ? 'Tinjau / Ubah' : 'Setujui Kuota' }}
                            </button>
                        @else
                            <span class="text-muted small">Belum ada pengajuan</span>
                        @endif
                    </td>
                </tr>

                <!-- Modal Penetapan Kuota Akhir (FR-037 s.d. FR-041) -->
                @if($row['application'])
                <div class="modal fade" id="modalApproveQuota{{ $row['agent_id'] }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.spk.quota.approve') }}" method="POST">
                                @csrf
                                <input type="hidden" name="application_id" value="{{ $row['application']->id }}">
                                <input type="hidden" name="recommended_quota_kg" value="{{ $row['recommended_quota_kg'] }}">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Penetapan Kuota Akhir Distribusi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="p-3 bg-light rounded mb-3">
                                        <p class="mb-1 small"><strong>Nama Toko:</strong> {{ $row['agent']->store_name }} ({{ $row['agent']->agent_code }})</p>
                                        <p class="mb-1 small"><strong>Kebutuhan Diajukan:</strong> {{ number_format($row['needed_quantity_kg'], 0, ',', '.') }} kg</p>
                                        <p class="mb-0 small"><strong>Rekomendasi Sistem MOORA:</strong> <span class="fw-bold text-primary">{{ number_format($row['recommended_quota_kg'], 0, ',', '.') }} kg</span></p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kuota Akhir yang Ditetapkan Admin (kg) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   name="final_quota_kg" 
                                                   id="finalQuotaInput{{ $row['agent_id'] }}" 
                                                   class="form-control fw-bold" 
                                                   value="{{ old('final_quota_kg', $row['application']->approved_quota_kg ?: $row['recommended_quota_kg']) }}" 
                                                   min="1" 
                                                   max="{{ $row['needed_quantity_kg'] }}" 
                                                   step="10" 
                                                   required 
                                                   oninput="checkQuotaMismatch({{ $row['agent_id'] }}, {{ $row['recommended_quota_kg'] }})">
                                            <span class="input-group-text">kg</span>
                                        </div>
                                        <small class="text-muted">Maksimal sebesar kebutuhan diajukan ({{ number_format($row['needed_quantity_kg'], 0, ',', '.') }} kg).</small>
                                    </div>

                                    <div class="mb-3" id="adjustmentReasonGroup{{ $row['agent_id'] }}" style="{{ ($row['application']->approved_quota_kg && $row['application']->approved_quota_kg != $row['recommended_quota_kg']) ? 'display:block;' : 'display:none;' }}">
                                        <label class="form-label small fw-bold text-danger">Alasan Penyesuaian Kuota (Wajib jika berbeda dari rekomendasi) <span class="text-danger">*</span></label>
                                        <textarea name="adjustment_reason" 
                                                  id="adjustmentReason{{ $row['agent_id'] }}" 
                                                  class="form-control" 
                                                  rows="2" 
                                                  placeholder="Jelaskan alasan penyesuaian kuota (misal: prioritas stabilitas pasar kelurahan, stok gudang khusus, dsb)..."></textarea>
                                        <small class="text-muted" style="font-size: 11px;">Sesuai ketentuan FR-039, penetapan kuota yang berbeda dari rekomendasi wajib memiliki catatan pertimbangan.</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-bulog-primary">
                                        <i class="bi bi-check-circle-fill me-1"></i> Simpan & Setujui Kuota
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada data rekomendasi kuota. Pastikan telah ada pengajuan berstatus diverifikasi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(!empty($mooraData['recommendations']))
        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
            <span class="text-muted small">Total Beras Dialokasikan: <strong>{{ number_format($mooraData['total_recommended'] ?? 0, 0, ',', '.') }} kg</strong></span>
            <a href="{{ route('admin.distributions.index') }}" class="btn btn-bulog-navy">
                Lanjut ke Pencatatan Realisasi Distribusi <i class="bi bi-truck ms-1"></i>
            </a>
        </div>
    @endif
</div>

<script>
function checkQuotaMismatch(agentId, recommendedQuota) {
    const input = document.getElementById('finalQuotaInput' + agentId);
    const reasonGroup = document.getElementById('adjustmentReasonGroup' + agentId);
    const reasonText = document.getElementById('adjustmentReason' + agentId);
    
    const currentVal = parseFloat(input.value) || 0;
    if (Math.abs(currentVal - recommendedQuota) > 0.01) {
        reasonGroup.style.display = 'block';
        reasonText.setAttribute('required', 'required');
    } else {
        reasonGroup.style.display = 'none';
        reasonText.removeAttribute('required');
    }
}
</script>
@endsection
