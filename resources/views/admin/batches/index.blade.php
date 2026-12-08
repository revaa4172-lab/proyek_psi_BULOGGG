@extends('layouts.admin')

@section('title', 'Data Beras / Batch')
@section('page_title', 'Data Persediaan & Batch Beras')
@section('page_subtitle', 'Pencatatan stok beras dan kode batch unik pada tabel batch_beras gudang Perum BULOG Parepare')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy" data-bs-toggle="modal" data-bs-target="#modalTambahBatch">
    <i class="bi bi-plus-lg me-1"></i> Tambah Batch Beras
</button>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Batch Terdata</div>
                <div class="stat-sub">Tabel <code>batch_beras</code></div>
                <div class="stat-value text-primary">{{ $totalBatches }}</div>
            </div>
            <div class="stat-icon-wrapper bg-primary-subtle text-primary">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Stok Tersedia (MOORA)</div>
                <div class="stat-sub"><code>SUM(batch_beras.stok_tersisa)</code></div>
                <div class="stat-value text-success">{{ number_format($totalStock, 0, ',', '.') }} kg</div>
            </div>
            <div class="stat-icon-wrapper bg-success-subtle text-success">
                <i class="bi bi-stack"></i>
            </div>
        </div>
    </div>
</div>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="card-title mb-1">Daftar Batch Beras Tersedia</h3>
            <p class="text-muted small mb-0">Manajemen stok awal, stok tersisa, dan identitas batch unik untuk traceability</p>
        </div>
        <form method="GET" action="{{ route('admin.batches.index') }}" class="d-flex flex-wrap gap-2 responsive-filter-form">
            <input type="text" name="search" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari kode batch / produk..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-sm btn-bulog-primary">Cari</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>KODE BATCH</th>
                    <th>PRODUK &amp; MUTU</th>
                    <th>STOK AWAL</th>
                    <th>STOK TERSISA</th>
                    <th>TANGGAL MASUK</th>
                    <th>STATUS</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $batch)
                <tr>
                    <td class="fw-bold text-primary font-monospace">{{ $batch->kode_batch }}</td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $batch->nama_produk }}</div>
                        <small class="text-muted">Kadar air: {{ $batch->kadar_air_persen }}% &bull; {{ $batch->mutu_kualitas }}</small>
                    </td>
                    <td>{{ number_format($batch->stok_awal, 0, ',', '.') }} kg</td>
                    <td class="fw-bold {{ $batch->stok_tersisa > 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($batch->stok_tersisa, 0, ',', '.') }} kg
                    </td>
                    <td>{{ $batch->tanggal_masuk ? $batch->tanggal_masuk->translatedFormat('d M Y') : '-' }}</td>
                    <td>
                        @if($batch->status === 'Aktif' && $batch->stok_tersisa > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        @if($batch->status === 'Aktif')
                            <button type="button"
                                    class="btn btn-sm btn-success me-1 btn-open-restock"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalRestockBatch"
                                    data-restock-url="{{ route('admin.batches.restock', $batch->id_batch) }}"
                                    data-batch-kode="{{ $batch->kode_batch }}"
                                    data-batch-produk="{{ $batch->nama_produk }}"
                                    data-batch-stok="{{ number_format($batch->stok_tersisa, 0, ',', '.') }}"
                                    title="Tambah Stok ke Batch Ini">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Stok
                            </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEditBatch{{ $batch->id_batch }}" title="Ubah Batch">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.batches.destroy', $batch->id_batch) }}"
                              method="POST"
                              class="d-inline js-confirm-form"
                              data-confirm-title="Hapus Data Batch Beras?"
                              data-confirm-target="{{ $batch->kode_batch }} ({{ $batch->nama_produk }})"
                              data-confirm-message="Apakah Anda yakin ingin menghapus data batch {target}? Data batch yang sudah dihapus tidak dapat dikembalikan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Batch">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Batch -->
                <div class="modal fade" id="modalEditBatch{{ $batch->id_batch }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form action="{{ route('admin.batches.update', $batch->id_batch) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Batch ({{ $batch->kode_batch }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kode Batch</label>
                                        <input type="text" name="kode_batch" class="form-control" value="{{ $batch->kode_batch }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Produk Beras</label>
                                        <input type="text" name="nama_produk" class="form-control" value="{{ $batch->nama_produk }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Stok Awal (kg)</label>
                                        <input type="number" step="1" name="stok_awal" class="form-control" value="{{ (int) $batch->stok_awal }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ $batch->tanggal_masuk ? $batch->tanggal_masuk->format('Y-m-d') : date('Y-m-d') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Keterangan Gudang</label>
                                        <textarea name="keterangan" class="form-control" rows="2">{{ $batch->keterangan }}</textarea>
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
                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada data batch beras.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">Menampilkan {{ $batches->firstItem() ?? 0 }} - {{ $batches->lastItem() ?? 0 }} dari {{ $batches->total() }} batch</small>
        {{ $batches->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Batch -->
<div class="modal fade" id="modalTambahBatch" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('admin.batches.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Batch Beras Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Batch (Unik)</label>
                        <input type="text" name="kode_batch" class="form-control" value="BTH-{{ date('Y') }}-{{ str_pad($totalBatches + 42, 3, '0', STR_PAD_LEFT) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Produk Beras</label>
                        <select name="nama_produk" class="form-select" required>
                            <option value="Beras SPHP Medium 5kg" selected>Beras SPHP Medium 5kg</option>
                            <option value="Beras SPHP Premium 10kg">Beras SPHP Premium 10kg</option>
                            <option value="Beras Medium PSO 50kg">Beras Medium PSO 50kg</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Stok Awal Masuk (kg)</label>
                        <input type="number" step="10" name="stok_awal" class="form-control" placeholder="Contoh: 5000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keterangan / Sumber Pasokan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pengadaan beras petani lokal Sidrap, Gudang BULOG Parepare"></textarea>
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
<!-- Modal Tambah Stok (Restock) Batch -->
<div class="modal fade" id="modalRestockBatch" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="#" method="POST" id="formRestockBatch">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle-fill me-2"></i>Tambah Stok Beras (Restock)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 bg-light rounded-3 border mb-3 small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Kode Batch:</span>
                            <strong class="font-monospace text-primary" id="restockBatchKode">-</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Produk Beras:</span>
                            <strong class="text-dark" id="restockBatchProduk">-</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Stok Tersisa Saat Ini:</span>
                            <strong class="text-success"><span id="restockBatchStok">0</span> kg</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="inputJumlahTambahKg" class="form-label small fw-bold">
                            Jumlah Penambahan Stok (kg) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number"
                                   id="inputJumlahTambahKg"
                                   name="jumlah_tambah_kg"
                                   class="form-control fw-bold"
                                   min="1"
                                   step="1"
                                   placeholder="Contoh: 2500"
                                   required>
                            <span class="input-group-text">kg</span>
                        </div>
                        <small class="text-muted">Masukkan jumlah berat beras tambahan minimal 1 kg. Total stok gudang akan bertambah otomatis.</small>
                    </div>

                    <div class="mb-0">
                        <label for="inputCatatanRestock" class="form-label small fw-bold">Catatan Penambahan Stok (Opsional)</label>
                        <input type="text"
                               id="inputCatatanRestock"
                               name="catatan_restock"
                               class="form-control"
                               maxlength="255"
                               placeholder="Contoh: Pasokan tambahan tahap II dari Gudang Induk">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Penambahan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const restockForm = document.getElementById('formRestockBatch');
    const kodeEl = document.getElementById('restockBatchKode');
    const produkEl = document.getElementById('restockBatchProduk');
    const stokEl = document.getElementById('restockBatchStok');
    const jumlahInput = document.getElementById('inputJumlahTambahKg');
    const catatanInput = document.getElementById('inputCatatanRestock');

    document.querySelectorAll('.btn-open-restock').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (restockForm) restockForm.action = btn.dataset.restockUrl || '#';
            if (kodeEl) kodeEl.textContent = btn.dataset.batchKode || '-';
            if (produkEl) produkEl.textContent = btn.dataset.batchProduk || '-';
            if (stokEl) stokEl.textContent = btn.dataset.batchStok || '0';
            if (jumlahInput) {
                jumlahInput.value = '';
                setTimeout(function () { jumlahInput.focus(); }, 250);
            }
            if (catatanInput) catatanInput.value = '';
        });
    });
});
</script>
@endpush
