<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Jumlah Kebutuhan Beras',
                'type' => 'benefit',
                'importance_rank' => 1,
                'weight_roc' => 0.5208, // (1 + 1/2 + 1/3 + 1/4) / 4 = 2.0833 / 4
                'description' => 'Volume permintaan kebutuhan beras beras SPHP yang diajukan oleh agen (semakin besar semakin diprioritaskan).',
            ],
            [
                'code' => 'C2',
                'name' => 'Sisa Stok Beras di Agen',
                'type' => 'cost',
                'importance_rank' => 2,
                'weight_roc' => 0.2708, // (1/2 + 1/3 + 1/4) / 4 = 1.0833 / 4
                'description' => 'Persediaan beras yang masih tersisa di toko agen saat permohonan diajukan (semakin menipis semakin diprioritaskan).',
            ],
            [
                'code' => 'C3',
                'name' => 'Historis Penyerapan Beras',
                'type' => 'benefit',
                'importance_rank' => 3,
                'weight_roc' => 0.1458, // (1/3 + 1/4) / 4 = 0.5833 / 4
                'description' => 'Persentase keberhasilan dan kelancaran penyerapan beras pada periode penyaluran sebelumnya.',
            ],
            [
                'code' => 'C4',
                'name' => 'Cakupan Layanan / Pelanggan',
                'type' => 'benefit',
                'importance_rank' => 4,
                'weight_roc' => 0.0625, // (1/4) / 4 = 0.25 / 4
                'description' => 'Estimasi jumlah konsumen rumah tangga atau cakupan wilayah layanan toko agen resmi.',
            ],
        ];

        foreach ($criteria as $item) {
            Criterion::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}

