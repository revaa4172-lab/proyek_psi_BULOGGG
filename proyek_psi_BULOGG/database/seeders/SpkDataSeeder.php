<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\QuotaRecommendation;
use App\Models\RankingResult;
use Illuminate\Database\Seeder;

class SpkDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $period = '2026-11';

        $c1 = Criterion::where('code', 'C1')->first();
        $c2 = Criterion::where('code', 'C2')->first();
        $c3 = Criterion::where('code', 'C3')->first();
        $c4 = Criterion::where('code', 'C4')->first();

        $agents = Agent::all();

        // Sample assessment values matching the mockups and real distribution numbers
        // C1 (Permintaan kg), C2 (Sisa stok kg), C3 (Historis penyerapan %), C4 (Pelanggan jiwa)
        $assessmentData = [
            'AG-001' => ['C1' => 2500, 'C2' => 250, 'C3' => 95, 'C4' => 450],
            'AG-002' => ['C1' => 2000, 'C2' => 80,  'C3' => 92, 'C4' => 380],
            'AG-003' => ['C1' => 1500, 'C2' => 200, 'C3' => 85, 'C4' => 250],
            'AG-004' => ['C1' => 1000, 'C2' => 50,  'C3' => 80, 'C4' => 200],
        ];

        foreach ($agents as $agent) {
            if (isset($assessmentData[$agent->agent_code])) {
                $scores = $assessmentData[$agent->agent_code];
                
                AgentCriteriaValue::updateOrCreate(
                    ['agent_id' => $agent->id, 'criterion_id' => $c1->id, 'period' => $period],
                    ['value' => $scores['C1']]
                );
                AgentCriteriaValue::updateOrCreate(
                    ['agent_id' => $agent->id, 'criterion_id' => $c2->id, 'period' => $period],
                    ['value' => $scores['C2']]
                );
                AgentCriteriaValue::updateOrCreate(
                    ['agent_id' => $agent->id, 'criterion_id' => $c3->id, 'period' => $period],
                    ['value' => $scores['C3']]
                );
                AgentCriteriaValue::updateOrCreate(
                    ['agent_id' => $agent->id, 'criterion_id' => $c4->id, 'period' => $period],
                    ['value' => $scores['C4']]
                );
            }
        }

        // Mockup values for ROC & MOORA (Gambar B.5 & B.6)
        $rankingData = [
            'AG-001' => ['score' => 0.9230, 'rank' => 1, 'priority' => 'Prioritas tinggi', 'rec' => 2000.00, 'req' => 2500.00],
            'AG-002' => ['score' => 0.8870, 'rank' => 2, 'priority' => 'Prioritas tinggi', 'rec' => 1800.00, 'req' => 2000.00],
            'AG-003' => ['score' => 0.8140, 'rank' => 3, 'priority' => 'Prioritas sedang', 'rec' => 1200.00, 'req' => 1500.00],
            'AG-004' => ['score' => 0.7650, 'rank' => 4, 'priority' => 'Prioritas sedang', 'rec' => 800.00,  'req' => 1000.00],
        ];

        foreach ($agents as $agent) {
            if (isset($rankingData[$agent->agent_code])) {
                $r = $rankingData[$agent->agent_code];

                RankingResult::updateOrCreate(
                    ['agent_id' => $agent->id, 'period' => $period],
                    [
                        'final_score' => $r['score'],
                        'rank_position' => $r['rank'],
                        'priority_level' => $r['priority'],
                        'calculated_at' => now(),
                    ]
                );

                QuotaRecommendation::updateOrCreate(
                    ['agent_id' => $agent->id, 'period' => $period],
                    [
                        'moora_score' => $r['score'],
                        'requested_quantity_kg' => $r['req'],
                        'recommended_quota_kg' => $r['rec'],
                        'available_stock_at_calc_kg' => 12000.00,
                        'is_approved' => in_array($r['rank'], [1, 2]),
                    ]
                );
            }
        }
    }
}

