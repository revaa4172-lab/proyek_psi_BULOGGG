<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\RiceBatch;
use App\Services\IntegrityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TraceabilityController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    /**
     * Display traceability search and history for the agent.
     */
    public function index(Request $request)
    {
        $agent = Auth::user()->agent;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $queryCode = trim($request->input('code', ''));
        if (!empty($queryCode)) {
            return redirect()->route('agent.traceability.track', ['code' => $queryCode]);
        }

        $distributions = Distribution::with(['riceBatch', 'receipt'])
            ->where('agent_id', $agent->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('agent.traceability.index', compact('agent', 'distributions'));
    }

    /**
     * Display traceability details for a batch or distribution code for this agent.
     */
    public function track($code)
    {
        $agent = Auth::user()->agent;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $distribution = Distribution::with(['riceBatch', 'application', 'receipt.csat', 'createdBy'])
            ->where('agent_id', $agent->id)
            ->where('distribution_code', $code)
            ->first();

        $batch = null;
        if (!$distribution) {
            // Check if code matches batch code of a delivery to this agent
            $distribution = Distribution::with(['riceBatch', 'application', 'receipt.csat', 'createdBy'])
                ->where('agent_id', $agent->id)
                ->whereHas('riceBatch', function ($q) use ($code) {
                    $q->where('batch_code', $code);
                })
                ->first();
        }

        if (!$distribution) {
            return redirect()->route('agent.traceability.index')
                ->with('error', "Riwayat penelusuran (traceability) untuk kode '{$code}' tidak ditemukan untuk toko Anda.");
        }

        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('agent.traceability.show', compact('distribution', 'code', 'audit'));
    }
}
