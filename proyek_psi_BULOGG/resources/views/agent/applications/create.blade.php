@extends('layouts.agent')

@section('title', 'Ajukan Kebutuhan')
@section('page_title', 'Ajukan Kebutuhan')
@section('page_subtitle', 'Isi Data Kebutuhan Beras Anda. Pengajuan akan diverifikasi oleh Admin BULOG')

@section('content')
<div class="row g-4">
    <!-- Left: Formulir Pengajuan (Mockup Gambar B.12) -->
    <div class="col-lg-8">
        <div class="custom-card">
            <h4 class="card-title mb-4">Formulir Pengajuan Kebutuhan Beras</h4>

            @if(isset($activeApplication) && $activeApplication)
                <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>
                        <strong>Pengajuan Aktif Ditemukan:</strong> Anda telah memiliki pengajuan aktif pada periode ini dengan nomor 
                        <span class="badge bg-dark font-monospace">{{ $activeApplication->application_number }}</span> berstatus 
                        <span class="badge {{ $activeApplication->status_badge_class }}">{{ $activeApplication->status_label }}</span>. 
                        Sesuai ketentuan, Anda hanya dapat memiliki 1 pengajuan aktif per periode.
                    </div>
                </div>
            @endif

            <form action="{{ route('agent.applications.store') }}" method="POST">
                @csrf

                <!-- Row 1: ID Pengajuan & Tanggal Pengajuan -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">ID Pengajuan</label>
                        <input type="text" class="form-control bg-light font-monospace fw-semibold" value="{{ $suggestedCode }}" readonly>
                        <small class="text-muted" style="font-size: 11px;">Dibuat otomatis oleh sistem</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Tanggal Pengajuan</label>
                        <input type="text" class="form-control bg-light" value="{{ date('d-m-Y') }}" readonly>
                        <small class="text-muted" style="font-size: 11px;">Waktu pencatatan sistem</small>
                    </div>
                </div>

                <!-- Row 2: Periode & Agen / Toko -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Periode</label>
                        <input type="text" class="form-control bg-light fw-semibold" value="{{ $periodDisplay }}" readonly>
                        <small class="text-muted" style="font-size: 11px;">Siklus distribusi alokasi berjalan</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Agen / Toko</label>
                        <input type="text" class="form-control bg-light fw-semibold" value="{{ $agent->agent_code }} - {{ $agent->store_name }}" readonly>
                        <small class="text-muted" style="font-size: 11px;">Identitas akun toko terverifikasi</small>
                    </div>
                </div>

                <!-- Row 3: Jumlah Kebutuhan & Stok Tersisa -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Jumlah Kebutuhan Beras <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" 
                                   name="quantity_requested_kg" 
                                   class="form-control @error('quantity_requested_kg') is-invalid @enderror" 
                                   placeholder="Contoh: 2000" 
                                   value="{{ old('quantity_requested_kg') }}" 
                                   min="1" 
                                   step="1" 
                                   required 
                                   {{ isset($activeApplication) && $activeApplication ? 'disabled' : '' }}>
                            <span class="input-group-text bg-white fw-semibold">kg</span>
                        </div>
                        <small class="text-muted" style="font-size: 11px;">Jumlah beras yang Anda minta (Kriteria C1 - Benefit)</small>
                        @error('quantity_requested_kg')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Stok Beras Tersisa di Toko <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" 
                                   name="remaining_stock_kg" 
                                   class="form-control @error('remaining_stock_kg') is-invalid @enderror" 
                                   placeholder="Contoh: 350" 
                                   value="{{ old('remaining_stock_kg') }}" 
                                   min="0" 
                                   step="1" 
                                   required 
                                   {{ isset($activeApplication) && $activeApplication ? 'disabled' : '' }}>
                            <span class="input-group-text bg-white fw-semibold">kg</span>
                        </div>
                        <small class="text-muted" style="font-size: 11px;">Dipakai sebagai salah satu kriteria penilaian (Kriteria C2 - Cost)</small>
                        @error('remaining_stock_kg')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 4: Keterangan Pendukung -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">Keterangan Pendukung</label>
                    <textarea name="notes" 
                              class="form-control" 
                              rows="3" 
                              placeholder="Contoh: Kebutuhan meningkat menjelang akhir bulan karena jumlah pelanggan bertambah..." 
                              {{ isset($activeApplication) && $activeApplication ? 'disabled' : '' }}>{{ old('notes') }}</textarea>
                    <small class="text-muted" style="font-size: 11px;">Informasi tambahan untuk membantu verifikasi Admin BULOG</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('agent.applications.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" 
                            class="btn btn-bulog-navy px-4" 
                            {{ isset($activeApplication) && $activeApplication ? 'disabled' : '' }}>
                        <i class="bi bi-send-fill me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right: Ketentuan Pengajuan (Mockup Gambar B.12) -->
    <div class="col-lg-4">
        <div class="custom-card border-0 bg-light">
            <h5 class="fw-bold text-dark mb-3">Ketentuan Pengajuan</h5>
            <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                <li class="d-flex align-items-start gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 22px; height: 22px; font-size: 12px;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <span class="small text-secondary">Seluruh kolom wajib terisi dengan data yang valid dan akurat.</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 22px; height: 22px; font-size: 12px;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <span class="small text-secondary">Jumlah kebutuhan dan stok berupa angka, kebutuhan harus lebih dari nol (kg).</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 22px; height: 22px; font-size: 12px;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <span class="small text-secondary">Hanya satu pengajuan aktif untuk setiap periode penyaluran.</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 22px; height: 22px; font-size: 12px;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <span class="small text-secondary">Pengajuan berstatus Diajukan dan notifikasi otomatis dikirim ke Admin BULOG untuk verifikasi.</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
