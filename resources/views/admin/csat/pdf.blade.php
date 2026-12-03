<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Evaluasi CSAT &amp; Dokumentasi Pesanan - Perum BULOG Parepare</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            padding: 12px 18px;
            background: #ffffff;
        }
        .kop-surat {
            border-bottom: 3px solid #0c2b54;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-logo {
            width: 110px;
            vertical-align: middle;
            text-align: left;
        }
        .kop-logo img {
            width: 96px;
            height: auto;
            display: block;
        }
        .kop-judul {
            text-align: center;
            vertical-align: middle;
            padding: 0 8px;
        }
        .kop-judul h1 {
            margin: 0;
            font-size: 14.5px;
            color: #0c2b54;
            letter-spacing: 0.4px;
        }
        .kop-judul h2 {
            margin: 2px 0;
            font-size: 11.5px;
            color: #1877f2;
        }
        .kop-judul p {
            margin: 0;
            font-size: 8.5px;
            color: #475569;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 12px;
        }
        .doc-title h3 {
            margin: 0 0 3px 0;
            font-size: 12.5px;
            text-transform: uppercase;
            color: #0f172a;
        }
        .meta-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 7px 10px;
            margin-bottom: 12px;
            font-size: 9px;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .stats-table td {
            border: 1px solid #cbd5e1;
            padding: 7px;
            text-align: center;
            background: #f1f5f9;
            width: 25%;
        }
        .stat-num {
            font-size: 14px;
            font-weight: bold;
            color: #0c2b54;
        }
        .stat-lbl {
            font-size: 8px;
            color: #475569;
            text-transform: uppercase;
        }
        .section-heading {
            font-size: 10.5px;
            font-weight: bold;
            color: #0c2b54;
            background: #e0f2fe;
            padding: 5px 8px;
            border-left: 4px solid #1877f2;
            margin: 12px 0 8px 0;
        }
        .formula-box {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            padding: 8px 10px;
            margin-bottom: 10px;
            font-size: 9px;
        }
        .formula-code {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            margin: 4px 0 6px 0;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 8.5px;
            color: #0c2b54;
        }
        .interpretasi-box {
            border: 1px solid #86efac;
            background: #f0fdf4;
            padding: 8px 10px;
            margin-bottom: 10px;
            font-size: 9px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8.8px;
        }
        table.data-table th {
            background: #0c2b54;
            color: #ffffff;
            padding: 5px;
            border: 1px solid #0c2b54;
            text-align: left;
        }
        table.data-table td {
            padding: 5px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .row-highlight td {
            background: #dcfce7;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .badge-star {
            font-weight: bold;
            color: #b45309;
        }
        .lampiran-card {
            border: 1px solid #cbd5e1;
            padding: 8px;
            margin-bottom: 10px;
            page-break-inside: avoid;
            background: #ffffff;
        }
        .lampiran-img {
            max-width: 240px;
            max-height: 145px;
            border: 1px solid #94a3b8;
            margin-top: 6px;
        }
        .footer-sign {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .footer-sign td {
            width: 50%;
            vertical-align: top;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Resmi Perum BULOG Parepare dengan Logo Resmi -->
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
                    <p>Jl. Jend. Sudirman, Kota Parepare, Sulawesi Selatan &bull; Laporan Evaluasi Kepuasan Layanan (CSAT) &amp; Dokumentasi Penerimaan</p>
                </td>
                <td style="width: 110px;"></td>
            </tr>
        </table>
    </div>

    <div class="doc-title">
        <h3>LAPORAN REKAPITULASI EVALUASI CSAT &amp; DOKUMENTASI PESANAN AGEN</h3>
    </div>

    <!-- Informasi Filter & Cetak -->
    <div class="meta-box">
        <strong>Filter Rentang Tanggal:</strong>
        {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') : 'Awal' }}
        s.d.
        {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') : 'Sekarang' }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Agen:</strong> {{ $selectedAgent ? $selectedAgent->kode_agen . ' - ' . $selectedAgent->nama_toko : 'Semua Agen Resmi' }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Waktu Cetak:</strong> {{ $waktuCetak }}
    </div>

    <!-- 1. Statistik Ringkas -->
    <div class="section-heading">1. Ringkasan Statistik Kepuasan Layanan (CSAT)</div>
    <table class="stats-table">
        <tr>
            <td>
                <div class="stat-num">{{ number_format($csatPercentage, 1, ',', '.') }}%</div>
                <div class="stat-lbl">Indeks CSAT ({{ $interpretasi['kategori'] }})</div>
            </td>
            <td>
                <div class="stat-num">{{ number_format($overallAverage, 2, ',', '.') }} / 5,00</div>
                <div class="stat-lbl">Rata-Rata Skor Bintang</div>
            </td>
            <td>
                <div class="stat-num">{{ $totalResponses }}</div>
                <div class="stat-lbl">Jumlah Responden (N)</div>
            </td>
            <td>
                <div class="stat-num">{{ $satisfiedCount }} / {{ $totalItems }}</div>
                <div class="stat-lbl">Item Skor &ge; 4 (Puas)</div>
            </td>
        </tr>
    </table>

    <!-- 2. Rincian Rumus & Perhitungan Aktual CSAT -->
    <div class="section-heading">2. Rincian Perhitungan, Indikator &amp; Interpretasi CSAT</div>
    <div class="formula-box">
        <strong>A. Perhitungan Rata-Rata Skor Bintang (Skala 1–5):</strong>
        <div class="formula-code">
            Rata-Rata Skor = &Sigma;(Skor Rata-Rata Responden) / Jumlah Responden (N)
            = {{ number_format($sumRataRata, 2, ',', '.') }} / {{ $totalResponses }}
            = {{ number_format($overallAverage, 2, ',', '.') }} dari 5,00
        </div>
        <strong>B. Perhitungan Persentase Tingkat Kepuasan (CSAT %):</strong>
        <div class="formula-code">
            CSAT (%) = (Jumlah Penilaian Skor &ge; 4 / Total Item Penilaian [N &times; 4]) &times; 100%
            = ({{ $satisfiedCount }} / {{ $totalItems }}) &times; 100%
            = {{ number_format($csatPercentage, 1, ',', '.') }}%
        </div>
        <strong>C. Penjelasan Indikator Penilaian (Skala Likert 1 = Sangat Tidak Puas s.d. 5 = Sangat Puas):</strong><br>
        (1) <em>Ketepatan Waktu Pengiriman</em>: kesesuaian kedatangan armada dengan jadwal;
        (2) <em>Kesesuaian Jumlah Beras</em>: akurasi berat/karung fisik dibanding surat jalan;
        (3) <em>Kondisi/Kualitas Beras</em>: keutuhan kemasan, segel, dan mutu beras SPHP;
        (4) <em>Kemudahan Proses Distribusi</em>: kelancaran koordinasi dan sikap petugas/supir.
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Aspek Penilaian Layanan Distribusi</th>
                <th class="text-center" style="width: 22%;">Rata-Rata Skor (1–5)</th>
                <th class="text-center" style="width: 22%;">Responden Puas (&ge; 4)</th>
                <th class="text-center" style="width: 18%;">Capaian Skala</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1. Ketepatan Waktu Pengiriman</td>
                <td class="text-center"><strong>{{ number_format($avgTimeliness, 2, ',', '.') }}</strong></td>
                <td class="text-center">{{ $satisfiedPerAspek['waktu'] }} / {{ $totalResponses }}</td>
                <td class="text-center">{{ number_format(($avgTimeliness / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td>2. Kesesuaian Jumlah Beras</td>
                <td class="text-center"><strong>{{ number_format($avgQuantity, 2, ',', '.') }}</strong></td>
                <td class="text-center">{{ $satisfiedPerAspek['jumlah'] }} / {{ $totalResponses }}</td>
                <td class="text-center">{{ number_format(($avgQuantity / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td>3. Kondisi / Kualitas Beras</td>
                <td class="text-center"><strong>{{ number_format($avgQuality, 2, ',', '.') }}</strong></td>
                <td class="text-center">{{ $satisfiedPerAspek['kondisi'] }} / {{ $totalResponses }}</td>
                <td class="text-center">{{ number_format(($avgQuality / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
            <tr>
                <td>4. Kemudahan Proses Distribusi</td>
                <td class="text-center"><strong>{{ number_format($avgEase, 2, ',', '.') }}</strong></td>
                <td class="text-center">{{ $satisfiedPerAspek['kemudahan'] }} / {{ $totalResponses }}</td>
                <td class="text-center">{{ number_format(($avgEase / 5) * 100, 1, ',', '.') }}%</td>
            </tr>
        </tbody>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 22%;">Rentang Persentase CSAT</th>
                <th style="width: 20%;">Predikat Kepuasan</th>
                <th>Interpretasi Hasil Evaluasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tabelInterpretasi as $ti)
                <tr class="{{ $interpretasi['kategori'] === $ti['kategori'] ? 'row-highlight' : '' }}">
                    <td>{{ $ti['rentang'] }}</td>
                    <td>{{ $ti['kategori'] }}</td>
                    <td>{{ $ti['makna'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="interpretasi-box">
        <strong>Interpretasi Hasil Aktual ({{ number_format($csatPercentage, 1, ',', '.') }}% &mdash; {{ $interpretasi['kategori'] }}):</strong>
        {{ $interpretasi['deskripsi'] }}
        @if($aspekTertinggi && $aspekTerendah)
            Aspek terbaik: <strong>{{ $aspekTertinggi['nama'] }}</strong> ({{ number_format($aspekTertinggi['avg'], 2, ',', '.') }}/5,00);
            aspek prioritas pemeliharaan: <strong>{{ $aspekTerendah['nama'] }}</strong> ({{ number_format($aspekTerendah['avg'], 2, ',', '.') }}/5,00).
        @endif
    </div>

    <!-- 3. Tabel Rekapitulasi Dokumentasi & Ulasan Agen -->
    <div class="section-heading">3. Tabel Rekapitulasi Dokumentasi Pesanan &amp; Ulasan Agen</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 14%;">ID Distribusi</th>
                <th style="width: 16%;">Nama Agen</th>
                <th style="width: 8%;" class="text-center">Media</th>
                <th style="width: 22%;">Keterangan Dokumentasi</th>
                <th style="width: 11%;" class="text-center">Rating</th>
                <th style="width: 15%;">Ulasan Agen</th>
                <th style="width: 10%;" class="text-center">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allCsat as $idx => $c)
                @php $dok = $c->distribusi?->dokumentasi; @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $c->distribusi->kode_distribusi ?? '-' }}</strong><br>
                        <span style="color:#64748b;">{{ number_format($c->distribusi->jumlah_kg ?? 0, 0, ',', '.') }} kg</span>
                    </td>
                    <td>
                        <strong>{{ $c->agen->nama_toko ?? '-' }}</strong><br>
                        <span style="color:#64748b;">{{ $c->agen->kode_agen ?? '' }}</span>
                    </td>
                    <td class="text-center">{{ $dok ? strtoupper($dok->tipe_media) : '-' }}</td>
                    <td>{{ $dok->keterangan_dokumentasi ?? '-' }}</td>
                    <td class="text-center">
                        <span class="badge-star">{{ number_format($c->skor_rata_rata, 2, ',', '.') }} / 5</span><br>
                        <span style="font-size:7.5px; color:#64748b;">({{ $c->skor_ketepatan_waktu }},{{ $c->skor_kesesuaian_jumlah }},{{ $c->skor_kondisi_beras }},{{ $c->skor_kemudahan }})</span>
                    </td>
                    <td>{{ $c->ulasan ?: '-' }}</td>
                    <td class="text-center">{{ $c->tanggal_isi ? $c->tanggal_isi->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data evaluasi CSAT pada rentang filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 4. Lampiran Foto Dokumentasi Pesanan -->
    <div class="section-heading">4. Lampiran Bukti Foto Dokumentasi Pesanan</div>
    @php $adaLampiran = false; @endphp
    @foreach($allCsat as $c)
        @php $dok = $c->distribusi?->dokumentasi; @endphp
        @if($dok)
            @php $adaLampiran = true; @endphp
            <div class="lampiran-card">
                <div>
                    <strong>{{ $c->distribusi->kode_distribusi ?? '-' }}</strong> &mdash;
                    <strong>{{ $c->agen->nama_toko ?? '-' }}</strong>
                    ({{ $dok->waktu_upload ? $dok->waktu_upload->translatedFormat('d F Y H:i') : '-' }})
                </div>
                <div style="font-size: 8.8px; color: #334155; margin-top: 2px;">
                    <strong>Keterangan:</strong> {{ $dok->keterangan_dokumentasi }}
                </div>
                @if(isset($lampiranFoto[$c->id_csat]))
                    <div>
                        <img src="{{ $lampiranFoto[$c->id_csat] }}" class="lampiran-img" alt="Foto Dokumentasi">
                    </div>
                @elseif($dok->tipe_media === 'foto')
                    <div style="margin-top: 6px; padding: 6px; background: #f8fafc; border: 1px dashed #64748b; font-size: 8.5px;">
                        [Lampiran Foto tersimpan pada server: {{ basename($dok->file_bukti) }}]
                    </div>
                @elseif($dok->tipe_media === 'video')
                    <div style="margin-top: 6px; padding: 6px; background: #f1f5f9; border: 1px dashed #64748b; font-size: 8.5px;">
                        [Lampiran Video MP4 tersimpan pada server: {{ basename($dok->file_bukti) }}]
                    </div>
                @endif
            </div>
        @endif
    @endforeach

    @if(!$adaLampiran)
        <p style="font-size: 9px; color: #64748b;">Tidak ada lampiran media dokumentasi pada data yang dipilih.</p>
    @endif

    <!-- Tanda Tangan Pengesahan -->
    <table class="footer-sign">
        <tr>
            <td>
                <em>Catatan: Data evaluasi CSAT bersifat independen terhadap perhitungan SPK ROC-MOORA dan digunakan sebagai bahan evaluasi mutu layanan distribusi Perum BULOG Kantor Cabang Parepare.</em>
            </td>
            <td class="text-center">
                Parepare, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Perum BULOG Kantor Cabang Parepare</strong>
                <br><br><br><br>
                <strong><u>{{ $dicetakOleh }}</u></strong><br>
                Admin / Petugas Distribusi
            </td>
        </tr>
    </table>
</body>
</html>
