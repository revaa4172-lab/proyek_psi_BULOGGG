<?php

namespace Database\Seeders;

use App\Models\RiceBatch;
use Illuminate\Database\Seeder;

class RiceBatchSeeder extends Seeder
{
    public function run()
    {
        // Total stok_tersisa = 1200 + 1500 + 1300 + 1800 = 5.800 kg (dibawah total kebutuhan 7.000 kg agar alokasi proporsional & redistribusi MOORA terlihat jelas)
        $batches = [
            [
                'kode_batch' => 'BTH-2026-036',
                'nama_produk' => 'Beras SPHP Medium 5kg',
                'jenis_beras' => 'Medium SPHP',
                'sumber_pemasok' => 'Mitra Pengadaan Petani Sidrap - BULOG Parepare',
                'kadar_air_persen' => 13.40,
                'mutu_kualitas' => 'Standar SNI Medium BULOG',
                'stok_awal' => 4000.00,
                'stok_tersisa' => 1200.00,
                'tanggal_masuk' => '2026-10-10',
                'status' => 'Aktif',
                'keterangan' => 'Pasokan Pengadaan Tahap I Gudang BULOG Parepare',
            ],
            [
                'kode_batch' => 'BTH-2026-038',
                'nama_produk' => 'Beras SPHP Medium 5kg',
                'jenis_beras' => 'Medium SPHP',
                'sumber_pemasok' => 'Mitra Pengadaan Petani Pinrang - BULOG Parepare',
                'kadar_air_persen' => 13.20,
                'mutu_kualitas' => 'Standar SNI Medium BULOG',
                'stok_awal' => 4500.00,
                'stok_tersisa' => 1500.00,
                'tanggal_masuk' => '2026-10-18',
                'status' => 'Aktif',
                'keterangan' => 'Pasokan Pengadaan Tahap II Gudang BULOG Soreang',
            ],
            [
                'kode_batch' => 'BTH-2026-039',
                'nama_produk' => 'Beras SPHP Premium 10kg',
                'jenis_beras' => 'Premium SPHP',
                'sumber_pemasok' => 'Mitra Pengadaan Petani Barru - BULOG Parepare',
                'kadar_air_persen' => 13.10,
                'mutu_kualitas' => 'Standar SNI Premium BULOG',
                'stok_awal' => 3500.00,
                'stok_tersisa' => 1300.00,
                'tanggal_masuk' => '2026-10-25',
                'status' => 'Aktif',
                'keterangan' => 'Kemasan Premium SPHP 10kg Gudang Parepare',
            ],
            [
                'kode_batch' => 'BTH-2026-041',
                'nama_produk' => 'Beras SPHP Medium 5kg',
                'jenis_beras' => 'Medium SPHP',
                'sumber_pemasok' => 'Mitra Pengadaan Wilayah Ajatappareng',
                'kadar_air_persen' => 13.50,
                'mutu_kualitas' => 'Standar SNI Medium BULOG',
                'stok_awal' => 5000.00,
                'stok_tersisa' => 1800.00,
                'tanggal_masuk' => '2026-11-01',
                'status' => 'Aktif',
                'keterangan' => 'Pasokan Reguler Bulan November 2026',
            ],
        ];

        foreach ($batches as $batch) {
            RiceBatch::updateOrCreate(
                ['kode_batch' => $batch['kode_batch']],
                $batch
            );
        }
    }
}
