<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use Illuminate\Http\Request;

class CsatController extends Controller
{
    /**
     * Display CSAT dashboard and analysis metrics.
     */
    public function index(Request $request)
    {
        $query = CsatQuestionnaire::with(['agent', 'receipt.distribution.riceBatch']);

        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        $allCsat = $query->orderBy('filled_at', 'desc')->get();
        $totalResponses = $allCsat->count();

        // Calculate average scores per dimension
        $avgTimeliness = $totalResponses > 0 ? (float) $allCsat->avg('score_timeliness') : 0.0;
        $avgQuantity = $totalResponses > 0 ? (float) $allCsat->avg('score_quantity_accuracy') : 0.0;
        $avgQuality = $totalResponses > 0 ? (float) $allCsat->avg('score_quality') : 0.0;
        $avgService = $totalResponses > 0 ? (float) $allCsat->avg('score_service') : 0.0;
        $overallAverage = $totalResponses > 0 ? (float) $allCsat->avg('total_score') : 0.0;

        // CSAT % = (Sum of 4 and 5 scores / Total item evaluations) * 100
        $satisfiedCount = 0;
        $totalItems = $totalResponses * 4;

        foreach ($allCsat as $csat) {
            if ($csat->score_timeliness >= 4) $satisfiedCount++;
            if ($csat->score_quantity_accuracy >= 4) $satisfiedCount++;
            if ($csat->score_quality >= 4) $satisfiedCount++;
            if ($csat->score_service >= 4) $satisfiedCount++;
        }

        $csatPercentage = $totalItems > 0 ? round(($satisfiedCount / $totalItems) * 100, 1) : 0.0;

        // Score star distribution
        $star5Count = $allCsat->filter(fn($c) => $c->total_score >= 4.5)->count();
        $star4Count = $allCsat->filter(fn($c) => $c->total_score >= 3.5 && $c->total_score < 4.5)->count();
        $star3Count = $allCsat->filter(fn($c) => $c->total_score >= 2.5 && $c->total_score < 3.5)->count();
        $starLowCount = $allCsat->filter(fn($c) => $c->total_score < 2.5)->count();

        $agents = Agent::orderBy('store_name')->get();

        return view('admin.csat.index', compact(
            'allCsat',
            'totalResponses',
            'overallAverage',
            'csatPercentage',
            'avgTimeliness',
            'avgQuantity',
            'avgQuality',
            'avgService',
            'star5Count',
            'star4Count',
            'star3Count',
            'starLowCount',
            'agents'
        ));
    }

    /**
     * Display single CSAT response details.
     */
    public function show($id)
    {
        $csat = CsatQuestionnaire::with(['agent', 'receipt.distribution.riceBatch'])->findOrFail($id);
        return view('admin.csat.show', compact('csat'));
    }
}
