@extends('layouts.agent')

@section('title', 'Kuota & Distribusi')
@section('page_title', 'Kuota & Distribusi')
@section('page_subtitle', 'Lihat kuota yang ditetapkan BULOG dan hasil distribusi beras untuk toko Anda (Perum BULOG / Parepare)')

@section('content')
<div class="row g-4 mb-4">
    <!-- Left Card: Kuota (Mockup Gambar B.14) -->
    <div class="col-lg-5">
        <div class="custom-card h-100">
            <h4 class="card-title text-primary mb-3">Kuota</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="font-size: 11px;">NO. PENGAJUAN</th>
                            <th scope="col" style="font-size: 11px;">KUOTA DITETAPKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                        @php
                            $distributedForApp = \App\Models\Distribution::where('application_id', $app->id)->sum('quantity_kg');
                            $remainingQuota = max(0, (float)$app->approved_quota_kg - $distributedForApp);
                        @endphp
                        <tr>
                            <td>
                                <strong class="font-monospace text-dark">{{ $app->application_number }}</strong>
                                <small class="text-muted d-block" style="font-size: 11px;">
                                    {{ $app->needed_date ? $app->needed_date->translatedFormat('M Y') : $app->created_at->translatedFormat('M Y') }}
                                </small>
                            </td>
                            <td>
                                @if($app->approved_quota_kg)
                                    <strong class="text-success fs-6">{{ number_format($app->approved_quota_kg, 0, ',', '.') }} kg</strong>
                                    <small class="text-muted d-block" style="font-size: 11px;">
                                        Terdistribusi {{ number_format($distributedForApp, 0, ',', '.') }} kg &bull; Sisa {{ number_format($remainingQuota, 0, ',', '.') }} kg
                                    </small>
                                @else
                                    <span class="text-secondary fw-semibold">Belum tersedia</span>
                                    <small class="text-muted d-block" style="font-size: 11px;">Menunggu keputusan Admin</small>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center py-4 text-muted">
                                Belum ada pengajuan kuota.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Card: Distribusi (Mockup Gambar B.14) -->
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <h4 class="card-title text-primary mb-3">Distribusi</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="font-size: 11px;">ID DISTRIBUSI</th>
                            <th scope="col" style="font-size: 11px;">KODE BATCH</th>
                            <th scope="col" style="font-size: 11px;">JUMLAH</th>
                            <th scope="col" style="font-size: 11px;">TGL DISTRIBUSI</th>
                            <th scope="col" style="font-size: 11px;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distributions as $dist)
                        <tr>
                            <td class="font-monospace fw-bold text-dark">{{ $dist->distribution_code }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace">
                                    {{ $dist->batch ? $dist->batch->batch_code : '-' }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ number_format($dist->quantity_kg, 0, ',', '.') }} kg</td>
                            <td>{{ \Carbon\Carbon::parse($dist->distribution_date)->translatedFormat('d - m - Y') }}</td>
                            <td>
                                @if($dist->status === 'Diterima')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        Diterima
                                    </span>
                                @elseif($dist->status === 'Dikirim')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                        Dikirim
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                        {{ $dist->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada riwayat distribusi beras yang dikirim ke toko Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-info-emphasis d-flex align-items-center gap-2">
    <i class="bi bi-info-circle-fill"></i>
    <span>Distribusi berstatus <strong>Dikirim</strong> dapat dikonfirmasi penerimaan fisiknya di menu <a href="{{ route('agent.receipts.index') }}" class="alert-link">Konfirmasi Penerimaan</a>.</span>
</div>
@endsection
