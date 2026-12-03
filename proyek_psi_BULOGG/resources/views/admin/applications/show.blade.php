@extends('layouts.admin')

@section('title', 'Pemeriksaan Pengajuan')
@section('page_title', 'Pemeriksaan & Verifikasi Pengajuan')
@section('page_subtitle', 'Verifikasi detail permohonan pasokan beras SPHP dari agen resmi')

@section('header_actions')
<a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div>
                    <span class="text-muted small">Nomor Pengajuan</span>
                    <h3 class="font-monospace text-primary mb-0">{{ $application->application_number }}</h3>
                </div>
                <div>
                    <span class="badge {{ $application->status_badge_class }} px-3 py-2 fs-6">
                        {{ $application->status_label }}
                    </span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Jumlah Kebutuhan Diajukan</small>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($application->quantity_requested_kg, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Sisa Stok di Toko Mitra</small>
                        <h4 class="fw-bold text-secondary mb-0">{{ number_format($application->remaining_stock_kg, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
            </div>

            <table class="table table-borderless small mb-4">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 200px;">Nama Toko:</td>
                        <td class="fw-bold">{{ $application->agent->store_name }} ({{ $application->agent->agent_code }})</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat Toko:</td>
                        <td>{{ $application->agent->address }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kontak Agen:</td>
                        <td>{{ $application->agent->phone_number }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jarak ke Gudang BULOG:</td>
                        <td>{{ $application->agent->distance_to_warehouse_km }} km</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Diajukan:</td>
                        <td>{{ $application->created_at->format('d F Y, H:i') }} WITA</td>
                    </tr>
                </tbody>
            </table>

            @if($application->status === 'pending')
                <div class="card border-primary p-3 bg-primary-subtle">
                    <h5 class="fw-bold text-primary mb-3">Keputusan Verifikasi Admin</h5>
                    <form action="{{ route('admin.applications.verify', $application->id) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Catatan Verifikasi</label>
                            <input type="text" name="verification_notes" class="form-control" placeholder="Contoh: Berkas pengajuan valid dan stok diverifikasi.">
                        </div>
                        <button type="submit" class="btn btn-bulog-primary">
                            <i class="bi bi-check-circle-fill me-1"></i> Verifikasi Pengajuan Ini
                        </button>
                    </form>

                    <hr>

                    <form action="{{ route('admin.applications.reject', $application->id) }}" method="POST" onsubmit="return confirm('Tolak pengajuan ini?')">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-danger">Alasan Penolakan</label>
                            <input type="text" name="rejection_reason" class="form-control" placeholder="Sebutkan alasan penolakan..." required>
                        </div>
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle-fill me-1"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @else
                <div class="alert alert-secondary small">
                    <strong>Pemeriksaan Selesai:</strong> Status pengajuan ini adalah <strong>{{ $application->status_label }}</strong>.
                    @if($application->verification_notes)
                        <div class="mt-1">Catatan: {{ $application->verification_notes }}</div>
                    @endif
                    @if($application->rejection_reason)
                        <div class="mt-1 text-danger">Alasan Penolakan: {{ $application->rejection_reason }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

