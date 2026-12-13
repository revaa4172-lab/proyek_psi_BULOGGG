@extends('layouts.agent')

@section('title', 'Konfirmasi Pesanan ' . $distribution->kode_distribusi)
@section('page_title', 'Konfirmasi Penerimaan, Dokumentasi & Penilaian Layanan')
@section('page_subtitle', 'Lengkapi dokumentasi bukti foto/video dan penilaian CSAT terlebih dahulu sebelum menyelesaikan konfirmasi pesanan')

@section('header_actions')
<a href="{{ route('agent.receipts.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
</a>
@endsection

@push('styles')
<style>
    .shopee-upload-btn {
        border: 2px dashed #1877f2;
        background: #f0f7ff;
        color: #1877f2;
        border-radius: 12px;
        padding: 16px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        flex: 1;
        min-width: 150px;
    }
    .shopee-upload-btn:hover {
        background: #e0f0ff;
        border-color: #0c2b54;
        color: #0c2b54;
    }
    .shopee-upload-btn.active-selected {
        border-style: solid;
        background: #dcfce7;
        border-color: #16a34a;
        color: #15803d;
    }
    .star-rating-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .star-btn {
        background: none;
        border: none;
        padding: 2px;
        font-size: 1.85rem;
        color: #cbd5e1;
        cursor: pointer;
        transition: transform 0.15s ease, color 0.15s ease;
        line-height: 1;
    }
    .star-btn:hover {
        transform: scale(1.15);
    }
    .star-btn.active {
        color: #f59e0b;
    }
    .gate-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .gate-pill.pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .gate-pill.done {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }
    @media (max-width: 768px) {
        .shopee-upload-btn {
            flex: 1 1 100%;
            min-width: 0;
            width: 100%;
        }
        .star-btn {
            font-size: 1.55rem;
        }
    }
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        @php
            $sudahDikonfirmasiLengkap = $distribution->sudahDikonfirmasiLengkap();
        @endphp
        <!-- Ringkasan Pesanan -->
        <div class="custom-card mb-4 border-top border-primary border-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">Ringkasan Pesanan Distribusi</span>
                    <h4 class="card-title mb-0 font-monospace">{{ $distribution->kode_distribusi }}</h4>
                </div>
                @if($sudahDikonfirmasiLengkap)
                    <span class="badge bg-success px-3 py-2">
                        Status: {{ $distribution->status }} (Terkonfirmasi)
                    </span>
                @elseif($distribution->status === 'Ditolak')
                    <span class="badge bg-danger px-3 py-2">
                        Status: Ditolak
                    </span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">
                        Menunggu Dokumentasi &amp; CSAT ({{ $distribution->status }})
                    </span>
                @endif
            </div>

            <div class="row g-3 bg-light p-3 rounded-3 small">
                <div class="col-sm-6 col-md-3">
                    <div class="text-muted">Kode Distribusi</div>
                    <div class="fw-bold font-monospace text-primary">{{ $distribution->kode_distribusi }}</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="text-muted">Kode Batch Beras</div>
                    <div class="fw-bold font-monospace text-dark">{{ $distribution->batchBeras->kode_batch ?? '-' }}</div>
                    <div class="text-muted" style="font-size: 11px;">{{ $distribution->batchBeras->nama_produk ?? '' }}</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="text-muted">Jumlah Beras</div>
                    <div class="fw-bold fs-6 text-dark">{{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="text-muted">Tanggal Distribusi</div>
                    <div class="fw-bold text-dark">{{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : '-' }}</div>
                </div>
                <div class="col-12 border-top pt-2 mt-2 d-flex flex-wrap gap-3 text-muted">
                    <span><i class="bi bi-person-badge me-1"></i>Supir: <strong class="text-dark">{{ $distribution->nama_supir ?? '-' }}</strong></span>
                    <span><i class="bi bi-truck me-1"></i>Armada: <strong class="text-dark">{{ $distribution->plat_kendaraan ?? '-' }}</strong></span>
                    <span><i class="bi bi-shop me-1"></i>Penerima: <strong class="text-dark">{{ $distribution->agen->nama_toko ?? '-' }}</strong></span>
                </div>
            </div>
        </div>

        @if(!$sudahDikonfirmasiLengkap && $distribution->status !== 'Ditolak')
            <form action="{{ route('agent.receipts.confirm', $distribution->id_distribusi) }}" method="POST" enctype="multipart/form-data" id="formKonfirmasiShopee">
                @csrf

                <!-- BAGIAN 1: DOKUMENTASI PESANAN (WAJIB) -->
                <div class="custom-card mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h5 class="fw-bold text-dark mb-0">
                            <span class="badge bg-primary me-2">1</span>Dokumentasi Pesanan <span class="text-danger">*</span>
                        </h5>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Wajib Diisi</span>
                    </div>
                    <p class="text-muted small mb-3">Unggah bukti foto (JPG/PNG) atau video (MP4) kondisi beras SPHP yang diterima di toko Anda.</p>

                    <!-- Input file tersembunyi -->
                    <input type="file" name="file_bukti" id="fileBuktiInput" class="d-none" accept=".jpg,.jpeg,.png,.mp4">

                    <!-- Tombol Gaya Shopee: Tambah Foto & Tambah Video -->
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        <button type="button" class="shopee-upload-btn" id="btnTambahFoto">
                            <i class="bi bi-camera-fill fs-2 d-block mb-1"></i>
                            <div class="fw-bold">Tambah Foto</div>
                            <small class="text-muted">Format JPG / PNG (Maks. 20 MB)</small>
                        </button>
                        <button type="button" class="shopee-upload-btn" id="btnTambahVideo">
                            <i class="bi bi-camera-video-fill fs-2 d-block mb-1"></i>
                            <div class="fw-bold">Tambah Video</div>
                            <small class="text-muted">Format MP4 (Maks. 20 MB)</small>
                        </button>
                    </div>

                    @error('file_bukti')
                        <div class="alert alert-danger py-2 small">{{ $message }}</div>
                    @enderror

                    <!-- Live Preview Foto / Video -->
                    <div id="mediaPreviewContainer" class="d-none mb-3 p-3 bg-light rounded-3 border text-center position-relative">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge bg-success" id="mediaTypeBadge"><i class="bi bi-check-circle me-1"></i>File Siap Diunggah</span>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="btnHapusMedia">
                                <i class="bi bi-trash me-1"></i> Ganti File
                            </button>
                        </div>
                        <img id="previewImage" src="" alt="Preview Dokumentasi" class="img-fluid rounded shadow-sm d-none" style="max-height: 300px; object-fit: contain;">
                        <video id="previewVideo" controls class="w-100 rounded shadow-sm d-none" style="max-height: 320px;"></video>
                        <div class="small text-muted mt-2 font-monospace" id="mediaFileName"></div>
                    </div>

                    <!-- Keterangan Dokumentasi -->
                    <div class="mb-0">
                        <label for="keteranganDokumentasi" class="form-label fw-bold small text-dark">
                            Keterangan Dokumentasi <span class="text-danger">*</span>
                        </label>
                        <textarea name="keterangan_dokumentasi"
                                  id="keteranganDokumentasi"
                                  rows="3"
                                  class="form-control @error('keterangan_dokumentasi') is-invalid @enderror"
                                  placeholder="Jelaskan kondisi fisik karung, segel BULOG, kelengkapan timbangan saat dibongkar di toko..."
                                  required>{{ old('keterangan_dokumentasi') }}</textarea>
                        @error('keterangan_dokumentasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- BAGIAN 2: PENILAIAN LAYANAN CSAT (WAJIB - GAYA SHOPEE) -->
                <div class="custom-card mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h5 class="fw-bold text-dark mb-0">
                            <span class="badge bg-warning text-dark me-2">2</span>Penilaian Layanan Pengiriman (CSAT) <span class="text-danger">*</span>
                        </h5>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Wajib 4 Aspek</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Berikan penilaian bintang 1 s.d. 5 untuk setiap aspek layanan distribusi Perum BULOG Parepare.
                        <span class="d-block text-info-emphasis mt-1"><i class="bi bi-info-circle me-1"></i>Penilaian CSAT digunakan untuk evaluasi mutu layanan dan tidak memengaruhi prioritas ROC maupun kuota MOORA.</span>
                    </p>

                    @php
                        $aspekCsat = [
                            ['field' => 'skor_ketepatan_waktu', 'label' => '1. Ketepatan Waktu Pengiriman', 'desc' => 'Kesesuaian waktu kedatangan armada dengan jadwal pengiriman'],
                            ['field' => 'skor_kesesuaian_jumlah', 'label' => '2. Kesesuaian Jumlah Beras', 'desc' => 'Ketepatan jumlah karung dan berat (kg) dibandingkan surat jalan'],
                            ['field' => 'skor_kondisi_beras', 'label' => '3. Kondisi / Kualitas Beras', 'desc' => 'Keutuhan kemasan karung, kebersihan, dan kualitas beras SPHP'],
                            ['field' => 'skor_kemudahan', 'label' => '4. Kemudahan Proses Distribusi', 'desc' => 'Kelancaran koordinasi, sikap petugas/supir, dan proses serah terima'],
                        ];
                    @endphp

                    @foreach($aspekCsat as $aspek)
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $aspek['label'] }} <span class="text-danger">*</span></div>
                                    <small class="text-muted">{{ $aspek['desc'] }}</small>
                                </div>
                                <div class="text-end">
                                    <input type="hidden" name="{{ $aspek['field'] }}" id="input_{{ $aspek['field'] }}" value="{{ old($aspek['field'], '') }}" class="csat-rating-input">
                                    <div class="star-rating-group" data-target="input_{{ $aspek['field'] }}" data-label="label_{{ $aspek['field'] }}">
                                        @for($b = 1; $b <= 5; $b++)
                                            <button type="button" class="star-btn" data-value="{{ $b }}" aria-label="{{ $b }} Bintang">
                                                <i class="bi bi-star-fill"></i>
                                            </button>
                                        @endfor
                                    </div>
                                    <div class="small fw-bold mt-1 text-warning-emphasis" id="label_{{ $aspek['field'] }}">Pilih 1–5 Bintang</div>
                                </div>
                            </div>
                            @error($aspek['field'])
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <!-- Ulasan / Feedback -->
                    <div class="mb-0">
                        <label for="ulasanCsat" class="form-label fw-bold small text-dark">Ulasan / Feedback Pelayanan Pengiriman</label>
                        <textarea name="ulasan"
                                  id="ulasanCsat"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Bagikan pengalaman Anda mengenai ketepatan waktu, kondisi beras, dan keramahan armada BULOG Parepare...">{{ old('ulasan') }}</textarea>
                    </div>
                </div>

                <!-- BAGIAN 3: KONFIRMASI PENERIMAAN & TOMBOL UTAMA -->
                <div class="custom-card border-success">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">
                            <span class="badge bg-success me-2">3</span>Konfirmasi Penerimaan Pesanan
                        </h5>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Tanggal &amp; Waktu Terima <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="tanggal_terima" class="form-control" value="{{ old('tanggal_terima', date('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Jumlah Diterima (kg) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="jumlah_diterima" class="form-control fw-bold" step="1" min="1" value="{{ old('jumlah_diterima', (int) $distribution->jumlah_kg) }}" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Status Penerimaan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="Diterima" {{ old('status') === 'Diterima' ? 'selected' : '' }}>Diterima (Lengkap)</option>
                                <option value="Diterima sebagian" {{ old('status') === 'Diterima sebagian' ? 'selected' : '' }}>Diterima sebagian</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Catatan Tambahan Penerimaan (Opsional)</label>
                        <input type="text" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Misal: Diterima di gudang toko bagian depan oleh pemilik toko.">
                    </div>

                    <!-- Status Gatekeeping Checklist -->
                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="small fw-bold text-dark mb-2"><i class="bi bi-lock-fill me-1 text-primary"></i>Syarat Wajib Sebelum Konfirmasi Pesanan:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="gate-pill pending" id="gateMedia"><i class="bi bi-clock"></i> Foto/Video Bukti</span>
                            <span class="gate-pill pending" id="gateKeterangan"><i class="bi bi-clock"></i> Keterangan Dokumentasi</span>
                            <span class="gate-pill pending" id="gateCsat"><i class="bi bi-clock"></i> 4 Rating Bintang CSAT (0/4)</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-end gap-2">
                        <a href="{{ route('agent.receipts.index') }}" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" class="btn btn-bulog-navy px-4 py-2 shadow-sm" id="btnKonfirmasiPesanan" disabled>
                            <i class="bi bi-shield-check me-1"></i> Konfirmasi Pesanan
                        </button>
                    </div>
                </div>
            </form>
        @elseif($distribution->status === 'Ditolak')
            <div class="custom-card border-danger">
                <div class="alert alert-danger d-flex align-items-center mb-0">
                    <i class="bi bi-x-octagon-fill fs-2 me-3 text-danger"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Pengiriman Berstatus Ditolak</h5>
                        <p class="mb-0 small">Distribusi ini berstatus <strong>Ditolak</strong> sehingga tidak memerlukan konfirmasi penerimaan.</p>
                    </div>
                </div>
            </div>
        @else
            <!-- Sudah Dikonfirmasi Lengkap (Penerimaan + Dokumentasi + CSAT) -->
            <div class="custom-card border-success">
                <div class="alert alert-success d-flex align-items-center mb-4">
                    <i class="bi bi-patch-check-fill fs-2 me-3 text-success"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Pesanan Telah Dikonfirmasi ({{ $distribution->status }})</h5>
                        <p class="mb-0 small">
                            Diterima pada {{ $distribution->penerimaan?->tanggal_terima ? $distribution->penerimaan->tanggal_terima->translatedFormat('d F Y H:i') . ' WITA' : '-' }}
                            sebanyak <strong>{{ number_format($distribution->penerimaan?->jumlah_diterima ?? $distribution->jumlah_kg, 0, ',', '.') }} kg</strong>.
                        </p>
                    </div>
                </div>

                @if($distribution->dokumentasi)
                    <h6 class="fw-bold text-dark mb-2">Dokumentasi Pesanan Tersimpan:</h6>
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        @if($distribution->dokumentasi->tipe_media === 'foto')
                            <img src="{{ $distribution->dokumentasi->url_bukti }}" alt="Dokumentasi Pesanan" class="img-fluid rounded mb-2" style="max-height: 280px;">
                        @else
                            <video controls class="w-100 rounded mb-2" style="max-height: 300px;">
                                <source src="{{ $distribution->dokumentasi->url_bukti }}" type="video/mp4">
                            </video>
                        @endif
                        <div class="small text-dark"><strong>Keterangan:</strong> {{ $distribution->dokumentasi->keterangan_dokumentasi }}</div>
                    </div>
                @endif

                @if($distribution->csat)
                    <h6 class="fw-bold text-dark mb-2">Penilaian CSAT Tersimpan:</h6>
                    <div class="p-3 bg-light rounded-3 border small">
                        <div class="mb-2">
                            <span class="fw-bold text-warning fs-5"><i class="bi bi-star-fill me-1"></i>{{ number_format($distribution->csat->skor_rata_rata, 2, ',', '.') }} / 5,00</span>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-sm-6">Ketepatan Waktu: <strong>{{ $distribution->csat->skor_ketepatan_waktu }}/5</strong></div>
                            <div class="col-sm-6">Kesesuaian Jumlah: <strong>{{ $distribution->csat->skor_kesesuaian_jumlah }}/5</strong></div>
                            <div class="col-sm-6">Kondisi Beras: <strong>{{ $distribution->csat->skor_kondisi_beras }}/5</strong></div>
                            <div class="col-sm-6">Kemudahan Proses: <strong>{{ $distribution->csat->skor_kemudahan }}/5</strong></div>
                        </div>
                        <div class="fst-italic text-muted">"{{ $distribution->csat->ulasan ?: 'Tidak ada ulasan tambahan.' }}"</div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Kolom Kanan: Panduan Konfirmasi & Info Pengiriman -->
    <div class="col-12 col-lg-4">
        <div class="custom-card">
            <h5 class="card-title mb-3"><i class="bi bi-info-circle-fill text-primary me-2"></i>Panduan Konfirmasi Pesanan</h5>
            <ol class="small text-secondary ps-3 mb-3">
                <li class="mb-2">Periksa fisik jumlah karung dan mutu beras SPHP saat armada tiba di toko Anda.</li>
                <li class="mb-2">Unggah <strong>Foto</strong> (JPG/PNG) atau <strong>Video</strong> (MP4) sebagai bukti penerimaan pesanan beserta keterangannya.</li>
                <li class="mb-2">Berikan <strong>Rating Bintang (1–5)</strong> untuk seluruh 4 aspek penilaian layanan CSAT.</li>
                <li class="mb-0">Setelah seluruh syarat terpenuhi, klik tombol <strong>Konfirmasi Pesanan</strong> untuk menyelesaikan penerimaan.</li>
            </ol>

            <div class="p-3 bg-light rounded-3 border small mb-3">
                <div class="fw-bold text-dark mb-1">Detail Armada Pengantar</div>
                <div class="text-muted">Supir: <strong class="text-dark">{{ $distribution->nama_supir ?? '-' }}</strong></div>
                <div class="text-muted">No. Polisi: <strong class="text-dark">{{ $distribution->plat_kendaraan ?? '-' }}</strong></div>
                <div class="text-muted">Tanggal Berangkat: <strong class="text-dark">{{ $distribution->tanggal_berangkat ? $distribution->tanggal_berangkat->translatedFormat('d F Y') : '-' }}</strong></div>
            </div>

            @if(auth()->user()->memilikiHakAkses('agen.traceability'))
                <a href="{{ route('agent.traceability.track', $distribution->kode_distribusi) }}" class="btn btn-outline-info w-100">
                    <i class="bi bi-diagram-3 me-1"></i> Lacak Rantai Pasok Lengkap
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('fileBuktiInput');
    const btnFoto = document.getElementById('btnTambahFoto');
    const btnVideo = document.getElementById('btnTambahVideo');
    const previewContainer = document.getElementById('mediaPreviewContainer');
    const previewImg = document.getElementById('previewImage');
    const previewVid = document.getElementById('previewVideo');
    const mediaBadge = document.getElementById('mediaTypeBadge');
    const mediaFileName = document.getElementById('mediaFileName');
    const btnHapusMedia = document.getElementById('btnHapusMedia');
    const keteranganInput = document.getElementById('keteranganDokumentasi');
    const submitBtn = document.getElementById('btnKonfirmasiPesanan');

    const gateMedia = document.getElementById('gateMedia');
    const gateKeterangan = document.getElementById('gateKeterangan');
    const gateCsat = document.getElementById('gateCsat');

    if (!fileInput || !submitBtn) return;

    const labelSkor = {
        1: '1 Bintang - Sangat Tidak Puas',
        2: '2 Bintang - Tidak Puas',
        3: '3 Bintang - Cukup Puas',
        4: '4 Bintang - Puas',
        5: '5 Bintang - Sangat Puas'
    };

    function evaluasiGatekeeping() {
        const hasFile = fileInput.files && fileInput.files.length > 0;
        const hasKet = keteranganInput && keteranganInput.value.trim().length >= 5;

        const csatInputs = document.querySelectorAll('.csat-rating-input');
        let csatTerisi = 0;
        csatInputs.forEach(inp => {
            const v = parseInt(inp.value, 10);
            if (v >= 1 && v <= 5) csatTerisi++;
        });
        const allCsatDone = csatTerisi === 4;

        // Perbarui indikator pill
        gateMedia.className = 'gate-pill ' + (hasFile ? 'done' : 'pending');
        gateMedia.innerHTML = (hasFile ? '<i class="bi bi-check-circle-fill"></i>' : '<i class="bi bi-clock"></i>') + ' Foto/Video Bukti';

        gateKeterangan.className = 'gate-pill ' + (hasKet ? 'done' : 'pending');
        gateKeterangan.innerHTML = (hasKet ? '<i class="bi bi-check-circle-fill"></i>' : '<i class="bi bi-clock"></i>') + ' Keterangan Dokumentasi';

        gateCsat.className = 'gate-pill ' + (allCsatDone ? 'done' : 'pending');
        gateCsat.innerHTML = (allCsatDone ? '<i class="bi bi-check-circle-fill"></i>' : '<i class="bi bi-clock"></i>') + ' 4 Rating Bintang CSAT (' + csatTerisi + '/4)';

        // Aktifkan / Nonaktifkan tombol Konfirmasi Pesanan
        submitBtn.disabled = !(hasFile && hasKet && allCsatDone);
    }

    // Tombol Tambah Foto / Tambah Video
    btnFoto.addEventListener('click', function () {
        fileInput.setAttribute('accept', '.jpg,.jpeg,.png,image/jpeg,image/png');
        fileInput.click();
    });

    btnVideo.addEventListener('click', function () {
        fileInput.setAttribute('accept', '.mp4,video/mp4');
        fileInput.click();
    });

    // Live Preview saat file dipilih
    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            previewContainer.classList.add('d-none');
            btnFoto.classList.remove('active-selected');
            btnVideo.classList.remove('active-selected');
            evaluasiGatekeeping();
            return;
        }

        const isVideo = file.type === 'video/mp4' || file.name.toLowerCase().endsWith('.mp4');
        const url = URL.createObjectURL(file);

        previewContainer.classList.remove('d-none');
        mediaFileName.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';

        if (isVideo) {
            previewImg.classList.add('d-none');
            previewVid.classList.remove('d-none');
            previewVid.src = url;
            mediaBadge.innerHTML = '<i class="bi bi-camera-video-fill me-1"></i>Video Bukti Siap Diunggah';
            btnVideo.classList.add('active-selected');
            btnFoto.classList.remove('active-selected');
        } else {
            previewVid.classList.add('d-none');
            previewVid.src = '';
            previewImg.classList.remove('d-none');
            previewImg.src = url;
            mediaBadge.innerHTML = '<i class="bi bi-image-fill me-1"></i>Foto Bukti Siap Diunggah';
            btnFoto.classList.add('active-selected');
            btnVideo.classList.remove('active-selected');
        }

        evaluasiGatekeeping();
    });

    btnHapusMedia.addEventListener('click', function () {
        fileInput.value = '';
        previewImg.src = '';
        previewVid.src = '';
        previewContainer.classList.add('d-none');
        btnFoto.classList.remove('active-selected');
        btnVideo.classList.remove('active-selected');
        evaluasiGatekeeping();
    });

    keteranganInput.addEventListener('input', evaluasiGatekeeping);

    // Interaksi Bintang CSAT 1-5
    document.querySelectorAll('.star-rating-group').forEach(group => {
        const targetId = group.getAttribute('data-target');
        const labelId = group.getAttribute('data-label');
        const hiddenInput = document.getElementById(targetId);
        const labelEl = document.getElementById(labelId);
        const stars = group.querySelectorAll('.star-btn');

        function renderStars(val) {
            stars.forEach(s => {
                const sv = parseInt(s.getAttribute('data-value'), 10);
                s.classList.toggle('active', sv <= val);
            });
            if (val >= 1 && val <= 5) {
                labelEl.textContent = labelSkor[val];
                labelEl.className = 'small fw-bold mt-1 text-success';
            } else {
                labelEl.textContent = 'Pilih 1–5 Bintang';
                labelEl.className = 'small fw-bold mt-1 text-warning-emphasis';
            }
        }

        // Pulihkan old() value jika validasi gagal
        if (hiddenInput.value) {
            renderStars(parseInt(hiddenInput.value, 10));
        }

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-value'), 10);
                hiddenInput.value = val;
                renderStars(val);
                evaluasiGatekeeping();
            });
        });
    });

    evaluasiGatekeeping();
});
</script>
@endpush
