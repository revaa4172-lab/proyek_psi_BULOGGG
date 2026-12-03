@extends('layouts.agent')

@section('title', 'Ajukan Kebutuhan')
@section('page_title', 'Ajukan Kebutuhan Beras')
@section('page_subtitle', 'Isi data kebutuhan beras toko Anda untuk diverifikasi oleh Admin Perum BULOG Parepare')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <h4 class="card-title mb-4">Formulir Pengajuan Kebutuhan Beras</h4>

            @php
                $isLocked = isset($pendingApplication) && $pendingApplication;
            @endphp

            @if($isLocked)
                <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
                    <i class="bi bi-hourglass-split fs-5 mt-1"></i>
                    <div>
                        <strong>Pengajuan Menunggu Verifikasi Admin:</strong> Anda masih memiliki pengajuan bernomor
                        <span class="badge bg-dark font-monospace">{{ $pendingApplication->nomor_pengajuan }}</span>
                        (Periode <strong>{{ $pendingApplication->periode }}</strong>) dengan status
                        <span class="badge {{ $pendingApplication->status_badge_class }}">{{ $pendingApplication->status }}</span>.
                        Formulir dapat digunakan kembali setelah Admin BULOG selesai memverifikasi pengajuan tersebut.
                    </div>
                </div>
            @endif

            <form action="{{ route('agent.applications.store') }}" method="POST">
                @csrf
                @if(!$agent && isset($daftarAgen))
                    <div class="mb-3">
                        <label for="idAgenSelect" class="form-label small fw-bold">Pilih Agen / Toko Resmi <span class="text-danger">*</span></label>
                        <select name="id_agen" id="idAgenSelect" class="form-select @error('id_agen') is-invalid @enderror" required>
                            <option value="">-- Pilih Toko Agen --</option>
                            @foreach($daftarAgen as $itemAgen)
                                <option value="{{ $itemAgen->id_agen }}" {{ (string) old('id_agen') === (string) $itemAgen->id_agen ? 'selected' : '' }}>
                                    {{ $itemAgen->nama_toko }} ({{ $itemAgen->kode_agen }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 11px;">Mode akses lintas-modul RBAC: pilih toko agen yang akan diajukan.</small>
                        @error('id_agen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nomor Pengajuan</label>
                        <input type="text" class="form-control bg-light font-monospace fw-semibold" value="{{ $suggestedCode }}" readonly>
                        <small class="text-muted" style="font-size: 11px;">Dibuat otomatis oleh sistem</small>
                    </div>
                    <div class="col-md-6">
                        <label for="periodeInput" class="form-label small fw-bold">Periode Pengajuan <span class="text-danger">*</span></label>
                        <input type="month"
                               id="periodeInput"
                               name="periode"
                               class="form-control fw-semibold @error('periode') is-invalid @enderror"
                               value="{{ old('periode', $currentPeriod) }}"
                               required
                               {{ $isLocked ? 'disabled' : '' }}>
                        <small class="text-muted" style="font-size: 11px;">Pilih bulan dan tahun periode distribusi secara fleksibel</small>
                        @error('periode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Jumlah Kebutuhan Beras (C1 - Benefit) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                   name="jumlah_kebutuhan_kg"
                                   class="form-control @error('jumlah_kebutuhan_kg') is-invalid @enderror"
                                   placeholder="Contoh: 2000"
                                   value="{{ old('jumlah_kebutuhan_kg') }}"
                                   min="1"
                                   step="1"
                                   required
                                   {{ $isLocked ? 'disabled' : '' }}>
                            <span class="input-group-text">kg</span>
                        </div>
                        @error('jumlah_kebutuhan_kg')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Stok Beras Tersisa di Toko (C2 - Cost) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                   name="stok_tersisa"
                                   class="form-control @error('stok_tersisa') is-invalid @enderror"
                                   placeholder="Contoh: 200"
                                   value="{{ old('stok_tersisa') }}"
                                   min="0"
                                   step="1"
                                   required
                                   {{ $isLocked ? 'disabled' : '' }}>
                            <span class="input-group-text">kg</span>
                        </div>
                        @error('stok_tersisa')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Tanggal Dibutuhkan</label>
                    <input type="date"
                           name="tanggal_dibutuhkan"
                           class="form-control @error('tanggal_dibutuhkan') is-invalid @enderror"
                           value="{{ old('tanggal_dibutuhkan', date('Y-m-d', strtotime('+3 days'))) }}"
                           {{ $isLocked ? 'disabled' : '' }}>
                    @error('tanggal_dibutuhkan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Catatan Agen</label>
                    <textarea name="catatan_agen"
                              class="form-control @error('catatan_agen') is-invalid @enderror"
                              rows="3"
                              placeholder="Informasi pendukung untuk verifikasi Admin BULOG..."
                              {{ $isLocked ? 'disabled' : '' }}>{{ old('catatan_agen') }}</textarea>
                    @error('catatan_agen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('agent.applications.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-bulog-navy px-4" {{ $isLocked ? 'disabled' : '' }}>
                        <i class="bi bi-send-fill me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="custom-card border-0 bg-light">
            <h5 class="fw-bold text-dark mb-3">Ketentuan Pengajuan</h5>
            <ul class="small text-secondary ps-3 mb-0">
                <li class="mb-2">Agen bebas memilih <strong>Periode Pengajuan</strong> (bulan &amp; tahun) sesuai jadwal kebutuhan stok toko.</li>
                <li class="mb-2">Pengajuan yang dikirim berstatus <strong>Diajukan</strong> dan akan diverifikasi Admin BULOG.</li>
                <li class="mb-2">Pengajuan yang sudah berstatus <strong>Diverifikasi</strong> atau <strong>Disetujui</strong> tidak mengunci formulir sehingga agen dapat mengajukan kembali untuk kebutuhan/periode berikutnya.</li>
                <li class="mb-0">Formulir hanya dibatasi sementara apabila masih ada pengajuan berstatus <strong>Diajukan</strong> yang belum diverifikasi Admin.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
