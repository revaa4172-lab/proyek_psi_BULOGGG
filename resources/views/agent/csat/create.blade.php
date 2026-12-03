@extends('layouts.agent')

@section('title', 'Riwayat CSAT & Dokumentasi Pesanan')
@section('page_title', 'Riwayat Evaluasi CSAT & Dokumentasi')
@section('page_subtitle', 'Dokumentasi pesanan dan penilaian CSAT wajib diisi secara terpadu pada halaman Konfirmasi Penerimaan')

@section('header_actions')
<a href="{{ route('agent.receipts.index') }}" class="btn btn-bulog-navy">
    <i class="bi bi-check2-square me-1"></i> Ke Konfirmasi Penerimaan
</a>
@endsection

@section('content')
@if($pendingDistributions->isNotEmpty())
<div class="alert alert-warning border-0 shadow-sm mb-4">
    <h6 class="fw-bold mb-1"><i class="bi bi-info-circle-fill me-1"></i> Ada {{ $pendingDistributions->count() }} Pesanan Menunggu Dokumentasi &amp; Penilaian CSAT</h6>
    <p class="small mb-2">Sesuai alur terbaru, pengisian dokumentasi foto/video dan penilaian bintang CSAT dilakukan langsung sebelum tombol <strong>Konfirmasi Pesanan</strong> aktif:</p>
    <div class="d-flex flex-wrap gap-2">
        @foreach($pendingDistributions as $pd)
            <a href="{{ route('agent.receipts.show', $pd->id_distribusi) }}" class="btn btn-sm btn-bulog-navy">
                <i class="bi bi-camera me-1"></i> Nilai &amp; Konfirmasi {{ $pd->kode_distribusi }} ({{ number_format($pd->jumlah_kg, 0, ',', '.') }} kg)
            </a>
        @endforeach
    </div>
</div>
@endif

<div class="custom-card">
    <h4 class="card-title mb-3">Riwayat Penilaian CSAT &amp; Dokumentasi yang Telah Dikirim</h4>
    <div class="table-responsive overflow-x-auto">
        <table class="table table-hover align-middle custom-table">
            <thead>
                <tr>
                    <th>ID Distribusi</th>
                    <th>Bukti Dokumentasi</th>
                    <th>Keterangan Dokumentasi</th>
                    <th>Rating Bintang (1–5)</th>
                    <th>Ulasan Anda</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatCsat as $c)
                    @php $dok = $c->distribusi?->dokumentasi; @endphp
                    <tr>
                        <td class="fw-bold font-monospace text-primary">{{ $c->distribusi->kode_distribusi ?? '-' }}</td>
                        <td>
                            @if($dok && $dok->tipe_media === 'foto')
                                <img src="{{ $dok->url_bukti }}" alt="Bukti" class="rounded border" style="width: 68px; height: 50px; object-fit: cover;">
                            @elseif($dok && $dok->tipe_media === 'video')
                                <span class="badge bg-primary-subtle text-primary border"><i class="bi bi-camera-video me-1"></i>Video MP4</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="small">{{ $dok->keterangan_dokumentasi ?? '-' }}</td>
                        <td>
                            <span class="text-warning">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="bi {{ $s <= round($c->skor_rata_rata) ? 'bi-star-fill' : 'bi-star text-muted' }}"></i>
                                @endfor
                            </span>
                            <strong class="ms-1">{{ number_format($c->skor_rata_rata, 2, ',', '.') }}</strong>
                        </td>
                        <td class="small fst-italic">"{{ $c->ulasan ?: '-' }}"</td>
                        <td class="small">{{ $c->tanggal_isi ? $c->tanggal_isi->translatedFormat('d M Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat evaluasi CSAT.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
