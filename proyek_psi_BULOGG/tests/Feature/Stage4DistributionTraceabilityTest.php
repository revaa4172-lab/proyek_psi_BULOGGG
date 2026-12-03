<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Models\User;
use App\Services\IntegrityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Stage4DistributionTraceabilityTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $agentUser1;
    protected User $agentUser2;
    protected Agent $agent1;
    protected Agent $agent2;
    protected RiceBatch $batch;
    protected RiceApplication $application;
    protected IntegrityService $integrityService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->adminUser = User::where('role', 'admin')->first();
        $this->agentUser1 = User::where('username', 'sumber_rezeki')->first();
        $this->agentUser2 = User::where('username', 'agen_sejahtera')->first();

        $this->agent1 = $this->agentUser1->agent;
        $this->agent2 = $this->agentUser2->agent;

        $this->batch = RiceBatch::first();
        $this->integrityService = app(IntegrityService::class);

        // Ensure an approved application exists for agent 1
        $this->application = RiceApplication::updateOrCreate(
            ['agent_id' => $this->agent1->id, 'period' => '2026-11'],
            [
                'application_number' => 'ARC-202611-TEST',
                'quantity_requested_kg' => 2000,
                'remaining_stock_kg' => 200,
                'needed_date' => '2026-11-20',
                'approved_quota_kg' => 2000,
                'status' => 'approved',
                'created_by_user_id' => $this->agentUser1->id,
            ]
        );
    }

    /**
     * Test Admin can view distributions list and summary metrics (Mockup Gambar B.7).
     */
    public function test_admin_can_view_distributions_list_and_metrics()
    {
        $this->actingAs($this->adminUser);

        $response = $this->get(route('admin.distributions.index'));
        $response->assertStatus(200);
        $response->assertSee('Realisasi Distribusi Beras');
        $response->assertSee('Total Penyaluran');
        $response->assertSee('Dalam Pengiriman');
        $response->assertSee('Selesai (Diterima)');
    }

    /**
     * Test Admin can record distribution, deduct batch stock, and sign with HMAC (FR-042, FR-043, TC-024).
     */
    public function test_admin_can_record_distribution_with_hmac_and_stock_deduction()
    {
        $this->actingAs($this->adminUser);

        $initialBatchStock = (float) $this->batch->remaining_quantity_kg;
        $quantityToSend = 500.0;

        $payload = [
            'application_id' => $this->application->id,
            'rice_batch_id' => $this->batch->id,
            'quantity_kg' => $quantityToSend,
            'departure_date' => '2026-11-15',
            'driver_name' => 'Budi Santoso',
            'vehicle_plate_number' => 'DP 1234 XY',
            'notes' => 'Pengiriman beras uji coba tahap 4.',
        ];

        $response = $this->post(route('admin.distributions.store'), $payload);
        $response->assertRedirect(route('admin.distributions.index'));
        $response->assertSessionHas('success');

        // Check stock deduction
        $this->assertEquals($initialBatchStock - $quantityToSend, (float) $this->batch->fresh()->remaining_quantity_kg);

        // Check distribution created
        $dist = Distribution::where('driver_name', 'Budi Santoso')->first();
        $this->assertNotNull($dist);
        $this->assertEquals('in_transit', $dist->status);
        $this->assertNotEmpty($dist->hmac_hash);

        // Check cryptographic HMAC integrity
        $this->assertTrue($dist->isIntegrityValid());
        $this->assertTrue($this->integrityService->verifyDistribution($dist));
    }

    /**
     * Test Admin cannot record distribution exceeding approved quota.
     */
    public function test_admin_cannot_record_distribution_exceeding_approved_quota()
    {
        $this->actingAs($this->adminUser);

        // Attempting to send 2500 kg when approved quota is 2000 kg
        $payload = [
            'application_id' => $this->application->id,
            'rice_batch_id' => $this->batch->id,
            'quantity_kg' => 2500,
            'departure_date' => '2026-11-15',
            'driver_name' => 'Driver Uji',
            'vehicle_plate_number' => 'DP 9999 XX',
        ];

        $response = $this->post(route('admin.distributions.store'), $payload);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /**
     * Test Admin cannot record distribution exceeding batch stock.
     */
    public function test_admin_cannot_record_distribution_exceeding_batch_stock()
    {
        $this->actingAs($this->adminUser);

        $this->batch->update(['remaining_quantity_kg' => 100]);

        $payload = [
            'application_id' => $this->application->id,
            'rice_batch_id' => $this->batch->id,
            'quantity_kg' => 500, // Exceeds 100 kg
            'departure_date' => '2026-11-15',
            'driver_name' => 'Driver Uji',
            'vehicle_plate_number' => 'DP 9999 XX',
        ];

        $response = $this->post(route('admin.distributions.store'), $payload);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /**
     * Test HMAC-SHA256 detects tampering and flags invalid record (FR-048, TC-024).
     */
    public function test_hmac_tamper_detection_flags_invalid_record()
    {
        $dist = Distribution::first();
        $this->assertNotNull($dist);

        // Before tamper: valid
        $this->assertTrue($dist->isIntegrityValid());

        // Tamper directly in database: change quantity without updating HMAC
        DB::table('distributions')->where('id', $dist->id)->update([
            'quantity_kg' => 99999.00
        ]);

        $distTampered = Distribution::find($dist->id);

        // After tamper: must fail integrity check
        $this->assertFalse($distTampered->isIntegrityValid());
        $this->assertFalse($this->integrityService->verifyDistribution($distTampered));

        $audit = $this->integrityService->auditTraceabilityChain($distTampered);
        $this->assertFalse($audit['distribution_valid']);
        $this->assertFalse($audit['overall_valid']);
    }

    /**
     * Test Agent can confirm receipt and generate receipt HMAC (FR-044, FR-045, TC-025, Mockup Gambar B.15).
     */
    public function test_agent_can_confirm_receipt_and_generate_receipt_hmac()
    {
        $dist = Distribution::where('agent_id', $this->agent1->id)
            ->where('status', 'in_transit')
            ->first();

        if (!$dist) {
            $dist = Distribution::create([
                'distribution_code' => 'DST-TEST-TRANSIT',
                'application_id' => $this->application->id,
                'agent_id' => $this->agent1->id,
                'rice_batch_id' => $this->batch->id,
                'created_by_user_id' => $this->adminUser->id,
                'quantity_kg' => 1000,
                'departure_date' => '2026-11-15',
                'distribution_date' => '2026-11-15',
                'status' => 'in_transit',
                'driver_name' => 'Supir Pengantar',
                'vehicle_plate_number' => 'DP 5555 ZZ',
            ]);
            $dist->signRecord();
            $dist->save();
        }

        $this->actingAs($this->agentUser1);

        $payload = [
            'received_date' => '2026-11-15 10:00:00',
            'received_quantity_kg' => 1000,
            'status' => 'full_received',
            'notes' => '1000 kg diterima lengkap dalam keadaan bersih dan tersegel.',
            'agreement' => '1',
        ];

        $response = $this->post(route('agent.receipts.confirm', $dist->id), $payload);
        $response->assertRedirect(route('agent.receipts.index'));
        $response->assertSessionHas('success');

        // Check distribution status updated to delivered
        $this->assertEquals('delivered', $dist->fresh()->status);
        $this->assertTrue($dist->fresh()->isIntegrityValid());

        // Check receipt created and signed with HMAC
        $receipt = Receipt::where('distribution_id', $dist->id)->first();
        $this->assertNotNull($receipt);
        $this->assertEquals(1000, (float) $receipt->received_quantity_kg);
        $this->assertNotEmpty($receipt->hmac_hash);
        $this->assertTrue($receipt->isIntegrityValid());
    }

    /**
     * Test Agent cannot confirm distribution belonging to another agent (Authorization).
     */
    public function test_agent_cannot_confirm_other_agent_distribution()
    {
        // Distribution belongs to agent 2
        $dist = Distribution::where('agent_id', $this->agent2->id)->first();
        $this->assertNotNull($dist);

        // Attempting to confirm as agent 1
        $this->actingAs($this->agentUser1);

        $payload = [
            'received_date' => '2026-11-15 10:00:00',
            'received_quantity_kg' => 500,
            'status' => 'full_received',
            'agreement' => '1',
        ];

        $response = $this->post(route('agent.receipts.confirm', $dist->id), $payload);
        $response->assertStatus(404);
    }

    /**
     * Test Traceability portal renders 4-step supply chain timeline and HMAC status (Mockup Gambar B.8 & B.17).
     */
    public function test_traceability_page_displays_supply_chain_timeline_and_hmac_badge()
    {
        $dist = Distribution::first();
        $this->assertNotNull($dist);

        // Admin view
        $this->actingAs($this->adminUser);
        $adminResp = $this->get(route('admin.traceability.track', $dist->distribution_code));
        $adminResp->assertStatus(200);
        $adminResp->assertSee($dist->distribution_code);
        $adminResp->assertSee('Perjalanan Distribusi Rantai Pasok');
        $adminResp->assertSee('Penerimaan Beras di Gudang BULOG');
        $adminResp->assertSee('HMAC-SHA256');

        // Agent view
        $agentUser = $dist->agent->user;
        $this->actingAs($agentUser);
        $agentResp = $this->get(route('agent.traceability.track', $dist->distribution_code));
        $agentResp->assertStatus(200);
        $agentResp->assertSee($dist->distribution_code);
        $agentResp->assertSee('Perjalanan Distribusi');
    }
}
