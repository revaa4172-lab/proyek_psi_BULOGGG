<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\RiceApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotaDistributionController extends Controller
{
    /**
     * Display approved quota and distribution status for the agent (Mockup Gambar B.14).
     */
    public function index()
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen belum terhubung.');
        }

        // Applications with quotas
        $applications = RiceApplication::where('agent_id', $agent->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Distributions for this agent
        $distributions = Distribution::with('batch')
            ->where('agent_id', $agent->id)
            ->orderBy('distribution_date', 'desc')
            ->get();

        return view('agent.distribution.index', compact('agent', 'applications', 'distributions'));
    }
}
