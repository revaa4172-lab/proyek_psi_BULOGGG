<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CsatController extends Controller
{
    /**
     * Tentukan kategori interpretasi persentase kepuasan CSAT.
     */
    protected function getInterpretasiCsat(float $persentase, int $totalResponses): array
    {
        if ($totalResponses === 0) {
            return [
                'kategori' => 'Belum Ada Data',
                'badge_class' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                'warna_pdf' => '#475569',
                'deskripsi' => 'Belum terdapat responden kuesioner CSAT pada rentang filter yang dipilih.',
            ];
        }

        if ($persentase >= 85.0) {
            return [
                'kategori' => 'Sangat Puas',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'warna_pdf' => '#15803d',
                'deskripsi' => 'Kualitas layanan distribusi beras Perum BULOG Parepare dinilai sangat baik dan melampaui harapan mitra agen resmi.',
            ];
        }

        if ($persentase >= 70.0) {
            return [
                'kategori' => 'Puas',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'warna_pdf' => '#1d4ed8',
                'deskripsi' => 'Kualitas layanan distribusi dinilai baik oleh mayoritas mitra agen; konsistensi pengiriman dan mutu beras perlu terus dijaga.',
            ];
        }

        if ($persentase >= 55.0) {
            return [
                'kategori' => 'Cukup Puas',
                'badge_class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                'warna_pdf' => '#b45309',
                'deskripsi' => 'Layanan dinilai cukup memadai, namun masih diperlukan perbaikan pada aspek operasional dengan nilai rata-rata terendah.',
            ];
        }

        if ($persentase >= 40.0) {
            return [
                'kategori' => 'Kurang Puas',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'warna_pdf' => '#b91c1c',
                'deskripsi' => 'Terdapat kendala signifikan dalam layanan distribusi yang memerlukan evaluasi dan tindak lanjut segera.',
            ];
        }

        return [
            'kategori' => 'Tidak Puas',
            'badge_class' => 'bg-danger text-white',
            'warna_pdf' => '#991b1b',
            'deskripsi' => 'Tingkat kepuasan mitra berada di bawah standar layanan; diperlukan evaluasi menyeluruh terhadap proses pengiriman dan kualitas pasokan.',
        ];
    }

    /**
     * Query bersama untuk tampilan Evaluasi CSAT & Pemantauan Penerimaan serta Ekspor PDF.
     */
    protected function buildFilteredCsatData(Request $request): array
    {
        $query = CsatQuestionnaire::with([
            'agen',
            'distribusi.batchBeras',
            'distribusi.penerimaan',
            'distribusi.dokumentasi',
        ]);

        if ($request->filled('id_agen')) {
            $query->where('id_agen', $request->id_agen);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_isi', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_isi', '<=', $request->tanggal_selesai);
        }

        $allCsat = $query->orderBy('tanggal_isi', 'desc')->get();
        $totalResponses = $allCsat->count();

        $sumTimeliness = (int) $allCsat->sum('skor_ketepatan_waktu');
        $sumQuantity = (int) $allCsat->sum('skor_kesesuaian_jumlah');
        $sumQuality = (int) $allCsat->sum('skor_kondisi_beras');
        $sumEase = (int) $allCsat->sum('skor_kemudahan');
        $sumRataRata = (float) $allCsat->sum('skor_rata_rata');

        $avgTimeliness = $totalResponses > 0 ? round($sumTimeliness / $totalResponses, 2) : 0.0;
        $avgQuantity = $totalResponses > 0 ? round($sumQuantity / $totalResponses, 2) : 0.0;
        $avgQuality = $totalResponses > 0 ? round($sumQuality / $totalResponses, 2) : 0.0;
        $avgEase = $totalResponses > 0 ? round($sumEase / $totalResponses, 2) : 0.0;
        $overallAverage = $totalResponses > 0 ? round($sumRataRata / $totalResponses, 2) : 0.0;

        // Indeks CSAT (%) = (Jumlah penilaian skor >= 4 / Total item penilaian (N * 4)) * 100
        $satisfiedCount = 0;
        $satisfiedPerAspek = [
            'waktu' => 0,
            'jumlah' => 0,
            'kondisi' => 0,
            'kemudahan' => 0,
        ];
        $totalItems = $totalResponses * 4;
        $totalSkorSemuaItem = $sumTimeliness + $sumQuantity + $sumQuality + $sumEase;
        $skorMaksSemuaItem = $totalItems * 5;

        foreach ($allCsat as $csat) {
            if ($csat->skor_ketepatan_waktu >= 4) {
                $satisfiedCount++;
                $satisfiedPerAspek['waktu']++;
            }
            if ($csat->skor_kesesuaian_jumlah >= 4) {
                $satisfiedCount++;
                $satisfiedPerAspek['jumlah']++;
            }
            if ($csat->skor_kondisi_beras >= 4) {
                $satisfiedCount++;
                $satisfiedPerAspek['kondisi']++;
            }
            if ($csat->skor_kemudahan >= 4) {
                $satisfiedCount++;
                $satisfiedPerAspek['kemudahan']++;
            }
        }

        $csatPercentage = $totalItems > 0 ? round(($satisfiedCount / $totalItems) * 100, 1) : 0.0;
        $skorPersenSkala = $skorMaksSemuaItem > 0 ? round(($totalSkorSemuaItem / $skorMaksSemuaItem) * 100, 1) : 0.0;

        $star5Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 4.5)->count();
        $star4Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 3.5 && $c->skor_rata_rata < 4.5)->count();
        $star3Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 2.5 && $c->skor_rata_rata < 3.5)->count();
        $starLowCount = $allCsat->filter(fn ($c) => $c->skor_rata_rata < 2.5)->count();

        $aspekRingkasan = [
            ['nama' => 'Ketepatan Waktu Pengiriman', 'avg' => $avgTimeliness, 'puas' => $satisfiedPerAspek['waktu']],
            ['nama' => 'Kesesuaian Jumlah Beras', 'avg' => $avgQuantity, 'puas' => $satisfiedPerAspek['jumlah']],
            ['nama' => 'Kondisi / Kualitas Beras', 'avg' => $avgQuality, 'puas' => $satisfiedPerAspek['kondisi']],
            ['nama' => 'Kemudahan Proses Distribusi', 'avg' => $avgEase, 'puas' => $satisfiedPerAspek['kemudahan']],
        ];

        $sortedAspek = collect($aspekRingkasan)->sortByDesc('avg')->values();
        $aspekTertinggi = $totalResponses > 0 ? $sortedAspek->first() : null;
        $aspekTerendah = $totalResponses > 0 ? $sortedAspek->last() : null;

        $interpretasi = $this->getInterpretasiCsat($csatPercentage, $totalResponses);

        $tabelInterpretasi = [
            ['rentang' => '85,0% – 100%', 'kategori' => 'Sangat Puas', 'makna' => 'Layanan distribusi sangat baik, tepat waktu, jumlah akurat, dan kualitas beras prima.'],
            ['rentang' => '70,0% – 84,9%', 'kategori' => 'Puas', 'makna' => 'Layanan distribusi sudah baik dan memenuhi standar operasional Perum BULOG.'],
            ['rentang' => '55,0% – 69,9%', 'kategori' => 'Cukup Puas', 'makna' => 'Layanan cukup memadai, perlu peningkatan pada aspek dengan skor terendah.'],
            ['rentang' => '40,0% – 54,9%', 'kategori' => 'Kurang Puas', 'makna' => 'Terdapat keluhan/kendala signifikan yang perlu segera ditindaklanjuti.'],
            ['rentang' => '< 40,0%', 'kategori' => 'Tidak Puas', 'makna' => 'Kualitas layanan di bawah standar, wajib dilakukan evaluasi menyeluruh.'],
        ];

        $selectedAgent = $request->filled('id_agen') ? Agent::find($request->id_agen) : null;

        return [
            'allCsat' => $allCsat,
            'totalResponses' => $totalResponses,
            'overallAverage' => $overallAverage,
            'csatPercentage' => $csatPercentage,
            'skorPersenSkala' => $skorPersenSkala,
            'satisfiedCount' => $satisfiedCount,
            'satisfiedPerAspek' => $satisfiedPerAspek,
            'totalItems' => $totalItems,
            'sumRataRata' => $sumRataRata,
            'totalSkorSemuaItem' => $totalSkorSemuaItem,
            'skorMaksSemuaItem' => $skorMaksSemuaItem,
            'avgTimeliness' => $avgTimeliness,
            'avgQuantity' => $avgQuantity,
            'avgQuality' => $avgQuality,
            'avgEase' => $avgEase,
            'star5Count' => $star5Count,
            'star4Count' => $star4Count,
            'star3Count' => $star3Count,
            'starLowCount' => $starLowCount,
            'interpretasi' => $interpretasi,
            'tabelInterpretasi' => $tabelInterpretasi,
            'aspekTertinggi' => $aspekTertinggi,
            'aspekTerendah' => $aspekTerendah,
            'selectedAgent' => $selectedAgent,
            'tanggalMulai' => $request->input('tanggal_mulai'),
            'tanggalSelesai' => $request->input('tanggal_selesai'),
        ];
    }

    public function index(Request $request)
    {
        $data = $this->buildFilteredCsatData($request);
        $data['agents'] = Agent::orderBy('nama_toko')->get();

        return view('admin.csat.index', $data);
    }

    public function show($id)
    {
        $csat = CsatQuestionnaire::with([
            'agen',
            'distribusi.batchBeras',
            'distribusi.penerimaan',
            'distribusi.dokumentasi',
        ])->findOrFail($id);

        return view('admin.csat.show', compact('csat'));
    }

    /**
     * Unduh Laporan Resmi PDF Perum BULOG Parepare (Logo Kop Surat + Rincian Rumus CSAT + Interpretasi + Rekap + Lampiran Foto).
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildFilteredCsatData($request);

        $hasGd = function_exists('imagecreatefrompng');

        // Logo resmi Perum BULOG: gunakan PNG transparan jika GD tersedia, atau versi JPEG beresolusi tinggi agar selalu tampil rapi di DomPDF
        $logoPngPath = public_path('assets/images/bulog-logo.png');
        $logoJpgPath = public_path('assets/images/bulog-logo-pdf.jpg');
        $logoBase64 = null;

        if ($hasGd && file_exists($logoPngPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPngPath));
        } elseif (file_exists($logoJpgPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoJpgPath));
        }

        // Lampiran foto dokumentasi base64
        $lampiranFoto = [];
        foreach ($data['allCsat'] as $csat) {
            $dok = $csat->distribusi?->dokumentasi;
            if ($dok && $dok->tipe_media === 'foto') {
                $fullPath = $dok->path_fisik;
                if (file_exists($fullPath)) {
                    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg'], true)) {
                        $lampiranFoto[$csat->id_csat] = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($fullPath));
                    } elseif ($ext === 'png' && $hasGd) {
                        $lampiranFoto[$csat->id_csat] = 'data:image/png;base64,' . base64_encode(file_get_contents($fullPath));
                    }
                }
            }
        }

        $data['logoBase64'] = $logoBase64;
        $data['lampiranFoto'] = $lampiranFoto;
        $data['dicetakOleh'] = auth()->user()->nama_lengkap ?? 'Petugas BULOG Parepare';
        $data['waktuCetak'] = now()->translatedFormat('d F Y, H:i') . ' WITA';

        $pdf = Pdf::loadView('admin.csat.pdf', $data)
            ->setPaper('a4', 'portrait');

        $namaFile = 'Laporan_CSAT_Dokumentasi_BULOG_Parepare_' . date('Ymd_His') . '.pdf';

        return $pdf->download($namaFile);
    }
}
