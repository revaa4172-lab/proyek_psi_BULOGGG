@extends('layouts.agent')

@section('title', 'Konfirmasi Penerimaan ' . $distribution->distribution_code)
@section('page_title', 'Konfirmasi Penerimaan Beras')
@section('page_subtitle', 'Verifikasi fisik barang dan penandatanganan berita acara penerimaan beras')

@section('header_actions')
<a href="{{ route('agent.receipts.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="custom-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Informasi Pengiriman Surat Jalan</h4>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1">{{ $distribution->distribution_code }}</span>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-borderless border-top border-bottom py-2">
                    <tbody>
                        <tr>
                            <td class="text-muted" style="width: 220px;">Nomor Batch Beras:</td>
                            <td class="fw-bold text-dark">
                                <span class="badge bg-light text-dark border">{{ $distribution->riceBatch->batch_code }}</span>
                                <span class="ms-1 text-secondary">({{ $distribution->riceBatch->product_name }})</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jumlah Beras Dikirim:</td>
                            <td class="fw-bold text-primary fs-5">{{ number_format($distribution->quantity_kg, 0, ',', '.') }} kg</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Pengiriman:</td>
                            <td class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($distribution->departure_date)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Armada / Driver:</td>
                            <td class="fw-semibold text-dark">{{ $distribution->driver_name }} (Plat: {{ $distribution->vehicle_plate_number }})</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Toko Penerima:</td>
                            <td class="fw-semibold text-dark">{{ $distribution->agent->store_name }} (Kec. {{ $distribution->agent->subdistrict }})</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($distribution->status !== 'delivered')
                <!-- Form Konfirmasi Penerimaan (Mockup Gambar B.15) -->
                <form action="{{ route('agent.receipts.confirm', $distribution->id) }}" method="POST">
                    @csrf
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Pastikan jumlah karung dan berat riil telah ditimbang sebelum menyelesaikan konfirmasi.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kuantitas Aktual Diterima (kg) <span class="text-danger">*</span></label>
                        <input type="number" name="received_quantity_kg" class="form-control form-control-lg" step="1" min="1" value="{{ old('received_quantity_kg', (int) $distribution->quantity_kg) }}" required>
                        <div class="form-text">Sesuaikan jika ada perbedaan fisik aktual dari surat jalan ({{ number_format($distribution->quantity_kg, 0) }} kg).</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal & Waktu Diterima <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="received_date" class="form-control" value="{{ old('received_date', date('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kondisi Fisik Kemasan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="full_received" {{ old('status') == 'full_received' ? 'selected' : '' }}>Diterima Lengkap & Kondisi Baik</option>
                                <option value="partial_received" {{ old('status') == 'partial_received' ? 'selected' : '' }}>Diterima Sebagian (Kurang dari Surat Jalan)</option>
                                <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Terdapat Karung Sobek / Rusak</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Kondisi Penerimaan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Seluruh kemasan 50kg utuh, segel barcode BULOG lengkap, dan sesuai kualitas SPHP.">{{ old('notes') }}</textarea>
                    </div>

                    <div class="form-check mb-4 p-3 bg-light rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="agreement" id="agreementCheck" required>
                        <label class="form-check-label fw-semibold text-dark" for="agreementCheck">
                            Saya menyatakan dengan sadar dan bertanggung jawab bahwa beras dengan kuantitas tersebut telah diterima secara fisik di lokasi toko kami.
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('agent.receipts.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-bulog-navy px-4 py-2 shadow-sm">
                            <i class="bi bi-shield-check me-1"></i> Konfirmasi Terima & Tanda Tangani HMAC
                        </button>
                    </div>
                </form>
            @else
                <!-- Sudah Diterima -->
                <div class="alert alert-success d-flex align-items-center">
                    <i class="bi bi-patch-check-fill fs-2 me-3 text-success"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Pengiriman Sudah Selesai Dikonfirmasi</h5>
                        <p class="mb-0 small">Diterima pada {{ \Carbon\Carbon::parse($distribution->receipt->received_date)->translatedFormat('d F Y H:i') }} sebanyak {{ number_format($distribution->receipt->received_quantity_kg, 0) }} kg.</p>
                    </div>
                </div>

                @if(!$distribution->receipt->csat)
                    <div class="p-3 bg-light rounded mt-3 text-center">
                        <p class="mb-2 fw-semibold text-dark">Mohon luangkan waktu 1 menit untuk menilai layanan pengiriman BULOG:</p>
                        <a href="{{ route('agent.csat.create', ['receipt_id' => $distribution->receipt->id]) }}" class="btn btn-warning px-4 text-dark fw-bold">
                            <i class="bi bi-star-fill me-1"></i> Isi Survei Kepuasan CSAT
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Right Column: HMAC Digital Seal -->
    <div class="col-lg-5">
        <div class="custom-card mb-4">
            <h4 class="card-title mb-3"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Segel Keamanan HMAC</h4>
            
            @if($audit['distribution_valid'])
                <div class="alert alert-success d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill fs-3 me-2 text-success"></i>
                    <div>
                        <div class="fw-bold">Segel Surat Jalan Valid</div>
                        <small>Data pengiriman dari BULOG Parepare telah terverifikasi keasliannya.</small>
                    </div>
                </div>
            @else
                <div class="alert alert-danger d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 me-2 text-danger"></i>
                    <div>
                        <div class="fw-bold">Peringatan: Hash Berbeda!</div>
                        <small>Terdapat ketidakcocokan tanda tangan digital.</small>
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <small class="text-muted d-block mb-1">Kode Hash Distribusi:</small>
                <div class="p-2 bg-dark text-success font-monospace rounded small text-break">
                    {{ $distribution->hmac_hash }}
                </div>
            </div>

            @if($distribution->receipt)
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Kode Hash Tanda Terima Toko:</small>
                    <div class="p-2 bg-dark text-info font-monospace rounded small text-break">
                        {{ $distribution->receipt->hmac_hash }}
                    </div>
                </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('agent.traceability.track', $distribution->distribution_code) }}" class="btn btn-outline-info w-100">
                    <i class="bi bi-diagram-3 me-1"></i> Lacak Riwayat Rantai Pasok Lengkap
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
