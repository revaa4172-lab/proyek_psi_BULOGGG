@extends('layouts.agent')

@section('title', 'Detail Pengajuan')
@section('page_title', 'Detail Pengajuan Kebutuhan Beras')
@section('page_subtitle', 'Informasi lengkap status pengajuan pasokan beras SPHP')

@section('header_actions')
<a href="{{ route('agent.applications.index') }}" class="btn btn-outline-secondary">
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
                        <small class="text-muted d-block">Sisa Stok di Toko Agen</small>
                        <h4 class="fw-bold text-secondary mb-0">{{ number_format($application->remaining_stock_kg, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
            </div>

            @if($application->approved_quota_kg)
                <div class="p-3 bg-success-subtle border border-success-subtle rounded mb-4">
                    <small class="text-success fw-bold d-block text-uppercase">Kuota Akhir yang Ditetapkan Admin BULOG</small>
                    <h3 class="fw-bolder text-success mb-0">{{ number_format($application->approved_quota_kg, 0, ',', '.') }} kg</h3>
                </div>
            @endif

            <table class="table table-borderless small mb-4">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 200px;">Tanggal Pengajuan:</td>
                        <td class="fw-semibold">{{ $application->created_at->translatedFormat('d F Y, H:i') }} WITA</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Dibutuhkan:</td>
                        <td class="fw-semibold">{{ $application->needed_date ? $application->needed_date->translatedFormat('d F Y') : '-' }}</td>
                    </tr>
                    @if($application->verifiedBy)
                    <tr>
                        <td class="text-muted">Diverifikasi Oleh:</td>
                        <td class="fw-semibold">{{ $application->verifiedBy->name }} ({{ $application->verified_at ? $application->verified_at->translatedFormat('d F Y, H:i') : '-' }} WITA)</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            @if($application->verification_notes)
                <div class="alert alert-info py-2 small mb-3">
                    <strong>Catatan Verifikasi Admin:</strong><br>
                    {{ $application->verification_notes }}
                </div>
            @endif

            @if($application->rejection_reason)
                <div class="alert alert-danger py-2 small mb-3">
                    <strong>Alasan Penolakan:</strong><br>
                    {{ $application->rejection_reason }}
                </div>
            @endif

            @if($application->notes)
                <div class="p-3 bg-light rounded small">
                    <strong class="text-muted d-block mb-1">Catatan Tambahan Pengajuan:</strong>
                    {{ $application->notes }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

