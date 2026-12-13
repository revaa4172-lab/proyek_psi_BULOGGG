<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use App\Models\DokumentasiPesanan;
use App\Models\Receipt;
use App\Services\IntegrityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    public function index()
    {
        $agent = Auth::user()->agen;

        $distQuery = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'agen'])
            ->orderBy('created_at', 'desc');
        $receiptQuery = Receipt::query();

        if ($agent) {
            $distQuery->where('id_agen', $agent->id_agen);
            $receiptQuery->where('id_agen', $agent->id_agen);
        }

        $allDistributions = $distQuery->get();

        // Pesanan tetap berada di daftar menunggu konfirmasi sampai penerimaan (tanggal_terima), dokumentasi, & CSAT benar-benar terisi
        $pendingReceipts = $allDistributions->filter(fn ($item) => $item->status !== 'Ditolak' && !$item->sudahDikonfirmasiLengkap());
        $completedReceipts = $allDistributions->filter(fn ($item) => $item->sudahDikonfirmasiLengkap());

        $totalReceivedKg = (float) $receiptQuery->sum('jumlah_diterima');

        return view('agent.receipts.index', compact(
            'agent',
            'pendingReceipts',
            'completedReceipts',
            'totalReceivedKg'
        ));
    }

    public function show($distributionId)
    {
        $agent = Auth::user()->agen;
        $query = Distribution::with(['batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat', 'petugas', 'agen']);
        if ($agent) {
            $query->where('id_agen', $agent->id_agen);
        }
        $distribution = $query->findOrFail($distributionId);

        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('agent.receipts.show', compact('distribution', 'audit'));
    }

    /**
     * Gatekeeping Terpadu Gaya Shopee:
     * Agen WAJIB mengisi Dokumentasi Pesanan (foto/video + keterangan) dan Kuesioner CSAT (4 rating bintang)
     * SEBELUM konfirmasi penerimaan diselesaikan dalam satu DB::transaction().
     */
    public function confirm(Request $request, $distributionId)
    {
        $agent = Auth::user()->agen;
        $query = Distribution::with(['penerimaan', 'dokumentasi', 'csat']);
        if ($agent) {
            $query->where('id_agen', $agent->id_agen);
        }
        $distribution = $query->findOrFail($distributionId);
        $targetIdAgen = $agent ? $agent->id_agen : $distribution->id_agen;

        if ($distribution->status === 'Ditolak') {
            return redirect()->route('agent.receipts.index')
                ->with('error', 'Pesanan distribusi berstatus Ditolak tidak dapat dikonfirmasi.');
        }

        if ($distribution->sudahDikonfirmasiLengkap()) {
            return redirect()->route('agent.receipts.index')
                ->with('info', 'Pesanan distribusi ini sudah pernah dikonfirmasi lengkap beserta dokumentasi dan penilaian CSAT.');
        }

        $validated = $request->validate([
            // Bagian 1: Dokumentasi Pesanan (Wajib)
            'file_bukti' => 'required|file|mimes:jpg,jpeg,png,mp4|max:20480',
            'keterangan_dokumentasi' => 'required|string|min:5|max:1000',

            // Bagian 2: Penilaian Layanan CSAT (Wajib 4 Aspek)
            'skor_ketepatan_waktu' => 'required|integer|between:1,5',
            'skor_kesesuaian_jumlah' => 'required|integer|between:1,5',
            'skor_kondisi_beras' => 'required|integer|between:1,5',
            'skor_kemudahan' => 'required|integer|between:1,5',
            'ulasan' => 'nullable|string|max:1000',

            // Bagian 3: Konfirmasi Penerimaan
            'tanggal_terima' => 'required|date',
            'jumlah_diterima' => 'required|numeric|min:1|max:' . ($distribution->jumlah_kg * 1.5),
            'status' => 'required|in:Diterima,Diterima sebagian',
            'catatan' => 'nullable|string|max:500',
        ], [
            'file_bukti.required' => 'Foto atau video dokumentasi pesanan wajib diunggah sebelum konfirmasi pesanan.',
            'file_bukti.mimes' => 'Format file dokumentasi harus berupa JPG, PNG, atau MP4.',
            'file_bukti.max' => 'Ukuran maksimal file dokumentasi adalah 20 MB.',
            'keterangan_dokumentasi.required' => 'Keterangan dokumentasi pesanan wajib diisi.',
            'keterangan_dokumentasi.min' => 'Keterangan dokumentasi minimal terdiri dari 5 karakter.',
            'skor_ketepatan_waktu.required' => 'Rating bintang Ketepatan Waktu Pengiriman wajib diisi.',
            'skor_kesesuaian_jumlah.required' => 'Rating bintang Kesesuaian Jumlah Beras wajib diisi.',
            'skor_kondisi_beras.required' => 'Rating bintang Kondisi/Kualitas Beras wajib diisi.',
            'skor_kemudahan.required' => 'Rating bintang Kemudahan Proses Distribusi wajib diisi.',
            'tanggal_terima.required' => 'Tanggal dan waktu penerimaan wajib diisi.',
            'jumlah_diterima.required' => 'Jumlah beras diterima (kg) wajib diisi.',
            'status.required' => 'Status penerimaan wajib dipilih.',
            'status.in' => 'Status penerimaan harus Diterima atau Diterima sebagian.',
        ]);

        // Simpan file ke storage/app/public/dokumentasi_pesanan/
        $file = $request->file('file_bukti');
        $ext = strtolower($file->getClientOriginalExtension());
        $tipeMedia = $ext === 'mp4' ? 'video' : 'foto';
        $namaFile = $distribution->kode_distribusi . '_' . time() . '.' . $ext;
        $pathBukti = $file->storeAs('dokumentasi_pesanan', $namaFile, 'public');

        $skorRataRata = CsatQuestionnaire::hitungRataRata(
            (int) $validated['skor_ketepatan_waktu'],
            (int) $validated['skor_kesesuaian_jumlah'],
            (int) $validated['skor_kondisi_beras'],
            (int) $validated['skor_kemudahan']
        );

        DB::transaction(function () use ($validated, $distribution, $targetIdAgen, $pathBukti, $tipeMedia, $skorRataRata) {
            // 1. Simpan Dokumentasi Pesanan terlebih dahulu
            DokumentasiPesanan::updateOrCreate(
                ['id_distribusi' => $distribution->id_distribusi],
                [
                    'id_agen' => $targetIdAgen,
                    'file_bukti' => $pathBukti,
                    'tipe_media' => $tipeMedia,
                    'keterangan_dokumentasi' => $validated['keterangan_dokumentasi'],
                    'waktu_upload' => now(),
                ]
            );

            // 2. Simpan Kuesioner CSAT kedua (terisolasi dari ROC-MOORA)
            CsatQuestionnaire::updateOrCreate(
                ['id_distribusi' => $distribution->id_distribusi],
                [
                    'id_agen' => $targetIdAgen,
                    'skor_ketepatan_waktu' => (int) $validated['skor_ketepatan_waktu'],
                    'skor_kesesuaian_jumlah' => (int) $validated['skor_kesesuaian_jumlah'],
                    'skor_kondisi_beras' => (int) $validated['skor_kondisi_beras'],
                    'skor_kemudahan' => (int) $validated['skor_kemudahan'],
                    'skor_rata_rata' => $skorRataRata,
                    'ulasan' => $validated['ulasan'] ?? null,
                    'tanggal_isi' => now(),
                ]
            );

            // 3. Simpan Penerimaan & tanda tangani HMAC-SHA256
            $penerimaan = Receipt::updateOrCreate(
                ['id_distribusi' => $distribution->id_distribusi],
                [
                    'id_agen' => $targetIdAgen,
                    'id_pengonfirmasi' => Auth::id(),
                    'tanggal_terima' => $validated['tanggal_terima'],
                    'jumlah_diterima' => (float) $validated['jumlah_diterima'],
                    'status' => $validated['status'],
                    'catatan' => $validated['catatan'] ?? $validated['keterangan_dokumentasi'],
                ]
            );
            $penerimaan->tandatanganiRecord();
            $penerimaan->save();

            // 4. Perbarui status Distribusi dan hitung ulang HMAC-SHA256 distribusi
            $distribution->status = $validated['status'];
            $distribution->tandatanganiRecord();
            $distribution->save();
        });

        return redirect()->route('agent.receipts.index')->with(
            'success',
            "Konfirmasi pesanan {$distribution->kode_distribusi} berhasil diselesaikan! Dokumentasi pesanan dan penilaian CSAT (" . number_format($skorRataRata, 2, ',', '.') . "/5,00) telah tersimpan."
        );
    }
}
