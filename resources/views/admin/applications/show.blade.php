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
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3">
                <div>
                    <span class="text-muted small">Nomor Pengajuan</span>
                    <h3 class="font-monospace text-primary mb-0">{{ $application->nomor_pengajuan }}</h3>
                </div>
                <span class="badge {{ $application->status_badge_class }} px-3 py-2 fs-6">{{ $application->status }}</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Jumlah Kebutuhan Diajukan (C1)</small>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($application->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">Sisa Stok di Toko Mitra (C2)</small>
                        <h4 class="fw-bold text-secondary mb-0">{{ number_format($application->stok_tersisa, 0, ',', '.') }} kg</h4>
                    </div>
                </div>
            </div>

            <div class="table-responsive overflow-x-auto mb-4">
                <table class="table table-borderless small mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted" style="width: 40%; max-width: 200px;">Nama Toko:</td>
                            <td class="fw-bold">{{ $application->agen->nama_toko ?? '-' }} ({{ $application->agen->kode_agen ?? '-' }})</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat Toko:</td>
                            <td>{{ $application->agen->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kontak Agen:</td>
                            <td>{{ $application->agen->nomor_telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jumlah Pelanggan (C4):</td>
                            <td>{{ number_format($application->agen->jumlah_pelanggan ?? 0, 0, ',', '.') }} jiwa</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Periode:</td>
                            <td>{{ $application->periode }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($application->status === 'Diajukan')
                <div class="card border-primary p-3 bg-primary-subtle">
                    <h5 class="fw-bold text-primary mb-3">Keputusan Verifikasi Admin</h5>
                    <form action="{{ route('admin.applications.verify', $application->id_pengajuan) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Catatan Verifikasi</label>
                            <input type="text" name="catatan_verifikasi" class="form-control" placeholder="Contoh: Berkas pengajuan valid dan stok diverifikasi.">
                        </div>
                        <button type="submit" class="btn btn-bulog-primary">
                            <i class="bi bi-check-circle-fill me-1"></i> Verifikasi Pengajuan Ini
                        </button>
                    </form>
                    <hr>
                    <form action="{{ route('admin.applications.reject', $application->id_pengajuan) }}"
                          method="POST"
                          class="js-confirm-form"
                          data-confirm-title="Tolak Pengajuan Kebutuhan?"
                          data-confirm-target="{{ $application->nomor_pengajuan }} ({{ $application->agen->nama_toko ?? '-' }})"
                          data-confirm-message="Apakah Anda yakin ingin menolak pengajuan {target}? Status pengajuan akan berubah menjadi Ditolak.">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-danger">Alasan Penolakan</label>
                            <input type="text" name="alasan_penolakan" class="form-control" placeholder="Sebutkan alasan penolakan..." required>
                        </div>
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle-fill me-1"></i> Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @else
                <div class="alert alert-secondary small">
                    <strong>Pemeriksaan Selesai:</strong> Status pengajuan ini adalah <strong>{{ $application->status }}</strong>.
                    @if($application->catatan_verifikasi)
                        <div class="mt-1">Catatan: {{ $application->catatan_verifikasi }}</div>
                    @endif
                    @if($application->alasan_penolakan)
                        <div class="mt-1 text-danger">Alasan Penolakan: {{ $application->alasan_penolakan }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
