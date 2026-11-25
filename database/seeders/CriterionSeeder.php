<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    public function run()
    {
        $kriteria = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Jumlah Kebutuhan Diajukan',
                'jenis_kriteria' => 'Benefit',
                'urutan_kepentingan' => 1,
                'bobot_roc' => 0.5208,
                'sumber_data' => 'pengajuan_beras.jumlah_kebutuhan_kg',
                'keterangan' => 'Volume kebutuhan beras SPHP (kg) yang diajukan agen dan telah diverifikasi.',
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Stok Beras Tersisa di Agen',
                'jenis_kriteria' => 'Cost',
                'urutan_kepentingan' => 2,
                'bobot_roc' => 0.2708,
                'sumber_data' => 'pengajuan_beras.stok_tersisa',
                'keterangan' => 'Sisa persediaan beras (kg) di toko agen saat mengajukan permohonan (semakin kecil semakin diprioritaskan).',
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Tingkat Penyerapan Periode Sebelumnya',
                'jenis_kriteria' => 'Benefit',
                'urutan_kepentingan' => 3,
                'bobot_roc' => 0.1458,
                'sumber_data' => '(SUM(penerimaan.jumlah_diterima) / pengajuan_beras.kuota_disetujui) * 100%',
                'keterangan' => 'Persentase realisasi penerimaan terhadap kuota yang disetujui pada periode sebelumnya.',
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Jumlah Pelanggan / Cakupan Layanan',
                'jenis_kriteria' => 'Benefit',
                'urutan_kepentingan' => 4,
                'bobot_roc' => 0.0625,
                'sumber_data' => 'agen.jumlah_pelanggan',
                'keterangan' => 'Estimasi jumlah pelanggan atau cakupan layanan rumah tangga toko agen resmi.',
            ],
        ];

        foreach ($kriteria as $item) {
            Criterion::updateOrCreate(
                ['kode_kriteria' => $item['kode_kriteria']],
                $item
            );
        }
    }
}
