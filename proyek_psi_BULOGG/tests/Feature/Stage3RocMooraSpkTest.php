<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\Criterion;
use App\Models\QuotaRecommendation;
use App\Models\RankingResult;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Models\User;
use App\Services\MooraService;
use App\Services\RocService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage3RocMooraSpkTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $agentUser;
    protected Agent $agent;
    protected RocService $rocService;
    protected MooraService $mooraService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->adminUser = User::where('role', 'admin')->first();
        $this->agentUser = User::where('username', 'sumber_rezeki')->first();
        $this->agent = $this->agentUser->agent;

        $this->rocService = app(RocService::class);
        $this->mooraService = app(MooraService::class);
    }

    /**
     * Test ROC criteria weights formula and sum equals 1.0000 (FR-024, FR-025, TC-013, TC-014).
     */
    public function test_roc_weight_calculation_formula_and_sum_equals_one()
    {
        $weights = $this->rocService->calculateWeights();

        $this->assertCount(4, $weights);
        $this->assertArrayHasKey('C1', $weights);
        $this->assertArrayHasKey('C2', $weights);
        $this->assertArrayHasKey('C3', $weights);
        $this->assertArrayHasKey('C4', $weights);

        // Verification of ROC theoretical values for n=4
        $this->assertEqualsWithDelta(0.5208, $weights['C1'], 0.001);
        $this->assertEqualsWithDelta(0.2708, $weights['C2'], 0.001);
        $this->assertEqualsWithDelta(0.1458, $weights['C3'], 0.001);
        $this->assertEqualsWithDelta(0.0625, $weights['C4'], 0.001);

        // Total weight must equal 1.0000 (FR-025)
        $total = array_sum($weights);
        $this->assertEqualsWithDelta(1.0000, $total, 0.0001);
    }

    /**
     * Test ROC agent ranking, descending order and database persistence (FR-026 s.d. FR-029, TC-015, TC-016).
     */
    public function test_roc_agent_ranking_sorting_and_priority_assignment()
    {
        $period = '2026-11';
        $result = $this->rocService->calculateRanking($period);

        $this->assertNotEmpty($result['rankings']);
        $rankings = $result['rankings'];

        // Verify descending final scores
        for ($i = 0; $i < count($rankings) - 1; $i++) {
            $this->assertGreaterThanOrEqual($rankings[$i + 1]['final_score'], $rankings[$i]['final_score']);
            $this->assertEquals($i + 1, $rankings[$i]['rank']);
        }

        // Verify saved in ranking_results table
        $this->assertGreaterThan(0, RankingResult::where('period', $period)->count());
        $firstRank = RankingResult::where('period', $period)->where('rank_position', 1)->first();
        $this->assertNotNull($firstRank);
        $this->assertEquals('Prioritas tinggi', $firstRank->priority_level);
    }

    /**
     * Test MOORA quota recommendation constraints (FR-030 s.d. FR-036, TC-017 s.d. TC-020).
     */
    public function test_moora_quota_recommendation_and_constraints()
    {
        $period = '2026-11';
        $stock = 12000.0;
        $result = $this->mooraService->calculateQuotaRecommendations($period, $stock);

        $this->assertEquals('success', $result['status']);
        $this->assertNotEmpty($result['recommendations']);

        $totalRecommended = $result['total_recommended'];

        // Constraint 1: Total recommended must not exceed available stock (FR-034)
        $this->assertLessThanOrEqual($stock, $totalRecommended);

        // Constraint 2: Each agent quota must not exceed their requested need (FR-034)
        foreach ($result['recommendations'] as $rec) {
            $this->assertLessThanOrEqual($rec['needed_quantity_kg'], $rec['recommended_quota_kg']);
            // Constraint 3: Rounded to 50 kg multiples (FR-035)
            $this->assertEquals(0, fmod($rec['recommended_quota_kg'], 50.0));
        }

        // Verify stored in quota_recommendations table
        $this->assertGreaterThan(0, QuotaRecommendation::where('period', $period)->count());
    }

    /**
     * Test Admin can approve quota with recommendation (FR-037, FR-038, TC-021).
     */
    public function test_admin_can_approve_quota_with_recommendation()
    {
        $this->actingAs($this->adminUser);

        $application = RiceApplication::where('agent_id', $this->agent->id)->first();
        $this->assertNotNull($application);
        $application->update(['quantity_requested_kg' => 2500]);

        $payload = [
            'application_id' => $application->id,
            'final_quota_kg' => 2000,
            'recommended_quota_kg' => 2000,
            'adjustment_reason' => '',
        ];

        $response = $this->post(route('admin.spk.quota.approve'), $payload);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('approved', $application->fresh()->status);
        $this->assertEquals(2000, $application->fresh()->approved_quota_kg);
    }

    /**
     * Test Admin cannot override quota without mandatory reason (FR-039, TC-022).
     */
    public function test_admin_cannot_override_quota_without_mandatory_reason()
    {
        $this->actingAs($this->adminUser);

        $application = RiceApplication::where('agent_id', $this->agent->id)->first();
        $this->assertNotNull($application);
        $application->update(['quantity_requested_kg' => 2500]);

        // Override quota from 2000 to 1800 WITHOUT reason
        $payload = [
            'application_id' => $application->id,
            'final_quota_kg' => 1800,
            'recommended_quota_kg' => 2000,
            'adjustment_reason' => '',
        ];

        $response = $this->post(route('admin.spk.quota.approve'), $payload);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /**
     * Test Admin can override quota when providing valid reason (FR-039, TC-022).
     */
    public function test_admin_can_override_quota_with_valid_reason()
    {
        $this->actingAs($this->adminUser);

        $application = RiceApplication::where('agent_id', $this->agent->id)->first();
        $this->assertNotNull($application);
        $application->update(['quantity_requested_kg' => 2500]);

        // Override quota from 2000 to 1800 WITH reason
        $payload = [
            'application_id' => $application->id,
            'final_quota_kg' => 1800,
            'recommended_quota_kg' => 2000,
            'adjustment_reason' => 'Penyesuaian kuota alokasi karena pemerataan pasokan kecamatan Soreang.',
        ];

        $response = $this->post(route('admin.spk.quota.approve'), $payload);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('approved', $application->fresh()->status);
        $this->assertEquals(1800, $application->fresh()->approved_quota_kg);
        $this->assertStringContainsString('pemerataan pasokan kecamatan Soreang', $application->fresh()->verification_notes);
    }

    /**
     * Test Agen can view approved quota on their distribution page (FR-041, TC-023, Gambar B.14).
     */
    public function test_agent_can_view_approved_quota()
    {
        $application = RiceApplication::where('agent_id', $this->agent->id)->first();
        $application->update([
            'status' => 'approved',
            'approved_quota_kg' => 2000,
        ]);

        $this->actingAs($this->agentUser);

        $response = $this->get(route('agent.distribution.index'));
        $response->assertStatus(200);
        $response->assertSee('2.000 kg');
        $response->assertSee('Kuota & Distribusi');
    }
}
