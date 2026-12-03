<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Admin Executive Dashboard (Mockup Gambar B.9).
     */
    public function index()
    {
        $totalAgents = Agent::count();
        $activeAgents = Agent::where('status', 'active')->count();

        $pendingApplications = RiceApplication::whereIn('status', ['pending', 'Diajukan'])->count();
        $approvedApplications = RiceApplication::whereIn('status', ['approved', 'Disetujui'])->count();

        $inTransitDistributions = Distribution::whereIn('status', ['in_transit', 'Dikirim'])->count();
        $deliveredDistributions = Distribution::whereIn('status', ['delivered', 'Diterima'])->count();
        $processedDistributions = Distribution::whereIn('status', ['processed', 'Diproses'])->count();

        $totalStockKg = RiceBatch::sum('remaining_quantity_kg');
        $totalActiveBatches = RiceBatch::where('remaining_quantity_kg', '>', 0)->count();

        // CSAT calculation (FR-061)
        $totalCsat = CsatQuestionnaire::count();
        $overallAverage = $totalCsat > 0 ? (float) CsatQuestionnaire::avg('total_score') : 4.8;

        $satisfiedCount = 0;
        $allCsat = CsatQuestionnaire::all();
        foreach ($allCsat as $csat) {
            if ($csat->score_timeliness >= 4) $satisfiedCount++;
            if ($csat->score_quantity_accuracy >= 4) $satisfiedCount++;
            if ($csat->score_quality >= 4) $satisfiedCount++;
            if ($csat->score_service >= 4) $satisfiedCount++;
        }
        $totalItems = $totalCsat * 4;
        $csatPercentage = $totalItems > 0 ? round(($satisfiedCount / $totalItems) * 100) : 95;

        // Recent distributions
        $recentDistributions = Distribution::with(['agent', 'riceBatch'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Applications needing verification
        $needActionApplications = RiceApplication::with('agent')
            ->whereIn('status', ['pending', 'Diajukan'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'total_agents' => $totalAgents,
            'active_agents' => $activeAgents ?: $totalAgents,
            'new_applications' => $pendingApplications,
            'approved_applications' => $approvedApplications,
            'active_distributions' => $inTransitDistributions + $processedDistributions,
            'completed_distributions' => $deliveredDistributions,
            'in_transit_count' => $inTransitDistributions,
            'processed_count' => $processedDistributions,
            'csat_percentage' => $csatPercentage,
            'csat_average' => $overallAverage,
            'total_stock_kg' => (float) $totalStockKg,
            'active_batches' => $totalActiveBatches,
        ];

        return view('admin.dashboard', compact('stats', 'recentDistributions', 'needActionApplications'));
    }
}
