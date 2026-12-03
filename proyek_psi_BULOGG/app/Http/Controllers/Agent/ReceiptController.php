<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Services\IntegrityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    /**
     * Display pending and completed receipts for the authenticated agent.
     */
    public function index()
    {
        $agent = Auth::user()->agent;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $allDistributions = Distribution::with(['riceBatch', 'application', 'receipt.csat'])
            ->where('agent_id', $agent->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingReceipts = $allDistributions->filter(function ($item) {
            return $item->status === 'in_transit' || $item->status === 'processed';
        });

        $completedReceipts = $allDistributions->filter(function ($item) {
            return $item->status === 'delivered';
        });

        $totalReceivedKg = Receipt::where('agent_id', $agent->id)->sum('received_quantity_kg');

        return view('agent.receipts.index', compact(
            'agent',
            'pendingReceipts',
            'completedReceipts',
            'totalReceivedKg'
        ));
    }

    /**
     * Show confirmation form for a distribution.
     */
    public function show($distributionId)
    {
        $agent = Auth::user()->agent;
        $distribution = Distribution::with(['riceBatch', 'application', 'receipt', 'createdBy'])
            ->where('agent_id', $agent->id)
            ->findOrFail($distributionId);

        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('agent.receipts.show', compact('distribution', 'audit'));
    }

    /**
     * Confirm receipt of rice by the agent.
     */
    public function confirm(Request $request, $distributionId)
    {
        $agent = Auth::user()->agent;
        $distribution = Distribution::where('agent_id', $agent->id)->findOrFail($distributionId);

        if ($distribution->status === 'delivered' && $distribution->receipt) {
            return redirect()->route('agent.receipts.index')->with('info', 'Distribusi ini sudah pernah dikonfirmasi sebelumnya.');
        }

        $validated = $request->validate([
            'received_date' => 'required|date',
            'received_quantity_kg' => 'required|numeric|min:1|max:' . ($distribution->quantity_kg * 1.5),
            'status' => 'required|in:full_received,partial_received,damaged',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated, $distribution, $agent) {
            // Create or update Receipt
            $receipt = Receipt::updateOrCreate(
                ['distribution_id' => $distribution->id],
                [
                    'agent_id' => $agent->id,
                    'confirmed_by_user_id' => Auth::id(),
                    'received_date' => $validated['received_date'],
                    'received_quantity_kg' => (float) $validated['received_quantity_kg'],
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? 'Beras diterima dalam kondisi baik dan tersegel.',
                ]
            );

            // Sign receipt with HMAC
            $receipt->signRecord();
            $receipt->save();

            // Update Distribution status to delivered and re-sign
            $distribution->status = 'delivered';
            $distribution->signRecord();
            $distribution->save();
        });

        return redirect()->route('agent.receipts.index')->with('success', "Konfirmasi penerimaan untuk {$distribution->distribution_code} berhasil disimpan. Anda dapat melanjutkan pengisian survei CSAT.");
    }
}
