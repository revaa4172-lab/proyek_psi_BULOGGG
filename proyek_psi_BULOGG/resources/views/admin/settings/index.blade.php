@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Pengaturan Akun')
@section('page_subtitle', 'Buat dan atur akun admin dan agen beserta hak aksesnya (Perum BULOG / Parepare)')

@section('content')
<!-- Metric Cards (Mockup Gambar B.10) -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <span class="stat-label">Total Akun</span>
            <h2 class="stat-value text-dark mb-0 mt-2">{{ $totalUsers }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <span class="stat-label">Akun Aktif</span>
            <h2 class="stat-value text-success mb-0 mt-2">{{ $activeUsers }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <span class="stat-label">Akun Nonaktif</span>
            <h2 class="stat-value text-danger mb-0 mt-2">{{ $inactiveUsers }}</h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Daftar Akun (Mockup Gambar B.10) -->
    <div class="col-lg-8">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="card-title mb-0">Daftar Akun</h3>
            </div>

            <!-- Filters -->
            <form method="GET" action="{{ route('admin.settings.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari username atau nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua peran</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="agent" {{ request('role') === 'agent' ? 'selected' : '' }}>Agen</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-bulog-primary w-100">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="font-size: 11px;">ID</th>
                            <th scope="col" style="font-size: 11px;">USERNAME</th>
                            <th scope="col" style="font-size: 11px;">PERAN</th>
                            <th scope="col" style="font-size: 11px;">ID AGEN</th>
                            <th scope="col" style="font-size: 11px;">STATUS</th>
                            <th scope="col" style="font-size: 11px;" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="fw-bold font-monospace">USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <strong class="text-dark">{{ $user->username }}</strong>
                                <small class="text-muted d-block" style="font-size: 11px;">{{ $user->name }}</small>
                            </td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Admin BULOG</span>
                                @else
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Agen / Toko</span>
                                @endif
                            </td>
                            <td>
                                @if($user->agent)
                                    <span class="fw-semibold text-dark">{{ $user->agent->agent_code }}</span>
                                    <small class="text-muted d-block" style="font-size: 11px;">{{ $user->agent->store_name }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <form action="{{ route('admin.settings.users.reset', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset password akun {{ $user->username }} ke default (password123)?')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm" title="Reset Password">
                                            Reset
                                        </button>
                                    </form>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.settings.users.toggle', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @if($user->is_active)
                                                <button type="submit" class="btn btn-outline-danger btn-sm ms-1" title="Nonaktifkan Akun">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-outline-success btn-sm ms-1" title="Aktifkan Akun">
                                                    Aktifkan
                                                </button>
                                            @endif
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Tidak ada akun yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- Right Column: Tambah Akun Baru (Mockup Gambar B.10) -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-3">Tambah Akun Baru</h4>
            <p class="text-muted small mb-3">Buat kredensial login baru untuk petugas BULOG atau mitra agen.</p>

            <form action="{{ route('admin.settings.users.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Toko Sejahtera / Staf Gudang" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: toko.sejahtera" value="{{ old('username') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Contoh: toko.sejahtera@gmail.com" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Password Awal</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Peran (Role)</label>
                    <select name="role" id="roleSelect" class="form-select" required onchange="toggleAgentSelect()">
                        <option value="agent" selected>Agen / Toko Resmi</option>
                        <option value="admin">Admin / Petugas BULOG</option>
                    </select>
                </div>

                <div class="mb-3" id="agentSelectContainer">
                    <label class="form-label small fw-bold">Agen Terkait</label>
                    <select name="agent_id" class="form-select">
                        <option value="">Pilih agen terdaftar...</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->agent_code }} - {{ $agent->store_name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hubungkan akun ini ke data profil toko resmi.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Status Akun</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" selected>Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light px-3">Batal</button>
                    <button type="submit" class="btn btn-bulog-navy px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAgentSelect() {
    const roleSelect = document.getElementById('roleSelect');
    const container = document.getElementById('agentSelectContainer');
    if (roleSelect.value === 'admin') {
        container.style.display = 'none';
    } else {
        container.style.display = 'block';
    }
}
</script>
@endsection
