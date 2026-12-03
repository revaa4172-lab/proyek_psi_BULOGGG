@extends('layouts.agent')

@section('title', 'Status Pengajuan')
@section('page_title', 'Status Pengajuan')
@section('page_subtitle', 'Pantau perkembangan pengajuan kebutuhan Beras Anda tanpa perlu bertanya langsung ke Admin')

@section('header_actions')
<a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-navy">
    <i class="bi bi-send-fill me-1"></i> Ajukan Permohonan Baru
</a>
@endsection

@section('content')
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="card-title mb-1">Daftar Pengajuan Saya</h3>
            <p class="text-muted small mb-0">Riwayat permohonan pasokan beras SPHP untuk {{ $agent->store_name }} ({{ $agent->agent_code }})</p>
        </div>
    </div>

    <!-- Filter & Search (Mockup Gambar B.13) -->
    <form method="GET" action="{{ route('agent.applications.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" 
                   name="search" 
                   class="form-control form-control-sm" 
                   placeholder="Cari No. Pengajuan..." 
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Diajukan (Menunggu)</option>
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
                <a href="{{ route('agent.applications.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        @endif
    </form>

    <!-- Table List (Mockup Gambar B.13) -->
    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 11px;">NO. PENGAJUAN</th>
                    <th scope="col" style="font-size: 11px;">TANGGAL</th>
                    <th scope="col" style="font-size: 11px;">PERIODE</th>
                    <th scope="col" style="font-size: 11px;">JUMLAH</th>
                    <th scope="col" style="font-size: 11px;">STATUS</th>
                    <th scope="col" style="font-size: 11px;" class="text-center">DETAIL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td class="fw-bold font-monospace text-primary">{{ $app->application_number }}</td>
                    <td>{{ $app->created_at->format('d-m-Y') }}</td>
                    <td class="text-secondary fw-semibold">
                        {{ $app->needed_date ? $app->needed_date->translatedFormat('M Y') : $app->created_at->translatedFormat('M Y') }}
                    </td>
                    <td class="fw-bold text-dark">{{ number_format($app->quantity_requested_kg, 0, ',', '.') }} kg</td>
                    <td>
                        <span class="badge {{ $app->status_badge_class }} px-2 py-1">
                            {{ $app->status_label }}
                        </span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $app->id }}">
                            <i class="bi bi-eye"></i> Detail
                        </button>
                    </td>
                </tr>

                <!-- Modal Detail Pengajuan -->
                <div class="modal fade" id="modalDetail{{ $app->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Detail Pengajuan: {{ $app->application_number }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="list-group list-group-flush mb-3">
                                    <div class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Nomor Pengajuan:</span>
                                        <strong class="font-monospace">{{ $app->application_number }}</strong>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Status:</span>
                                        <span class="badge {{ $app->status_badge_class }}">{{ $app->status_label }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Jumlah Permintaan:</span>
                                        <strong>{{ number_format($app->quantity_requested_kg, 0, ',', '.') }} kg</strong>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Sisa Stok di Toko:</span>
                                        <span>{{ number_format($app->remaining_stock_kg, 0, ',', '.') }} kg</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Tanggal Dibutuhkan:</span>
                                        <span>{{ $app->needed_date ? $app->needed_date->translatedFormat('d F Y') : '-' }}</span>
                                    </div>
                                    @if($app->approved_quota_kg)
                                    <div class="list-group-item d-flex justify-content-between px-0 bg-success-subtle p-2 rounded">
                                        <span class="fw-bold text-success">Kuota Disetujui Admin:</span>
                                        <strong class="text-success fs-6">{{ number_format($app->approved_quota_kg, 0, ',', '.') }} kg</strong>
                                    </div>
                                    @endif
                                </div>

                                @if($app->verification_notes)
                                    <div class="alert alert-info py-2 small mb-2">
                                        <strong>Catatan Verifikasi Admin:</strong><br>
                                        {{ $app->verification_notes }}
                                    </div>
                                @endif

                                @if($app->rejection_reason)
                                    <div class="alert alert-danger py-2 small mb-2">
                                        <strong>Alasan Penolakan:</strong><br>
                                        {{ $app->rejection_reason }}
                                    </div>
                                @endif

                                @if($app->notes)
                                    <div class="border rounded p-2 bg-light small">
                                        <strong class="text-muted">Catatan Tambahan Anda:</strong><br>
                                        {{ $app->notes }}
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
                        Belum ada data pengajuan kebutuhan beras.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Bottom Bar (Mockup Gambar B.13) -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-2 border-top">
        <small class="text-muted">Menampilkan {{ $applications->count() }} dari {{ $applications->total() }} pengajuan</small>
        <a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-navy btn-sm">
            <i class="bi bi-send-fill me-1"></i> Ajukan Pengajuan
        </a>
    </div>

    <div class="mt-3">
        {{ $applications->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
