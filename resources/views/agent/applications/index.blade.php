@extends('layouts.agent')

@section('title', 'Status Pengajuan')
@section('page_title', 'Status Pengajuan Beras')
@section('page_subtitle', 'Pantau perkembangan pengajuan kebutuhan beras toko Anda secara transparan')

@section('header_actions')
<a href="{{ route('agent.applications.create') }}" class="btn btn-bulog-navy">
    <i class="bi bi-send-fill me-1"></i> Ajukan Permohonan Baru
</a>
@endsection

@section('content')
<div class="custom-card">
    <form method="GET" action="{{ route('agent.applications.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari No. Pengajuan..." value="{{ request('search') }}">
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
                <a href="{{ route('agent.applications.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        @endif
    </form>

    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th>NO. PENGAJUAN</th>
                    <th>PERIODE</th>
                    <th>KEBUTUHAN</th>
                    <th>STOK TERSISA</th>
                    <th>KUOTA DISETUJUI</th>
                    <th>STATUS</th>
                    <th class="text-center">DETAIL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td class="fw-bold font-monospace text-primary">{{ $app->nomor_pengajuan }}</td>
                    <td>{{ $app->periode }}</td>
                    <td class="fw-bold">{{ number_format($app->jumlah_kebutuhan_kg, 0, ',', '.') }} kg</td>
                    <td>{{ number_format($app->stok_tersisa, 0, ',', '.') }} kg</td>
                    <td class="fw-bold text-success">{{ $app->kuota_disetujui ? number_format($app->kuota_disetujui, 0, ',', '.') . ' kg' : '-' }}</td>
                    <td><span class="badge {{ $app->status_badge_class }} px-2 py-1">{{ $app->status }}</span></td>
                    <td class="text-center text-nowrap">
                        @php
                            $distMenunggu = $app->distribusi
                                ->where('status', '!=', 'Ditolak')
                                ->sortByDesc('id_distribusi')
                                ->first(fn ($d) => !$d->sudahDikonfirmasiLengkap());
                        @endphp
                        <a href="{{ route('agent.applications.show', $app->id_pengajuan) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        @if($distMenunggu && auth()->user()->memilikiHakAkses('agen.penerimaan'))
                            <a href="{{ route('agent.receipts.show', $distMenunggu->id_distribusi) }}" class="btn btn-sm btn-warning text-dark fw-semibold ms-1" title="Konfirmasi Penerimaan & CSAT">
                                <i class="bi bi-check2-square me-1"></i>Konfirmasi
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pengajuan kebutuhan beras.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $applications->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
