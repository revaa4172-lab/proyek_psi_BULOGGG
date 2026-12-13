@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Pengaturan Akun Pengguna')
@section('page_subtitle', 'Kelola daftar akun pengguna dan pembuatan akun baru khusus peran Agen (bcrypt) serta tautan ke Manajemen RBAC')

@section('header_actions')
<a href="{{ route('admin.rbac.index') }}" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-shield-lock me-1"></i> Kelola Role &amp; Hak Akses (RBAC)
</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div><div class="stat-label">Total Akun</div><div class="stat-value">{{ $totalUsers }}</div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div><div class="stat-label">Akun Aktif</div><div class="stat-value text-success">{{ $activeUsers }}</div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div><div class="stat-label">Akun Nonaktif</div><div class="stat-value text-danger">{{ $inactiveUsers }}</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="custom-card">
            <h3 class="card-title mb-3">Daftar Akun (<code>pengguna</code>)</h3>

            <form method="GET" action="{{ route('admin.settings.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari username atau nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="peran" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua peran</option>
                        <option value="Admin" {{ request('peran') === 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Agen" {{ request('peran') === 'Agen' ? 'selected' : '' }}>Agen</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-bulog-primary w-100">Cari</button>
                </div>
            </form>

            <div class="table-responsive overflow-x-auto">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>USERNAME</th>
                            <th>PERAN</th>
                            <th>AGEN TERKAIT</th>
                            <th>STATUS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                        <tr>
                            <td class="fw-bold font-monospace">USR-{{ str_pad($u->id_pengguna, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <strong class="text-dark">{{ $u->username }}</strong>
                                <small class="text-muted d-block">{{ $u->nama_lengkap }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $u->isAdmin() ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info-emphasis' }} border">{{ $u->peran }}</span>
                            </td>
                            <td>
                                @if($u->agen)
                                    <span class="fw-semibold">{{ $u->agen->kode_agen }}</span>
                                    <small class="text-muted d-block">{{ $u->agen->nama_toko }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $u->status === 'Aktif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} border">{{ $u->status }}</span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.settings.users.reset', $u->id_pengguna) }}"
                                      method="POST"
                                      class="d-inline js-confirm-form"
                                      data-confirm-title="Reset Kata Sandi Akun?"
                                      data-confirm-target="{{ $u->username }} ({{ $u->nama_lengkap }})"
                                      data-confirm-message="Apakah Anda yakin ingin mereset kata sandi akun {target} menjadi password123?">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Reset</button>
                                </form>
                                @if($u->id_pengguna !== auth()->id())
                                    <form action="{{ route('admin.settings.users.toggle', $u->id_pengguna) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $u->status === 'Aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $u->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data akun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-1">Tambah Akun Agen Baru</h4>
            <p class="text-muted small mb-3">Pembuatan akun baru dibatasi khusus untuk peran <strong>Agen / Toko Resmi</strong>.</p>
            <form action="{{ route('admin.settings.users.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" required>
                    @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" name="kata_sandi" class="form-control @error('kata_sandi') is-invalid @enderror" minlength="6" required>
                    @error('kata_sandi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Peran Akun</label>
                    <input type="text" class="form-control bg-light fw-semibold text-primary" value="Agen" readonly disabled>
                    <small class="text-muted" style="font-size: 11px;">Akun Admin hanya satu (Admin utama BULOG) dan tidak dapat ditambahkan melalui formulir ini.</small>
                </div>
                <div class="mb-3" id="agentSelectContainer">
                    <label class="form-label small fw-bold">Agen Terkait</label>
                    <select name="id_agen" class="form-select @error('id_agen') is-invalid @enderror">
                        <option value="">Pilih agen...</option>
                        @foreach($agents as $a)
                            <option value="{{ $a->id_agen }}" {{ (string) old('id_agen') === (string) $a->id_agen ? 'selected' : '' }}>{{ $a->kode_agen }} - {{ $a->nama_toko }}</option>
                        @endforeach
                    </select>
                    @error('id_agen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Status Akun</label>
                    <select name="status" class="form-select">
                        <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-bulog-navy w-100">Simpan Akun Agen</button>
            </form>
        </div>
    </div>
</div>
@endsection
