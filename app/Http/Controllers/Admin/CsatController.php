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

        $avgTimeliness = $totalResponses > 0 ? (float) $allCsat->avg('skor_ketepatan_waktu') : 0.0;
        $avgQuantity = $totalResponses > 0 ? (float) $allCsat->avg('skor_kesesuaian_jumlah') : 0.0;
        $avgQuality = $totalResponses > 0 ? (float) $allCsat->avg('skor_kondisi_beras') : 0.0;
        $avgEase = $totalResponses > 0 ? (float) $allCsat->avg('skor_kemudahan') : 0.0;
        $overallAverage = $totalResponses > 0 ? (float) $allCsat->avg('skor_rata_rata') : 0.0;

        // Indeks CSAT (%) = (Jumlah penilaian skor >= 4 / Total item penilaian) * 100
        $satisfiedCount = 0;
        $totalItems = $totalResponses * 4;

        foreach ($allCsat as $csat) {
            if ($csat->skor_ketepatan_waktu >= 4) $satisfiedCount++;
            if ($csat->skor_kesesuaian_jumlah >= 4) $satisfiedCount++;
            if ($csat->skor_kondisi_beras >= 4) $satisfiedCount++;
            if ($csat->skor_kemudahan >= 4) $satisfiedCount++;
        }

        $csatPercentage = $totalItems > 0 ? round(($satisfiedCount / $totalItems) * 100, 1) : 0.0;

        $star5Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 4.5)->count();
        $star4Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 3.5 && $c->skor_rata_rata < 4.5)->count();
        $star3Count = $allCsat->filter(fn ($c) => $c->skor_rata_rata >= 2.5 && $c->skor_rata_rata < 3.5)->count();
        $starLowCount = $allCsat->filter(fn ($c) => $c->skor_rata_rata < 2.5)->count();

        $selectedAgent = $request->filled('id_agen') ? Agent::find($request->id_agen) : null;

        return [
            'allCsat' => $allCsat,
            'totalResponses' => $totalResponses,
            'overallAverage' => $overallAverage,
            'csatPercentage' => $csatPercentage,
            'avgTimeliness' => $avgTimeliness,
            'avgQuantity' => $avgQuantity,
            'avgQuality' => $avgQuality,
            'avgEase' => $avgEase,
            'star5Count' => $star5Count,
            'star4Count' => $star4Count,
            'star3Count' => $star3Count,
            'starLowCount' => $starLowCount,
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
     * Unduh Laporan Resmi PDF Perum BULOG Parepare (Statistik CSAT + Rekapitulasi + Lampiran Foto Dokumentasi).
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildFilteredCsatData($request);

        $hasGd = function_exists('imagecreatefrompng');

        // Siapkan logo BULOG base64 (gunakan PNG hanya jika GD tersedia, atau fallback badge vektor di view PDF)
        $logoPath = public_path('assets/images/bulog-logo.png');
        $logoBase64 = null;
        if ($hasGd && file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        // Siapkan lampiran foto dokumentasi base64 (JPEG selalu didukung native oleh DomPDF tanpa GD)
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
