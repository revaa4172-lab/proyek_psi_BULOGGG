@extends('layouts.admin')

@section('title', 'Verifikasi Pengajuan Kebutuhan')
@section('page_title', 'Verifikasi Pengajuan Kebutuhan')
@section('page_subtitle', 'Tinjau dan verifikasi kebutuhan beras agen sebelum diproses pada perhitungan SPK ROC dan MOORA')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Diajukan</div>
                <div class="stat-sub">Menunggu verifikasi</div>
                <div class="stat-value text-warning">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Diverifikasi</div>
                <div class="stat-sub">Siap dihitung ROC-MOORA</div>
                <div class="stat-value text-info">{{ $verifiedCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Disetujui</div>
                <div class="stat-sub">Kuota ditetapkan</div>
                <div class="stat-value text-success">{{ $approvedCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="stat-box">
            <div>
                <div class="stat-label">Ditolak</div>
                <div class="stat-sub">Tidak disetujui</div>
                <div class="stat-value text-danger">{{ $rejectedCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="custom-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h3 class="card-title mb-1">Daftar Pengajuan Masuk</h3>
            <p class="text-muted small mb-0">Pengajuan berstatus <strong>Diverifikasi</strong> otomatis masuk ke matriks keputusan ROC-MOORA</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.applications.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari No. Pengajuan atau nama toko/agen..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Diajukan" {{ request('status') === 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                <option value="Diverifikasi" {{ request('status') === 'Diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="Disetujui" {{ request('status') === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-bulog-primary w-100">Filter</button>
        </div>
        @if(request()->hasAny(['search', 'status']))
            <div class="col-md-2">
                <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        @endif
    </form>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>NO. PENGAJUAN</th>
                    <th>AGEN</th>
                    <th>PERIODE</th>
                    <th>KEBUTUHAN (C1)</th>
                    <th>STOK TERSISA (C2)</th>
                    <th>STATUS</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td class="fw-bold font-monospace text-dark">{{ $app->nomor_pengajuan }}</td>
                    <td>
                        <strong class="text-primary">{{ $app->agen->nama_toko ?? '-' }}</strong>
                        <small class="text-muted d-block">{{ $app->agen->kode_agen ?? '' }}</small>
                    </td>
                    <td class="font-monospace">{{ $app->periode }}</td>
                    <td class="fw-bold text-dark">{{ number_format($app->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</td>
                    <td>{{ number_format($app->stok_tersisa, 0, ',', '.') }} kg</td>
                    <td>
                        <span class="badge {{ $app->status_badge_class }} px-2 py-1">{{ $app->status }}</span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm {{ $app->status === 'Diajukan' ? 'btn-bulog-navy' : 'btn-outline-secondary' }}" data-bs-toggle="modal" data-bs-target="#modalVerifikasi{{ $app->id_pengajuan }}">
                            <i class="bi bi-check-circle me-1"></i> {{ $app->status === 'Diajukan' ? 'Verifikasi' : 'Detail' }}
                        </button>
                    </td>
                </tr>

                <!-- Modal Verifikasi -->
                <div class="modal fade" id="modalVerifikasi{{ $app->id_pengajuan }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Pemeriksaan Pengajuan: {{ $app->nomor_pengajuan }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded small">
                                            <h6 class="fw-bold text-dark mb-2">Profil Toko / Agen</h6>
                                            <p class="mb-1"><strong>Nama Toko:</strong> {{ $app->agen->nama_toko ?? '-' }}</p>
                                            <p class="mb-1"><strong>Kode Agen:</strong> {{ $app->agen->kode_agen ?? '-' }}</p>
                                            <p class="mb-1"><strong>Alamat:</strong> {{ $app->agen->alamat ?? '-' }}</p>
                                            <p class="mb-0"><strong>Pelanggan (C4):</strong> {{ number_format($app->agen->jumlah_pelanggan ?? 0, 0, ',', '.') }} jiwa</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded small">
                                            <h6 class="fw-bold text-dark mb-2">Parameter Kebutuhan</h6>
                                            <p class="mb-1"><strong>Kebutuhan (C1 - Benefit):</strong> <span class="fw-bold text-primary">{{ number_format($app->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</span></p>
                                            <p class="mb-1"><strong>Stok Tersisa (C2 - Cost):</strong> <span class="fw-bold text-warning-emphasis">{{ number_format($app->stok_tersisa, 0, ',', '.') }} kg</span></p>
                                            <p class="mb-1"><strong>Periode:</strong> {{ $app->periode }}</p>
                                            <p class="mb-0"><strong>Status:</strong> <span class="badge {{ $app->status_badge_class }}">{{ $app->status }}</span></p>
                                        </div>
                                    </div>
                                </div>

                                @if($app->catatan_agen)
                                    <div class="alert alert-light border small mb-3">
                                        <strong>Catatan dari Agen:</strong> {{ $app->catatan_agen }}
                                    </div>
                                @endif

                                @if($app->status === 'Diajukan')
                                    <div class="card border-primary-subtle p-3 bg-primary-subtle">
                                        <h6 class="fw-bold text-primary mb-2">Tindakan Verifikasi Admin BULOG</h6>
                                        <form action="{{ route('admin.applications.verify', $app->id_pengajuan) }}" method="POST" class="mb-3">
                                            @csrf
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold">Catatan Verifikasi</label>
                                                <input type="text" name="catatan_verifikasi" class="form-control form-control-sm" placeholder="Data pengajuan dan sisa stok telah diverifikasi valid.">
                                            </div>
                                            <button type="submit" class="btn btn-bulog-primary btn-sm">
                                                <i class="bi bi-check2-circle me-1"></i> Setujui Verifikasi (Status: Diverifikasi)
                                            </button>
                                        </form>
                                        <hr class="my-2">
                                        <form action="{{ route('admin.applications.reject', $app->id_pengajuan) }}"
                                              method="POST"
                                              class="js-confirm-form"
                                              data-confirm-title="Tolak Pengajuan Kebutuhan?"
                                              data-confirm-target="{{ $app->nomor_pengajuan }} ({{ $app->agen->nama_toko ?? '-' }})"
                                              data-confirm-message="Apakah Anda yakin ingin menolak pengajuan {target}? Status pengajuan akan berubah menjadi Ditolak.">
                                            @csrf
                                            <div class="mb-2">
                                                <label class="form-label small fw-bold text-danger">Alasan Penolakan (Wajib jika ditolak)</label>
                                                <input type="text" name="alasan_penolakan" class="form-control form-control-sm" placeholder="Sebutkan alasan penolakan..." required>
                                            </div>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="alert alert-secondary small mb-0">
                                        <strong>Status:</strong> {{ $app->status }}
                                        @if($app->verifikator)
                                            oleh <strong>{{ $app->verifikator->nama_lengkap }}</strong> pada {{ $app->waktu_verifikasi ? $app->waktu_verifikasi->translatedFormat('d M Y H:i') : '' }} WITA.
                                        @endif
                                        @if($app->kuota_disetujui)
                                            <br><strong>Kuota Disetujui:</strong> {{ number_format($app->kuota_disetujui, 0, ',', '.') }} kg
                                        @endif
                                        @if($app->catatan_verifikasi)
                                            <br><em>Catatan: {{ $app->catatan_verifikasi }}</em>
                                        @endif
                                        @if($app->alasan_penolakan)
                                            <br><em class="text-danger">Alasan Penolakan: {{ $app->alasan_penolakan }}</em>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada pengajuan kebutuhan beras.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $applications->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
