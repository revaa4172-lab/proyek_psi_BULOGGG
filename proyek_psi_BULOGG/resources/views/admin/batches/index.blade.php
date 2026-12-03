@extends('layouts.admin')

@section('title', 'Data Beras / Batch')
@section('page_title', 'Data Persediaan & Batch Beras')
@section('page_subtitle', 'Pencatatan persediaan beras dan nomor batch unik gudang BULOG Parepare')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy" data-bs-toggle="modal" data-bs-target="#modalTambahBatch">
    <i class="bi bi-plus-lg me-1"></i> + Tambah Batch Beras
</button>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Total Batch Terdata</span>
                    <h3 class="stat-value text-primary">{{ $totalBatches }}</h3>
                </div>
                <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="stat-label">Total Stok Tersedia di Gudang</span>
                    <h3 class="stat-value text-success">{{ number_format($totalStock, 0, ',', '.') }} kg</h3>
                </div>
                <div class="stat-icon-wrapper bg-success-subtle text-success">
                    <i class="bi bi-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="card-title mb-1">Daftar Batch Beras Tersedia</h3>
            <p class="text-muted small mb-0">Manajemen stok masuk, stok tersisa, dan identitas batch unik (FR-011 s.d. FR-014)</p>
        </div>
        <div>
            <form method="GET" action="{{ route('admin.batches.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode batch / jenis beras..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm btn-bulog-primary">Cari</button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" style="font-size: 12px;">KODE BATCH</th>
                    <th scope="col" style="font-size: 12px;">JENIS BERAS</th>
                    <th scope="col" style="font-size: 12px;">STOK MASUK (KG)</th>
                    <th scope="col" style="font-size: 12px;">STOK TERSISA (KG)</th>
                    <th scope="col" style="font-size: 12px;">TANGGAL MASUK</th>
                    <th scope="col" style="font-size: 12px;">STATUS</th>
                    <th scope="col" style="font-size: 12px;" class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $batch)
                <tr>
                    <td class="fw-bold text-primary font-monospace">{{ $batch->batch_code }}</td>
                    <td class="fw-semibold">{{ $batch->product_name }}</td>
                    <td>{{ number_format($batch->initial_quantity_kg, 0, ',', '.') }} kg</td>
                    <td class="fw-bold {{ $batch->remaining_quantity_kg > 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($batch->remaining_quantity_kg, 0, ',', '.') }} kg
                    </td>
                    <td>{{ \Carbon\Carbon::parse($batch->received_date)->translatedFormat('d M Y') }}</td>
                    <td>
                        @if($batch->remaining_quantity_kg > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Tersedia</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Habis</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEditBatch{{ $batch->id }}" 
                                title="Edit Batch">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data batch ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Batch">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Batch -->
                <div class="modal fade" id="modalEditBatch{{ $batch->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Data Batch ({{ $batch->batch_code }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kode Batch Beras</label>
                                        <input type="text" name="batch_code" class="form-control" value="{{ $batch->batch_code }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Jenis Beras</label>
                                        <input type="text" name="product_name" class="form-control" value="{{ $batch->product_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Jumlah Masuk (kg)</label>
                                        <input type="number" step="1" name="initial_quantity_kg" class="form-control" value="{{ $batch->initial_quantity_kg }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                                        <input type="date" name="received_date" class="form-control" value="{{ $batch->received_date ? $batch->received_date->format('Y-m-d') : date('Y-m-d') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Keterangan / Catatan Gudang</label>
                                        <textarea name="description" class="form-control" rows="2">{{ $batch->description }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-bulog-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data batch beras yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Menampilkan {{ $batches->firstItem() ?? 0 }} - {{ $batches->lastItem() ?? 0 }} dari {{ $batches->total() }} batch</small>
        {{ $batches->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Batch Baru -->
<div class="modal fade" id="modalTambahBatch" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.batches.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Batch Beras Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Batch (Unik)</label>
                        <input type="text" name="batch_code" class="form-control" placeholder="Contoh: BTH-2026-042" value="BTH-{{ date('Y') }}-{{ str_pad($totalBatches + 1, 3, '0', STR_PAD_LEFT) }}" required>
                        <small class="text-muted">Kode batch dibuat unik sebagai kunci utama traceability penelusuran.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Beras</label>
                        <select name="product_name" class="form-select" required>
                            <option value="Beras SPHP Medium 5kg" selected>Beras SPHP Medium 5kg</option>
                            <option value="Beras SPHP Medium Curah 50kg">Beras SPHP Medium Curah 50kg</option>
                            <option value="Beras Premium BULOG 5kg">Beras Premium BULOG 5kg</option>
                            <option value="Beras Medium PSO 50kg">Beras Medium PSO 50kg</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jumlah Masuk ke Gudang (kg)</label>
                        <input type="number" step="10" name="initial_quantity_kg" class="form-control" placeholder="Contoh: 10000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                        <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keterangan / Gudang Simpan</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Contoh: Pengadaan beras petani lokal Sidrap, Gudang Parepare Blok B"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-primary">Simpan Batch</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
