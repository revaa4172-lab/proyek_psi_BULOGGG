<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Models\User;
use Illuminate\Database\Seeder;

class DistributionTraceabilitySeeder extends Seeder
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

        $batch1 = RiceBatch::where('batch_code', 'BTH-2026-036')->first();
        $batch2 = RiceBatch::where('batch_code', 'BTH-2026-038')->first();
        $batch3 = RiceBatch::where('batch_code', 'BTH-2026-039')->first();
        $batch4 = RiceBatch::where('batch_code', 'BTH-2026-041')->first();

        $app1 = RiceApplication::where('application_number', 'ARC-20261020-003')->first();
        $app2 = RiceApplication::where('application_number', 'ARC-20261025-002')->first();
        $app4 = RiceApplication::where('application_number', 'ARC-20261029-005')->first();

        // 1. DST-0258: Selesai / Diterima oleh Toko Harapan
        if ($agent4 && $batch1) {
            $dist1 = Distribution::updateOrCreate(
                ['distribution_code' => 'DST-0258'],
                [
                    'application_id' => $app4?->id,
                    'agent_id' => $agent4->id,
                    'rice_batch_id' => $batch1->id,
                    'created_by_user_id' => $admin?->id,
                    'quantity_kg' => 800.00,
                    'departure_date' => '2026-11-01',
                    'distribution_date' => '2026-11-01',
                    'status' => 'delivered',
                    'driver_name' => 'Ahmad S.',
                    'vehicle_plate_number' => 'DP 8122 AB',
                    'notes' => 'Penyaluran beras SPHP alokasi Toko Harapan selesai.',
                ]
            );
            $dist1->signRecord();
            $dist1->save();

            // Receipt for DST-0258
            $receipt1 = Receipt::updateOrCreate(
                ['distribution_id' => $dist1->id],
                [
                    'agent_id' => $agent4->id,
                    'confirmed_by_user_id' => $agent4->user_id,
                    'received_date' => '2026-11-01 15:30:00',
                    'received_quantity_kg' => 800.00,
                    'status' => 'full_received',
                    'notes' => 'Beras 800 kg (160 karung 5kg) telah diterima dalam kondisi baik dan tersegel rapi.',
                ]
            );
            $receipt1->signRecord();
            $receipt1->save();

            // CSAT for Receipt 1
            CsatQuestionnaire::updateOrCreate(
                ['receipt_id' => $receipt1->id],
                [
                    'agent_id' => $agent4->id,
                    'score_timeliness' => 5,
                    'score_quantity_accuracy' => 5,
                    'score_quality' => 5,
                    'score_service' => 4,
                    'total_score' => 4.75,
                    'comments' => 'Pengantaran tepat waktu dan kualitas beras sangat baik. Layanan BULOG Parepare semakin responsif.',
                    'filled_at' => '2026-11-01 16:00:00',
                ]
            );
        }

        // 2. DST-0259: Diproses untuk Toko Makmur
        if ($agent3 && $batch2) {
            $dist2 = Distribution::updateOrCreate(
                ['distribution_code' => 'DST-0259'],
                [
                    'application_id' => null,
                    'agent_id' => $agent3->id,
                    'rice_batch_id' => $batch2->id,
                    'created_by_user_id' => $admin?->id,
                    'quantity_kg' => 1000.00,
                    'departure_date' => '2026-11-02',
                    'distribution_date' => '2026-11-02',
                    'status' => 'processed',
                    'driver_name' => 'Mansyur',
                    'vehicle_plate_number' => 'DP 8401 AC',
                    'notes' => 'Persiapan muat armada gudang Soreang.',
                ]
            );
            $dist2->signRecord();
            $dist2->save();
        }

        // 3. DST-0260: Selesai / Diterima oleh Agen Sejahtera
        if ($agent2 && $batch3) {
            $dist3 = Distribution::updateOrCreate(
                ['distribution_code' => 'DST-0260'],
                [
                    'application_id' => $app2?->id,
                    'agent_id' => $agent2->id,
                    'rice_batch_id' => $batch3->id,
                    'created_by_user_id' => $admin?->id,
                    'quantity_kg' => 1500.00,
                    'departure_date' => '2026-11-02',
                    'distribution_date' => '2026-11-02',
                    'status' => 'delivered',
                    'driver_name' => 'Baharuddin',
                    'vehicle_plate_number' => 'DP 8911 AD',
                    'notes' => 'Distribusi beras premium 10kg.',
                ]
            );
            $dist3->signRecord();
            $dist3->save();

            // Receipt for DST-0260
            $receipt3 = Receipt::updateOrCreate(
                ['distribution_id' => $dist3->id],
                [
                    'agent_id' => $agent2->id,
                    'confirmed_by_user_id' => $agent2->user_id,
                    'received_date' => '2026-11-02 14:15:00',
                    'received_quantity_kg' => 1500.00,
                    'status' => 'full_received',
                    'notes' => '1.500 kg diterima lengkap dan sesuai faktur.',
                ]
            );
            $receipt3->signRecord();
            $receipt3->save();

            CsatQuestionnaire::updateOrCreate(
                ['receipt_id' => $receipt3->id],
                [
                    'agent_id' => $agent2->id,
                    'score_timeliness' => 4,
                    'score_quantity_accuracy' => 5,
                    'score_quality' => 5,
                    'score_service' => 5,
                    'total_score' => 4.75,
                    'comments' => 'Kemasan utuh dan bersih. Sangat memuaskan.',
                    'filled_at' => '2026-11-02 15:00:00',
                ]
            );
        }

        // 4. DST-0261: Sedang Di Kirim (In Transit) ke Toko Sumber Rezeki
        if ($agent1 && $batch4) {
            $dist4 = Distribution::updateOrCreate(
                ['distribution_code' => 'DST-0261'],
                [
                    'application_id' => $app1?->id,
                    'agent_id' => $agent1->id,
                    'rice_batch_id' => $batch4->id,
                    'created_by_user_id' => $admin?->id,
                    'quantity_kg' => 2000.00,
                    'departure_date' => '2026-11-03',
                    'distribution_date' => '2026-11-03',
                    'status' => 'in_transit',
                    'driver_name' => 'Rudi Hartono',
                    'vehicle_plate_number' => 'DP 8234 AE',
                    'notes' => 'Pengantaran beras SPHP 5kg dalam perjalanan menuju Toko Sumber Rezeki.',
                ]
            );
            $dist4->signRecord();
            $dist4->save();
        }
    }
}

