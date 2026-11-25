<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\RiceBatch;
use App\Services\IntegrityService;
use Illuminate\Http\Request;

class TraceabilityController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    public function index(Request $request)
    {
        $queryCode = trim((string) $request->input('code', ''));

        if ($queryCode !== '') {
            return redirect()->route('admin.traceability.track', ['code' => $queryCode]);
        }

        $recentDistributions = Distribution::with(['agen', 'batchBeras', 'penerimaan', 'dokumentasi', 'csat'])
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        $batches = RiceBatch::withCount('distribusi')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.traceability.index', compact('recentDistributions', 'batches'));
    }

    public function track($code)
    {
        $distribution = Distribution::with(['agen', 'batchBeras', 'pengajuan', 'penerimaan.pengonfirmasi', 'dokumentasi', 'csat', 'petugas'])
            ->where('kode_distribusi', $code)
            ->first();

        $batch = null;
        $batchDistributions = collect();

        if (!$distribution) {
            $batch = RiceBatch::with(['distribusi.agen', 'distribusi.penerimaan'])
                ->where('kode_batch', $code)
                ->first();

            if ($batch) {
                $batchDistributions = $batch->distribusi;
                $distribution = $batchDistributions->first();
                if ($distribution) {
                    $distribution->load(['agen', 'batchBeras', 'pengajuan', 'penerimaan.pengonfirmasi', 'dokumentasi', 'csat', 'petugas']);
                }
            }
        }

        if (!$distribution && !$batch) {
            return redirect()->route('admin.traceability.index')
                ->with('error', "Data traceability untuk kode '{$code}' tidak ditemukan di sistem.");
        }

        $audit = $distribution ? $this->integrityService->auditTraceabilityChain($distribution) : null;

        return view('admin.traceability.show', compact('distribution', 'batch', 'batchDistributions', 'code', 'audit'));
    }
}
