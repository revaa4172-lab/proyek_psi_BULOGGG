@extends('layouts.agent')

@section('title', 'Kuota & Distribusi')
@section('page_title', 'Kuota & Distribusi')
@section('page_subtitle', 'Lihat kuota yang ditetapkan BULOG Parepare dan riwayat distribusi beras untuk toko Anda')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="custom-card h-100">
            <h4 class="card-title text-primary mb-3">Kuota Disetujui</h4>
            <div class="table-responsive overflow-x-auto">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th>NO. PENGAJUAN</th>
                            <th>KUOTA DITETAPKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                        @php
                            $sudahDikirim = \App\Models\Distribution::where('id_pengajuan', $app->id_pengajuan)->where('status', '!=', 'Ditolak')->sum('jumlah_kg');
                            $sisaKuota = max(0, (float) $app->kuota_disetujui - $sudahDikirim);
                        @endphp
                        <tr>
                            <td>
                                <strong class="font-monospace text-dark">{{ $app->nomor_pengajuan }}</strong>
                                <small class="text-muted d-block">{{ $app->periode }} &bull; {{ $app->status }}</small>
                            </td>
                            <td>
                                @if($app->kuota_disetujui)
                                    <strong class="text-success">{{ number_format($app->kuota_disetujui, 0, ',', '.') }} kg</strong>
                                    <small class="text-muted d-block">Terkirim {{ number_format($sudahDikirim, 0, ',', '.') }} kg &bull; Sisa {{ number_format($sisaKuota, 0, ',', '.') }} kg</small>
                                @else
                                    <span class="text-secondary small">Belum ditetapkan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center py-4 text-muted">Belum ada pengajuan kuota.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="custom-card h-100">
            <h4 class="card-title text-primary mb-3">Riwayat Distribusi</h4>
            <div class="table-responsive overflow-x-auto">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID DISTRIBUSI</th>
                            <th>KODE BATCH</th>
                            <th>JUMLAH</th>
                            <th>TGL DISTRIBUSI</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distributions as $dist)
                        <tr>
                            <td class="font-monospace fw-bold text-dark">{{ $dist->kode_distribusi }}</td>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $dist->batchBeras->kode_batch ?? '-' }}</span></td>
                            <td class="fw-bold">{{ number_format($dist->jumlah_kg, 0, ',', '.') }} kg</td>
                            <td>{{ $dist->tanggal_distribusi ? $dist->tanggal_distribusi->translatedFormat('d M Y') : '-' }}</td>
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
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat distribusi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-info-emphasis d-flex align-items-center gap-2">
    <i class="bi bi-info-circle-fill"></i>
    <span>Distribusi berstatus <strong>Dikirim</strong> dapat diselesaikan melalui menu <a href="{{ route('agent.receipts.index') }}" class="alert-link">Konfirmasi Penerimaan</a> (wajib melampirkan dokumentasi foto/video dan penilaian CSAT).</span>
</div>
@endsection
