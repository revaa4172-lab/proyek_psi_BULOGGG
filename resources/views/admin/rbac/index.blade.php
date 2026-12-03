@extends('layouts.admin')

@section('title', 'Manajemen Role & Hak Akses (RBAC)')
@section('page_title', 'Manajemen Role & Hak Akses (RBAC)')
@section('page_subtitle', 'Kontrol akses dinamis berbasis database (peran, hak_akses, peran_hak_akses) dan audit penolakan akses HTTP 403 (log_akses)')

@section('content')
<!-- Ringkasan Keamanan Sistem -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Total Peran Sistem</div>
                <div class="stat-sub">Tabel <code>peran</code></div>
                <div class="stat-value text-primary">{{ $peranList->count() }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Modul Hak Akses</div>
                <div class="stat-sub">Tabel <code>hak_akses</code></div>
                <div class="stat-value text-success">{{ $hakAksesGrouped->flatten()->count() }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                <i class="bi bi-key-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-box">
            <div>
                <div class="stat-label">Percobaan Akses Ditolak (403)</div>
                <div class="stat-sub">Tabel <code>log_akses</code></div>
                <div class="stat-value text-danger">{{ $totalPenolakan }}</div>
            </div>
            <div class="stat-icon-wrapper" style="background: #fee2e2; color: #dc2626;">
                <i class="bi bi-shield-exclamation"></i>
            </div>
        </div>
    </div>
</div>

<!-- 1. Daftar Peran (peran) -->
<div class="custom-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-person-badge text-primary me-2"></i>1. Daftar Peran (<code>peran</code>)</h4>
            <p class="card-subtitle mb-0">Daftar peran aktif dalam sistem, deskripsi kewenangan, serta jumlah akun pengguna terhubung</p>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
            Autentikasi: Bcrypt + RBAC Database + HMAC-SHA256
        </span>
    </div>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th>ID Peran</th>
                    <th>Nama Peran</th>
                    <th>Deskripsi Kewenangan</th>
                    <th class="text-center">Jumlah Akun Terhubung</th>
                    <th class="text-center">Hak Akses Aktif</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peranList as $peran)
                <tr>
                    <td class="font-monospace fw-bold">PRN-{{ str_pad($peran->id_peran, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <span class="fw-bold text-dark fs-6">{{ $peran->nama_peran }}</span>
                        <div class="small text-muted font-monospace">kode: {{ $peran->kode_peran }}</div>
                    </td>
                    <td class="small text-secondary">{{ $peran->deskripsi }}</td>
                    <td class="text-center">
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-1 fw-bold">
                            {{ $peran->pengguna_count }} Akun
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 fw-bold" id="badgeHakAksesPeran_{{ $peran->id_peran }}">
                            {{ $peran->hak_akses_count }} Modul
                        </span>
                    </td>
                    <td class="text-center">
                        @if($peran->status === 'Aktif')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">Aktif</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($peran->kode_peran !== 'admin')
                            <form action="{{ route('admin.rbac.role.toggle', $peran->id_peran) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $peran->status === 'Aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $peran->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        @else
                            <span class="badge bg-light text-muted border"><i class="bi bi-lock-fill me-1"></i>Dilindungi</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 2. Matriks Hak Akses (hak_akses & peran_hak_akses) -->
<div class="custom-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>2. Matriks Hak Akses (<code>hak_akses</code> &amp; <code>peran_hak_akses</code>)</h4>
            <p class="card-subtitle mb-0">Centang atau hapus centang izin modul untuk setiap peran. Perubahan langsung memperbarui menu sidebar dan proteksi rute middleware RBAC.</p>
        </div>
    </div>

    <form action="{{ route('admin.rbac.matrix.update') }}" method="POST" id="rbacMatrixForm">
        @csrf
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                <i class="bi bi-lightning-charge-fill me-1"></i> Auto-Save AJAX Aktif: Perubahan centang langsung tersimpan ke database
            </span>
            <span class="small text-muted" id="rbacSaveStatus">Siap memperbarui matriks hak akses.</span>
        </div>
        <div class="table-responsive overflow-x-auto">
            <table class="table table-bordered table-hover align-middle custom-table">
                <thead class="table-light">
                    <tr>
                        <th style="width: 18%;">Grup Modul</th>
                        <th style="width: 34%;">Nama Modul / Fitur Sistem</th>
                        <th style="width: 22%;">Kode Hak Akses</th>
                        @foreach($peranList as $peran)
                            <th class="text-center" style="width: 13%;">
                                <span class="badge {{ $peran->kode_peran === 'admin' ? 'bg-primary' : 'bg-info text-dark' }} px-3 py-2">
                                    {{ $peran->nama_peran }}
                                </span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($hakAksesGrouped as $grup => $daftarHak)
                        @foreach($daftarHak as $index => $hak)
                        <tr>
                            @if($index === 0)
                                <td rowspan="{{ $daftarHak->count() }}" class="fw-bold bg-light align-middle text-primary">
                                    {{ $grup }}
                                </td>
                            @endif
                            <td>
                                <div class="fw-semibold text-dark">{{ $hak->nama_modul }}</div>
                                <small class="text-muted">{{ $hak->deskripsi }}</small>
                            </td>
                            <td>
                                <code class="text-primary">{{ $hak->kode_hak_akses }}</code>
                            </td>
                            @foreach($peranList as $peran)
                                @php
                                    $tercentang = in_array((int) $hak->id_hak_akses, $matriksAktif[(int) $peran->id_peran] ?? [], true);
                                    $dikunci = strtolower((string) $peran->kode_peran) === 'admin' && in_array($hak->kode_hak_akses, ['admin.rbac', 'admin.dashboard'], true);
                                @endphp
                                <td class="text-center">
                                    @if($dikunci)
                                        <input type="hidden" name="izin[{{ $peran->id_peran }}][]" value="{{ $hak->id_hak_akses }}">
                                        <div class="form-check d-inline-flex align-items-center justify-content-center m-0" title="Hak akses inti Admin selalu aktif agar tidak terkunci">
                                            <input class="form-check-input" type="checkbox" checked disabled style="width: 1.25rem; height: 1.25rem;">
                                        </div>
                                        <small class="d-block text-muted" style="font-size: 10px;"><i class="bi bi-lock-fill"></i> Inti</small>
                                    @else
                                        <div class="form-check d-inline-flex align-items-center justify-content-center m-0">
                                            <input class="form-check-input rbac-permission-checkbox"
                                                   type="checkbox"
                                                   name="izin[{{ $peran->id_peran }}][]"
                                                   value="{{ $hak->id_hak_akses }}"
                                                   id="izin_{{ $peran->id_peran }}_{{ $hak->id_hak_akses }}"
                                                   data-peran-id="{{ $peran->id_peran }}"
                                                   data-hak-id="{{ $hak->id_hak_akses }}"
                                                   data-peran-nama="{{ $peran->nama_peran }}"
                                                   data-modul-nama="{{ $hak->nama_modul }}"
                                                   {{ $tercentang ? 'checked' : '' }}
                                                   style="width: 1.25rem; height: 1.25rem; cursor: pointer;">
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
            <div class="small text-muted">
                <i class="bi bi-info-circle me-1 text-primary"></i>
                Tip Demonstrasi Keamanan: Coba login sebagai akun <strong>Agen</strong> lalu akses langsung URL <code>/admin/dashboard</code> atau <code>/admin/rbac</code> — sistem akan menolak dengan <strong>HTTP 403 Forbidden</strong> dan mencatatnya otomatis di bawah ini.
            </div>
            <button type="submit" class="btn btn-bulog-navy px-4 py-2" id="btnSimpanMatriks">
                <i class="bi bi-save-fill me-1"></i> Simpan Matriks Hak Akses
            </button>
        </div>
    </form>
</div>

<!-- 3. Log Audit & Penolakan Akses (log_akses) -->
<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h4 class="card-title mb-1"><i class="bi bi-journal-text text-danger me-2"></i>3. Log Audit &amp; Penolakan Akses (<code>log_akses</code>)</h4>
            <p class="card-subtitle mb-0">Rekam jejak otomatis setiap penolakan akses ilegal (HTTP 403 Forbidden) oleh Middleware RBAC</p>
        </div>

        <form method="GET" action="{{ route('admin.rbac.index') }}" class="d-flex flex-wrap gap-2 responsive-filter-form">
            <input type="text" name="search_log" class="form-control form-control-sm" style="max-width: 220px;" placeholder="Cari username / URL..." value="{{ request('search_log') }}">
            <select name="status_akses" class="form-select form-select-sm" style="max-width: 160px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Ditolak" {{ request('status_akses') === 'Ditolak' ? 'selected' : '' }}>Ditolak (403)</option>
                <option value="Diizinkan" {{ request('status_akses') === 'Diizinkan' ? 'selected' : '' }}>Diizinkan</option>
            </select>
            <button type="submit" class="btn btn-sm btn-bulog-primary">Filter</button>
            @if(request()->hasAny(['search_log', 'status_akses']))
                <a href="{{ route('admin.rbac.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th>Waktu Akses</th>
                    <th>Pengguna &amp; Peran</th>
                    <th>Metode &amp; URL Tujuan</th>
                    <th>Hak Akses Diperlukan</th>
                    <th class="text-center">HTTP</th>
                    <th class="text-center">Status</th>
                    <th>Alamat IP &amp; Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logAksesList as $log)
                <tr>
                    <td class="text-nowrap small">
                        <strong>{{ $log->waktu_akses ? $log->waktu_akses->translatedFormat('d M Y') : '-' }}</strong>
                        <div class="text-muted">{{ $log->waktu_akses ? $log->waktu_akses->format('H:i:s') . ' WITA' : '' }}</div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $log->username ?? 'Tamu' }}</div>
                        <span class="badge bg-secondary-subtle text-secondary border">{{ $log->peran_pengguna ?? '-' }}</span>
                    </td>
                    <td>
                        <span class="badge bg-dark me-1">{{ $log->metode_http }}</span>
                        <code class="text-danger">{{ $log->url_tujuan }}</code>
                    </td>
                    <td><code>{{ $log->kode_hak_akses ?? '-' }}</code></td>
                    <td class="text-center">
                        <span class="badge bg-danger">{{ $log->kode_status_http }}</span>
                    </td>
                    <td class="text-center">
                        @if($log->status_akses === 'Ditolak')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Ditolak</span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Diizinkan</span>
                        @endif
                    </td>
                    <td class="small">
                        <div class="text-muted font-monospace mb-1">IP: {{ $log->alamat_ip ?? '-' }}</div>
                        <div class="text-dark">{{ $log->keterangan }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-shield-check fs-2 d-block mb-2 text-success"></i>
                        Belum ada catatan penolakan akses pada log audit.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $logAksesList->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Toast Notifikasi AJAX RBAC -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
    <div id="rbacToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 fw-medium" id="rbacToastBody">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span>Perubahan hak akses tersimpan.</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const toggleUrl = @json(route('admin.rbac.matrix.toggle'));
    const matrixForm = document.getElementById('rbacMatrixForm');
    const saveStatusEl = document.getElementById('rbacSaveStatus');
    const sidebarContainer = document.getElementById('sidebarMenuContainer');
    const toastEl = document.getElementById('rbacToast');
    const toastBodyEl = document.getElementById('rbacToastBody');
    const toastInstance = toastEl && window.bootstrap ? new bootstrap.Toast(toastEl, { delay: 3200 }) : null;

    function tampilkanToast(pesan, sukses = true) {
        if (toastEl && toastBodyEl && toastInstance) {
            toastEl.classList.remove('text-bg-success', 'text-bg-danger');
            toastEl.classList.add(sukses ? 'text-bg-success' : 'text-bg-danger');
            const ikon = sukses ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
            toastBodyEl.innerHTML = `<i class="bi ${ikon} fs-5"></i><span>${pesan}</span>`;
            toastInstance.show();
        }
        if (saveStatusEl) {
            saveStatusEl.className = sukses ? 'small text-success fw-semibold' : 'small text-danger fw-semibold';
            saveStatusEl.textContent = pesan;
        }
    }

    function perbaruiSidebar(sidebarHtml) {
        if (sidebarContainer && typeof sidebarHtml === 'string' && sidebarHtml.trim() !== '') {
            sidebarContainer.innerHTML = sidebarHtml;
        }
    }

    // 1. Auto-save AJAX saat setiap checkbox dicentang / dihapus centangnya
    document.querySelectorAll('.rbac-permission-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', async function () {
            const idPeran = Number(checkbox.dataset.peranId);
            const idHakAkses = Number(checkbox.dataset.hakId);
            const aktif = checkbox.checked;

            checkbox.disabled = true;
            if (saveStatusEl) {
                saveStatusEl.className = 'small text-primary fw-semibold';
                saveStatusEl.textContent = 'Menyimpan perubahan ke database...';
            }

            try {
                const response = await fetch(toggleUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        id_peran: idPeran,
                        id_hak_akses: idHakAkses,
                        aktif: aktif,
                    }),
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan perubahan hak akses.');
                }

                const badgeEl = document.getElementById(`badgeHakAksesPeran_${data.id_peran}`);
                if (badgeEl && typeof data.hak_akses_count !== 'undefined') {
                    badgeEl.textContent = `${data.hak_akses_count} Modul`;
                }

                perbaruiSidebar(data.sidebar_html);
                tampilkanToast(data.message || 'Hak akses berhasil diperbarui.', true);
            } catch (error) {
                checkbox.checked = !aktif;
                tampilkanToast(error.message || 'Terjadi kesalahan saat menyimpan hak akses.', false);
            } finally {
                checkbox.disabled = false;
            }
        });
    });

    // 2. Simpan seluruh matriks via AJAX saat tombol "Simpan Matriks Hak Akses" diklik
    if (matrixForm) {
        matrixForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const submitBtn = document.getElementById('btnSimpanMatriks');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
            }

            try {
                const formData = new FormData(matrixForm);
                const response = await fetch(matrixForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan matriks hak akses.');
                }

                if (data.counts) {
                    Object.entries(data.counts).forEach(function ([idPeran, jumlah]) {
                        const badgeEl = document.getElementById(`badgeHakAksesPeran_${idPeran}`);
                        if (badgeEl) {
                            badgeEl.textContent = `${jumlah} Modul`;
                        }
                    });
                }

                perbaruiSidebar(data.sidebar_html);
                tampilkanToast(data.message || 'Matriks Hak Akses RBAC berhasil disimpan.', true);
            } catch (error) {
                tampilkanToast(error.message || 'Gagal menyimpan matriks hak akses.', false);
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    }
});
</script>
@endpush

