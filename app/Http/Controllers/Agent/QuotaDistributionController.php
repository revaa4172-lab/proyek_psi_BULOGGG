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

        $appQuery = RiceApplication::with('agen')->orderBy('created_at', 'desc');
        $distQuery = Distribution::with(['batchBeras', 'penerimaan', 'dokumentasi', 'csat', 'agen'])
            ->orderBy('tanggal_distribusi', 'desc');

        if ($agent) {
            $appQuery->where('id_agen', $agent->id_agen);
            $distQuery->where('id_agen', $agent->id_agen);
        }

        $applications = $appQuery->get();
        $distributions = $distQuery->get();

        return view('agent.distribution.index', compact('agent', 'applications', 'distributions'));
    }
}
