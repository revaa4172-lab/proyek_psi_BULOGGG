<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\Distribution;
use App\Models\RiceApplication;

class CriteriaDataCollectorService
{
    /**
     * Synchronize and calculate criteria values (C1-C4) for a verified application.
     *
     * C1: Jumlah Kebutuhan yang Diajukan (Benefit, kg)
     * C2: Sisa Stok Beras di Toko Agen (Cost, kg)
     * C3: Historis Tingkat Penyerapan Distribusi Sebelumnya (Benefit, %)
     * C4: Cakupan Layanan / Jumlah Pelanggan (Benefit, jiwa)
     */
    public function syncApplicationCriteria(RiceApplication $application): array
    {
        $agent = $application->agent;
        $period = $application->needed_date ? $application->needed_date->format('Y-m') : date('Y-m');

        $c1 = Criterion::where('code', 'C1')->first();
        $c2 = Criterion::where('code', 'C2')->first();
        $c3 = Criterion::where('code', 'C3')->first();
        $c4 = Criterion::where('code', 'C4')->first();

        // C1: Requested quantity
        $valC1 = (float) $application->quantity_requested_kg;

        // C2: Remaining stock at store
        $valC2 = (float) $application->remaining_stock_kg;

        // C3: Historical absorption rate (%)
        $valC3 = $this->calculateAbsorptionRate($agent);

        // C4: Customer coverage count
        $valC4 = (float) ($agent->customer_coverage_count ?: 200);

        $results = [];

        if ($c1) {
            AgentCriteriaValue::updateOrCreate(
                ['agent_id' => $agent->id, 'criterion_id' => $c1->id, 'period' => $period],
                ['value' => $valC1]
            );
            $results['C1'] = $valC1;
        }

        if ($c2) {
            AgentCriteriaValue::updateOrCreate(
                ['agent_id' => $agent->id, 'criterion_id' => $c2->id, 'period' => $period],
                ['value' => $valC2]
            );
            $results['C2'] = $valC2;
        }

        if ($c3) {
            AgentCriteriaValue::updateOrCreate(
                ['agent_id' => $agent->id, 'criterion_id' => $c3->id, 'period' => $period],
                ['value' => $valC3]
            );
            $results['C3'] = $valC3;
        }

        if ($c4) {
            AgentCriteriaValue::updateOrCreate(
                ['agent_id' => $agent->id, 'criterion_id' => $c4->id, 'period' => $period],
                ['value' => $valC4]
            );
            $results['C4'] = $valC4;
        }

        return $results;
    }

    /**
     * Calculate absorption rate based on past distributions and receipts.
     * Formula: (sum(received_quantity_kg) / sum(distributed_quantity_kg)) * 100%
     */
    public function calculateAbsorptionRate(Agent $agent): float
    {
        $pastDistributions = Distribution::where('agent_id', $agent->id)
            ->where('status', 'Diterima')
            ->with('receipt')
            ->get();

        if ($pastDistributions->isEmpty()) {
            // Default baseline for new agents with no history yet
            return 85.00;
        }

        $totalDistributed = $pastDistributions->sum('quantity_kg');
        $totalReceived = $pastDistributions->sum(function ($dist) {
            return $dist->receipt ? $dist->receipt->received_quantity_kg : $dist->quantity_kg;
        });

        if ($totalDistributed <= 0) {
            return 85.00;
        }

        $rate = ($totalReceived / $totalDistributed) * 100;
        return round(min(100.0, max(0.0, $rate)), 2);
    }
}

