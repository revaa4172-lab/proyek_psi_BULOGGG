<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\QuotaRecommendation;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Services\MooraService;
use App\Services\RocService;
use Illuminate\Http\Request;

class RocMooraController extends Controller
{
    protected RocService $rocService;
    protected MooraService $mooraService;

    public function __construct(RocService $rocService, MooraService $mooraService)
    {
        $this->rocService = $rocService;
        $this->mooraService = $mooraService;
    }

    /**
     * Halaman Peringkat Agen ROC.
     */
    public function roc(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $rocData = $this->rocService->calculateRanking($period);
        $period = $rocData['period'] ?? $period;

        return view('admin.spk.roc', compact('rocData', 'period'));
    }

    /**
     * Halaman Rekomendasi Kuota MOORA.
     */
    public function moora(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $customStock = $request->filled('custom_stock') ? (float) $request->custom_stock : null;

        $mooraData = $this->mooraService->calculateQuotaRecommendations($period, $customStock);
        $period = $mooraData['period'] ?? $period;

        return view('admin.spk.moora', compact('mooraData', 'period'));
    }

    /**
     * Halaman Baru: Detail Rumus & Perhitungan ROC-MOORA (Transparansi Penuh / Non-Black-Box).
     */
    public function detail(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $customStock = $request->filled('custom_stock') ? (float) $request->custom_stock : null;

        $mooraData = $this->mooraService->calculateQuotaRecommendations($period, $customStock);
        $rocData = $mooraData['roc'] ?? $this->rocService->calculateRanking($period);
        $period = $rocData['period'] ?? $period;

        $availablePeriods = RiceApplication::select('periode')
            ->distinct()
            ->orderBy('periode', 'desc')
            ->pluck('periode');

        return view('admin.spk.detail', compact('rocData', 'mooraData', 'period', 'availablePeriods'));
    }

    /**
     * Hitung ulang ROC dan MOORA.
     */
    public function calculate(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $customStock = $request->filled('custom_stock') ? (float) $request->custom_stock : null;

        $this->mooraService->calculateQuotaRecommendations($period, $customStock);

        return redirect()->back()->with('success', 'Perhitungan bobot ROC, peringkat prioritas, dan rekomendasi kuota MOORA berhasil dimutakhirkan.');
    }

    /**
     * Perbarui urutan tingkat kepentingan kriteria dan hitung ulang bobot ROC.
     */
    public function updateCriteriaOrder(Request $request)
    {
        $validated = $request->validate([
            'ranks' => 'required|array',
            'ranks.*' => 'required|integer|min:1',
        ], [
            'ranks.required' => 'Urutan prioritas kriteria wajib diisi.',
        ]);

        // Validasi urutan unik (tidak ada duplikat peringkat)
        if (count($validated['ranks']) !== count(array_unique($validated['ranks']))) {
            return redirect()->back()->with('error', 'Urutan kepentingan kriteria tidak boleh memiliki angka yang sama (harus unik 1 s.d. ' . count($validated['ranks']) . ').');
        }

        foreach ($validated['ranks'] as $idKriteria => $urutan) {
            Criterion::where('id_kriteria', $idKriteria)->update(['urutan_kepentingan' => $urutan]);
        }

        $this->rocService->calculateWeightsDetailed();

        return redirect()->back()->with('success', 'Urutan prioritas kriteria berhasil diperbarui dan bobot ROC telah dihitung ulang secara otomatis.');
    }

    /**
     * Penetapan & Persetujuan Kuota Akhir Distribusi.
     */
    public function approveQuota(Request $request)
    {
        $validated = $request->validate([
            'id_pengajuan' => 'required|exists:pengajuan_beras,id_pengajuan',
            'kuota_akhir_kg' => 'required|numeric|min:1',
            'rekomendasi_kuota_kg' => 'required|numeric|min:0',
            'alasan_penyesuaian' => 'nullable|string',
        ], [
            'id_pengajuan.required' => 'Pengajuan tidak valid.',
            'kuota_akhir_kg.required' => 'Kuota akhir wajib diisi.',
        ]);

        $finalQuota = (float) $validated['kuota_akhir_kg'];
        $recommendedQuota = (float) $validated['rekomendasi_kuota_kg'];

        if (abs($finalQuota - $recommendedQuota) > 0.01 && empty(trim($validated['alasan_penyesuaian'] ?? ''))) {
            return redirect()->back()->withInput()->with('error', 'Wajib mengisi alasan penyesuaian kuota apabila jumlah yang ditetapkan berbeda dari rekomendasi MOORA.');
        }

        $pengajuan = RiceApplication::with('agen')->findOrFail($validated['id_pengajuan']);

        if ($finalQuota > (float) $pengajuan->jumlah_kebutuhan_kg) {
            return redirect()->back()->withInput()->with('error', "Kuota akhir (" . number_format($finalQuota, 0, ',', '.') . " kg) tidak boleh melebihi kebutuhan terverifikasi (" . number_format($pengajuan->jumlah_kebutuhan_kg, 0, ',', '.') . " kg).");
        }

        $totalStokGudang = (float) RiceBatch::sum('stok_tersisa');
        if ($totalStokGudang > 0 && $finalQuota > $totalStokGudang) {
            return redirect()->back()->withInput()->with('error', "Kuota yang ditetapkan (" . number_format($finalQuota, 0, ',', '.') . " kg) melebihi total stok beras tersedia di gudang (" . number_format($totalStokGudang, 0, ',', '.') . " kg).");
        }

        $catatan = $pengajuan->catatan_verifikasi;
        if (!empty($validated['alasan_penyesuaian'])) {
            $catatan = trim($catatan . ' | Penyesuaian kuota: ' . $validated['alasan_penyesuaian'], ' |');
        }

        $pengajuan->update([
            'status' => 'Disetujui',
            'kuota_disetujui' => $finalQuota,
            'catatan_verifikasi' => $catatan,
        ]);

        QuotaRecommendation::where('id_pengajuan', $pengajuan->id_pengajuan)
            ->update(['status_persetujuan' => 'Disetujui']);

        return redirect()->back()->with('success', "Kuota akhir sebesar " . number_format($finalQuota, 0, ',', '.') . " kg untuk {$pengajuan->agen->nama_toko} berhasil ditetapkan dan berstatus Disetujui.");
    }
}
