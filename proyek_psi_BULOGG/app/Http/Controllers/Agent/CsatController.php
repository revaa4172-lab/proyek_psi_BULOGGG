<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\CsatQuestionnaire;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CsatController extends Controller
{
    /**
     * Show CSAT questionnaire form for a completed receipt.
     */
    public function create(Request $request)
    {
        $agent = Auth::user()->agent;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $receipt = null;
        if ($request->filled('receipt_id')) {
            $receipt = Receipt::with(['distribution.riceBatch'])
                ->where('agent_id', $agent->id)
                ->findOrFail($request->receipt_id);

            if ($receipt->csat) {
                return redirect()->route('agent.receipts.index')
                    ->with('info', 'Survei CSAT untuk penerimaan ini sudah pernah Anda isi sebelumnya. Terima kasih!');
            }
        } else {
            // Find un-surveyed receipts for this agent
            $receipt = Receipt::with(['distribution.riceBatch'])
                ->where('agent_id', $agent->id)
                ->doesntHave('csat')
                ->latest()
                ->first();
        }

        // Available receipts pending CSAT
        $pendingCsatReceipts = Receipt::with('distribution')
            ->where('agent_id', $agent->id)
            ->doesntHave('csat')
            ->latest()
            ->get();

        return view('agent.csat.create', compact('agent', 'receipt', 'pendingCsatReceipts'));
    }

    /**
     * Store CSAT questionnaire response.
     */
    public function store(Request $request)
    {
        $agent = Auth::user()->agent;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $validated = $request->validate([
            'receipt_id' => 'required|exists:receipts,id',
            'score_timeliness' => 'required|integer|between:1,5',
            'score_quantity_accuracy' => 'nullable|integer|between:1,5',
            'score_quantity' => 'nullable|integer|between:1,5',
            'score_quality' => 'required|integer|between:1,5',
            'score_service' => 'required|integer|between:1,5',
            'comments' => 'nullable|string|max:1000',
        ]);

        $receipt = Receipt::where('agent_id', $agent->id)->findOrFail($validated['receipt_id']);

        if ($receipt->csat) {
            return redirect()->route('agent.receipts.index')->with('info', 'Survei evaluasi ini sudah pernah diisi.');
        }

        $qtyScore = $validated['score_quantity_accuracy'] ?? $validated['score_quantity'] ?? 5;
        $timeliness = (int) $validated['score_timeliness'];
        $quality = (int) $validated['score_quality'];
        $service = (int) $validated['score_service'];

        $averageScore = CsatQuestionnaire::calculateAverage($timeliness, (int) $qtyScore, $quality, $service);

        CsatQuestionnaire::create([
            'receipt_id' => $receipt->id,
            'agent_id' => $agent->id,
            'score_timeliness' => $timeliness,
            'score_quantity_accuracy' => (int) $qtyScore,
            'score_quality' => $quality,
            'score_service' => $service,
            'total_score' => $averageScore,
            'comments' => $validated['comments'] ?? null,
            'filled_at' => now(),
        ]);

        return redirect()->route('agent.receipts.index')->with(
            'success', 
            "Terima kasih atas penilaian Anda! Rata-rata skor kepuasan: " . number_format($averageScore, 2) . " / 5.00."
        );
    }
}
