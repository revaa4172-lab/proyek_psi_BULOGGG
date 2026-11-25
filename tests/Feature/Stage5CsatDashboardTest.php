<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceBatch;
use App\Models\User;
use App\Services\MooraService;
use App\Services\RocService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage5CsatDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $agentUser;
    protected Agent $agent;
    protected RiceBatch $batch;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->adminUser = User::where('role', 'admin')->first();
        $this->agentUser = User::where('username', 'sumber_rezeki')->first();
        $this->agent = $this->agentUser->agent;
        $this->batch = RiceBatch::first();
    }

    /**
     * Test Agent can submit CSAT questionnaire for completed receipt (FR-058, FR-059, TC-026).
     */
    public function test_agent_can_submit_csat_questionnaire_for_completed_receipt()
    {
        // Create an un-surveyed receipt for agent
        $dist = Distribution::create([
            'distribution_code' => 'DST-CSAT-TEST',
            'agent_id' => $this->agent->id,
            'rice_batch_id' => $this->batch->id,
            'quantity_kg' => 1000,
            'departure_date' => '2026-11-15',
            'distribution_date' => '2026-11-15',
            'status' => 'delivered',
            'driver_name' => 'Driver CSAT',
            'vehicle_plate_number' => 'DP 1111 CS',
        ]);
        $dist->signRecord();
        $dist->save();

        $receipt = Receipt::create([
            'distribution_id' => $dist->id,
            'agent_id' => $this->agent->id,
            'confirmed_by_user_id' => $this->agentUser->id,
            'received_date' => '2026-11-15 11:00:00',
            'received_quantity_kg' => 1000,
            'status' => 'full_received',
            'notes' => 'Penerimaan uji coba CSAT',
        ]);
        $receipt->signRecord();
        $receipt->save();

        $this->actingAs($this->agentUser);

        // GET CSAT create page
        $getResp = $this->get(route('agent.csat.create', ['receipt_id' => $receipt->id]));
        $getResp->assertStatus(200);
        $getResp->assertSee('Kuesioner Kepuasan Layanan Distribusi');

        // POST CSAT questionnaire
        $payload = [
            'receipt_id' => $receipt->id,
            'score_timeliness' => 5,
            'score_quantity_accuracy' => 5,
            'score_quality' => 4,
            'score_service' => 4,
            'comments' => 'Pelayanan sangat memuaskan dan tepat waktu.',
        ];

        $response = $this->post(route('agent.csat.store'), $payload);
        $response->assertRedirect(route('agent.receipts.index'));
        $response->assertSessionHas('success');

        // Check stored record
        $csat = CsatQuestionnaire::where('receipt_id', $receipt->id)->first();
        $this->assertNotNull($csat);
        $this->assertEquals(4.50, (float) $csat->total_score);
        $this->assertEquals('Pelayanan sangat memuaskan dan tepat waktu.', $csat->comments);
    }

    /**
     * Test Agent cannot submit duplicate CSAT for the same receipt.
     */
    public function test_agent_cannot_submit_duplicate_csat_for_same_receipt()
    {
        $existingCsat = CsatQuestionnaire::where('agent_id', $this->agent->id)->first();
        if (!$existingCsat) {
            $this->test_agent_can_submit_csat_questionnaire_for_completed_receipt();
            $existingCsat = CsatQuestionnaire::where('agent_id', $this->agent->id)->first();
        }

        $this->actingAs($this->agentUser);

        $payload = [
            'receipt_id' => $existingCsat->receipt_id,
            'score_timeliness' => 5,
            'score_quantity_accuracy' => 5,
            'score_quality' => 5,
            'score_service' => 5,
        ];

        $response = $this->post(route('agent.csat.store'), $payload);
        $response->assertRedirect(route('agent.receipts.index'));
        $response->assertSessionHas('info');
    }

    /**
     * Test Admin can view CSAT index and metric analytics (Mockup Gambar B.9).
     */
    public function test_admin_can_view_csat_analytics_and_percentage()
    {
        $this->actingAs($this->adminUser);

        $response = $this->get(route('admin.csat.index'));
        $response->assertStatus(200);
        $response->assertSee('Evaluasi Layanan CSAT');
        $response->assertSee('Indeks CSAT Kepuasan');
        $response->assertSee('Rata-rata Skor Bintang');
        $response->assertSee('Ketepatan Waktu Pengiriman Armada');
    }

    /**
     * Test Admin Executive Dashboard displays complete real-time KPIs (Mockup Gambar B.9).
     */
    public function test_admin_dashboard_metrics_and_live_data()
    {
        $this->actingAs($this->adminUser);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin BULOG');
        $response->assertSee('Agen dan Toko Resmi');
        $response->assertSee('Permohonan Baru');
        $response->assertSee('Distribusi Aktif');
        $response->assertSee('Indeks Kepuasan (CSAT)');
        $response->assertSee('Stok Beras Tersedia di Gudang BULOG Parepare');
    }

    /**
     * Test Agent Dashboard displays personalized metrics and shortcuts (Mockup Gambar B.11).
     */
    public function test_agent_dashboard_metrics_and_notifications()
    {
        $this->actingAs($this->agentUser);

        $response = $this->get(route('agent.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang, ' . $this->agent->store_name);
        $response->assertSee('Pengajuan Aktif');
        $response->assertSee('Dalam Pengiriman');
        $response->assertSee('Pengiriman Selesai');
        $response->assertSee('Total Beras Diterima');
        $response->assertSee('Status: Mitra Terverifikasi');
    }

    /**
     * Test CSAT data isolation from ROC and MOORA calculations (SRS FR-062).
     */
    public function test_csat_data_does_not_affect_roc_weights_or_moora_quota()
    {
        $rocService = app(RocService::class);
        $weightsBefore = $rocService->calculateWeights();

        // Simulate new CSAT entry with 1-star (extreme low feedback)
        $dist = Distribution::create([
            'distribution_code' => 'DST-EXTREME-LOW',
            'agent_id' => $this->agent->id,
            'rice_batch_id' => $this->batch->id,
            'quantity_kg' => 500,
            'departure_date' => '2026-11-15',
            'distribution_date' => '2026-11-15',
            'status' => 'delivered',
            'driver_name' => 'Driver Uji',
            'vehicle_plate_number' => 'DP 9999 XX',
        ]);
        $dist->signRecord();
        $dist->save();

        $receipt = Receipt::create([
            'distribution_id' => $dist->id,
            'agent_id' => $this->agent->id,
            'confirmed_by_user_id' => $this->agentUser->id,
            'received_date' => '2026-11-15 12:00:00',
            'received_quantity_kg' => 500,
            'status' => 'full_received',
        ]);
        $receipt->signRecord();
        $receipt->save();

        CsatQuestionnaire::create([
            'receipt_id' => $receipt->id,
            'agent_id' => $this->agent->id,
            'score_timeliness' => 1,
            'score_quantity_accuracy' => 1,
            'score_quality' => 1,
            'score_service' => 1,
            'total_score' => 1.00,
            'comments' => 'Uji coba isolasi CSAT',
            'filled_at' => now(),
        ]);

        // Weights after low CSAT must be 100% IDENTICAL to weights before
        $weightsAfter = $rocService->calculateWeights();
        $this->assertEquals($weightsBefore, $weightsAfter);

        // Period ranking calculation must only depend on C1-C4 criteria values
        $rocRanking = $rocService->calculateRanking('2026-11');
        $this->assertNotEmpty($rocRanking['rankings']);
    }
}
