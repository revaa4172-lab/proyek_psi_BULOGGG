<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            AgentSeeder::class,
            CriterionSeeder::class,
            RiceBatchSeeder::class,
            RiceApplicationSeeder::class,
            SpkDataSeeder::class,
            DistributionTraceabilitySeeder::class,
        ]);
    }
}
