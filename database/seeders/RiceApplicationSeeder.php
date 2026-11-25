<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\RiceApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class RiceApplicationSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('peran', 'Admin')->first();

        $ag1 = Agent::where('kode_agen', 'AG-001')->first();
        $ag2 = Agent::where('kode_agen', 'AG-002')->first();
        $ag3 = Agent::where('kode_agen', 'AG-003')->first();
        $ag4 = Agent::where('kode_agen', 'AG-004')->first();
        $ag5 = Agent::where('kode_agen', 'AG-005')->first();

        $daftarPengajuan = [
            // === PERIODE LALU (2026-10): Disetujui untuk dasar perhitungan C3 (Tingkat Penyerapan Periode Lalu) ===
            [
                'nomor_pengajuan' => 'ARC-20261005-001',
                'id_agen' => $ag1?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 2000.00,
                'stok_tersisa' => 150.00,
                'tanggal_dibutuhkan' => '2026-10-10',
                'periode' => '2026-10',
                'status' => 'Disetujui',
                'kuota_disetujui' => 2000.00,
                'catatan_verifikasi' => 'Pengajuan periode Oktober disetujui penuh.',
                'waktu_verifikasi' => '2026-10-06 09:00:00',
                'catatan_agen' => 'Pasokan reguler Oktober untuk pelanggan kelurahan Ujung Sabbang.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261006-002',
                'id_agen' => $ag2?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 1500.00,
                'stok_tersisa' => 100.00,
                'tanggal_dibutuhkan' => '2026-10-12',
                'periode' => '2026-10',
                'status' => 'Disetujui',
                'kuota_disetujui' => 1500.00,
                'catatan_verifikasi' => 'Disetujui sesuai alokasi MOORA Oktober.',
                'waktu_verifikasi' => '2026-10-07 10:30:00',
                'catatan_agen' => 'Stok menipis menjelang pertengahan bulan.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261007-003',
                'id_agen' => $ag3?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 1200.00,
                'stok_tersisa' => 180.00,
                'tanggal_dibutuhkan' => '2026-10-14',
                'periode' => '2026-10',
                'status' => 'Disetujui',
                'kuota_disetujui' => 1200.00,
                'catatan_verifikasi' => 'Disetujui sesuai rekomendasi MOORA.',
                'waktu_verifikasi' => '2026-10-08 11:00:00',
                'catatan_agen' => 'Permintaan pasokan Oktober untuk Kec. Soreang.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261008-004',
                'id_agen' => $ag4?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 1000.00,
                'stok_tersisa' => 90.00,
                'tanggal_dibutuhkan' => '2026-10-15',
                'periode' => '2026-10',
                'status' => 'Disetujui',
                'kuota_disetujui' => 1000.00,
                'catatan_verifikasi' => 'Disetujui untuk penyaluran tahap II.',
                'waktu_verifikasi' => '2026-10-09 14:00:00',
                'catatan_agen' => 'Kebutuhan stabilisasi harga kelurahan Labukkang.',
            ],

            // === PERIODE BERJALAN (2026-11): 4 Pengajuan berstatus 'Diverifikasi' untuk ROC-MOORA ===
            [
                'nomor_pengajuan' => 'ARC-20261105-001',
                'id_agen' => $ag1?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 2500.00,
                'stok_tersisa' => 250.00,
                'tanggal_dibutuhkan' => '2026-11-28',
                'periode' => '2026-11',
                'status' => 'Diverifikasi',
                'kuota_disetujui' => null,
                'catatan_verifikasi' => 'Data kebutuhan dan sisa stok toko telah diverifikasi lapangan.',
                'waktu_verifikasi' => '2026-11-06 09:15:00',
                'catatan_agen' => 'Permintaan meningkat menjelang akhir bulan.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261106-002',
                'id_agen' => $ag2?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 2000.00,
                'stok_tersisa' => 80.00,
                'tanggal_dibutuhkan' => '2026-11-28',
                'periode' => '2026-11',
                'status' => 'Diverifikasi',
                'kuota_disetujui' => null,
                'catatan_verifikasi' => 'Sisa stok sangat menipis, terverifikasi masuk matriks ROC-MOORA.',
                'waktu_verifikasi' => '2026-11-06 10:30:00',
                'catatan_agen' => 'Stok beras SPHP 5kg di rak hampir habis.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261107-003',
                'id_agen' => $ag3?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 1500.00,
                'stok_tersisa' => 200.00,
                'tanggal_dibutuhkan' => '2026-11-29',
                'periode' => '2026-11',
                'status' => 'Diverifikasi',
                'kuota_disetujui' => null,
                'catatan_verifikasi' => 'Terverifikasi lengkap, siap dihitung ROC-MOORA.',
                'waktu_verifikasi' => '2026-11-07 11:00:00',
                'catatan_agen' => 'Pengajuan rutin periode November.',
            ],
            [
                'nomor_pengajuan' => 'ARC-20261108-004',
                'id_agen' => $ag4?->id_agen,
                'id_verifikator' => $admin?->id_pengguna,
                'jumlah_kebutuhan_kg' => 1000.00,
                'stok_tersisa' => 50.00,
                'tanggal_dibutuhkan' => '2026-11-29',
                'periode' => '2026-11',
                'status' => 'Diverifikasi',
                'kuota_disetujui' => null,
                'catatan_verifikasi' => 'Terverifikasi, stok kritis 50 kg.',
                'waktu_verifikasi' => '2026-11-08 13:45:00',
                'catatan_agen' => 'Mohon prioritas pengiriman segera.',
            ],

            // === 1 Pengajuan 'Diajukan' untuk demo verifikasi Admin ===
            [
                'nomor_pengajuan' => 'ARC-20261124-005',
                'id_agen' => $ag5?->id_agen,
                'id_verifikator' => null,
                'jumlah_kebutuhan_kg' => 1800.00,
                'stok_tersisa' => 120.00,
                'tanggal_dibutuhkan' => '2026-11-30',
                'periode' => '2026-11',
                'status' => 'Diajukan',
                'kuota_disetujui' => null,
                'catatan_verifikasi' => null,
                'waktu_verifikasi' => null,
                'catatan_agen' => 'Pengajuan baru untuk kebutuhan warga sekitar Lapadde.',
            ],
        ];

        foreach ($daftarPengajuan as $app) {
            if ($app['id_agen']) {
                RiceApplication::updateOrCreate(
                    ['nomor_pengajuan' => $app['nomor_pengajuan']],
                    $app
                );
            }
        }
    }
}
