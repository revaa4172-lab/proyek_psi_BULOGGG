<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\RiceApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class RiceApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::where('role', 'admin')->first();

        $agent1 = Agent::where('agent_code', 'AG-001')->first();
        $agent2 = Agent::where('agent_code', 'AG-002')->first();
        $agent3 = Agent::where('agent_code', 'AG-003')->first();
        $agent4 = Agent::where('agent_code', 'AG-004')->first();

        $applications = [
            [
                'application_number' => 'ARC-20261020-003',
                'agent_id' => $agent1?->id,
                'verified_by_user_id' => $admin?->id,
                'quantity_requested_kg' => 1000.00,
                'remaining_stock_kg' => 120.00,
                'needed_date' => '2026-10-22',
                'status' => 'approved',
                'approved_quota_kg' => 1000.00,
                'verification_notes' => 'Dokumen lengkap, kuota disetujui sesuai permohonan.',
                'verified_at' => '2026-10-20 10:15:00',
            ],
            [
                'application_number' => 'ARC-20261024-001',
                'agent_id' => $agent1?->id,
                'verified_by_user_id' => null,
                'quantity_requested_kg' => 2000.00,
                'remaining_stock_kg' => 250.00,
                'needed_date' => '2026-10-28',
                'status' => 'pending',
                'approved_quota_kg' => null,
                'verification_notes' => null,
                'verified_at' => null,
            ],
            [
                'application_number' => 'ARC-20261025-002',
                'agent_id' => $agent2?->id,
                'verified_by_user_id' => $admin?->id,
                'quantity_requested_kg' => 1500.00,
                'remaining_stock_kg' => 80.00,
                'needed_date' => '2026-10-29',
                'status' => 'approved',
                'approved_quota_kg' => 1500.00,
                'verification_notes' => 'Permohonan memenuhi syarat verifikasi.',
                'verified_at' => '2026-10-25 14:00:00',
            ],
            [
                'application_number' => 'ARC-20261028-004',
                'agent_id' => $agent3?->id,
                'verified_by_user_id' => $admin?->id,
                'quantity_requested_kg' => 1000.00,
                'remaining_stock_kg' => 200.00,
                'needed_date' => '2026-11-02',
                'status' => 'verified',
                'approved_quota_kg' => null,
                'verification_notes' => 'Terverifikasi, siap dimasukkan proses MOORA.',
                'verified_at' => '2026-10-28 09:30:00',
            ],
            [
                'application_number' => 'ARC-20261029-005',
                'agent_id' => $agent4?->id,
                'verified_by_user_id' => $admin?->id,
                'quantity_requested_kg' => 800.00,
                'remaining_stock_kg' => 50.00,
                'needed_date' => '2026-11-01',
                'status' => 'approved',
                'approved_quota_kg' => 800.00,
                'verification_notes' => 'Disetujui untuk distribusi batch BTH-2026-036.',
                'verified_at' => '2026-10-29 11:15:00',
            ],
        ];

        foreach ($applications as $app) {
            if ($app['agent_id']) {
                RiceApplication::updateOrCreate(
                    ['application_number' => $app['application_number']],
                    $app
                );
            }
        }
    }
}

