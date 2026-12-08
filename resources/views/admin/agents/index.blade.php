@extends('layouts.admin')

@section('title', 'Data Agen / Toko Resmi')
@section('page_title', 'Data Agen / Toko Resmi')
@section('page_subtitle', 'Kelola identitas, jumlah pelanggan (kriteria C4), dan status keaktifan mitra resmi BULOG Parepare')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy" data-bs-toggle="modal" data-bs-target="#modalTambahAgen">
    <i class="bi bi-plus-lg me-1"></i> Tambah Agen
</button>
@endsection

@section('content')
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="card-title mb-1">Daftar Agen Terdaftar</h3>
            <p class="text-muted small mb-0">Data mitra toko resmi pada tabel <code>agen</code></p>
        </div>
        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-bold">
            {{ $activeCount }} AGEN AKTIF
        </span>
    </div>

    <form method="GET" action="{{ route('admin.agents.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama toko, kode agen, alamat..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-bulog-primary w-100">Filter</button>
        </div>
        @if(request()->hasAny(['search', 'status']))
            <div class="col-md-2">
                <a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        @endif
    </form>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>KODE AGEN</th>
                    <th>NAMA TOKO</th>
                    <th>ALAMAT</th>
                    <th>KONTAK</th>
                    <th class="text-end">PELANGGAN (C4)</th>
                    <th>STATUS</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td class="fw-bold font-monospace text-dark">{{ $agent->kode_agen }}</td>
                    <td class="fw-semibold text-primary">
                        {{ $agent->nama_toko }}
                        <small class="text-muted d-block" style="font-size: 11px;">Pemilik: {{ $agent->nama_pemilik }}</small>
                    </td>
                    <td>
                        <span class="d-inline-block text-truncate" style="max-width: 240px;" title="{{ $agent->alamat }}">{{ $agent->alamat }}</span>
                        <small class="text-muted d-block" style="font-size: 11px;"><i class="bi bi-geo me-1"></i>Kec. {{ $agent->kecamatan ?? 'Parepare' }} &bull; {{ $agent->jarak_ke_gudang_km }} km</small>
                    </td>
                    <td>{{ $agent->nomor_telepon }}</td>
                    <td class="text-end fw-bold font-monospace">{{ number_format($agent->jumlah_pelanggan, 0, ',', '.') }} jiwa</td>
                    <td>
                        @if($agent->status === 'Aktif')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#modalEditAgen{{ $agent->id_agen }}" title="Edit Agen">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.agents.destroy', $agent->id_agen) }}"
                              method="POST"
                              class="d-inline js-confirm-form"
                              data-confirm-title="Hapus / Nonaktifkan Agen?"
                              data-confirm-target="{{ $agent->nama_toko }} ({{ $agent->kode_agen }})"
                              data-confirm-message="Apakah Anda yakin ingin menghapus atau menonaktifkan data agen {target}? Tindakan ini akan memengaruhi ketersediaan agen dalam distribusi.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Agen">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Agen -->
                <div class="modal fade" id="modalEditAgen{{ $agent->id_agen }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form action="{{ route('admin.agents.update', $agent->id_agen) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Data Agen ({{ $agent->kode_agen }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kode Agen</label>
                                        <input type="text" name="kode_agen" class="form-control" value="{{ $agent->kode_agen }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Toko / Agen Resmi</label>
                                        <input type="text" name="nama_toko" class="form-control" value="{{ $agent->nama_toko }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Pemilik</label>
                                        <input type="text" name="nama_pemilik" class="form-control" value="{{ $agent->nama_pemilik }}">
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Kecamatan</label>
                                            <input type="text" name="kecamatan" class="form-control" value="{{ $agent->kecamatan }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nomor Telepon</label>
                                            <input type="text" name="nomor_telepon" class="form-control" value="{{ $agent->nomor_telepon }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Alamat Lengkap Toko</label>
                                        <textarea name="alamat" class="form-control" rows="2" required>{{ $agent->alamat }}</textarea>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Jarak (km)</label>
                                            <input type="number" step="0.1" name="jarak_ke_gudang_km" class="form-control" value="{{ $agent->jarak_ke_gudang_km }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Pelanggan (C4)</label>
                                            <input type="number" name="jumlah_pelanggan" class="form-control" value="{{ $agent->jumlah_pelanggan }}" min="1" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="Aktif" {{ $agent->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Nonaktif" {{ $agent->status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                            </select>
                                        </div>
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
                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada data agen yang ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">Menampilkan {{ $agents->firstItem() ?? 0 }} - {{ $agents->lastItem() ?? 0 }} dari {{ $agents->total() }} agen</small>
        {{ $agents->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Agen -->
<div class="modal fade" id="modalTambahAgen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('admin.agents.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Agen / Toko Resmi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Agen</label>
                        <input type="text" name="kode_agen" class="form-control" value="{{ old('kode_agen', 'AG-' . str_pad($totalCount + 1, 3, '0', STR_PAD_LEFT)) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Toko / Agen</label>
                        <input type="text" name="nama_toko" class="form-control" value="{{ old('nama_toko') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pemilik</label>
                        <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik') }}">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" placeholder="Ujung / Soreang / Bacukiki" value="{{ old('kecamatan') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Kontak / WhatsApp</label>
                            <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Lengkap Toko</label>
                        <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Jarak (km)</label>
                            <input type="number" step="0.1" name="jarak_ke_gudang_km" class="form-control" value="{{ old('jarak_ke_gudang_km', '3.0') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Pelanggan (C4)</label>
                            <input type="number" name="jumlah_pelanggan" class="form-control" value="{{ old('jumlah_pelanggan', '250') }}" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bulog-primary">Simpan Agen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
