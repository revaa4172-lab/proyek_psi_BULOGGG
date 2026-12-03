<?php

namespace Database\Seeders;

use App\Models\RiceBatch;
use Illuminate\Database\Seeder;

class RiceBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $batches = [
            [
                'batch_code' => 'BTH-2026-036',
                'product_name' => 'Beras SPHP Medium 5kg',
                'initial_quantity_kg' => 10000.00,
                'remaining_quantity_kg' => 7200.00,
                'received_date' => '2026-10-15',
                'status' => 'available',
                'notes' => 'Pasokan Pengadaan Tahap I Gudang BULOG Uloe/Parepare',
            ],
            [
                'batch_code' => 'BTH-2026-038',
                'product_name' => 'Beras SPHP Medium 5kg',
                'initial_quantity_kg' => 15000.00,
                'remaining_quantity_kg' => 11000.00,
                'received_date' => '2026-10-20',
                'status' => 'available',
                'notes' => 'Pasokan Pengadaan Tahap II Gudang BULOG Parepare',
            ],
            [
                'batch_code' => 'BTH-2026-039',
                'product_name' => 'Beras SPHP Premium 10kg',
                'initial_quantity_kg' => 12000.00,
                'remaining_quantity_kg' => 8500.00,
                'received_date' => '2026-10-25',
                'status' => 'available',
                'notes' => 'Kemasan Premium SPHP 10kg',
            ],
            [
                'batch_code' => 'BTH-2026-041',
                'product_name' => 'Beras SPHP Medium 5kg',
                'initial_quantity_kg' => 20000.00,
                'remaining_quantity_kg' => 18000.00,
                'received_date' => '2026-11-01',
                'status' => 'available',
                'notes' => 'Pasokan Reguler Bulan November 2026',
            ],
        ];

        foreach ($batches as $batch) {
            RiceBatch::updateOrCreate(
                ['batch_code' => $batch['batch_code']],
                $batch
            );
        }
    }
}

