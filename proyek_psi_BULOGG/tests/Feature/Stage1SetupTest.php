<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\RiceBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage1SetupTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test environment and system configuration.
     */
    public function test_system_configuration()
    {
        $this->assertEquals('Asia/Makassar', config('app.timezone'));
        $this->assertEquals('id', config('app.locale'));
        $this->assertNotEmpty(env('HMAC_SECRET_KEY'));
        $this->assertContains(config('database.connections.mysql.database'), ['db_traceability_bulog', ':memory:']);
    }

    /**
     * Test guests are redirected to login when accessing protected admin pages.
     */
    public function test_guest_cannot_access_admin_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test guests are redirected to login when accessing protected agent pages.
     */
    public function test_guest_cannot_access_agent_dashboard()
    {
        $response = $this->get(route('agent.dashboard'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test Admin role can access Admin pages but is forbidden from Agent pages.
     */
    public function test_admin_can_access_admin_pages_but_not_agent_pages()
    {
        $admin = new User([
            'id' => 1,
            'name' => 'Petugas BULOG Parepare',
            'username' => 'admin_bulog',
            'email' => 'admin@bulog.co.id',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        // Can access admin dashboard
        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin BULOG');

        // Cannot access agent dashboard (redirects to admin dashboard with error message)
        $responseAgent = $this->get(route('agent.dashboard'));
        $responseAgent->assertRedirect(route('admin.dashboard'));
        $responseAgent->assertSessionHas('error');
    }

    /**
     * Test Agent role can access Agent pages but is forbidden from Admin pages.
     */
    public function test_agent_can_access_agent_pages_but_not_admin_pages()
    {
        $agentUser = new User([
            'id' => 2,
            'name' => 'Mitra Toko Sumber Rezeki',
            'username' => 'sumber_rezeki',
            'email' => 'sumber@mitra.id',
            'role' => 'agent',
            'is_active' => true,
        ]);

        $this->actingAs($agentUser);

        // Can access agent dashboard
        $response = $this->get(route('agent.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');

        // Cannot access admin dashboard (redirects to agent dashboard with error message)
        $responseAdmin = $this->get(route('admin.dashboard'));
        $responseAdmin->assertRedirect(route('agent.dashboard'));
        $responseAdmin->assertSessionHas('error');
    }

    /**
     * Test all Admin routes return HTTP 200 for authenticated Admin.
     */
    public function test_admin_routes_accessible()
    {
        $admin = new User([
            'id' => 1,
            'name' => 'Petugas BULOG Parepare',
            'username' => 'admin_bulog',
            'email' => 'admin@bulog.co.id',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $routes = [
            'admin.dashboard',
            'admin.agents.index',
            'admin.batches.index',
            'admin.applications.index',
            'admin.spk.roc',
            'admin.spk.moora',
            'admin.distributions.index',
            'admin.traceability.index',
            'admin.csat.index',
            'admin.settings.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    /**
     * Test all Agent routes return HTTP 200 for authenticated Agent.
     */
    public function test_agent_routes_accessible()
    {
        $agentUser = User::create([
            'name' => 'Mitra Toko Sumber Rezeki',
            'username' => 'sumber_rezeki_route_test',
            'email' => 'sumber_test@mitra.id',
            'password' => bcrypt('password123'),
            'role' => 'agent',
            'is_active' => true,
        ]);
        Agent::create([
            'user_id' => $agentUser->id,
            'agent_code' => 'AG-ROUTE-TEST',
            'store_name' => 'Toko Sumber Rezeki',
            'owner_name' => 'Abdullah',
            'address' => 'Parepare',
            'phone_number' => '081234567890',
            'status' => 'active',
        ]);

        $this->actingAs($agentUser);

        $routes = [
            'agent.dashboard',
            'agent.applications.index',
            'agent.applications.create',
            'agent.distribution.index',
            'agent.receipts.index',
            'agent.traceability.index',
            'agent.csat.create',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    /**
     * Test inactive users are prevented from accessing protected routes.
     */
    public function test_inactive_user_is_logged_out_and_redirected()
    {
        $inactiveAdmin = new User([
            'id' => 3,
            'name' => 'Petugas Nonaktif',
            'username' => 'inactive_admin',
            'email' => 'inactive@bulog.co.id',
            'role' => 'admin',
            'is_active' => false,
        ]);

        $this->actingAs($inactiveAdmin);

        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Akun Anda dinonaktifkan. Silakan hubungi Petugas BULOG.');
    }

    /**
     * Test Admin can create a new Agent (FR-008 s.d. FR-010, TC-007).
     */
    public function test_admin_can_create_new_agent()
    {
        $admin = User::create([
            'name' => 'Petugas Admin',
            'username' => 'admin_test',
            'email' => 'admin_test@bulog.co.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $payload = [
            'agent_code' => 'AG-999',
            'store_name' => 'Toko Beras Berkah Utama',
            'owner_name' => 'Haji Mansyur',
            'address' => 'Jl. Bau Massepe No. 88, Parepare',
            'phone_number' => '081234567899',
            'distance_to_warehouse_km' => 2.5,
            'status' => 'active',
        ];

        $response = $this->post(route('admin.agents.store'), $payload);
        $response->assertRedirect(route('admin.agents.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('agents', [
            'agent_code' => 'AG-999',
            'store_name' => 'Toko Beras Berkah Utama',
        ]);
    }

    /**
     * Test Admin can create a new Rice Batch with stock (FR-011 s.d. FR-014, TC-005).
     */
    public function test_admin_can_create_new_rice_batch()
    {
        $admin = User::create([
            'name' => 'Petugas Admin',
            'username' => 'admin_test2',
            'email' => 'admin_test2@bulog.co.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $payload = [
            'batch_code' => 'BTH-2026-999',
            'rice_type' => 'Beras SPHP Medium 5kg',
            'initial_quantity_kg' => 15000,
            'entry_date' => '2026-11-01',
            'description' => 'Pasokan Gudang Parepare',
        ];

        $response = $this->post(route('admin.batches.store'), $payload);
        $response->assertRedirect(route('admin.batches.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rice_batches', [
            'batch_code' => 'BTH-2026-999',
            'remaining_quantity_kg' => 15000,
        ]);
    }

    /**
     * Test Admin can create user account and toggle status (FR-005, TC-004, Gambar B.10).
     */
    public function test_admin_can_create_user_and_toggle_status()
    {
        $admin = User::create([
            'name' => 'Petugas Admin',
            'username' => 'admin_test3',
            'email' => 'admin_test3@bulog.co.id',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        $agent = Agent::create([
            'agent_code' => 'AG-100',
            'store_name' => 'Toko Mitra Baru',
            'owner_name' => 'Budi Santoso',
            'address' => 'Jl. Veteran No. 10',
            'phone_number' => '082211334455',
            'distance_to_warehouse_km' => 3.2,
            'status' => 'active',
        ]);

        $payload = [
            'name' => 'Toko Mitra Baru Account',
            'username' => 'mitra.baru',
            'email' => 'mitra.baru@agen.id',
            'password' => 'secret123',
            'role' => 'agent',
            'agent_id' => $agent->id,
            'is_active' => 1,
        ];

        $response = $this->post(route('admin.settings.users.store'), $payload);
        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $newUser = User::where('username', 'mitra.baru')->first();
        $this->assertNotNull($newUser);
        $this->assertTrue($newUser->is_active);

        // Toggle to inactive
        $toggleResponse = $this->post(route('admin.settings.users.toggle', $newUser->id));
        $toggleResponse->assertRedirect();
        $this->assertFalse($newUser->fresh()->is_active);
    }
}
