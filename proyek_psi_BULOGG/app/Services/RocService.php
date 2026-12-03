<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\RankingResult;
use App\Models\RiceApplication;

class RocService
{
    /**
     * Calculate ROC (Rank Order Centroid) weights for all active criteria.
     * Formula: W(k) = (1/n) * sum_{i=k}^n (1/i)
     *
     * @return array<string, float> [criterion_code => weight]
     */
    public function calculateWeights(): array
    {
        $criteria = Criterion::orderBy('importance_rank', 'asc')->get();
        $n = $criteria->count();

        if ($n === 0) {
            return [];
        }

        $weights = [];
        $totalWeight = 0.0;

        foreach ($criteria as $criterion) {
            $k = (int) $criterion->importance_rank;
            $sum = 0.0;
            for ($i = $k; $i <= $n; $i++) {
                $sum += (1.0 / $i);
            }
            $weight = round($sum / $n, 4);
            $weights[$criterion->code] = $weight;
            $totalWeight += $weight;

            // Update in database
            $criterion->update(['weight_roc' => $weight]);
        }

        // Adjust small rounding delta on first criterion so sum is exactly 1.0000
        $delta = round(1.0 - $totalWeight, 4);
        if (abs($delta) > 0 && isset($criteria[0])) {
            $firstCode = $criteria[0]->code;
            $weights[$firstCode] = round($weights[$firstCode] + $delta, 4);
            $criteria[0]->update(['weight_roc' => $weights[$firstCode]]);
        }

        return $weights;
    }

    /**
     * Calculate and rank agents based on ROC weights and criteria values for the period.
     *
     * @param string|null $period e.g. '2026-11'
     * @return array Detailed calculation and ranking results
     */
    public function calculateRanking(?string $period = null): array
    {
        $period = $period ?: date('Y-m');

        // 1. Calculate weights
        $weights = $this->calculateWeights();
        $criteria = Criterion::orderBy('importance_rank', 'asc')->get();

        // 2. Fetch verified applications or agents for this period
        $applications = RiceApplication::with('agent')
            ->whereIn('status', ['verified', 'approved'])
            ->whereYear('created_at', substr($period, 0, 4))
            ->whereMonth('created_at', substr($period, 5, 2))
            ->get();

        // Fallback: If no applications in specific month, take all verified applications
        if ($applications->isEmpty()) {
            $applications = RiceApplication::with('agent')
                ->whereIn('status', ['verified', 'approved'])
                ->get();
        }

        if ($applications->isEmpty()) {
            // Also check agents that have criteria values directly in database
            $agentIds = AgentCriteriaValue::where('period', $period)->pluck('agent_id')->unique();
            if ($agentIds->isNotEmpty()) {
                $agents = Agent::whereIn('id', $agentIds)->get();
            } else {
                $agents = Agent::where('status', 'active')->get();
            }
        } else {
            $agents = $applications->pluck('agent')->unique('id');
        }

        if ($agents->isEmpty()) {
            return [
                'weights' => $weights,
                'criteria' => $criteria,
                'rankings' => [],
                'message' => 'Tidak ada data agen terverifikasi untuk diproses.',
            ];
        }

        // 3. Build decision matrix from agent_criteria_values
        $matrix = [];
        $colMax = [];
        $colMin = [];

        foreach ($criteria as $criterion) {
            $colMax[$criterion->code] = 0;
            $colMin[$criterion->code] = PHP_INT_MAX;
        }

        foreach ($agents as $agent) {
            $row = [];
            foreach ($criteria as $criterion) {
                $valObj = AgentCriteriaValue::where('agent_id', $agent->id)
                    ->where('criterion_id', $criterion->id)
                    ->where('period', $period)
                    ->first();

                // If not found in period, fallback to any period or defaults
                if (!$valObj) {
                    $valObj = AgentCriteriaValue::where('agent_id', $agent->id)
                        ->where('criterion_id', $criterion->id)
                        ->first();
                }

                $val = $valObj ? (float) $valObj->value : 0.0;

                // Sensible fallbacks if not populated
                if ($val == 0.0) {
                    if ($criterion->code === 'C1') $val = 2000;
                    elseif ($criterion->code === 'C2') $val = 150;
                    elseif ($criterion->code === 'C3') $val = 85;
                    elseif ($criterion->code === 'C4') $val = $agent->customer_coverage_count ?: 200;
                }

                $row[$criterion->code] = $val;

                if ($val > $colMax[$criterion->code]) {
                    $colMax[$criterion->code] = $val;
                }
                if ($val < $colMin[$criterion->code]) {
                    $colMin[$criterion->code] = $val;
                }
            }
            $matrix[$agent->id] = [
                'agent' => $agent,
                'values' => $row,
            ];
        }

        // 4. Normalize & calculate weighted score
        $rankingData = [];

        foreach ($matrix as $agentId => $data) {
            $agent = $data['agent'];
            $normalizedRow = [];
            $finalScore = 0.0;

            foreach ($criteria as $criterion) {
                $code = $criterion->code;
                $val = $data['values'][$code];
                $w = $weights[$code] ?? 0.0;

                if ($criterion->type === 'benefit') {
                    $max = $colMax[$code] > 0 ? $colMax[$code] : 1;
                    $r = $val / $max;
                } else { // cost
                    $min = $colMin[$code] > 0 ? $colMin[$code] : 1;
                    $r = $val > 0 ? ($min / $val) : 1;
                }

                $normalizedRow[$code] = round($r, 4);
                $finalScore += ($w * $r);
            }

            $rankingData[] = [
                'agent_id' => $agent->id,
                'agent' => $agent,
                'values' => $data['values'],
                'normalized' => $normalizedRow,
                'final_score' => round($finalScore, 4),
            ];
        }

        // 5. Sort descending by final_score
        usort($rankingData, function ($a, $b) {
            return $b['final_score'] <=> $a['final_score'];
        });

        // 6. Assign ranks and save/update in database
        $total = count($rankingData);
        foreach ($rankingData as $idx => &$item) {
            $rank = $idx + 1;
            $item['rank'] = $rank;

            // Determine priority level badge
            if ($rank <= max(1, ceil($total * 0.35))) {
                $priority = 'Prioritas tinggi';
            } elseif ($rank <= max(2, ceil($total * 0.70))) {
                $priority = 'Prioritas sedang';
            } else {
                $priority = 'Prioritas rendah';
            }
            $item['priority_level'] = $priority;

            // Find related application if exists
            $app = RiceApplication::where('agent_id', $item['agent_id'])
                ->whereIn('status', ['verified', 'approved'])
                ->latest()
                ->first();

            RankingResult::updateOrCreate(
                [
                    'agent_id' => $item['agent_id'],
                    'period' => $period,
                ],
                [
                    'application_id' => $app ? $app->id : null,
                    'final_score' => $item['final_score'],
                    'rank_position' => $rank,
                    'priority_level' => $priority,
                    'calculated_at' => now(),
                ]
            );
        }

        return [
            'weights' => $weights,
            'criteria' => $criteria,
            'matrix' => $matrix,
            'rankings' => $rankingData,
            'period' => $period,
        ];
    }
}

