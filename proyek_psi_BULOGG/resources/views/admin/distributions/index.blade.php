@extends('layouts.admin')

@section('title', 'Realisasi Distribusi Beras')
@section('page_title', 'Realisasi Distribusi Beras')
@section('page_subtitle', 'Pencatatan surat jalan, pengiriman armada, verifikasi integritas data HMAC-SHA256')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy shadow-sm" data-bs-toggle="modal" data-bs-target="#createDistributionModal">
    <i class="bi bi-truck me-1"></i> Catat Pengiriman Baru
</button>
@endsection

@section('content')
<!-- Metric Cards (Mockup Gambar B.7) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-boxes"></i>
            </div>
            <div>
                <div class="stat-value">{{ number_format($totalDistributions, 0, ',', '.') }}</div>
                <div class="stat-label">Total Penyaluran</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-truck"></i>
            </div>
            <div>
                <div class="stat-value text-info">{{ number_format($inTransitCount, 0, ',', '.') }}</div>
                <div class="stat-label">Dalam Pengiriman</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div class="stat-value text-success">{{ number_format($deliveredCount, 0, ',', '.') }}</div>
                <div class="stat-label">Selesai (Diterima)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="custom-card stat-card border-0 shadow-sm">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-speedometer2"></i>
            </div>
            <div>
                <div class="stat-value">{{ number_format($totalQuantityKg, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">kg</span></div>
                <div class="stat-label">Total Kuantitas Disalurkan</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search -->
<div class="custom-card mb-4">
    <form action="{{ route('admin.distributions.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari kode DST, agen, driver, plat..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status Pengiriman</option>
                <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>Dalam Pengiriman</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Diterima / Selesai</option>
                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Diproses di Gudang</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="agent_id" class="form-select">
                <option value="">Semua Agen / Toko</option>
                @foreach($agents as $a)
                    <option value="{{ $a->id }}" {{ request('agent_id') == $a->id ? 'selected' : '' }}>{{ $a->store_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            @if(request()->hasAny(['search', 'status', 'agent_id']))
                <a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary" title="Reset filter"><i class="bi bi-x-circle"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Table Card (Mockup Gambar B.7) -->
<div class="custom-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="card-title mb-1">Daftar Penyaluran & Surat Jalan</h4>
            <p class="card-subtitle mb-0">Catatan pengiriman riil beras SPHP dan verifikasi integritas segel digital HMAC</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Distribusi</th>
                    <th>Toko / Agen Tujuan</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas</th>
                    <th>Armada & Driver</th>
                    <th>Tgl Berangkat</th>
                    <th>Status</th>
                    <th>Integritas HMAC</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributions as $index => $dist)
                    @php
                        $isValid = $dist->isIntegrityValid();
                    @endphp
                    <tr>
                        <td>{{ $distributions->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="fw-bold text-decoration-none text-primary">
                                {{ $dist->distribution_code }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $dist->agent->store_name ?? '-' }}</div>
                            <small class="text-muted"><i class="bi bi-geo-alt"></i> {{ $dist->agent->subdistrict ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $dist->riceBatch->batch_code ?? '-' }}</span>
                            <div class="small text-muted">{{ $dist->riceBatch->product_name ?? 'Beras SPHP' }}</div>
                        </td>
                        <td class="fw-bold text-dark">{{ number_format($dist->quantity_kg, 0, ',', '.') }} kg</td>
                        <td>
                            <div class="fw-medium text-dark"><i class="bi bi-person"></i> {{ $dist->driver_name ?? '-' }}</div>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ $dist->vehicle_plate_number ?? '-' }}</span>
                        </td>
                        <td>{{ $dist->departure_date ? \Carbon\Carbon::parse($dist->departure_date)->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            @if($dist->status === 'delivered')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-check-circle me-1"></i> Diterima</span>
                            @elseif($dist->status === 'in_transit')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info"><i class="bi bi-truck me-1"></i> Dalam Pengiriman</span>
                            @elseif($dist->status === 'processed')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning"><i class="bi bi-clock me-1"></i> Diproses</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">{{ ucfirst($dist->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($isValid)
                                <span class="badge bg-success text-white" title="HMAC Signature Valid">
                                    <i class="bi bi-shield-check"></i> Valid
                                </span>
                            @else
                                <span class="badge bg-danger text-white" title="Integritas Data Rusak / Diduga Dimanipulasi">
                                    <i class="bi bi-shield-slash"></i> Tampered
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.distributions.show', $dist->id) }}" class="btn btn-outline-primary" title="Lihat Detail & Surat Jalan">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.traceability.track', $dist->distribution_code) }}" class="btn btn-outline-info" title="Lacak Traceability">
                                    <i class="bi bi-diagram-3"></i>
                                </a>
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $dist->id }}" title="Ubah Status">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </div>

                            <!-- Modal Update Status -->
                            <div class="modal fade text-start" id="statusModal-{{ $dist->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.distributions.status', $dist->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Perbarui Status Distribusi {{ $dist->distribution_code }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Status Distribusi</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="processed" {{ $dist->status === 'processed' ? 'selected' : '' }}>Diproses di Gudang</option>
                                                        <option value="in_transit" {{ $dist->status === 'in_transit' ? 'selected' : '' }}>Dalam Pengiriman (In Transit)</option>
                                                        <option value="delivered" {{ $dist->status === 'delivered' ? 'selected' : '' }}>Selesai / Diterima Toko</option>
                                                        <option value="cancelled" {{ $dist->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Catatan Tambahan</label>
                                                    <textarea name="notes" class="form-control" rows="3" placeholder="Alasan pembaruan status atau informasi kurir..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-primary">Simpan & Perbarui HMAC</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada riwayat distribusi beras yang dicatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($distributions->hasPages())
        <div class="mt-4">
            {{ $distributions->links() }}
        </div>
    @endif
</div>

<!-- Modal Catat Distribusi Baru (Mockup Gambar B.7) -->
<div class="modal fade" id="createDistributionModal" tabindex="-1" aria-labelledby="createDistributionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.distributions.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-bulog-navy text-white">
                    <h5 class="modal-title" id="createDistributionModalLabel"><i class="bi bi-truck me-2"></i>Catat Pengiriman Distribusi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Data distribusi yang dicatat akan secara otomatis dihitung tanda tangan digital <strong>HMAC-SHA256</strong> dan memotong sisa stok batch gudang.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Pilih Permohonan Agen yang Disetujui <span class="text-danger">*</span></label>
                            <select name="application_id" class="form-select" required>
                                <option value="">-- Pilih Permohonan Kuota Terverifikasi --</option>
                                @foreach($approvedApplications as $app)
                                    @php
                                        $alreadySent = \App\Models\Distribution::where('application_id', $app->id)->where('status', '!=', 'cancelled')->sum('quantity_kg');
                                        $remQuota = (float) $app->approved_quota_kg - $alreadySent;
                                    @endphp
                                    <option value="{{ $app->id }}">
                                        {{ $app->application_number }} - {{ $app->agent->store_name }} (Disetujui: {{ number_format($app->approved_quota_kg, 0) }} kg | Sisa: {{ number_format($remQuota, 0) }} kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Batch Beras Gudang <span class="text-danger">*</span></label>
                            <select name="rice_batch_id" class="form-select" required>
                                <option value="">-- Pilih Batch Sumber --</option>
                                @foreach($batches as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->batch_code }} - {{ $b->product_name }} (Stok: {{ number_format($b->remaining_quantity_kg, 0) }} kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kuantitas Distribusi (kg) <span class="text-danger">*</span></label>
                            <input type="number" name="quantity_kg" class="form-control" step="50" min="50" placeholder="Contoh: 1000" required>
                            <div class="form-text">Harus kelipatan 50 kg dan tidak melebihi sisa kuota/stok.</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Berangkat <span class="text-danger">*</span></label>
                            <input type="date" name="departure_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nama Supir / Driver <span class="text-danger">*</span></label>
                            <input type="text" name="driver_name" class="form-control" placeholder="Nama pengemudi armada" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nomor Plat Polisi <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_plate_number" class="form-control" placeholder="Contoh: DP 8122 AB" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Catatan Pengiriman</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan khusus surat jalan, kondisi kemasan, instruksi pengiriman..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-navy"><i class="bi bi-save me-1"></i> Simpan & Kirim Surat Jalan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
