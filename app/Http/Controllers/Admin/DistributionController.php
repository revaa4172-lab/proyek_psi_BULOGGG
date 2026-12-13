<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Distribution;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Services\IntegrityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    public function index(Request $request)
    {
        $query = Distribution::with(['agen', 'batchBeras', 'pengajuan', 'penerimaan', 'dokumentasi', 'csat']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('id_agen')) {
            $query->where('id_agen', $request->id_agen);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_distribusi', 'like', "%{$search}%")
                    ->orWhere('nama_supir', 'like', "%{$search}%")
                    ->orWhere('plat_kendaraan', 'like', "%{$search}%")
                    ->orWhereHas('agen', function ($aq) use ($search) {
                        $aq->where('nama_toko', 'like', "%{$search}%");
                    });
            });
        }

        $distributions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $totalDistributions = Distribution::count();
        $inTransitCount = Distribution::where('status', 'Dikirim')->count();
        $deliveredCount = Distribution::whereIn('status', ['Diterima', 'Diterima sebagian'])->count();
        $totalQuantityKg = (float) Distribution::where('status', '!=', 'Ditolak')->sum('jumlah_kg');

        $agents = Agent::where('status', 'Aktif')->orderBy('nama_toko')->get();
        $batches = RiceBatch::where('stok_tersisa', '>', 0)->where('status', 'Aktif')->orderBy('kode_batch')->get();
        $approvedApplications = RiceApplication::with('agen')
            ->where('status', 'Disetujui')
            ->where('kuota_disetujui', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.distributions.index', compact(
            'distributions',
            'totalDistributions',
            'inTransitCount',
            'deliveredCount',
            'totalQuantityKg',
            'agents',
            'batches',
            'approvedApplications'
        ));
    }

    public function create()
    {
        $agents = Agent::where('status', 'Aktif')->orderBy('nama_toko')->get();
        $batches = RiceBatch::where('stok_tersisa', '>', 0)->where('status', 'Aktif')->orderBy('kode_batch')->get();
        $approvedApplications = RiceApplication::with('agen')
            ->where('status', 'Disetujui')
            ->where('kuota_disetujui', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.distributions.create', compact('agents', 'batches', 'approvedApplications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengajuan' => 'required|exists:pengajuan_beras,id_pengajuan',
            'id_batch' => 'required|exists:batch_beras,id_batch',
            'jumlah_kg' => 'required|numeric|min:10',
            'tanggal_berangkat' => 'required|date',
            'nama_supir' => 'required|string|max:100',
            'plat_kendaraan' => 'required|string|max:30',
            'catatan' => 'nullable|string|max:500',
        ], [
            'id_pengajuan.required' => 'Permohonan pengajuan agen wajib dipilih.',
            'id_batch.required' => 'Batch beras gudang wajib dipilih.',
            'jumlah_kg.required' => 'Kuantitas distribusi wajib diisi.',
            'jumlah_kg.min' => 'Kuantitas distribusi minimal 10 kg.',
            'tanggal_berangkat.required' => 'Tanggal berangkat wajib diisi.',
            'nama_supir.required' => 'Nama supir wajib diisi.',
            'plat_kendaraan.required' => 'Nomor plat kendaraan wajib diisi.',
        ]);

        $pengajuan = RiceApplication::findOrFail($validated['id_pengajuan']);
        if ($pengajuan->status !== 'Disetujui') {
            return redirect()->back()->withInput()->with('error', 'Distribusi hanya dapat dicatat untuk pengajuan berstatus Disetujui.');
        }

        $sudahDikirim = (float) Distribution::where('id_pengajuan', $pengajuan->id_pengajuan)
            ->where('status', '!=', 'Ditolak')
            ->sum('jumlah_kg');
        $sisaKuota = (float) $pengajuan->kuota_disetujui - $sudahDikirim;

        if ((float) $validated['jumlah_kg'] > $sisaKuota) {
            return redirect()->back()->withInput()->with(
                'error',
                'Kuantitas kirim (' . number_format($validated['jumlah_kg'], 0, ',', '.') . ' kg) melebihi sisa kuota disetujui (' . number_format($sisaKuota, 0, ',', '.') . ' kg).'
            );
        }

        $batch = RiceBatch::findOrFail($validated['id_batch']);
        if ((float) $validated['jumlah_kg'] > (float) $batch->stok_tersisa) {
            return redirect()->back()->withInput()->with(
                'error',
                "Stok pada batch {$batch->kode_batch} tidak mencukupi (Tersedia: " . number_format($batch->stok_tersisa, 0, ',', '.') . ' kg).'
            );
        }

        DB::transaction(function () use ($validated, $pengajuan, $batch) {
            $prefix = date('Ym');
            $urut = Distribution::where('kode_distribusi', 'like', "DST-{$prefix}-%")->count() + 1;
            do {
                $kode = sprintf('DST-%s-%03d', $prefix, $urut);
                $urut++;
            } while (Distribution::where('kode_distribusi', $kode)->exists());

            $distribution = new Distribution();
            $distribution->kode_distribusi = $kode;
            $distribution->id_pengajuan = $pengajuan->id_pengajuan;
            $distribution->id_agen = $pengajuan->id_agen;
            $distribution->id_batch = $batch->id_batch;
            $distribution->id_petugas = Auth::id();
            $distribution->jumlah_kg = (float) $validated['jumlah_kg'];
            $distribution->tanggal_berangkat = $validated['tanggal_berangkat'];
            $distribution->tanggal_distribusi = $validated['tanggal_berangkat'];
            // Status awal distribusi baru selalu 'Dikirim' sampai agen mengonfirmasi dokumentasi & CSAT
            $distribution->status = 'Dikirim';
            $distribution->nama_supir = $validated['nama_supir'];
            $distribution->plat_kendaraan = strtoupper($validated['plat_kendaraan']);
            $distribution->catatan = $validated['catatan'] ?? 'Pengiriman beras SPHP dari Gudang Perum BULOG Parepare.';
            $distribution->tandatanganiRecord();
            $distribution->save();

            $batch->kurangiStok((float) $validated['jumlah_kg']);
        });

        return redirect()->route('admin.distributions.index')
            ->with('success', 'Data distribusi dan surat jalan berhasil dicatat.');
    }

    public function show($id)
    {
        $distribution = Distribution::with(['agen', 'batchBeras', 'pengajuan', 'penerimaan.pengonfirmasi', 'dokumentasi', 'csat', 'petugas'])->findOrFail($id);
        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('admin.distributions.show', compact('distribution', 'audit'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Dikirim,Diterima,Diterima sebagian,Ditolak',
            'catatan' => 'nullable|string',
        ]);

        $distribution = Distribution::findOrFail($id);
        $statusLama = $distribution->status;
        $distribution->status = $validated['status'];

        if ($request->filled('catatan')) {
            $distribution->catatan = trim($distribution->catatan . ' | ' . $validated['catatan'], ' |');
        }

        $distribution->tandatanganiRecord();
        $distribution->save();

        return redirect()->back()->with('success', "Status distribusi berhasil diperbarui dari '{$statusLama}' menjadi '{$distribution->status}'.");
    }

    /**
     * Cetak / Unduh PDF Surat Jalan Supir resmi Perum BULOG Kantor Cabang Parepare.
     */
    public function suratJalanPdf($id)
    {
        $distribution = Distribution::with(['agen', 'batchBeras', 'pengajuan', 'petugas'])
            ->findOrFail($id);

        $hasGd = function_exists('imagecreatefrompng');
        $logoPngPath = public_path('assets/images/bulog-logo.png');
        $logoJpgPath = public_path('assets/images/bulog-logo-pdf.jpg');
        $logoBase64 = null;

        if ($hasGd && file_exists($logoPngPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPngPath));
        } elseif (file_exists($logoJpgPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoJpgPath));
        }

        $data = [
            'distribution' => $distribution,
            'logoBase64' => $logoBase64,
            'dicetakOleh' => auth()->user()->nama_lengkap ?? 'Petugas Gudang BULOG Parepare',
            'waktuCetak' => now()->translatedFormat('d F Y, H:i') . ' WITA',
        ];

        $pdf = Pdf::loadView('admin.distributions.surat-jalan-pdf', $data)
            ->setPaper('a4', 'portrait');

        $kodeAman = preg_replace('/[^A-Za-z0-9\-_]/', '', (string) $distribution->kode_distribusi) ?: $distribution->id_distribusi;
        $namaFile = "Surat-Jalan-{$kodeAman}.pdf";

        return $pdf->stream($namaFile);
    }
}
