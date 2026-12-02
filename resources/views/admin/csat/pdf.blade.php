<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Evaluasi Layanan &amp; Dokumentasi Penerimaan - Perum BULOG Cabang Parepare</title>
    <style>
        @page {
            margin: 1.4cm 1.5cm;
        }
        body {
            font-family: "Times New Roman", Times, DejaVu Serif, serif;
            font-size: 10.5px;
            color: #111111;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }
        /* Kop Surat Resmi */
        .kop-surat {
            width: 100%;
            border-bottom: 3px double #000000;
            padding-bottom: 7px;
            margin-bottom: 12px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-logo {
            width: 80px;
            vertical-align: middle;
            text-align: left;
        }
        .kop-logo img {
            max-width: 75px;
            max-height: 52px;
        }
        .kop-teks {
            text-align: center;
            vertical-align: middle;
        }
        .kop-teks .instansi {
            font-size: 13.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.4px;
        }
        .kop-teks .cabang {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .kop-teks .alamat {
            font-size: 9px;
            margin: 0;
        }

        /* Judul Laporan */
        .judul-dokumen {
            text-align: center;
            margin-bottom: 10px;
        }
        .judul-dokumen h1 {
            font-size: 11.5px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 3px 0;
        }
        .judul-dokumen p {
            font-size: 9.5px;
            margin: 0;
        }

        /* Tabel Metadata Parameter */
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9.5px;
        }
        table.meta-table td {
            padding: 2px 3px;
            vertical-align: top;
        }

        /* Subjudul Bagian */
        .subjudul {
            font-size: 10.5px;
            font-weight: bold;
            margin: 12px 0 5px 0;
            text-transform: uppercase;
        }

        /* Tabel Data Standar Dokumen Resmi */
        table.tabel-resmi {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 9px;
        }
        table.tabel-resmi th {
            background-color: #efefef;
            color: #000000;
            font-weight: bold;
            border: 1px solid #000000;
            padding: 5px 4px;
            text-align: center;
        }
        table.tabel-resmi td {
            border: 1px solid #000000;
            padding: 5px 5px;
            vertical-align: top;
        }
        table.tabel-resmi tr {
            page-break-inside: avoid;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .small-muted {
            font-size: 8px;
            color: #333333;
        }

        /* Gambar Dokumentasi di Dalam Sel Tabel */
        .tabel-foto {
            max-width: 125px;
            max-height: 85px;
            border: 1px solid #444444;
            display: block;
            margin: 0 auto 4px auto;
        }
        .ket-foto {
            font-size: 8.5px;
            line-height: 1.3;
            text-align: left;
            margin-top: 3px;
        }

        /* Blok Tanda Tangan */
        table.ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            page-break-inside: avoid;
            font-size: 10px;
        }
        table.ttd-table td {
            vertical-align: top;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    <div class="kop-surat">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @if(!empty($logoBase64))
                        <img src="{{ $logoBase64 }}" alt="Logo BULOG">
                    @else
                        <div style="border: 1.5px solid #000; padding: 5px 4px; text-align: center; font-weight: bold; font-size: 9.5px; font-family: Arial, sans-serif;">
                            PERUM<br>BULOG
                        </div>
                    @endif
                </td>
                <td class="kop-teks">
                    <p class="instansi">PERUSAHAAN UMUM (PERUM) BULOG</p>
                    <p class="cabang">KANTOR CABANG PAREPARE</p>
                    <p class="alamat">Jl. Jend. Sudirman, Kota Parepare, Provinsi Sulawesi Selatan</p>
                </td>
                <td style="width: 80px;"></td>
            </tr>
        </table>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-dokumen">
        <h1>LAPORAN EVALUASI KEPUASAN AGEN &amp; DOKUMENTASI PENERIMAAN BERAS</h1>
        <p>Data Rekapitulasi Sistem Informasi Traceability Distribusi Beras</p>
    </div>

    <!-- METADATA LAPORAN -->
    <table class="meta-table">
        <tr>
            <td style="width: 17%;"><strong>Periode Data</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 43%;">
                {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') : 'Awal Pencatatan' }}
                s.d.
                {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') : 'Sekarang' }}
            </td>
            <td style="width: 15%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 21%;">{{ $waktuCetak }}</td>
        </tr>
        <tr>
            <td><strong>Mitra Agen / Toko</strong></td>
            <td>:</td>
            <td>{{ $selectedAgent ? $selectedAgent->kode_agen . ' - ' . $selectedAgent->nama_toko : 'Seluruh Agen Terdaftar' }}</td>
            <td><strong>Jumlah Data</strong></td>
            <td>:</td>
            <td>{{ $totalResponses }} Transaksi Evaluasi</td>
        </tr>
    </table>

    <!-- BAGIAN I: REKAPITULASI SKOR PER ASPEK -->
    <div class="subjudul">I. Rekapitulasi Nilai Evaluasi Pelayanan Distribusi</div>
    <table class="tabel-resmi">
        <thead>
            <tr>
                <th style="width: 6%;">No.</th>
                <th style="width: 54%;">Aspek Penilaian Penerimaan &amp; Distribusi</th>
                <th style="width: 20%;">Rata-Rata Skor (Skala 1–5)</th>
                <th style="width: 20%;">Tingkat Capaian (%)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>Ketepatan Waktu Pengiriman</td>
                <td class="text-center bold">{{ number_format($avgTimeliness, 2, ',', '.') }}</td>
                <td class="text-center">{{ number_format(($avgTimeliness / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>Kesesuaian Jumlah Beras</td>
                <td class="text-center bold">{{ number_format($avgQuantity, 2, ',', '.') }}</td>
                <td class="text-center">{{ number_format(($avgQuantity / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td>Kondisi / Kualitas Beras</td>
                <td class="text-center bold">{{ number_format($avgQuality, 2, ',', '.') }}</td>
                <td class="text-center">{{ number_format(($avgQuality / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td class="text-center">4</td>
                <td>Kemudahan Proses Distribusi</td>
                <td class="text-center bold">{{ number_format($avgEase, 2, ',', '.') }}</td>
                <td class="text-center">{{ number_format(($avgEase / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr style="background-color: #f7f7f7;">
                <td colspan="2" class="text-right bold">Rata-Rata Keseluruhan &amp; Indeks Kepuasan (Skor &ge; 4)</td>
                <td class="text-center bold">{{ number_format($overallAverage, 2, ',', '.') }} / 5,00</td>
                <td class="text-center bold">{{ number_format($csatPercentage, 1, ',', '.') }}% ({{ $star5Count + $star4Count }} dari {{ $totalResponses }} agen)</td>
            </tr>
        </tbody>
    </table>

    <!-- BAGIAN II: RINCIAN DATA PENERIMAAN, GAMBAR DOKUMENTASI & ULASAN -->
    <div class="subjudul">II. Rincian Realisasi Penerimaan, Dokumentasi Foto, dan Ulasan Agen</div>
    <table class="tabel-resmi">
        <thead>
            <tr>
                <th style="width: 4%;">No.</th>
                <th style="width: 15%;">Kode Distribusi &amp; Batch</th>
                <th style="width: 15%;">Nama Agen / Toko</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 9%;">Skor</th>
                <th style="width: 27%;">Dokumentasi Penerimaan</th>
                <th style="width: 20%;">Catatan / Ulasan Agen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allCsat as $idx => $c)
                @php
                    $dok = $c->distribusi?->dokumentasi;
                    $penerimaan = $c->distribusi?->penerimaan;
                    $batch = $c->distribusi?->batchBeras;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        <span class="bold">{{ $c->distribusi->kode_distribusi ?? '-' }}</span><br>
                        <span class="small-muted">
                            Volume: {{ number_format($c->distribusi->jumlah_kg ?? 0, 0, ',', '.') }} kg<br>
                            @if($batch)
                                Batch: {{ $batch->kode_batch ?? $batch->jenis_beras ?? '-' }}
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="bold">{{ $c->agen->nama_toko ?? '-' }}</span><br>
                        <span class="small-muted">Kode: {{ $c->agen->kode_agen ?? '-' }}</span>
                    </td>
                    <td class="text-center">
                        {{ $c->tanggal_isi ? $c->tanggal_isi->format('d/m/Y') : '-' }}
                        @if($penerimaan && $penerimaan->nama_penerima)
                            <br><span class="small-muted">Penerima:<br>{{ $penerimaan->nama_penerima }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="bold">{{ number_format($c->skor_rata_rata, 2, ',', '.') }}</span><br>
                        <span class="small-muted">
                            ({{ $c->skor_ketepatan_waktu }},{{ $c->skor_kesesuaian_jumlah }},{{ $c->skor_kondisi_beras }},{{ $c->skor_kemudahan }})
                        </span>
                    </td>
                    <td>
                        @if($dok)
                            @if(isset($lampiranFoto[$c->id_csat]))
                                <img src="{{ $lampiranFoto[$c->id_csat] }}" class="tabel-foto" alt="Bukti Foto">
                            @elseif($dok->tipe_media === 'video')
                                <div class="small-muted text-center" style="border: 1px dashed #666; padding: 4px; margin-bottom: 4px;">
                                    [Bukti Video: {{ basename($dok->file_bukti) }}]
                                </div>
                            @elseif($dok->tipe_media === 'foto')
                                <div class="small-muted text-center" style="border: 1px dashed #666; padding: 4px; margin-bottom: 4px;">
                                    [File Foto: {{ basename($dok->file_bukti) }}]
                                </div>
                            @endif

                            <div class="ket-foto">
                                {{ $dok->keterangan_dokumentasi ?: '-' }}
                            </div>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $c->ulasan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ditemukan data evaluasi pada periode atau filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td style="width: 58%;"></td>
            <td style="width: 42%; text-align: center;">
                Parepare, {{ now()->translatedFormat('d F Y') }}<br>
                Mengetahui,<br>
                <strong>Perum BULOG Kantor Cabang Parepare</strong>
                <br><br><br><br>
                <strong><u>{{ $dicetakOleh }}</u></strong><br>
                Petugas Administrasi Distribusi
            </td>
        </tr>
    </table>

</body>
</html>