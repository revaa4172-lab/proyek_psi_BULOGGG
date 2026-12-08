<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan Pengiriman Beras SPHP - {{ $distribution->kode_distribusi }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 18mm 18mm 18mm;
        }
        body {
            font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            color: #111111;
            line-height: 1.45;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        /* Kop Surat Resmi Perum BULOG Parepare (Konsisten dengan Laporan CSAT) */
        .kop-surat {
            border-bottom: 3px solid #111111;
            padding-bottom: 8px;
            margin-bottom: 2px;
        }
        .kop-divider-thin {
            border-bottom: 1px solid #111111;
            margin-bottom: 16px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-logo {
            width: 140px;
            vertical-align: middle;
            text-align: left;
            padding-right: 8px;
        }
        .kop-logo img {
            width: 130px;
            height: auto;
            max-height: 60px;
            object-fit: contain;
            display: block;
        }
        .kop-judul {
            text-align: center;
            vertical-align: middle;
            padding: 0 6px;
        }
        .kop-judul h1 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.3px;
            line-height: 1.25;
        }
        .kop-judul h2 {
            margin: 2px 0 3px 0;
            font-size: 9.8pt;
            font-weight: bold;
            color: #111827;
            letter-spacing: 0.2px;
        }
        .kop-judul p {
            margin: 0;
            font-size: 8.2pt;
            color: #333333;
        }
        .kop-spacer {
            width: 48px;
        }

        /* Judul Surat Jalan */
        .doc-header {
            text-align: center;
            margin: 4px 0 14px 0;
        }
        .doc-header h3 {
            margin: 0 0 4px 0;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #111111;
            text-decoration: underline;
        }
        .doc-meta {
            font-size: 9pt;
            color: #222222;
        }

        /* Subbab Formal */
        .section-heading {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0f172a;
            margin: 12px 0 5px 0;
            text-transform: uppercase;
        }

        /* Tabel Informasi Formal */
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8.8pt;
        }
        table.info-table th,
        table.info-table td {
            border: 1px solid #333333;
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
        }
        table.info-table th {
            background: #efefef;
            color: #111111;
            font-weight: bold;
        }
        table.info-table td.label-col {
            width: 28%;
            background: #f8f9fa;
            font-weight: bold;
            color: #111111;
        }
        table.info-table td.sep-col {
            width: 3%;
            text-align: center;
        }

        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }

        /* Catatan Verifikasi */
        .note-box {
            border: 1px solid #444444;
            background: #fafafa;
            padding: 8px 10px;
            margin-top: 10px;
            margin-bottom: 18px;
            font-size: 8.3pt;
            color: #222222;
        }
        .note-box ul {
            margin: 4px 0 0 16px;
            padding: 0;
        }
        .note-box li {
            margin-bottom: 2px;
        }

        /* Blok Tanda Tangan 3 Kolom Sejajar */
        .date-place {
            text-align: right;
            font-size: 8.8pt;
            margin-bottom: 8px;
        }
        table.sign-table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        table.sign-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            padding: 4px 8px;
            font-size: 8.6pt;
        }
        .sign-role {
            font-weight: bold;
            color: #111111;
            margin-bottom: 2px;
        }
        .sign-sub {
            font-size: 7.8pt;
            color: #444444;
        }
        .sign-space {
            height: 62px;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            color: #111111;
        }
        .print-footer {
            margin-top: 18px;
            border-top: 1px solid #cccccc;
            padding-top: 5px;
            font-size: 7.5pt;
            color: #555555;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Resmi Perum BULOG Kantor Cabang Parepare -->
    <div class="kop-surat">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @if(!empty($logoBase64))
                        <img src="{{ $logoBase64 }}" alt="Logo Perum BULOG">
                    @endif
                </td>
                <td class="kop-judul">
                    <h1>PERUM BULOG KANTOR CABANG PAREPARE</h1>
                    <h2>SISTEM INFORMASI TRACEABILITY DISTRIBUSI BERAS</h2>
                    <p>Jl. Jend. Sudirman, Kota Parepare, Sulawesi Selatan</p>
                </td>
                <td class="kop-spacer"></td>
            </tr>
        </table>
    </div>
    <div class="kop-divider-thin"></div>

    <!-- Judul Dokumen -->
    <div class="doc-header">
        <h3>SURAT JALAN PENGIRIMAN BERAS SPHP</h3>
        <div class="doc-meta">
            <strong>Nomor Surat:</strong> {{ $distribution->kode_distribusi }}
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <strong>Tanggal Pengiriman:</strong>
            {{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : ($distribution->tanggal_berangkat ? $distribution->tanggal_berangkat->translatedFormat('d F Y') : '-') }}
        </div>
    </div>

    <!-- 1. Data Armada & Supir -->
    <div class="section-heading">1. Data Armada &amp; Supir</div>
    <table class="info-table">
        <tr>
            <td class="label-col">Nama Supir / Pengemudi</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $distribution->nama_supir ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Nomor Plat Kendaraan</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $distribution->plat_kendaraan ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Status Pengiriman</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $distribution->status ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Nomor Pengajuan Terkait</td>
            <td class="sep-col">:</td>
            <td>{{ $distribution->pengajuan->nomor_pengajuan ?? '-' }}</td>
        </tr>
    </table>

    <!-- 2. Data Penerima (Agen / Toko) -->
    <div class="section-heading">2. Data Penerima (Agen / Toko Resmi)</div>
    <table class="info-table">
        <tr>
            <td class="label-col">Kode Agen</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $distribution->agen->kode_agen ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Nama Toko / Agen</td>
            <td class="sep-col">:</td>
            <td><strong>{{ $distribution->agen->nama_toko ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label-col">Nama Pemilik</td>
            <td class="sep-col">:</td>
            <td>{{ $distribution->agen->nama_pemilik ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Alamat Lengkap</td>
            <td class="sep-col">:</td>
            <td>
                {{ $distribution->agen->alamat ?? '-' }}
                @if(!empty($distribution->agen->kecamatan))
                    , Kec. {{ $distribution->agen->kecamatan }}, Kota Parepare
                @endif
            </td>
        </tr>
        <tr>
            <td class="label-col">Nomor Kontak</td>
            <td class="sep-col">:</td>
            <td>{{ $distribution->agen->nomor_telepon ?? '-' }}</td>
        </tr>
    </table>

    <!-- 3. Rincian Muatan Beras -->
    <div class="section-heading">3. Rincian Muatan Beras</div>
    <table class="info-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 22%;">Kode Batch Beras</th>
                <th style="width: 34%;">Jenis Beras (SPHP)</th>
                <th style="width: 20%;">Mutu / Kadar Air</th>
                <th class="text-right" style="width: 18%;">Kuantitas (kg)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td><strong>{{ $distribution->batchBeras->kode_batch ?? '-' }}</strong></td>
                <td>
                    <strong>{{ $distribution->batchBeras->nama_produk ?? 'Beras Medium SPHP' }}</strong><br>
                    <span style="font-size: 8pt; color: #444444;">{{ $distribution->batchBeras->jenis_beras ?? 'Beras SPHP Perum BULOG' }}</span>
                </td>
                <td>
                    {{ $distribution->batchBeras->mutu_kualitas ?? 'Standar SNI BULOG' }}<br>
                    <span style="font-size: 8pt; color: #444444;">Kadar Air: {{ $distribution->batchBeras->kadar_air_persen ?? '13,5' }}%</span>
                </td>
                <td class="text-right"><strong>{{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</strong></td>
            </tr>
            <tr>
                <th colspan="4" class="text-right">TOTAL MUATAN BERAS DIKIRIM</th>
                <th class="text-right">{{ number_format($distribution->jumlah_kg, 0, ',', '.') }} kg</th>
            </tr>
        </tbody>
    </table>

    @if(!empty($distribution->catatan))
        <div style="font-size: 8.5pt; margin-bottom: 8px;">
            <strong>Catatan Pengiriman:</strong> {{ $distribution->catatan }}
        </div>
    @endif

    <!-- Catatan Verifikasi Penerimaan Barang -->
    <div class="note-box">
        <strong>Catatan Verifikasi Penerimaan Barang:</strong>
        <ul>
            <li>Supir armada wajib memastikan jumlah karung, berat timbangan, serta keutuhan segel kemasan beras SPHP sesuai dengan Surat Jalan ini sebelum meninggalkan gudang Perum BULOG Parepare.</li>
            <li>Penerima (Agen/Toko) wajib memeriksa kuantitas dan kondisi fisik beras pada saat serah terima, lalu menyelesaikan konfirmasi penerimaan beserta dokumentasi foto/video melalui portal SITERAS.</li>
            <li>Surat Jalan ini merupakan dokumen resmi serah terima distribusi beras Perum BULOG Kantor Cabang Parepare.</li>
        </ul>
    </div>

    <!-- Tanggal & Tanda Tangan 3 Kolom Sejajar -->
    <div class="date-place">
        Parepare, {{ $distribution->tanggal_distribusi ? $distribution->tanggal_distribusi->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}
    </div>

    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-role">Petugas Gudang / Admin BULOG</div>
                <div class="sign-sub">Perum BULOG KC Parepare</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $distribution->petugas->nama_lengkap ?? $dicetakOleh }}</div>
            </td>
            <td>
                <div class="sign-role">Supir / Pengemudi Armada</div>
                <div class="sign-sub">Plat: {{ $distribution->plat_kendaraan ?? '-' }}</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $distribution->nama_supir ?? '(........................................)' }}</div>
            </td>
            <td>
                <div class="sign-role">Penerima (Agen / Toko)</div>
                <div class="sign-sub">{{ $distribution->agen->nama_toko ?? 'Mitra Resmi BULOG' }}</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $distribution->agen->nama_pemilik ?? '(........................................)' }}</div>
            </td>
        </tr>
    </table>

    <div class="print-footer">
        Dicetak melalui SITERAS Perum BULOG Kantor Cabang Parepare pada {{ $waktuCetak }} oleh {{ $dicetakOleh }}.
    </div>
</body>
</html>
