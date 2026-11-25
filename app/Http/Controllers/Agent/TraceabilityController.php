<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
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

    public function index(Request $request)
    {
        $agent = Auth::user()->agen;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $queryCode = trim((string) $request->input('code', ''));
        if ($queryCode !== '') {
            return redirect()->route('agent.traceability.track', ['code' => $queryCode]);
        }

        $distributions = Distribution::with(['batchBeras', 'penerimaan', 'dokumentasi', 'csat'])
            ->where('id_agen', $agent->id_agen)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('agent.traceability.index', compact('agent', 'distributions'));
    }

    public function track($code)
    {
        $agent = Auth::user()->agen;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $distribution = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'petugas', 'agen'])
            ->where('id_agen', $agent->id_agen)
            ->where('kode_distribusi', $code)
            ->first();

        if (!$distribution) {
            $distribution = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'petugas', 'agen'])
                ->where('id_agen', $agent->id_agen)
                ->whereHas('batchBeras', function ($q) use ($code) {
                    $q->where('kode_batch', $code);
                })
                ->first();
        }

        if (!$distribution) {
            return redirect()->route('agent.traceability.index')
                ->with('error', "Riwayat penelusuran (traceability) untuk kode '{$code}' tidak ditemukan pada toko Anda.");
        }

        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('agent.traceability.show', compact('distribution', 'code', 'audit'));
    }
}
