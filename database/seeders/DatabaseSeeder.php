<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RbacSeeder::class,
            UserSeeder::class,
            AgentSeeder::class,
            CriterionSeeder::class,
            RiceBatchSeeder::class,
            RiceApplicationSeeder::class,
            DistributionTraceabilitySeeder::class,
            SpkDataSeeder::class,
        ]);
    }
}
