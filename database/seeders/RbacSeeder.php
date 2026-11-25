<?php

namespace Database\Seeders;

use App\Models\HakAkses;
use App\Models\Peran;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run()
    {
        $peranAdmin = Peran::updateOrCreate(
            ['kode_peran' => 'admin'],
            [
                'nama_peran' => 'Admin',
                'deskripsi' => 'Petugas Perum BULOG Parepare dengan kendali penuh atas verifikasi pengajuan, perhitungan ROC-MOORA, distribusi, traceability, evaluasi CSAT, dan RBAC.',
                'status' => 'Aktif',
            ]
        );

        $peranAgen = Peran::updateOrCreate(
            ['kode_peran' => 'agen'],
            [
                'nama_peran' => 'Agen',
                'deskripsi' => 'Mitra toko resmi Perum BULOG Parepare yang dapat mengajukan kebutuhan beras, memantau kuota, mengonfirmasi penerimaan beserta dokumentasi & CSAT, serta melacak traceability.',
                'status' => 'Aktif',
            ]
        );

        $daftarHakAkses = [
            // Panel Admin
            ['kode_hak_akses' => 'admin.dashboard', 'nama_modul' => 'Dashboard Admin', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Ringkasan statistik operasional, stok gudang, distribusi, dan indeks CSAT.'],
            ['kode_hak_akses' => 'admin.agen', 'nama_modul' => 'Data Agen / Toko Resmi', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Mengelola profil mitra toko resmi, jumlah pelanggan (C4), dan status keaktifan.'],
            ['kode_hak_akses' => 'admin.batch', 'nama_modul' => 'Data Beras / Batch', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Mengelola stok beras dan nomor batch unik gudang BULOG Parepare.'],
            ['kode_hak_akses' => 'admin.pengajuan', 'nama_modul' => 'Verifikasi Pengajuan Kebutuhan', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Memeriksa, memverifikasi, atau menolak pengajuan kebutuhan beras dari agen.'],
            ['kode_hak_akses' => 'admin.spk_roc', 'nama_modul' => 'Peringkat Agen ROC', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Mengatur urutan kriteria dan menghitung bobot serta prioritas agen metode ROC.'],
            ['kode_hak_akses' => 'admin.spk_moora', 'nama_modul' => 'Rekomendasi Kuota MOORA', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Menghitung alokasi kuota beras MOORA dan menetapkan kuota akhir disetujui.'],
            ['kode_hak_akses' => 'admin.spk_detail', 'nama_modul' => 'Detail Rumus & Perhitungan ROC-MOORA', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Melihat transparansi penuh asal data mentah, rumus, normalisasi, dan konversi kuota.'],
            ['kode_hak_akses' => 'admin.distribusi', 'nama_modul' => 'Realisasi Distribusi Beras', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Mencatat surat jalan distribusi, memotong stok batch, dan menandatangani HMAC-SHA256.'],
            ['kode_hak_akses' => 'admin.traceability', 'nama_modul' => 'Traceability & Audit HMAC', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Melacak rantai pasok hulu-hilir dan memverifikasi integritas kriptografi HMAC-SHA256.'],
            ['kode_hak_akses' => 'admin.csat', 'nama_modul' => 'Evaluasi CSAT, Dokumentasi & PDF', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Memantau dokumentasi foto/video, ulasan CSAT agen, dan mengunduh laporan PDF resmi.'],
            ['kode_hak_akses' => 'admin.pengaturan', 'nama_modul' => 'Pengaturan Akun Pengguna', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Membuat akun baru, mengubah status aktif/nonaktif, dan reset kata sandi pengguna.'],
            ['kode_hak_akses' => 'admin.rbac', 'nama_modul' => 'Manajemen Role & Hak Akses (RBAC)', 'grup_modul' => 'Panel Admin', 'deskripsi' => 'Mengelola peran, matriks hak akses dinamis, serta memantau log penolakan akses 403.'],

            // Menu Agen
            ['kode_hak_akses' => 'agen.dashboard', 'nama_modul' => 'Dashboard Agen', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Ringkasan status pengajuan, pengiriman masuk, dan total penerimaan toko agen.'],
            ['kode_hak_akses' => 'agen.pengajuan', 'nama_modul' => 'Pengajuan Kebutuhan Beras', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Mengirim pengajuan kebutuhan beras dan memantau status verifikasi.'],
            ['kode_hak_akses' => 'agen.distribusi', 'nama_modul' => 'Kuota & Distribusi Agen', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Melihat kuota yang ditetapkan BULOG dan riwayat pengiriman ke toko.'],
            ['kode_hak_akses' => 'agen.penerimaan', 'nama_modul' => 'Konfirmasi Penerimaan, Dokumentasi & CSAT', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Mengunggah foto/video bukti, mengisi penilaian bintang CSAT, dan konfirmasi pesanan.'],
            ['kode_hak_akses' => 'agen.traceability', 'nama_modul' => 'Traceability Toko Agen', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Melacak asal usul batch beras dan segel HMAC-SHA256 khusus milik toko sendiri.'],
            ['kode_hak_akses' => 'agen.csat', 'nama_modul' => 'Riwayat CSAT & Dokumentasi', 'grup_modul' => 'Menu Agen', 'deskripsi' => 'Melihat riwayat penilaian layanan CSAT dan dokumentasi pesanan yang telah dikirim.'],
        ];

        $adminIds = [];
        $agenIds = [];

        foreach ($daftarHakAkses as $item) {
            $hak = HakAkses::updateOrCreate(
                ['kode_hak_akses' => $item['kode_hak_akses']],
                $item
            );

            if ($item['grup_modul'] === 'Panel Admin') {
                $adminIds[] = $hak->id_hak_akses;
            } else {
                $agenIds[] = $hak->id_hak_akses;
            }
        }

        $peranAdmin->hakAkses()->sync($adminIds);
        $peranAgen->hakAkses()->sync($agenIds);
    }
}

