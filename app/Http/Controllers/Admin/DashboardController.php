<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\RiceApplication;
use App\Models\RiceBatch;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAgents = Agent::count();
        $activeAgents = Agent::where('status', 'Aktif')->count();

        $pendingApplications = RiceApplication::where('status', 'Diajukan')->count();
        $verifiedApplications = RiceApplication::where('status', 'Diverifikasi')->count();
        $approvedApplications = RiceApplication::where('status', 'Disetujui')->count();

        $inTransitDistributions = Distribution::where('status', 'Dikirim')->count();
        $deliveredDistributions = Distribution::whereIn('status', ['Diterima', 'Diterima sebagian'])->count();

        $totalStockKg = (float) RiceBatch::sum('stok_tersisa');
        $totalActiveBatches = RiceBatch::where('stok_tersisa', '>', 0)->where('status', 'Aktif')->count();
        $activeBatchesList = RiceBatch::where('status', 'Aktif')
            ->orderBy('kode_batch', 'asc')
            ->get();

        // Statistik CSAT
        $allCsat = CsatQuestionnaire::all();
        $totalCsat = $allCsat->count();
        $overallAverage = $totalCsat > 0 ? (float) $allCsat->avg('skor_rata_rata') : 0.0;

        $satisfiedCount = 0;
        foreach ($allCsat as $csat) {
            if ($csat->skor_ketepatan_waktu >= 4) $satisfiedCount++;
            if ($csat->skor_kesesuaian_jumlah >= 4) $satisfiedCount++;
            if ($csat->skor_kondisi_beras >= 4) $satisfiedCount++;
            if ($csat->skor_kemudahan >= 4) $satisfiedCount++;
        }
        $totalItems = $totalCsat * 4;
        $csatPercentage = $totalItems > 0 ? round(($satisfiedCount / $totalItems) * 100, 1) : 0.0;

        $recentDistributions = Distribution::with(['agen', 'batchBeras'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $needActionApplications = RiceApplication::with('agen')
            ->where('status', 'Diajukan')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'total_agents' => $totalAgents,
            'active_agents' => $activeAgents,
            'new_applications' => $pendingApplications,
            'verified_applications' => $verifiedApplications,
            'approved_applications' => $approvedApplications,
            'active_distributions' => $inTransitDistributions,
            'completed_distributions' => $deliveredDistributions,
            'in_transit_count' => $inTransitDistributions,
            'csat_percentage' => $csatPercentage,
            'csat_average' => $overallAverage,
            'total_stock_kg' => $totalStockKg,
            'active_batches' => $totalActiveBatches,
        ];

        return view('admin.dashboard', compact('stats', 'recentDistributions', 'needActionApplications', 'activeBatchesList'));
    }
}
