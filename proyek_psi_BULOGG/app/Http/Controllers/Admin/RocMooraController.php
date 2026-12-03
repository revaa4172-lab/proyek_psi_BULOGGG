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
     * Display criteria weighting and ROC agent ranking (Mockup Gambar B.5).
     */
    public function roc(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $rocData = $this->rocService->calculateRanking($period);

        return view('admin.spk.roc', compact('rocData', 'period'));
    }

    /**
     * Display MOORA calculations and quota recommendations (Mockup Gambar B.6).
     */
    public function moora(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $customStock = $request->filled('custom_stock') ? (float) $request->custom_stock : null;

        $mooraData = $this->mooraService->calculateQuotaRecommendations($period, $customStock);

        return view('admin.spk.moora', compact('mooraData', 'period'));
    }

    /**
     * Process/recalculate ROC and MOORA.
     */
    public function calculate(Request $request)
    {
        $period = $request->input('period', date('Y-m'));
        $customStock = $request->filled('custom_stock') ? (float) $request->custom_stock : null;

        $this->rocService->calculateRanking($period);
        $this->mooraService->calculateQuotaRecommendations($period, $customStock);

        return redirect()->back()->with('success', 'Perhitungan pembobotan ROC dan rekomendasi kuota MOORA berhasil dimutakhirkan.');
    }

    /**
     * Update criteria importance ranking (FR-022, FR-023).
     */
    public function updateCriteriaOrder(Request $request)
    {
        $validated = $request->validate([
            'ranks' => 'required|array',
            'ranks.*' => 'required|integer|min:1',
        ]);

        foreach ($validated['ranks'] as $criterionId => $rank) {
            Criterion::where('id', $criterionId)->update(['importance_rank' => $rank]);
        }

        // Recalculate ROC weights
        $this->rocService->calculateWeights();

        return redirect()->back()->with('success', 'Urutan prioritas kriteria penilaian berhasil diperbarui dan bobot ROC telah dihitung ulang.');
    }

    /**
     * Approve and finalize distribution quota for an agent/application (FR-037 s.d. FR-041).
     * If final quota differs from recommendation, reason is mandatory.
     */
    public function approveQuota(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:rice_applications,id',
            'final_quota_kg' => 'required|numeric|min:1',
            'recommended_quota_kg' => 'required|numeric|min:0',
            'adjustment_reason' => 'nullable|string',
        ]);

        $finalQuota = (float) $validated['final_quota_kg'];
        $recommendedQuota = (float) $validated['recommended_quota_kg'];

        // FR-039: Require explanation if final quota differs from recommendation
        if (abs($finalQuota - $recommendedQuota) > 0.01 && empty(trim($validated['adjustment_reason'] ?? ''))) {
            return redirect()->back()->withInput()->with('error', 'Wajib mengisi alasan penyesuaian kuota apabila jumlah yang ditetapkan berbeda dari rekomendasi sistem MOORA.');
        }

        $application = RiceApplication::findOrFail($validated['application_id']);

        // Check if final quota exceeds requested need
        if ($finalQuota > $application->quantity_requested_kg) {
            return redirect()->back()->withInput()->with('error', "Kuota akhir ({$finalQuota} kg) tidak boleh melebihi kebutuhan terverifikasi yang diajukan agen ({$application->quantity_requested_kg} kg).");
        }

        // Check if final quota exceeds total available warehouse stock
        $totalWarehouseStock = RiceBatch::where('remaining_quantity_kg', '>', 0)->sum('remaining_quantity_kg');
        if ($totalWarehouseStock > 0 && $finalQuota > $totalWarehouseStock) {
            return redirect()->back()->withInput()->with('error', "Kuota yang ditetapkan ({$finalQuota} kg) melebihi total stok beras yang tersedia di gudang ({$totalWarehouseStock} kg).");
        }

        $note = $application->verification_notes;
        if (!empty($validated['adjustment_reason'])) {
            $note .= " | Penyesuaian kuota: {$validated['adjustment_reason']}";
        }
 
        
        $application->update([
            'status' => 'approved',
            'approved_quota_kg' => $finalQuota,
            'verification_notes' => $note,
        ]);

        // Mark quota recommendation as approved
        QuotaRecommendation::where('application_id', $application->id)
            ->update(['is_approved' => true]);

        return redirect()->back()->with('success', "Kuota akhir sebesar " . number_format($finalQuota, 0, ',', '.') . " kg untuk {$application->agent->store_name} berhasil ditetapkan dan disetujui.");
    }
}
