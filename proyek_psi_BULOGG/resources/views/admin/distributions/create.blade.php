@extends('layouts.admin')

@section('title', 'Catat Pengiriman Distribusi Baru')
@section('page_title', 'Catat Pengiriman Baru')
@section('page_subtitle', 'Penerbitan surat jalan dan alokasi armada pengiriman beras ke toko agen')

@section('header_actions')
<a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            <h4 class="card-title mb-3">Formulir Penerbitan Surat Jalan Penyaluran</h4>

            <form action="{{ route('admin.distributions.store') }}" method="POST">
                @csrf
                <div class="alert alert-info py-2 small mb-4">
                    <i class="bi bi-shield-check me-1"></i> Setiap surat jalan yang dicatat akan secara otomatis dihitung tanda tangan integritas <strong>HMAC-SHA256</strong> dan memotong sisa stok batch gudang secara atomik.
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Pilih Permohonan Kuota Terverifikasi <span class="text-danger">*</span></label>
                        <select name="application_id" class="form-select" required>
                            <option value="">-- Pilih Permohonan Agen --</option>
                            @foreach($approvedApplications as $app)
                                @php
                                    $alreadySent = \App\Models\Distribution::where('application_id', $app->id)->where('status', '!=', 'cancelled')->sum('quantity_kg');
                                    $remQuota = (float) $app->approved_quota_kg - $alreadySent;
                                @endphp
                                <option value="{{ $app->id }}" {{ old('application_id') == $app->id ? 'selected' : '' }}>
                                    {{ $app->application_number }} - {{ $app->agent->store_name }} (Disetujui: {{ number_format($app->approved_quota_kg, 0) }} kg | Sisa: {{ number_format($remQuota, 0) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pilih Batch Beras Gudang <span class="text-danger">*</span></label>
                        <select name="rice_batch_id" class="form-select" required>
                            <option value="">-- Pilih Batch Sumber --</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id }}" {{ old('rice_batch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->batch_code }} - {{ $b->product_name }} (Stok: {{ number_format($b->remaining_quantity_kg, 0) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kuantitas Distribusi (kg) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_kg" class="form-control" step="50" min="50" value="{{ old('quantity_kg') }}" placeholder="Contoh: 1000" required>
                        <div class="form-text">Satuan kelipatan 50 kg (kemasan karung BULOG).</div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Berangkat <span class="text-danger">*</span></label>
                        <input type="date" name="departure_date" class="form-control" value="{{ old('departure_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Supir / Driver <span class="text-danger">*</span></label>
                        <input type="text" name="driver_name" class="form-control" value="{{ old('driver_name') }}" placeholder="Nama driver" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor Plat Polisi <span class="text-danger">*</span></label>
                        <input type="text" name="vehicle_plate_number" class="form-control" value="{{ old('vehicle_plate_number') }}" placeholder="DP 8122 AB" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Catatan Pengiriman</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Informasi rute, segel karung, atau instruksi pengiriman...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.distributions.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-bulog-navy px-4 py-2">
                        <i class="bi bi-truck me-1"></i> Terbitkan Surat Jalan & Tanda Tangani HMAC
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

