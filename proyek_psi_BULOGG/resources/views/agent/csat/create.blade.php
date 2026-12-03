@extends('layouts.agent')

@section('title', 'Evaluasi Kepuasan Layanan (CSAT)')
@section('page_title', 'Evaluasi Layanan CSAT')
@section('page_subtitle', 'Berikan penilaian terhadap ketepatan waktu, kualitas beras, dan pelayanan distribusi')

@section('header_actions')
<a href="{{ route('agent.receipts.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Tanda Terima
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="custom-card">
            @if($receipt)
                <div class="p-3 bg-light rounded-4 mb-4 border d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold mb-1">Pengiriman Terkait</span>
                        <h5 class="fw-bold text-dark mb-0">{{ $receipt->distribution->distribution_code }} &bull; {{ $receipt->distribution->riceBatch->batch_code }}</h5>
                        <small class="text-muted">Diterima pada {{ \Carbon\Carbon::parse($receipt->received_date)->translatedFormat('d F Y') }} ({{ number_format($receipt->received_quantity_kg, 0) }} kg)</small>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Selesai Diterima
                    </span>
                </div>

                <h4 class="card-title mb-2">Kuesioner Kepuasan Layanan Distribusi</h4>
                <p class="card-subtitle mb-4">Skala penilaian: <strong>1</strong> (Sangat Tidak Puas) hingga <strong>5</strong> (Sangat Puas). Penilaian ini membantu BULOG meningkatkan mutu pasokan.</p>

                <form action="{{ route('agent.csat.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="receipt_id" value="{{ $receipt->id }}">

                    <!-- Aspek 1 -->
                    <div class="p-3 bg-light rounded-4 mb-3 border">
                        <label class="form-label fw-bold text-dark d-block mb-1">1. Ketepatan Waktu Pengiriman Armada Beras</label>
                        <small class="text-muted d-block mb-2">Apakah pengiriman tiba sesuai jadwal estimasi yang dibutuhkan?</small>
                        <div class="d-flex justify-content-between px-2 pt-2">
                            @for($i=1; $i<=5; $i++)
                                <div class="form-check text-center">
                                    <input class="form-check-input float-none mb-1 d-block mx-auto" type="radio" name="score_timeliness" id="time_{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-bold" for="time_{{ $i }}">{{ $i }}</label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Aspek 2 -->
                    <div class="p-3 bg-light rounded-4 mb-3 border">
                        <label class="form-label fw-bold text-dark d-block mb-1">2. Kesesuaian Jumlah & Kuantitas Beras yang Diterima</label>
                        <small class="text-muted d-block mb-2">Apakah timbangan dan jumlah karung 50kg sesuai dengan surat jalan?</small>
                        <div class="d-flex justify-content-between px-2 pt-2">
                            @for($i=1; $i<=5; $i++)
                                <div class="form-check text-center">
                                    <input class="form-check-input float-none mb-1 d-block mx-auto" type="radio" name="score_quantity_accuracy" id="qty_{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-bold" for="qty_{{ $i }}">{{ $i }}</label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Aspek 3 -->
                    <div class="p-3 bg-light rounded-4 mb-3 border">
                        <label class="form-label fw-bold text-dark d-block mb-1">3. Kualitas Fisik & Kondisi Kemasan Karung Beras SPHP</label>
                        <small class="text-muted d-block mb-2">Apakah karung utuh, bersih, tidak robek, dan kualitas bulir beras prima?</small>
                        <div class="d-flex justify-content-between px-2 pt-2">
                            @for($i=1; $i<=5; $i++)
                                <div class="form-check text-center">
                                    <input class="form-check-input float-none mb-1 d-block mx-auto" type="radio" name="score_quality" id="qual_{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-bold" for="qual_{{ $i }}">{{ $i }}</label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Aspek 4 -->
                    <div class="p-3 bg-light rounded-4 mb-3 border">
                        <label class="form-label fw-bold text-dark d-block mb-1">4. Sikap Pelayanan & Kemudahan Komunikasi Petugas/Driver</label>
                        <small class="text-muted d-block mb-2">Apakah supir dan petugas responsif, sopan, dan kooperatif saat bongkar muat?</small>
                        <div class="d-flex justify-content-between px-2 pt-2">
                            @for($i=1; $i<=5; $i++)
                                <div class="form-check text-center">
                                    <input class="form-check-input float-none mb-1 d-block mx-auto" type="radio" name="score_service" id="serv_{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-bold" for="serv_{{ $i }}">{{ $i }}</label>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Komentar / Saran Layanan Tambahan</label>
                        <textarea name="comments" class="form-control" rows="3" placeholder="Tuliskan apresiasi atau saran Anda untuk perbaikan distribusi beras BULOG Parepare..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('agent.receipts.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-bulog-navy px-4 py-2">
                            <i class="bi bi-star-fill text-warning me-1"></i> Kirim Penilaian CSAT
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-check2-all fs-1 text-success d-block mb-3"></i>
                    <h4 class="fw-bold text-dark">Semua Pengiriman Sudah Dinilai</h4>
                    <p class="text-muted">Tidak ada tanda terima pengiriman yang menunggu pengisian survei CSAT saat ini.</p>
                    <a href="{{ route('agent.receipts.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-receipt me-1"></i> Lihat Daftar Penerimaan
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
