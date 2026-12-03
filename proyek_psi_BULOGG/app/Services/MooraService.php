<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\QuotaRecommendation;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use Illuminate\Support\Facades\DB;

class MooraService
{
    protected RocService $rocService;

    public function __construct(RocService $rocService)
    {
        $this->rocService = $rocService;
    }

    /**
     * Calculate MOORA preference values and quota allocation recommendations (FR-030 s.d. FR-036).
     *
     * @param string|null $period
     * @param float|null $customAvailableStock Optional manual stock override
     * @return array
     */
    public function calculateQuotaRecommendations(?string $period = null, ?float $customAvailableStock = null): array
    {
        $period = $period ?: date('Y-m');

        // 1. Run ROC calculation first (FR-036)
        $rocResult = $this->rocService->calculateRanking($period);

        if (empty($rocResult['rankings'])) {
            return [
                'status' => 'empty',
                'message' => 'Proses ROC belum dapat dihitung karena belum ada data agen yang terverifikasi.',
                'recommendations' => [],
                'stats' => [],
            ];
        }

        $weights = $rocResult['weights'];
        $criteria = $rocResult['criteria'];
        $rankings = $rocResult['rankings'];
        $m = count($rankings);

        // 2. Fetch available stock in BULOG warehouse
        $dbStock = (float) RiceBatch::where('remaining_quantity_kg', '>', 0)->sum('remaining_quantity_kg');
        $availableStock = $customAvailableStock !== null && $customAvailableStock > 0 
            ? $customAvailableStock 
            : ($dbStock > 0 ? $dbStock : 12000.0);

        // 3. Vector Normalization: x*_{ij} = x_{ij} / sqrt( sum_{k=1}^m (x_{kj}^2) )
        $sumSquares = [];
        foreach ($criteria as $criterion) {
            $sumSquares[$criterion->code] = 0.0;
        }

        foreach ($rankings as $row) {
            foreach ($criteria as $criterion) {
                $val = (float) $row['values'][$criterion->code];
                $sumSquares[$criterion->code] += ($val * $val);
            }
        }

        $sqrtSumSquares = [];
        foreach ($criteria as $criterion) {
            $sqrtSumSquares[$criterion->code] = sqrt($sumSquares[$criterion->code]) ?: 1.0;
        }

        // 4. Calculate MOORA preference value y_i (benefit - cost)
        $minPreference = PHP_FLOAT_MAX;
        $preferenceData = [];

        foreach ($rankings as $row) {
            $agentId = $row['agent_id'];
            $agent = $row['agent'];
            $values = $row['values'];
            $vectorNorm = [];

            $benefitSum = 0.0;
            $costSum = 0.0;

            foreach ($criteria as $criterion) {
                $code = $criterion->code;
                $val = (float) $values[$code];
                $w = (float) ($weights[$code] ?? 0.0);

                $normVal = $val / $sqrtSumSquares[$code];
                $vectorNorm[$code] = round($normVal, 5);
                $weightedVal = $w * $normVal;

                if ($criterion->type === 'benefit') {
                    $benefitSum += $weightedVal;
                } else {
                    $costSum += $weightedVal;
                }
            }

            $preference = $benefitSum - $costSum;
            if ($preference < $minPreference) {
                $minPreference = $preference;
            }

            // Find application for requested quantity limit
            $app = RiceApplication::where('agent_id', $agentId)
                ->whereIn('status', ['verified', 'approved'])
                ->latest()
                ->first();

            $neededQty = $app ? (float) $app->quantity_requested_kg : (float) $values['C1'];

            $preferenceData[] = [
                'agent_id' => $agentId,
                'agent' => $agent,
                'application' => $app,
                'needed_quantity_kg' => $neededQty,
                'vector_norm' => $vectorNorm,
                'preference_raw' => $preference,
                'roc_score' => $row['final_score'],
                'roc_rank' => $row['rank'],
            ];
        }

        // 5. Shift non-negative value: s_i = y_i - y_min + epsilon (if y_min <= 0) (FR-033)
        $epsilon = 0.0001;
        $totalShifted = 0.0;

        foreach ($preferenceData as &$pRow) {
            if ($minPreference <= 0) {
                $shifted = ($pRow['preference_raw'] - $minPreference) + $epsilon;
            } else {
                $shifted = $pRow['preference_raw'];
            }
            $pRow['shifted_preference'] = $shifted;
            $totalShifted += $shifted;
        }
        unset($pRow);

        // 6. Proportional allocation & constraint clamping (FR-034)
        // Initial quota = (s_i / sum(s)) * availableStock
        $totalNeeded = 0.0;
        foreach ($preferenceData as $pRow) {
            $totalNeeded += $pRow['needed_quantity_kg'];
        }

        $allocatedQuotas = [];
        $unmetAgents = [];
        $remainingStockToAllocate = $availableStock;

        // Pass 1: Proportional allocation with upper limit of requested need
        foreach ($preferenceData as &$pRow) {
            $prop = $totalShifted > 0 ? ($pRow['shifted_preference'] / $totalShifted) : (1.0 / $m);
            $pRow['proportion'] = $prop;

            $initialQuota = $prop * $availableStock;
            $clampedQuota = min($initialQuota, $pRow['needed_quantity_kg']);

            $pRow['initial_quota'] = $initialQuota;
            $pRow['clamped_quota'] = $clampedQuota;

            $allocatedQuotas[$pRow['agent_id']] = $clampedQuota;
            $remainingStockToAllocate -= $clampedQuota;

            if ($clampedQuota < $pRow['needed_quantity_kg']) {
                $unmetAgents[] = $pRow['agent_id'];
            }
        }
        unset($pRow);

        // Pass 2: If stock still remains and some agents have unmet needs, redistribute proportionally (FR-034)
        if ($remainingStockToAllocate > 1.0 && !empty($unmetAgents)) {
            $unmetShiftedSum = 0.0;
            foreach ($preferenceData as $pRow) {
                if (in_array($pRow['agent_id'], $unmetAgents)) {
                    $unmetShiftedSum += $pRow['shifted_preference'];
                }
            }

            if ($unmetShiftedSum > 0) {
                foreach ($preferenceData as &$pRow) {
                    if (in_array($pRow['agent_id'], $unmetAgents)) {
                        $extraShare = ($pRow['shifted_preference'] / $unmetShiftedSum) * $remainingStockToAllocate;
                        $potentialTotal = $allocatedQuotas[$pRow['agent_id']] + $extraShare;
                        $finalCapped = min($potentialTotal, $pRow['needed_quantity_kg']);
                        $allocatedQuotas[$pRow['agent_id']] = $finalCapped;
                    }
                }
                unset($pRow);
            }
        }

        // 7. Rounding to standard BULOG sack/distribution units (e.g. 50 kg or 10 kg) without exceeding available stock (FR-035)
        $finalRecommendations = [];
        $totalRecommended = 0.0;

        foreach ($preferenceData as &$pRow) {
            $rawQuota = $allocatedQuotas[$pRow['agent_id']];
            // Round to nearest 50 kg
            $rounded = round($rawQuota / 50.0) * 50.0;
            if ($rounded <= 0 && $rawQuota > 0) {
                $rounded = 50.0;
            }
            // Ensure not exceeding needed quantity
            if ($rounded > $pRow['needed_quantity_kg']) {
                $rounded = floor($pRow['needed_quantity_kg'] / 50.0) * 50.0;
            }

            $pRow['recommended_quota_kg'] = $rounded;
            $totalRecommended += $rounded;

            // Save/update in quota_recommendations table
            QuotaRecommendation::updateOrCreate(
                [
                    'agent_id' => $pRow['agent_id'],
                    'period' => $period,
                ],
                [
                    'application_id' => $pRow['application'] ? $pRow['application']->id : null,
                    'moora_score' => round($pRow['preference_raw'], 4),
                    'requested_quantity_kg' => $pRow['needed_quantity_kg'],
                    'recommended_quota_kg' => $rounded,
                    'available_stock_at_calc_kg' => $availableStock,
                    'is_approved' => false,
                ]
            );

            $finalRecommendations[] = $pRow;
        }
        unset($pRow);

        // Sort recommendations by MOORA preference score descending
        usort($finalRecommendations, function ($a, $b) {
            return $b['preference_raw'] <=> $a['preference_raw'];
        });

        $remainingSurplusStock = max(0.0, $availableStock - $totalRecommended);

        return [
            'status' => 'success',
            'period' => $period,
            'weights' => $weights,
            'criteria' => $criteria,
            'available_stock' => $availableStock,
            'total_needed' => $totalNeeded,
            'total_recommended' => $totalRecommended,
            'remaining_surplus' => $remainingSurplusStock,
            'recommendations' => $finalRecommendations,
        ];
    }
}

