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

    /**
     * Display traceability portal with search and recent distribution/batch timeline overview.
     */
    public function index(Request $request)
    {
        $queryCode = trim($request->input('code', ''));

        if (!empty($queryCode)) {
            return redirect()->route('admin.traceability.track', ['code' => $queryCode]);
        }

        $recentDistributions = Distribution::with(['agent', 'riceBatch', 'receipt'])
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        $batches = RiceBatch::withCount('distributions')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.traceability.index', compact('recentDistributions', 'batches'));
    }

    /**
     * Track full supply-chain history and verify HMAC cryptographic integrity.
     */
    public function track($code)
    {
        $distribution = Distribution::with(['agent', 'riceBatch', 'application', 'receipt.csat', 'createdBy'])
            ->where('distribution_code', $code)
            ->first();

        $batch = null;
        $batchDistributions = collect();

        if (!$distribution) {
            // Check if code is a batch code
            $batch = RiceBatch::with(['distributions.agent', 'distributions.receipt'])
                ->where('batch_code', $code)
                ->first();

            if ($batch) {
                $batchDistributions = $batch->distributions;
                $distribution = $batchDistributions->first();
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
