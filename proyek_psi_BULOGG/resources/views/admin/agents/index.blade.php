@extends('layouts.admin')

@section('title', 'Data Agen / Toko Resmi')
@section('page_title', 'Data Agen / Toko Resmi')
@section('page_subtitle', 'Kelola identitas, status verifikasi, dan informasi mitra resmi BULOG Parepare')

@section('header_actions')
<button type="button" class="btn btn-bulog-navy" data-bs-toggle="modal" data-bs-target="#modalTambahAgen">
    <i class="bi bi-plus-lg me-1"></i> + Tambah Agen
</button>
@endsection

@section('content')
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="card-title mb-1">Daftar Agen Terdaftar</h3>
            <p class="text-muted small mb-0">Data mitra yang terhubung dengan BULOG Parepare</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-bold" style="font-size: 13px;">
                {{ $activeCount }} AGEN AKTIF
            </span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('admin.agents.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama toko, alamat, kontak..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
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

    <!-- Data Table (Mockup Gambar B.3) -->
    <div class="table-responsive">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="text-uppercase" style="font-size: 12px;">ID AGEN</th>
                    <th scope="col" class="text-uppercase" style="font-size: 12px;">NAMA TOKO</th>
                    <th scope="col" class="text-uppercase" style="font-size: 12px;">ALAMAT</th>
                    <th scope="col" class="text-uppercase" style="font-size: 12px;">KONTAK</th>
                    <th scope="col" class="text-uppercase" style="font-size: 12px;">STATUS</th>
                    <th scope="col" class="text-uppercase text-center" style="font-size: 12px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td class="fw-bold text-dark">{{ $agent->agent_code }}</td>
                    <td class="fw-semibold text-primary">
                        {{ $agent->store_name }}
                        @if($agent->owner_name && $agent->owner_name !== $agent->store_name)
                            <small class="text-muted d-block font-monospace" style="font-size: 11px;">Pemilik: {{ $agent->owner_name }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="d-inline-block text-truncate" style="max-width: 250px;" title="{{ $agent->address }}">
                            {{ $agent->address }}
                        </span>
                        <small class="text-muted d-block" style="font-size: 11px;"><i class="bi bi-geo me-1"></i>{{ $agent->distance_to_warehouse_km }} km ke gudang</small>
                    </td>
                    <td>{{ $agent->phone_number }}</td>
                    <td>
                        @if($agent->status === 'active')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEditAgen{{ $agent->id }}" 
                                title="Edit Agen">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.agents.destroy', $agent->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus/menonaktifkan agen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Agen">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Agen -->
                <div class="modal fade" id="modalEditAgen{{ $agent->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.agents.update', $agent->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Ubah Data Agen ({{ $agent->agent_code }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Kode Agen</label>
                                        <input type="text" name="agent_code" class="form-control" value="{{ $agent->agent_code }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Toko / Agen Resmi</label>
                                        <input type="text" name="store_name" class="form-control" value="{{ $agent->store_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Pemilik / Penanggung Jawab</label>
                                        <input type="text" name="owner_name" class="form-control" value="{{ $agent->owner_name }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Alamat Lengkap Toko</label>
                                        <textarea name="address" class="form-control" rows="2" required>{{ $agent->address }}</textarea>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nomor Kontak / WhatsApp</label>
                                            <input type="text" name="phone_number" class="form-control" value="{{ $agent->phone_number }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Jarak ke Gudang (km)</label>
                                            <input type="number" step="0.1" name="distance_to_warehouse_km" class="form-control" value="{{ $agent->distance_to_warehouse_km }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Status Keaktifan</label>
                                        <select name="status" class="form-select">
                                            <option value="active" {{ $agent->status === 'active' ? 'selected' : '' }}>Aktif</option>
                                            <option value="inactive" {{ $agent->status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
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
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data agen yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">Menampilkan {{ $agents->firstItem() ?? 0 }} - {{ $agents->lastItem() ?? 0 }} dari {{ $agents->total() }} agen</small>
        {{ $agents->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Agen Baru -->
<div class="modal fade" id="modalTambahAgen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.agents.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Agen / Toko Resmi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Agen</label>
                        <input type="text" name="agent_code" class="form-control" placeholder="Contoh: AG-006" value="{{ old('agent_code', 'AG-' . str_pad($totalCount + 1, 3, '0', STR_PAD_LEFT)) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Toko / Agen</label>
                        <input type="text" name="store_name" class="form-control" placeholder="Contoh: Toko Sejahtera" value="{{ old('store_name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pemilik / Penanggung Jawab</label>
                        <input type="text" name="owner_name" class="form-control" placeholder="Nama pemilik toko" value="{{ old('owner_name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Lengkap Toko</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Alamat jalan, kecamatan, Parepare" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Kontak / WhatsApp</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone_number') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jarak ke Gudang (km)</label>
                            <input type="number" step="0.1" name="distance_to_warehouse_km" class="form-control" placeholder="Contoh: 4.5" value="{{ old('distance_to_warehouse_km', '3.0') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" selected>Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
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
