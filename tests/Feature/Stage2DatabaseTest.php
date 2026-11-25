<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\QuotaRecommendation;
use App\Models\RankingResult;
use App\Models\Receipt;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage2DatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    /**
     * Test database connectivity and table counts.
     */
    public function test_database_has_seeded_records()
    {
        $this->assertGreaterThan(0, User::count());
        $this->assertGreaterThan(0, Agent::count());
        $this->assertGreaterThan(0, Criterion::count());
        $this->assertGreaterThan(0, RiceBatch::count());
        $this->assertGreaterThan(0, RiceApplication::count());
        $this->assertGreaterThan(0, AgentCriteriaValue::count());
        $this->assertGreaterThan(0, RankingResult::count());
        $this->assertGreaterThan(0, QuotaRecommendation::count());
        $this->assertGreaterThan(0, Distribution::count());
        $this->assertGreaterThan(0, Receipt::count());
        $this->assertGreaterThan(0, CsatQuestionnaire::count());
    }

    /**
     * Test User and Agent relationship.
     */
    public function test_user_agent_relationship()
    {
        $agentUser = User::where('username', 'sumber_rezeki')->first();
        $this->assertNotNull($agentUser);
        $this->assertTrue($agentUser->isAgent());
        $this->assertNotNull($agentUser->agent);
        $this->assertEquals('AG-001', $agentUser->agent->agent_code);
        $this->assertEquals('Toko Sumber Rezeki', $agentUser->agent->store_name);
        $this->assertEquals($agentUser->id, $agentUser->agent->user->id);
    }

    /**
     * Test RiceBatch stock tracking and reduction.
     */
    public function test_rice_batch_stock_operations()
    {
        $batch = RiceBatch::where('batch_code', 'BTH-2026-041')->first();
        $this->assertNotNull($batch);

        $initialStock = (float) $batch->remaining_quantity_kg;
        $this->assertTrue($batch->hasStock(500.00));

        // Deduct 500 kg
        $batch->reduceStock(500.00);
        $batch->refresh();
        $this->assertEquals($initialStock - 500.00, (float) $batch->remaining_quantity_kg);

        // Restore 500 kg
        $batch->restoreStock(500.00);
        $batch->refresh();
        $this->assertEquals($initialStock, (float) $batch->remaining_quantity_kg);
    }

    /**
     * Test complete traceability chain: Batch -> Distribution -> Agent -> Receipt -> CSAT.
     */
    public function test_traceability_chain_relationships()
    {
        $distribution = Distribution::where('distribution_code', 'DST-0258')->first();
        $this->assertNotNull($distribution);

        // 1. Linked to valid Batch
        $this->assertNotNull($distribution->riceBatch);
        $this->assertEquals('BTH-2026-036', $distribution->riceBatch->batch_code);

        // 2. Linked to destination Agent
        $this->assertNotNull($distribution->agent);
        $this->assertEquals('AG-004', $distribution->agent->agent_code);
        $this->assertEquals('Toko Harapan', $distribution->agent->store_name);

        // 3. Linked to Receipt Confirmation
        $this->assertNotNull($distribution->receipt);
        $this->assertEquals(800.00, (float) $distribution->receipt->received_quantity_kg);
        $this->assertEquals('full_received', $distribution->receipt->status);

        // 4. Linked to CSAT Questionnaire
        $this->assertNotNull($distribution->receipt->csat);
        $this->assertEquals(4.75, (float) $distribution->receipt->csat->total_score);
    }

    /**
     * Test HMAC-SHA256 signature generation and tamper detection.
     */
    public function test_hmac_integrity_verification_and_tamper_detection()
    {
        $distribution = Distribution::where('distribution_code', 'DST-0258')->first();
        $this->assertNotNull($distribution);

        // Original record must be valid
        $this->assertTrue($distribution->isIntegrityValid(), 'Original distribution record HMAC should be valid');

        // Simulate unauthorized database tampering (e.g. quantity changed from 800 to 500)
        $tamperedRecord = clone $distribution;
        $tamperedRecord->quantity_kg = 500.00;

        $this->assertFalse($tamperedRecord->isIntegrityValid(), 'Tampered quantity must fail HMAC verification');

        // Test receipt HMAC integrity
        $receipt = Receipt::where('distribution_id', $distribution->id)->first();
        $this->assertNotNull($receipt);
        $this->assertTrue($receipt->isIntegrityValid(), 'Original receipt record HMAC should be valid');

        // Simulate receipt status tampering
        $tamperedReceipt = clone $receipt;
        $tamperedReceipt->status = 'partial_received';
        $this->assertFalse($tamperedReceipt->isIntegrityValid(), 'Tampered receipt status must fail HMAC verification');
    }

    /**
     * Test ROC Criteria weights calculation and properties.
     */
    public function test_roc_criteria_weights()
    {
        $criteria = Criterion::orderBy('importance_rank')->get();
        $this->assertCount(4, $criteria);

        // Check C1 to C4 attributes
        $c1 = $criteria->where('code', 'C1')->first();
        $c2 = $criteria->where('code', 'C2')->first();
        $c3 = $criteria->where('code', 'C3')->first();
        $c4 = $criteria->where('code', 'C4')->first();

        $this->assertTrue($c1->isBenefit());
        $this->assertTrue($c2->isCost());
        $this->assertTrue($c3->isBenefit());
        $this->assertTrue($c4->isBenefit());

        // Total weights must sum up to 1.0000
        $totalWeight = $criteria->sum('weight_roc');
        $this->assertEqualsWithDelta(1.0000, $totalWeight, 0.0001);
    }

    /**
     * Test SPK MOORA Quota Recommendation constraint:
     * Quota recommendation cannot exceed requested quantity or available stock.
     */
    public function test_moora_quota_recommendation_constraints()
    {
        $recommendations = QuotaRecommendation::all();
        $this->assertNotEmpty($recommendations);

        foreach ($recommendations as $rec) {
            $this->assertLessThanOrEqual(
                (float) $rec->requested_quantity_kg,
                (float) $rec->recommended_quota_kg,
                'Recommended quota must not exceed requested quantity'
            );
            $this->assertLessThanOrEqual(
                (float) $rec->available_stock_at_calc_kg,
                (float) $rec->recommended_quota_kg,
                'Recommended quota must not exceed available stock'
            );
        }
    }
}

