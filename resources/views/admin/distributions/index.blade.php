@extends('layouts.admin')

@section('title', 'Realisasi Distribusi Beras')
@section('page_title', 'Realisasi Distribusi Beras')
@section('page_subtitle', 'Pencatatan surat jalan, penugasan armada, dan pemantauan penyaluran beras SPHP ke mitra agen')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy shadow-sm" data-bs-toggle="modal" data-bs-target="#createDistributionModal">
    <i class="bi bi-truck me-1"></i> Catat Pengiriman Baru
</button>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Penyaluran</div>
                <div class="stat-value">{{ number_format($totalDistributions, 0, ',', '.') }}</div>
            </div>
            <div class="stat-icon-wrapper bg-primary-subtle text-primary"><i class="bi bi-boxes"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Sedang Dikirim</div>
                <div class="stat-value text-info">{{ number_format($inTransitCount, 0, ',', '.') }}</div>
            </div>
            <div class="stat-icon-wrapper bg-info-subtle text-info"><i class="bi bi-truck"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Selesai Diterima</div>
                <div class="stat-value text-success">{{ number_format($deliveredCount, 0, ',', '.') }}</div>
            </div>
            <div class="stat-icon-wrapper bg-success-subtle text-success"><i class="bi bi-check-circle"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Kuantitas</div>
                <div class="stat-value fs-4">{{ number_format($totalQuantityKg, 0, ',', '.') }} kg</div>
            </div>
            <div class="stat-icon-wrapper bg-warning-subtle text-warning"><i class="bi bi-speedometer2"></i></div>
        </div>
    </div>
</div>

<div class="custom-card mb-4">
    <form action="{{ route('admin.distributions.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Cari kode DST, agen, supir, plat..." value="{{ request('search') }}">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Dikirim" {{ request('status') === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="Diterima" {{ request('status') === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Diterima sebagian" {{ request('status') === 'Diterima sebagian' ? 'selected' : '' }}>Diterima sebagian</option>
                <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select name="id_agen" class="form-select">
                <option value="">Semua Agen / Toko</option>
                @foreach($agents as $a)
                    <option value="{{ $a->id_agen }}" {{ (string) request('id_agen') === (string) $a->id_agen ? 'selected' : '' }}>{{ $a->nama_toko }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
            @if(request()->hasAny(['search', 'status', 'id_agen']))
                <a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="custom-card">
    <h4 class="card-title mb-3">Daftar Penyaluran &amp; Surat Jalan</h4>

    <div class="table-responsive overflow-x-auto">
        <table class="custom-table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Distribusi</th>
                    <th>Agen Tujuan</th>
                    <th>Batch Beras</th>
                    <th>Kuantitas</th>
                    <th>Supir &amp; Plat</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributions as $index => $dist)
                    <tr>
                        <td>{{ $distributions->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('admin.distributions.show', $dist->id_distribusi) }}" class="fw-bold font-monospace text-decoration-none text-primary">
                                {{ $dist->kode_distribusi }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $dist->agen->nama_toko ?? '-' }}</div>
                            <small class="text-muted">{{ $dist->agen->kode_agen ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span>
                        </td>
                        <td class="fw-bold text-nowrap">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                        <td>
                            <div class="fw-medium">{{ $dist->nama_supir ?? '-' }}</div>
                            <span class="badge bg-secondary-subtle text-secondary border">{{ $dist->plat_kendaraan ?? '-' }}</span>
                        </td>
                        <td class="text-nowrap">{{ $dist->tanggal_distribusi ? $dist->tanggal_distribusi->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            @if($dist->status === 'Diterima')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Diterima</span>
                            @elseif($dist->status === 'Diterima sebagian')
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Diterima sebagian</span>
                            @elseif($dist->status === 'Dikirim')
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Dikirim</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ $dist->status }}</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.distributions.show', $dist->id_distribusi) }}" class="btn btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.distributions.surat_jalan_pdf', $dist->id_distribusi) }}" target="_blank" class="btn btn-outline-danger" title="Unduh PDF Surat Jalan"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                @if(auth()->user()->memilikiHakAkses('admin.traceability'))
                                    <a href="{{ route('admin.traceability.track', $dist->kode_distribusi) }}" class="btn btn-outline-info" title="Lacak"><i class="bi bi-diagram-3"></i></a>
                                @endif
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $dist->id_distribusi }}" title="Ubah Status"><i class="bi bi-pencil-square"></i></button>
                            </div>

                            <div class="modal fade text-start" id="statusModal-{{ $dist->id_distribusi }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.distributions.status', $dist->id_distribusi) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Perbarui Status {{ $dist->kode_distribusi }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Status Distribusi</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Dikirim" {{ $dist->status === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                                        <option value="Diterima" {{ $dist->status === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                                        <option value="Diterima sebagian" {{ $dist->status === 'Diterima sebagian' ? 'selected' : '' }}>Diterima sebagian</option>
                                                        <option value="Ditolak" {{ $dist->status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Catatan Tambahan</label>
                                                    <textarea name="catatan" class="form-control" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada data distribusi beras.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $distributions->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Modal Catat Distribusi Baru -->
<div class="modal fade" id="createDistributionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="max-height: 90vh;">
            <form action="{{ route('admin.distributions.store') }}" method="POST" class="d-flex flex-column" style="max-height: 90vh;">
                @csrf
                <div class="modal-header bg-primary text-white flex-shrink-0">
                    <h5 class="modal-title"><i class="bi bi-truck me-2"></i>Catat Pengiriman Distribusi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="overflow-y: auto; max-height: calc(90vh - 130px);">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Pilih Pengajuan Berstatus Disetujui <span class="text-danger">*</span></label>
                            <select name="id_pengajuan" class="form-select" required>
                                <option value="">-- Pilih Pengajuan Disetujui --</option>
                                @foreach($approvedApplications as $app)
                                    @php
                                        $sudahKirim = \App\Models\Distribution::where('id_pengajuan', $app->id_pengajuan)->where('status', '!=', 'Ditolak')->sum('jumlah_kg');
                                        $sisaKuota = max(0, (float) $app->kuota_disetujui - $sudahKirim);
                                    @endphp
                                    <option value="{{ $app->id_pengajuan }}">
                                        {{ $app->nomor_pengajuan }} - {{ $app->agen->nama_toko ?? '-' }} (Disetujui: {{ number_format($app->kuota_disetujui, 0, ',', '.') }} kg | Sisa: {{ number_format($sisaKuota, 0, ',', '.') }} kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Pilih Batch Beras Gudang <span class="text-danger">*</span></label>
                            <select name="id_batch" class="form-select" required>
                                <option value="">-- Pilih Batch Sumber --</option>
                                @foreach($batches as $b)
                                    <option value="{{ $b->id_batch }}">{{ $b->kode_batch }} - {{ $b->nama_produk }} (Stok: {{ number_format($b->stok_tersisa, 0, ',', '.') }} kg)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Kuantitas Distribusi (kg) <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_kg" class="form-control" step="10" min="10" placeholder="Contoh: 1000" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Tanggal Berangkat <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_berangkat" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Nama Supir <span class="text-danger">*</span></label>
                            <input type="text" name="nama_supir" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">Plat Kendaraan <span class="text-danger">*</span></label>
                            <input type="text" name="plat_kendaraan" class="form-control" placeholder="DP 8122 AB" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan Pengiriman</label>
                            <textarea name="catatan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-navy"><i class="bi bi-save me-1"></i> Simpan Pengiriman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
