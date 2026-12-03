<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Admin / Petugas BULOG Parepare
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Petugas BULOG Parepare',
                'email' => 'admin@bulog.co.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Agen Mitra 1 - Toko Sumber Rezeki
        User::updateOrCreate(
            ['username' => 'sumber_rezeki'],
            [
                'name' => 'Toko Sumber Rezeki',
                'email' => 'sumber@mitra.id',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'is_active' => true,
            ]
        );

        // 3. Agen Mitra 2 - Agen Sejahtera
        User::updateOrCreate(
            ['username' => 'agen_sejahtera'],
            [
                'name' => 'Agen Sejahtera',
                'email' => 'sejahtera@mitra.id',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'is_active' => true,
            ]
        );

        // 4. Agen Mitra 3 - Toko Makmur
        User::updateOrCreate(
            ['username' => 'toko_makmur'],
            [
                'name' => 'Toko Makmur',
                'email' => 'makmur@mitra.id',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'is_active' => true,
            ]
        );

        // 5. Agen Mitra 4 - Toko Harapan
        User::updateOrCreate(
            ['username' => 'toko_harapan'],
            [
                'name' => 'Toko Harapan',
                'email' => 'harapan@mitra.id',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'is_active' => true,
            ]
        );
    }
}

