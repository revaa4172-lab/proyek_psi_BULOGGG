<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\AgentCriteriaValue;
use App\Models\Criterion;
use App\Models\RiceApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage2ApplicationVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $agentUser;
    protected Agent $agent;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->adminUser = User::where('role', 'admin')->first();
        $this->agentUser = User::where('username', 'sumber_rezeki')->first();
        $this->agent = $this->agentUser->agent;
    }

    /**
     * Test Agen can successfully submit a rice application (FR-015, TC-009, Gambar B.12).
     */
    public function test_agent_can_submit_rice_application()
    {
        // Remove existing pending applications for clean test
        RiceApplication::where('agent_id', $this->agent->id)->delete();

        $this->actingAs($this->agentUser);

        $payload = [
            'quantity_requested_kg' => 2500,
            'remaining_stock_kg' => 150,
            'needed_date' => date('Y-m-d', strtotime('+3 days')),
            'notes' => 'Permintaan stok tambahan menjelang operasi pasar SPHP.',
        ];

        $response = $this->post(route('agent.applications.store'), $payload);
        $response->assertRedirect(route('agent.applications.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rice_applications', [
            'agent_id' => $this->agent->id,
            'quantity_requested_kg' => 2500,
            'remaining_stock_kg' => 150,
            'status' => 'pending',
        ]);
    }

    /**
     * Test Agen cannot submit application with 0 or negative kg (FR-016, TC-010).
     */
    public function test_agent_cannot_submit_zero_or_negative_quantity()
    {
        RiceApplication::where('agent_id', $this->agent->id)->delete();

        $this->actingAs($this->agentUser);

        $payload = [
            'quantity_requested_kg' => 0,
            'remaining_stock_kg' => 100,
            'notes' => 'Test invalid quantity',
        ];

        $response = $this->post(route('agent.applications.store'), $payload);
        $response->assertSessionHasErrors('quantity_requested_kg');

        $payloadNegative = [
            'quantity_requested_kg' => -500,
            'remaining_stock_kg' => 100,
        ];
        $responseNegative = $this->post(route('agent.applications.store'), $payloadNegative);
        $responseNegative->assertSessionHasErrors('quantity_requested_kg');
    }

    /**
     * Test Agen cannot have duplicate active application in same period (FR-016, TC-010).
     */
    public function test_agent_cannot_submit_duplicate_active_application_in_same_period()
    {
        $this->actingAs($this->agentUser);

        // Ensure one active application exists
        RiceApplication::where('agent_id', $this->agent->id)->delete();
        RiceApplication::create([
            'application_number' => 'ARC-TEST-001',
            'agent_id' => $this->agent->id,
            'quantity_requested_kg' => 1000,
            'remaining_stock_kg' => 200,
            'needed_date' => date('Y-m-d'),
            'status' => 'pending',
        ]);

        $payload = [
            'quantity_requested_kg' => 1500,
            'remaining_stock_kg' => 50,
            'notes' => 'Second application in same period',
        ];

        $response = $this->post(route('agent.applications.store'), $payload);
        $response->assertRedirect(route('agent.applications.index'));
        $response->assertSessionHas('error');
    }

    /**
     * Test Admin can view incoming applications list (FR-019, TC-011, Gambar B.4).
     */
    public function test_admin_can_view_applications_list()
    {
        $this->actingAs($this->adminUser);

        $response = $this->get(route('admin.applications.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Pengajuan Masuk');
        $response->assertSee('Verifikasi Pengajuan Kebutuhan');
    }

    /**
     * Test Admin can verify application and triggers automatic criteria synchronization (FR-020, FR-021, TC-011).
     */
    public function test_admin_can_verify_application_and_sync_criteria_values()
    {
        $this->actingAs($this->adminUser);

        $application = RiceApplication::create([
            'application_number' => 'ARC-TEST-VERIFY',
            'agent_id' => $this->agent->id,
            'quantity_requested_kg' => 3000,
            'remaining_stock_kg' => 80,
            'needed_date' => date('Y-m-d'),
            'status' => 'pending',
        ]);

        $response = $this->post(route('admin.applications.verify', $application->id), [
            'verification_notes' => 'Pengajuan diverifikasi sesuai kapasitas gudang toko.',
        ]);

        $response->assertRedirect(route('admin.applications.index'));
        $response->assertSessionHas('success');

        // Assert application status updated
        $this->assertEquals('verified', $application->fresh()->status);
        $this->assertEquals($this->adminUser->id, $application->fresh()->verified_by_user_id);
        $this->assertNotNull($application->fresh()->verified_at);

        // Assert criteria C1-C4 synchronized in agent_criteria_values table
        $c1 = Criterion::where('code', 'C1')->first();
        $c2 = Criterion::where('code', 'C2')->first();
        $period = date('Y-m');

        $this->assertDatabaseHas('agent_criteria_values', [
            'agent_id' => $this->agent->id,
            'criterion_id' => $c1->id,
            'value' => 3000,
            'period' => $period,
        ]);

        $this->assertDatabaseHas('agent_criteria_values', [
            'agent_id' => $this->agent->id,
            'criterion_id' => $c2->id,
            'value' => 80,
            'period' => $period,
        ]);
    }

    /**
     * Test Admin can reject application with reason (FR-020, TC-011).
     */
    public function test_admin_can_reject_application_with_reason()
    {
        $this->actingAs($this->adminUser);

        $application = RiceApplication::create([
            'application_number' => 'ARC-TEST-REJECT',
            'agent_id' => $this->agent->id,
            'quantity_requested_kg' => 1000,
            'remaining_stock_kg' => 500,
            'needed_date' => date('Y-m-d'),
            'status' => 'pending',
        ]);

        $response = $this->post(route('admin.applications.reject', $application->id), [
            'rejection_reason' => 'Stok sisa di toko agen masih melimpah (500 kg).',
        ]);

        $response->assertRedirect(route('admin.applications.index'));
        $response->assertSessionHas('warning');

        $this->assertEquals('rejected', $application->fresh()->status);
        $this->assertEquals('Stok sisa di toko agen masih melimpah (500 kg).', $application->fresh()->rejection_reason);
    }

    /**
     * Test Agent isolation: Agent cannot view detail of another agent's application (FR-007, TC-003).
     */
    public function test_agent_cannot_view_other_agent_application()
    {
        $otherAgent = Agent::where('id', '!=', $this->agent->id)->first();
        $otherApplication = RiceApplication::create([
            'application_number' => 'ARC-OTHER-001',
            'agent_id' => $otherAgent->id,
            'quantity_requested_kg' => 1000,
            'remaining_stock_kg' => 100,
            'needed_date' => date('Y-m-d'),
            'status' => 'pending',
        ]);

        $this->actingAs($this->agentUser);

        $response = $this->get(route('agent.applications.show', $otherApplication->id));
        $response->assertStatus(403);
    }
}
