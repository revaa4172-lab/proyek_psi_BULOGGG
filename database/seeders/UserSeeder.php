<?php

namespace Database\Seeders;

use App\Models\LogAkses;
use App\Models\Peran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $peranAdmin = Peran::where('kode_peran', 'admin')->firstOrFail();
        $peranAgen = Peran::where('kode_peran', 'agen')->firstOrFail();

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'id_peran' => $peranAdmin->id_peran,
                'nama_lengkap' => 'Petugas BULOG Parepare',
                'email' => 'admin@bulog.co.id',
                'kata_sandi' => Hash::make('admin123'),
                'peran' => 'Admin',
                'status' => 'Aktif',
            ]
        );

        $akunAgen = [
            ['username' => 'sumber_rezeki', 'nama_lengkap' => 'Toko Sumber Rezeki', 'email' => 'sumber@mitra.id'],
            ['username' => 'agen_sejahtera', 'nama_lengkap' => 'Agen Sejahtera', 'email' => 'sejahtera@mitra.id'],
            ['username' => 'toko_makmur', 'nama_lengkap' => 'Toko Makmur', 'email' => 'makmur@mitra.id'],
            ['username' => 'toko_harapan', 'nama_lengkap' => 'Toko Harapan', 'email' => 'harapan@mitra.id'],
            ['username' => 'toko_berkah', 'nama_lengkap' => 'Toko Berkah Mandiri', 'email' => 'berkah@mitra.id'],
        ];

        $userSumberRezeki = null;
        $userTokoMakmur = null;

        foreach ($akunAgen as $item) {
            $u = User::updateOrCreate(
                ['username' => $item['username']],
                [
                    'id_peran' => $peranAgen->id_peran,
                    'nama_lengkap' => $item['nama_lengkap'],
                    'email' => $item['email'],
                    'kata_sandi' => Hash::make('agent123'),
                    'peran' => 'Agen',
                    'status' => 'Aktif',
                ]
            );
            if ($item['username'] === 'sumber_rezeki') $userSumberRezeki = $u;
            if ($item['username'] === 'toko_makmur') $userTokoMakmur = $u;
        }

        // Contoh Log Audit Penolakan Akses (HTTP 403 Forbidden) untuk demonstrasi keamanan RBAC
        if (LogAkses::count() === 0) {
            if ($userSumberRezeki) {
                LogAkses::create([
                    'id_pengguna' => $userSumberRezeki->id_pengguna,
                    'username' => $userSumberRezeki->username,
                    'peran_pengguna' => $userSumberRezeki->peran,
                    'url_tujuan' => '/admin/dashboard',
                    'metode_http' => 'GET',
                    'kode_hak_akses' => 'admin.dashboard',
                    'kode_status_http' => 403,
                    'status_akses' => 'Ditolak',
                    'keterangan' => "Penolakan akses ilegal (HTTP 403 Forbidden): Akun 'sumber_rezeki' (Peran: Agen) mencoba mengakses '/admin/dashboard' tanpa izin hak akses 'admin.dashboard'.",
                    'alamat_ip' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                    'waktu_akses' => now()->subHours(5),
                ]);
            }

            if ($userTokoMakmur) {
                LogAkses::create([
                    'id_pengguna' => $userTokoMakmur->id_pengguna,
                    'username' => $userTokoMakmur->username,
                    'peran_pengguna' => $userTokoMakmur->peran,
                    'url_tujuan' => '/admin/rbac',
                    'metode_http' => 'GET',
                    'kode_hak_akses' => 'admin.rbac',
                    'kode_status_http' => 403,
                    'status_akses' => 'Ditolak',
                    'keterangan' => "Penolakan akses ilegal (HTTP 403 Forbidden): Akun 'toko_makmur' (Peran: Agen) mencoba mengakses '/admin/rbac' tanpa izin hak akses 'admin.rbac'.",
                    'alamat_ip' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                    'waktu_akses' => now()->subHours(2),
                ]);
            }
        }
    }
}
