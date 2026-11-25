<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\DokumentasiPesanan;
use App\Models\Receipt;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DistributionTraceabilitySeeder extends Seeder
{
    /**
     * Buat file gambar JPEG sampel nyata untuk dokumentasi pesanan di storage/app/public/dokumentasi_pesanan/
     * Menggunakan format JPEG agar kompatibel penuh di browser maupun DomPDF (dengan atau tanpa ekstensi PHP GD).
     */
    protected function buatGambarSampel(string $namaFile, string $judul, string $subjudul): string
    {
        $folder = storage_path('app/public/dokumentasi_pesanan');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = preg_replace('/\.png$/i', '.jpg', $namaFile);
        $fullPath = $folder . DIRECTORY_SEPARATOR . $namaFile;

        if (function_exists('imagecreatetruecolor') && function_exists('imagejpeg')) {
            $img = imagecreatetruecolor(640, 420);
            $bg = imagecolorallocate($img, 24, 119, 242);
            $card = imagecolorallocate($img, 255, 255, 255);
            $navy = imagecolorallocate($img, 12, 43, 84);
            $green = imagecolorallocate($img, 22, 163, 74);
            $gray = imagecolorallocate($img, 100, 116, 139);
            $amber = imagecolorallocate($img, 245, 158, 11);

            imagefilledrectangle($img, 0, 0, 640, 420, $bg);
            imagefilledrectangle($img, 28, 28, 612, 392, $card);
            imagefilledrectangle($img, 28, 28, 612, 92, $navy);

            imagestring($img, 5, 48, 50, 'PERUM BULOG PAREPARE - BUKTI DOKUMENTASI', $card);
            imagestring($img, 5, 48, 125, $judul, $navy);
            imagestring($img, 4, 48, 160, $subjudul, $gray);

            for ($i = 0; $i < 4; $i++) {
                $x = 60 + ($i * 130);
                imagefilledrectangle($img, $x, 210, $x + 105, 320, $amber);
                imagerectangle($img, $x, 210, $x + 105, 320, $navy);
                imagestring($img, 4, $x + 25, 255, 'SPHP', $navy);
                imagestring($img, 3, $x + 28, 280, 'BULOG', $navy);
            }

            imagestring($img, 3, 48, 350, 'Status: Terverifikasi & Tersimpan di Storage Publik Laravel', $green);

            imagejpeg($img, $fullPath, 90);
            imagedestroy($img);
        } elseif (!File::exists($fullPath)) {
            // Minimal valid baseline JPEG (kompatibel penuh di browser & DomPDF tanpa GD)
            $jpeg = base64_decode(
                '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/' .
                '2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAAgACADASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/' .
                'xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAB8f/9k='
            );
            file_put_contents($fullPath, $jpeg);
        }

        return 'dokumentasi_pesanan/' . $namaFile;
    }

    public function run()
    {
        $admin = User::where('peran', 'Admin')->first();

        $ag1 = Agent::where('kode_agen', 'AG-001')->first();
        $ag2 = Agent::where('kode_agen', 'AG-002')->first();
        $ag3 = Agent::where('kode_agen', 'AG-003')->first();
        $ag4 = Agent::where('kode_agen', 'AG-004')->first();

        $b1 = RiceBatch::where('kode_batch', 'BTH-2026-036')->first();
        $b2 = RiceBatch::where('kode_batch', 'BTH-2026-038')->first();
        $b3 = RiceBatch::where('kode_batch', 'BTH-2026-039')->first();
        $b4 = RiceBatch::where('kode_batch', 'BTH-2026-041')->first();

        $app1 = RiceApplication::where('nomor_pengajuan', 'ARC-20261005-001')->first();
        $app2 = RiceApplication::where('nomor_pengajuan', 'ARC-20261006-002')->first();
        $app3 = RiceApplication::where('nomor_pengajuan', 'ARC-20261007-003')->first();
        $app4 = RiceApplication::where('nomor_pengajuan', 'ARC-20261008-004')->first();

        // Data historis periode 2026-10 (Menghasilkan C3 riil: AG-001=95%, AG-002=92%, AG-003=85%, AG-004=80%)
        $historis = [
            [
                'kode' => 'DST-202610-001',
                'agen' => $ag1,
                'batch' => $b1,
                'app' => $app1,
                'kirim' => 1900.00,
                'terima' => 1900.00, // 1900 / 2000 = 95,00%
                'status' => 'Diterima',
                'supir' => 'Rudi Hartono',
                'plat' => 'DP 8234 AE',
                'tgl' => '2026-10-12',
                'foto' => 'bukti_DST-202610-001.png',
                'ket_dok' => 'Beras SPHP 5kg diterima sebanyak 1.900 kg (380 karung) dalam kondisi segel utuh dan bersih di Toko Sumber Rezeki.',
                'csat' => [5, 5, 5, 5, 'Pengiriman sangat tepat waktu dan kondisi kemasan beras SPHP sangat prima.'],
            ],
            [
                'kode' => 'DST-202610-002',
                'agen' => $ag2,
                'batch' => $b2,
                'app' => $app2,
                'kirim' => 1380.00,
                'terima' => 1380.00, // 1380 / 1500 = 92,00%
                'status' => 'Diterima',
                'supir' => 'Baharuddin',
                'plat' => 'DP 8911 AD',
                'tgl' => '2026-10-14',
                'foto' => 'bukti_DST-202610-002.png',
                'ket_dok' => 'Seluruh muatan 1.380 kg telah ditimbang ulang bersama supir armada dan disimpan rapi di gudang Agen Sejahtera.',
                'csat' => [4, 5, 5, 5, 'Petugas ramah, kemasan bersih dan tidak ada karung yang robek.'],
            ],
            [
                'kode' => 'DST-202610-003',
                'agen' => $ag3,
                'batch' => $b3,
                'app' => $app3,
                'kirim' => 1020.00,
                'terima' => 1020.00, // 1020 / 1200 = 85,00%
                'status' => 'Diterima sebagian',
                'supir' => 'Mansyur',
                'plat' => 'DP 8401 AC',
                'tgl' => '2026-10-16',
                'foto' => 'bukti_DST-202610-003.png',
                'ket_dok' => 'Diterima sebagian 1.020 kg sesuai berita acara pengiriman tahap pertama ke Toko Makmur Soreang.',
                'csat' => [4, 4, 5, 4, 'Kualitas beras premium sangat bagus, proses bongkar muat berjalan lancar.'],
            ],
            [
                'kode' => 'DST-202610-004',
                'agen' => $ag4,
                'batch' => $b1,
                'app' => $app4,
                'kirim' => 800.00,
                'terima' => 800.00, // 800 / 1000 = 80,00%
                'status' => 'Diterima',
                'supir' => 'Ahmad S.',
                'plat' => 'DP 8122 AB',
                'tgl' => '2026-10-18',
                'foto' => 'bukti_DST-202610-004.png',
                'ket_dok' => 'Beras 800 kg (160 karung 5kg) diterima lengkap dan tersegel rapi oleh pemilik Toko Harapan.',
                'csat' => [5, 5, 4, 5, 'Pelayanan Perum BULOG Parepare semakin responsif dan transparan.'],
            ],
        ];

        foreach ($historis as $h) {
            if (!$h['agen'] || !$h['batch']) {
                continue;
            }

            $dist = Distribution::updateOrCreate(
                ['kode_distribusi' => $h['kode']],
                [
                    'id_pengajuan' => $h['app']?->id_pengajuan,
                    'id_agen' => $h['agen']->id_agen,
                    'id_batch' => $h['batch']->id_batch,
                    'id_petugas' => $admin?->id_pengguna,
                    'jumlah_kg' => $h['kirim'],
                    'tanggal_berangkat' => $h['tgl'],
                    'tanggal_distribusi' => $h['tgl'],
                    'status' => $h['status'],
                    'nama_supir' => $h['supir'],
                    'plat_kendaraan' => $h['plat'],
                    'catatan' => 'Penyaluran beras SPHP periode Oktober 2026.',
                ]
            );
            $dist->tandatanganiRecord();
            $dist->save();

            // Buat foto dokumentasi sampel
            $pathFoto = $this->buatGambarSampel(
                $h['foto'],
                $h['kode'] . ' - ' . $h['agen']->nama_toko,
                'Batch: ' . $h['batch']->kode_batch . ' | Jumlah: ' . number_format($h['terima'], 0, ',', '.') . ' kg'
            );

            DokumentasiPesanan::updateOrCreate(
                ['id_distribusi' => $dist->id_distribusi],
                [
                    'id_agen' => $h['agen']->id_agen,
                    'file_bukti' => $pathFoto,
                    'tipe_media' => 'foto',
                    'keterangan_dokumentasi' => $h['ket_dok'],
                    'waktu_upload' => $h['tgl'] . ' 15:20:00',
                ]
            );

            $rata = CsatQuestionnaire::hitungRataRata($h['csat'][0], $h['csat'][1], $h['csat'][2], $h['csat'][3]);
            CsatQuestionnaire::updateOrCreate(
                ['id_distribusi' => $dist->id_distribusi],
                [
                    'id_agen' => $h['agen']->id_agen,
                    'skor_ketepatan_waktu' => $h['csat'][0],
                    'skor_kesesuaian_jumlah' => $h['csat'][1],
                    'skor_kondisi_beras' => $h['csat'][2],
                    'skor_kemudahan' => $h['csat'][3],
                    'skor_rata_rata' => $rata,
                    'ulasan' => $h['csat'][4],
                    'tanggal_isi' => $h['tgl'] . ' 15:25:00',
                ]
            );

            $penerimaan = Receipt::updateOrCreate(
                ['id_distribusi' => $dist->id_distribusi],
                [
                    'id_agen' => $h['agen']->id_agen,
                    'id_pengonfirmasi' => $h['agen']->id_pengguna,
                    'tanggal_terima' => $h['tgl'] . ' 15:30:00',
                    'jumlah_diterima' => $h['terima'],
                    'status' => $h['status'] === 'Diterima sebagian' ? 'Diterima sebagian' : 'Diterima',
                    'catatan' => $h['ket_dok'],
                ]
            );
            $penerimaan->tandatanganiRecord();
            $penerimaan->save();
        }

        // 1 Distribusi aktif berstatus 'Dikirim' untuk Toko Sumber Rezeki (AG-001) agar bisa langsung diuji alur Dokumentasi + CSAT gaya Shopee!
        if ($ag1 && $b4) {
            $distAktif = Distribution::updateOrCreate(
                ['kode_distribusi' => 'DST-202611-001'],
                [
                    'id_pengajuan' => $app1?->id_pengajuan,
                    'id_agen' => $ag1->id_agen,
                    'id_batch' => $b4->id_batch,
                    'id_petugas' => $admin?->id_pengguna,
                    'jumlah_kg' => 1000.00,
                    'tanggal_berangkat' => '2026-11-24',
                    'tanggal_distribusi' => '2026-11-24',
                    'status' => 'Dikirim',
                    'nama_supir' => 'Rudi Hartono',
                    'plat_kendaraan' => 'DP 8234 AE',
                    'catatan' => 'Pengiriman beras SPHP 5kg sedang menuju Toko Sumber Rezeki (siap dikonfirmasi agen).',
                ]
            );
            $distAktif->tandatanganiRecord();
            $distAktif->save();
        }
    }
}
