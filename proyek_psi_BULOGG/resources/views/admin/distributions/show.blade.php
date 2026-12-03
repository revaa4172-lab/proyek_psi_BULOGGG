@extends('layouts.admin')

@section('title', 'Detail Distribusi ' . $distribution->distribution_code)
@section('page_title', 'Detail Distribusi Beras')
@section('page_subtitle', 'Informasi surat jalan, pengiriman armada, dan verifikasi integritas HMAC-SHA256')

@section('header_actions')
<a href="{{ route('admin.traceability.track', $distribution->distribution_code) }}" class="btn btn-primary me-2">
    <i class="bi bi-diagram-3 me-1"></i> Lacak Traceability
</a>
<a href="{{ route('admin.distributions.index') }}" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row g-4">
    <!-- Left Column: Details -->
    <div class="col-lg-8">
        <div class="custom-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill mb-2">Surat Jalan Penyaluran</span>
                    <h3 class="card-title mb-0">{{ $distribution->distribution_code }}</h3>
                </div>
                <div>
                    @if($distribution->status === 'delivered')
                        <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i> Diterima Selesai</span>
                    @elseif($distribution->status === 'in_transit')
                        <span class="badge bg-info fs-6"><i class="bi bi-truck me-1"></i> Dalam Pengiriman</span>
                    @elseif($distribution->status === 'processed')
                        <span class="badge bg-warning text-dark fs-6"><i class="bi bi-clock me-1"></i> Diproses di Gudang</span>
                    @else
                        <span class="badge bg-secondary fs-6">{{ ucfirst($distribution->status) }}</span>
                    @endif
                </div>
            </div>

            <div class="row g-3 py-2 border-top border-bottom my-2">
                <div class="col-sm-6">
                    <small class="text-muted d-block">Toko Agen Penerima</small>
                    <span class="fw-bold fs-6 text-dark">{{ $distribution->agent->store_name }}</span>
                    <div class="small text-muted">{{ $distribution->agent->owner_name }} &bull; {{ $distribution->agent->phone_number }}</div>
                    <div class="small text-muted">{{ $distribution->agent->address }}, Kec. {{ $distribution->agent->subdistrict }}</div>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted d-block">Batch Beras Gudang</small>
                    <span class="fw-bold fs-6 text-dark">{{ $distribution->riceBatch->batch_code }}</span>
                    <div class="small text-muted">{{ $distribution->riceBatch->product_name }} &bull; {{ $distribution->riceBatch->rice_type }}</div>
                    <div class="small text-muted">Kadar Air: {{ $distribution->riceBatch->moisture_content_pct }}% &bull; Kualitas: {{ $distribution->riceBatch->quality_grade }}</div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-sm-4">
                    <small class="text-muted d-block">Kuantitas Dikirim</small>
                    <div class="fs-5 fw-bold text-primary">{{ number_format($distribution->quantity_kg, 0, ',', '.') }} kg</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Tanggal Pengiriman</small>
                    <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($distribution->departure_date)->translatedFormat('d F Y') }}</div>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Armada Pengantar</small>
                    <div class="fw-semibold text-dark">{{ $distribution->driver_name }}</div>
                    <span class="badge bg-light text-dark border">{{ $distribution->vehicle_plate_number }}</span>
                </div>
                <div class="col-12 mt-3">
                    <small class="text-muted d-block">Catatan Penyaluran</small>
                    <div class="p-2 bg-light rounded text-dark">{{ $distribution->notes ?? 'Tidak ada catatan khusus.' }}</div>
                </div>
            </div>
        </div>

        <!-- Receipt Information (if any) -->
        @if($distribution->receipt)
            <div class="custom-card border-success">
                <div class="d-flex align-items-center mb-3 text-success">
                    <i class="bi bi-patch-check-fill fs-4 me-2"></i>
                    <h4 class="card-title mb-0">Konfirmasi Penerimaan Toko Agen</h4>
                </div>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <small class="text-muted d-block">Tanggal Terima Aktual</small>
                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($distribution->receipt->received_date)->translatedFormat('d F Y H:i') }}</div>
                    </div>
                    <div class="col-sm-4">
                        <small class="text-muted d-block">Kuantitas Diterima</small>
                        <div class="fw-bold text-success fs-5">{{ number_format($distribution->receipt->received_quantity_kg, 0, ',', '.') }} kg</div>
                    </div>
                    <div class="col-sm-4">
                        <small class="text-muted d-block">Kondisi Fisik Beras</small>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success">{{ ucfirst(str_replace('_', ' ', $distribution->receipt->status)) }}</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Catatan Penerima</small>
                        <div class="p-2 bg-light rounded text-dark">{{ $distribution->receipt->notes ?? 'Diterima dalam keadaan baik dan utuh.' }}</div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: HMAC Integrity & Security Status -->
    <div class="col-lg-4">
        <div class="custom-card">
            <h4 class="card-title mb-3"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Integritas Data HMAC</h4>

            @if($audit['distribution_valid'])
                <div class="alert alert-success d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill fs-3 me-3 text-success"></i>
                    <div>
                        <div class="fw-bold">HMAC Signature Valid</div>
                        <small>Data pengiriman ini asli dan tidak mengalami modifikasi langsung di database.</small>
                    </div>
                </div>
            @else
                <div class="alert alert-danger d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-danger"></i>
                    <div>
                        <div class="fw-bold">Peringatan: Manipulasi Terdeteksi!</div>
                        <small>Hash data tidak sesuai dengan nilai kanonikal. Ada indikasi perubahan data secara ilegal.</small>
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <small class="text-muted d-block mb-1">Hash Tersimpan (Record Signature):</small>
                <div class="p-2 bg-dark text-success font-monospace rounded small text-break">
                    {{ $distribution->hmac_hash ?? 'Belum ada hash' }}
                </div>
            </div>

            <div class="mb-3">
                <small class="text-muted d-block mb-1">Hash Terhitung (Live Canonical Verification):</small>
                <div class="p-2 bg-dark text-info font-monospace rounded small text-break">
                    {{ $audit['calculated_distribution_hash'] }}
                </div>
            </div>

            <div class="p-3 bg-light rounded small">
                <div class="fw-bold mb-1"><i class="bi bi-info-circle me-1"></i> Format Kanonikal:</div>
                <div class="text-muted font-monospace">
                    KODE_DST|AGENT_ID|BATCH_ID|QTY|TGL|STATUS
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

