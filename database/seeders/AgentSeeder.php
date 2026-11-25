<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run()
    {
        $daftarAgen = [
            [
                'username' => 'sumber_rezeki',
                'kode_agen' => 'AG-001',
                'nama_toko' => 'Toko Sumber Rezeki',
                'nama_pemilik' => 'H. Abdullah',
                'alamat' => 'Jl. Andi Isa No. 12, Kel. Ujung Sabbang, Kota Parepare',
                'kecamatan' => 'Ujung',
                'nomor_telepon' => '081234567890',
                'jarak_ke_gudang_km' => 3.50,
                'jumlah_pelanggan' => 450,
                'status' => 'Aktif',
            ],
            [
                'username' => 'agen_sejahtera',
                'kode_agen' => 'AG-002',
                'nama_toko' => 'Agen Sejahtera',
                'nama_pemilik' => 'Hj. Maryam',
                'alamat' => 'Jl. Bau Massepe No. 45, Kel. Mallusetasi, Kota Parepare',
                'kecamatan' => 'Ujung',
                'nomor_telepon' => '081298765432',
                'jarak_ke_gudang_km' => 4.20,
                'jumlah_pelanggan' => 380,
                'status' => 'Aktif',
            ],
            [
                'username' => 'toko_makmur',
                'kode_agen' => 'AG-003',
                'nama_toko' => 'Toko Makmur',
                'nama_pemilik' => 'Rusli Ahmad',
                'alamat' => 'Jl. Veteran No. 8, Kel. Ujung Lare, Kota Parepare',
                'kecamatan' => 'Soreang',
                'nomor_telepon' => '085211223344',
                'jarak_ke_gudang_km' => 6.00,
                'jumlah_pelanggan' => 250,
                'status' => 'Aktif',
            ],
            [
                'username' => 'toko_harapan',
                'kode_agen' => 'AG-004',
                'nama_toko' => 'Toko Harapan',
                'nama_pemilik' => 'Suryani',
                'alamat' => 'Jl. Karaeng Burane No. 19, Kel. Labukkang, Kota Parepare',
                'kecamatan' => 'Ujung',
                'nomor_telepon' => '081377889900',
                'jarak_ke_gudang_km' => 7.80,
                'jumlah_pelanggan' => 200,
                'status' => 'Aktif',
            ],
            [
                'username' => 'toko_berkah',
                'kode_agen' => 'AG-005',
                'nama_toko' => 'Toko Berkah Mandiri',
                'nama_pemilik' => 'Syamsuddin',
                'alamat' => 'Jl. Jend. Ahmad Yani Km. 4, Kel. Lapadde, Kota Parepare',
                'kecamatan' => 'Ujung',
                'nomor_telepon' => '085399112233',
                'jarak_ke_gudang_km' => 5.10,
                'jumlah_pelanggan' => 310,
                'status' => 'Aktif',
            ],
        ];

        foreach ($daftarAgen as $data) {
            $user = User::where('username', $data['username'])->first();
            Agent::updateOrCreate(
                ['kode_agen' => $data['kode_agen']],
                [
                    'id_pengguna' => $user?->id_pengguna,
                    'nama_toko' => $data['nama_toko'],
                    'nama_pemilik' => $data['nama_pemilik'],
                    'alamat' => $data['alamat'],
                    'kecamatan' => $data['kecamatan'],
                    'nomor_telepon' => $data['nomor_telepon'],
                    'jarak_ke_gudang_km' => $data['jarak_ke_gudang_km'],
                    'jumlah_pelanggan' => $data['jumlah_pelanggan'],
                    'status' => $data['status'],
                ]
            );
        }
    }
}
