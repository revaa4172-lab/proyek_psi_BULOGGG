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

        $queryCode = trim((string) $request->input('code', ''));
        if ($queryCode !== '') {
            return redirect()->route('agent.traceability.track', ['code' => $queryCode]);
        }

        $query = Distribution::with(['batchBeras', 'penerimaan', 'dokumentasi', 'csat', 'agen'])
            ->orderBy('created_at', 'desc');
        if ($agent) {
            $query->where('id_agen', $agent->id_agen);
        }
        $distributions = $query->get();

        return view('agent.traceability.index', compact('agent', 'distributions'));
    }

    public function track($code)
    {
        $agent = Auth::user()->agen;

        $query = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'petugas', 'agen'])
            ->where('kode_distribusi', $code);
        if ($agent) {
            $query->where('id_agen', $agent->id_agen);
        }
        $distribution = $query->first();

        if (!$distribution) {
            $batchQuery = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'petugas', 'agen'])
                ->whereHas('batchBeras', function ($q) use ($code) {
                    $q->where('kode_batch', $code);
                });
            if ($agent) {
                $batchQuery->where('id_agen', $agent->id_agen);
            }
            $distribution = $batchQuery->first();
        }

        if (!$distribution) {
            return redirect()->route('agent.traceability.index')
                ->with('error', "Riwayat penelusuran (traceability) untuk kode '{$code}' tidak ditemukan.");
        }

        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('agent.traceability.show', compact('distribution', 'code', 'audit'));
    }
}
