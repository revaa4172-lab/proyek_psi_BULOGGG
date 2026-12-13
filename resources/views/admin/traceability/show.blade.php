@extends('layouts.admin')

@section('title', 'Traceability ' . $code)
@section('page_title', 'Perjalanan Rantai Pasok Beras')
@section('page_subtitle', 'Pelacakan riwayat distribusi hulu-ke-hilir dan pembuktian integritas HMAC-SHA256')

@section('header_actions')
<a href="{{ route('admin.traceability.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pencarian
</a>
@endsection

@section('content')
<div class="custom-card mb-4">
    <form action="{{ route('admin.traceability.index') }}" method="GET" class="d-flex flex-column flex-sm-row gap-2">
        <input type="text" name="code" class="form-control" placeholder="Masukkan kode distribusi (DST-...) atau batch (BTH-...)" value="{{ $code }}">
        <button type="submit" class="btn btn-bulog-navy px-4">Lacak</button>
    </form>
</div>

@if($distribution)
    <div class="custom-card mb-4">
        <div class="p-4 bg-light rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-bold fs-6 mb-2 font-monospace">{{ $distribution->kode_distribusi }}</span>
                <h3 class="fw-bold mb-1 text-dark">{{ $distribution->agen->nama_toko ?? 'Toko Agen Resmi' }}</h3>
                <div class="text-muted small">
                    <i class="bi bi-geo-alt"></i> {{ $distribution->agen->alamat ?? '' }}
                    &bull; <span class="badge bg-secondary-subtle text-secondary border font-monospace">Batch: {{ $distribution->batchBeras->kode_batch ?? '-' }}</span>
                </div>
            </div>
            <div>
                @if($audit && $audit['overall_valid'])
                    <div class="badge-status badge-hmac-valid fs-6 py-2 px-3 shadow-sm">
                        <i class="bi bi-shield-check me-1"></i> Integritas: Valid (HMAC-SHA256)
                    </div>
                @else
                    <div class="badge-status badge-hmac-invalid fs-6 py-2 px-3 shadow-sm">
                        <i class="bi bi-shield-slash me-1"></i> Integritas: Tidak valid (diduga berubah)
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="custom-card mb-4 border-primary">
        <h5 class="card-title mb-3"><i class="bi bi-key-fill text-primary me-2"></i>Verifikasi Kriptografis Segel Digital HMAC-SHA256</h5>
        <div class="row g-3 small">
            <div class="col-md-6">
                <div class="p-2 bg-light rounded border">
                    <span class="text-muted d-block mb-1">Hash Tercatat di Database:</span>
                    <span class="font-monospace text-dark text-break fw-bold">{{ $distribution->hmac_hash ?? '-' }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-2 bg-light rounded border">
                    <span class="text-muted d-block mb-1">Hash Rekalkulasi Real-Time:</span>
                    <span class="font-monospace {{ ($audit && $audit['distribution_valid']) ? 'text-success' : 'text-danger' }} text-break fw-bold">{{ $audit['calculated_distribution_hash'] ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="custom-card">
        <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Timeline Rantai Pasok Beras</h4>
        <div class="position-relative ps-4 ms-3 border-start border-3 border-primary-subtle py-2">
            <!-- Step 1 -->
            <div class="mb-4 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-building-check"></i></span>
                <div class="ms-3">
                    <h6 class="fw-bold text-dark mb-1">1. Penerimaan Beras di Gudang Perum BULOG Parepare</h6>
                    <div class="p-3 bg-light rounded-3 small">
                        <div class="row g-2">
                            <div class="col-sm-4"><strong>Batch:</strong> {{ $distribution->batchBeras->kode_batch ?? '-' }}</div>
                            <div class="col-sm-4"><strong>Produk:</strong> {{ $distribution->batchBeras->nama_produk ?? '-' }}</div>
                            <div class="col-sm-4"><strong>Tanggal Masuk:</strong> {{ $distribution->batchBeras?->tanggal_masuk ? $distribution->batchBeras->tanggal_masuk->translatedFormat('d F Y') : '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="mb-4 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-calculator"></i></span>
                <div class="ms-3">
                    <h6 class="fw-bold text-dark mb-1">2. Pengajuan &amp; Penetapan Kuota SPK (ROC-MOORA)</h6>
                    <div class="p-3 bg-light rounded-3 small">
                        <div class="row g-2">
                            <div class="col-sm-4"><strong>No. Pengajuan:</strong> {{ $distribution->pengajuan->nomor_pengajuan ?? '-' }}</div>
                            <div class="col-sm-4"><strong>Kebutuhan:</strong> {{ number_format($distribution->pengajuan->jumlah_kebutuhan_kg ?? 0, 0, ',', '.') }} kg</div>
                            <div class="col-sm-4"><strong>Kuota Disetujui:</strong> <span class="fw-bold text-primary">{{ number_format($distribution->pengajuan->kuota_disetujui ?? 0, 0, ',', '.') }} kg</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="mb-4 position-relative">
                <span class="position-absolute top-0 start-0 translate-middle p-2 bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-truck"></i></span>
                <div class="ms-3">
                    <h6 class="fw-bold text-dark mb-1">3. Pengiriman Distribusi ({{ $distribution->status }})</h6>
                    <div class="p-3 bg-light rounded-3 small">
                        <div class="row g-2">
                            <div class="col-sm-4"><strong>Kode Distribusi:</strong> {{ $distribution->kode_distribusi }}</div>
                            <div class="col-sm-4"><strong>Jumlah Dikirim:</strong> {{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</div>
                            <div class="col-sm-4"><strong>Supir / Plat:</strong> {{ $distribution->nama_supir ?? '-' }} ({{ $distribution->plat_kendaraan ?? '-' }})</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="mb-4 position-relative">
                @php $adaTerima = $distribution->sudahDikonfirmasiLengkap(); @endphp
                <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $adaTerima ? 'bg-success' : 'bg-secondary' }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-shop"></i></span>
                <div class="ms-3">
                    <h6 class="fw-bold text-dark mb-1">4. Penerimaan Fisik &amp; Dokumentasi Pesanan di Toko Agen</h6>
                    @if($adaTerima)
                        <div class="p-3 bg-light rounded-3 small border-start border-success border-3">
                            <div class="row g-2">
                                <div class="col-sm-4"><strong>Waktu Terima:</strong> {{ $distribution->penerimaan?->tanggal_terima ? $distribution->penerimaan->tanggal_terima->translatedFormat('d F Y H:i') : '-' }}</div>
                                <div class="col-sm-4"><strong>Jumlah Diterima:</strong> <strong class="text-success">{{ number_format($distribution->penerimaan?->jumlah_diterima ?? 0, 0, ',', '.') }} kg</strong></div>
                                <div class="col-sm-4"><strong>Status:</strong> {{ $distribution->penerimaan?->status ?? $distribution->status }}</div>
                                @if($distribution->dokumentasi)
                                    <div class="col-12 mt-2">
                                        <strong>Dokumentasi ({{ strtoupper($distribution->dokumentasi->tipe_media) }}):</strong> {{ $distribution->dokumentasi->keterangan_dokumentasi }}
                                        @if($distribution->dokumentasi->tipe_media === 'foto')
                                            <div class="mt-2"><img src="{{ $distribution->dokumentasi->url_bukti }}" class="rounded border" style="max-height: 180px;" alt="Dokumentasi"></div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="p-3 bg-light rounded-3 small text-muted">Menunggu konfirmasi penerimaan, dokumentasi, &amp; penilaian CSAT dari agen.</div>
                    @endif
                </div>
            </div>

            <!-- Step 5 -->
            <div class="position-relative">
                @php $csat = $distribution->csat; @endphp
                <span class="position-absolute top-0 start-0 translate-middle p-2 {{ $csat ? 'bg-warning text-white' : 'bg-light text-muted border' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; left: -17px !important;"><i class="bi bi-star-fill"></i></span>
                <div class="ms-3">
                    <h6 class="fw-bold text-dark mb-1">5. Evaluasi Kepuasan Layanan (CSAT)</h6>
                    @if($csat)
                        <div class="p-3 bg-light rounded-3 small">
                            <div class="fw-bold text-warning mb-1">Skor Rata-Rata: {{ number_format($csat->skor_rata_rata, 2, ',', '.') }} / 5,00</div>
                            <div>Waktu: <strong>{{ $csat->skor_ketepatan_waktu }}/5</strong> &bull; Jumlah: <strong>{{ $csat->skor_kesesuaian_jumlah }}/5</strong> &bull; Kondisi: <strong>{{ $csat->skor_kondisi_beras }}/5</strong> &bull; Kemudahan: <strong>{{ $csat->skor_kemudahan }}/5</strong></div>
                            <div class="fst-italic text-muted mt-1">"{{ $csat->ulasan ?: '-' }}"</div>
                        </div>
                    @else
                        <div class="p-3 bg-light rounded-3 small text-muted">Belum diisi (diisi wajib saat konfirmasi pesanan).</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
