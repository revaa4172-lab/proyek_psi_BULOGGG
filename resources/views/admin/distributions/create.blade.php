@extends('layouts.admin')

@section('title', 'Catat Pengiriman Baru')
@section('page_title', 'Catat Pengiriman Baru')
@section('page_subtitle', 'Penerbitan surat jalan pengiriman beras SPHP dari Gudang Perum BULOG Parepare')

@section('header_actions')
<a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="custom-card">
            <h4 class="card-title mb-3">Formulir Penerbitan Surat Jalan</h4>
            <form action="{{ route('admin.distributions.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Pengajuan Disetujui <span class="text-danger">*</span></label>
                        <select name="id_pengajuan" class="form-select" required>
                            <option value="">-- Pilih Pengajuan --</option>
                            @foreach($approvedApplications as $app)
                                @php
                                    $sudahKirim = \App\Models\Distribution::where('id_pengajuan', $app->id_pengajuan)->where('status', '!=', 'Ditolak')->sum('jumlah_kg');
                                    $sisaKuota = max(0, (float) $app->kuota_disetujui - $sudahKirim);
                                @endphp
                                <option value="{{ $app->id_pengajuan }}">
                                    {{ $app->nomor_pengajuan }} - {{ $app->agen->nama_toko ?? '-' }} (Sisa Kuota: {{ number_format($sisaKuota, 0, ',', '.') }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Batch Beras <span class="text-danger">*</span></label>
                        <select name="id_batch" class="form-select" required>
                            <option value="">-- Pilih Batch --</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id_batch }}">{{ $b->kode_batch }} - {{ $b->nama_produk }} (Stok: {{ number_format($b->stok_tersisa, 0, ',', '.') }} kg)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Kuantitas (kg) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_kg" class="form-control" step="10" min="10" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold">Tanggal Berangkat <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_berangkat" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold">Nama Supir <span class="text-danger">*</span></label>
                        <input type="text" name="nama_supir" class="form-control" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold">Plat Kendaraan <span class="text-danger">*</span></label>
                        <input type="text" name="plat_kendaraan" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.distributions.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-bulog-navy">Terbitkan Surat Jalan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
