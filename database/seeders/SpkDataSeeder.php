<?php

namespace Database\Seeders;

use App\Services\MooraService;
use Illuminate\Database\Seeder;

class SpkDataSeeder extends Seeder
{
    public function run()
    {
        // Jalankan kalkulasi ROC + MOORA riil agar nilai_kriteria_agen, hasil_ranking, dan rekomendasi_kuota 100% sinkron dengan rumus
        app(MooraService::class)->calculateQuotaRecommendations('2026-11');
    }
}
