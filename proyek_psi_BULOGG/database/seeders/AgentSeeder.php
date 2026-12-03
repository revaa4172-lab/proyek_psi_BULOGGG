<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $agents = [
            [
                'username' => 'sumber_rezeki',
                'agent_code' => 'AG-001',
                'store_name' => 'Toko Sumber Rezeki',
                'owner_name' => 'H. Abdullah',
                'address' => 'Jl. Andi Isa No. 12, Kel. Ujung Sabbang, Kec. Ujung, Kota Parepare',
                'phone_number' => '081234567890',
                'distance_to_warehouse_km' => 3.5,
                'customer_coverage_count' => 450,
                'status' => 'active',
            ],
            [
                'username' => 'agen_sejahtera',
                'agent_code' => 'AG-002',
                'store_name' => 'Agen Sejahtera',
                'owner_name' => 'Hj. Maryam',
                'address' => 'Jl. Bau Massepe No. 45, Kel. Mallusetasi, Kec. Ujung, Kota Parepare',
                'phone_number' => '081298765432',
                'distance_to_warehouse_km' => 4.2,
                'customer_coverage_count' => 380,
                'status' => 'active',
            ],
            [
                'username' => 'toko_makmur',
                'agent_code' => 'AG-003',
                'store_name' => 'Toko Makmur',
                'owner_name' => 'Rusli Ahmad',
                'address' => 'Jl. Veteran No. 8, Kel. Ujung Lare, Kec. Soreang, Kota Parepare',
                'phone_number' => '085211223344',
                'distance_to_warehouse_km' => 6.0,
                'customer_coverage_count' => 250,
                'status' => 'active',
            ],
            [
                'username' => 'toko_harapan',
                'agent_code' => 'AG-004',
                'store_name' => 'Toko Harapan',
                'owner_name' => 'Suryani',
                'address' => 'Jl. Karaeng Burane No. 19, Kel. Labukkang, Kec. Ujung, Kota Parepare',
                'phone_number' => '081377889900',
                'distance_to_warehouse_km' => 7.8,
                'customer_coverage_count' => 200,
                'status' => 'active',
            ],
        ];

        foreach ($agents as $data) {
            $user = User::where('username', $data['username'])->first();
            if ($user) {
                Agent::updateOrCreate(
                    ['agent_code' => $data['agent_code']],
                    [
                        'user_id' => $user->id,
                        'store_name' => $data['store_name'],
                        'owner_name' => $data['owner_name'],
                        'address' => $data['address'],
                        'phone_number' => $data['phone_number'],
                        'distance_to_warehouse_km' => $data['distance_to_warehouse_km'],
                        'status' => $data['status'],
                    ]
                );
            }
        }
    }
}

