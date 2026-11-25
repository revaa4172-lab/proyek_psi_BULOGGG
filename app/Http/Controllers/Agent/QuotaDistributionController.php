<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\RiceApplication;
use Illuminate\Support\Facades\Auth;

class QuotaDistributionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $agent = $user->agen;

        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen belum terhubung.');
        }

        $applications = RiceApplication::where('id_agen', $agent->id_agen)
            ->orderBy('created_at', 'desc')
            ->get();

        $distributions = Distribution::with(['batchBeras', 'penerimaan', 'dokumentasi', 'csat'])
            ->where('id_agen', $agent->id_agen)
            ->orderBy('tanggal_distribusi', 'desc')
            ->get();

        return view('agent.distribution.index', compact('agent', 'applications', 'distributions'));
    }
}
