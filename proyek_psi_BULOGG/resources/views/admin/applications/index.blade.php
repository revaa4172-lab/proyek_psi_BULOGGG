@extends('layouts.admin')

@section('title', 'Verifikasi Pengajuan Kebutuhan')
@section('page_title', 'Verifikasi Pengajuan Kebutuhan')
@section('page_subtitle', 'Tinjau Kebutuhan Beras Yang diajukan Mitra (Perum BULOG / Parepare)')

@section('content')
<!-- Metric Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-label">Menunggu Verifikasi</span>
            <h3 class="stat-value text-warning mt-2 mb-0">{{ $pendingCount }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-label">Telah Diverifikasi</span>
            <h3 class="stat-value text-info mt-2 mb-0">{{ $verifiedCount }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-label">Disetujui Kuota</span>
            <h3 class="stat-value text-success mt-2 mb-0">{{ $approvedCount }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <span class="stat-label">Pengajuan Ditolak</span>
            <h3 class="stat-value text-danger mt-2 mb-0">{{ $rejectedCount }}</h3>
        </div>
    </div>
</div>

<!-- Main Table Card (Mockup Gambar B.4) -->
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h3 class="card-title mb-1">Daftar Pengajuan Masuk</h3>
            <p class="text-muted small mb-0">Verifikasi Kebutuhan Sebelum Proses Penentuan Prioritas dan Kuota (FR-019 s.d. FR-021)</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.applications.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" 
                   name="search" 
                   class="form-control form-control-sm" 
                   placeholder="Cari No. Pengajuan atau nama toko/agen..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-bulog-primary w-100">Filter</button>
        </div>
        @if(request()->hasAny(['search', 'status']))
            <div class="col-md-2">
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        @endif
    </form>

    <!-- Table (Mockup Gambar B.4) -->
    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 11px;">NO. PENGAJUAN</th>
                    <th scope="col" style="font-size: 11px;">AGEN</th>
                    <th scope="col" style="font-size: 11px;">KEBUTUHAN</th>
                    <th scope="col" style="font-size: 11px;">TANGGAL</th>
                    <th scope="col" style="font-size: 11px;">STATUS</th>
                    <th scope="col" style="font-size: 11px;" class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td class="fw-bold font-monospace text-dark">{{ $app->application_number }}</td>
                    <td>
                        <strong class="text-primary">{{ $app->agent->store_name }}</strong>
                        <small class="text-muted d-block" style="font-size: 11px;">
                            {{ $app->agent->agent_code }} • Sisa Stok: {{ number_format($app->remaining_stock_kg, 0, ',', '.') }} kg
                        </small>
                    </td>
                    <td class="fw-bold text-dark">{{ number_format($app->quantity_requested_kg, 0, ',', '.') }} kg</td>
                    <td>{{ $app->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $app->status_badge_class }} px-2 py-1">
                            {{ $app->status_label }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($app->status === 'pending')
                            <!-- Active Verifikasi button matching Gambar B.4 -->
                            <button type="button" class="btn btn-sm btn-bulog-navy" data-bs-toggle="modal" data-bs-target="#modalVerifikasi{{ $app->id }}">
                                <i class="bi bi-check-circle me-1"></i> Verifikasi
                            </button>
                        @else
                            <!-- Disabled/grayed button matching Gambar B.4 -->
                            <button type="button" class="btn btn-sm btn-secondary opacity-75" data-bs-toggle="modal" data-bs-target="#modalVerifikasi{{ $app->id }}">
                                <i class="bi bi-check-circle me-1"></i> Verifikasi
                            </button>
                        @endif
                    </td>
                </tr>

                <!-- Modal Verifikasi Pengajuan -->
                <div class="modal fade" id="modalVerifikasi{{ $app->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Pemeriksaan & Verifikasi Pengajuan: {{ $app->application_number }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded">
                                            <h6 class="fw-bold text-dark mb-2">Profil Toko / Agen</h6>
                                            <p class="mb-1 small"><strong>Nama Toko:</strong> {{ $app->agent->store_name }}</p>
                                            <p class="mb-1 small"><strong>Kode Agen:</strong> {{ $app->agent->agent_code }}</p>
                                            <p class="mb-1 small"><strong>Alamat:</strong> {{ $app->agent->address }}</p>
                                            <p class="mb-1 small"><strong>Jarak ke Gudang:</strong> {{ $app->agent->distance_to_warehouse_km }} km</p>
                                            <p class="mb-0 small"><strong>Basis Pelanggan:</strong> {{ $app->agent->customer_coverage_count ?: 200 }} jiwa/pelanggan</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded">
                                            <h6 class="fw-bold text-dark mb-2">Parameter Kebutuhan Diajukan</h6>
                                            <p class="mb-1 small"><strong>Permintaan (C1 - Benefit):</strong> <span class="fw-bold text-primary">{{ number_format($app->quantity_requested_kg, 0, ',', '.') }} kg</span></p>
                                            <p class="mb-1 small"><strong>Sisa Stok Toko (C2 - Cost):</strong> <span class="fw-bold text-warning-emphasis">{{ number_format($app->remaining_stock_kg, 0, ',', '.') }} kg</span></p>
                                            <p class="mb-1 small"><strong>Tanggal Dibutuhkan:</strong> {{ $app->needed_date ? $app->needed_date->format('d-m-Y') : '-' }}</p>
                                            <p class="mb-0 small"><strong>Status Saat Ini:</strong> <span class="badge {{ $app->status_badge_class }}">{{ $app->status_label }}</span></p>
                                        </div>
                                    </div>
                                </div>

                                @if($app->notes)
                                    <div class="alert alert-light border small mb-3">
                                        <strong>Catatan dari Agen:</strong><br>
                                        {{ $app->notes }}
                                    </div>
                                @endif

                                @if($app->status === 'pending')
                                    <div class="card border-primary-subtle p-3 mb-3 bg-primary-subtle">
                                        <h6 class="fw-bold text-primary mb-2">Tindakan Admin BULOG</h6>
                                        <p class="small text-muted mb-3">
                                            Menyetujui verifikasi akan memasukkan agen ini ke dalam matriks keputusan SPK (ROC & MOORA).
                                        </p>

                                        <form action="{{ route('admin.applications.verify', $app->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Catatan Verifikasi</label>
                                                <input type="text" name="verification_notes" class="form-control form-control-sm" placeholder="Contoh: Berkas pengajuan dan sisa stok toko telah diverifikasi via telepon/lapangan.">
                                            </div>
                                            <button type="submit" class="btn btn-bulog-primary btn-sm">
                                                <i class="bi bi-check2-circle me-1"></i> Setujui Verifikasi Pengajuan
                                            </button>
                                        </form>

                                        <hr class="my-2">

                                        <form action="{{ route('admin.applications.reject', $app->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                                            @csrf
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold text-danger">Tolak Pengajuan (Wajib isi alasan)</label>
                                                <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Contoh: Sisa stok di toko masih melimpah / di luar kuota alokasi periode ini." required>
                                            </div>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="alert alert-secondary small">
                                        <strong>Status Pemeriksaan:</strong> Pengajuan ini telah berstatus <strong>{{ $app->status_label }}</strong> 
                                        @if($app->verifiedBy)
                                            oleh <strong>{{ $app->verifiedBy->name }}</strong> pada {{ $app->verified_at ? $app->verified_at->format('d-m-Y H:i') : '' }} WITA.
                                        @endif
                                        @if($app->verification_notes)
                                            <br><em>Catatan: {{ $app->verification_notes }}</em>
                                        @endif
                                        @if($app->rejection_reason)
                                            <br><em class="text-danger">Alasan Penolakan: {{ $app->rejection_reason }}</em>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada pengajuan kebutuhan beras yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $applications->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
