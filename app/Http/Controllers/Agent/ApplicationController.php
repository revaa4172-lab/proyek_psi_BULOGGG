<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\RiceApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agen;

        $query = RiceApplication::with(['agen', 'distribusi.penerimaan', 'distribusi.dokumentasi', 'distribusi.csat']);
        if ($agent) {
            $query->where('id_agen', $agent->id_agen);
        }

        if ($request->filled('search')) {
            $query->where('nomor_pengajuan', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status') && in_array($request->status, ['Diajukan', 'Diverifikasi', 'Disetujui', 'Ditolak'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('agent.applications.index', compact('applications', 'agent'));
    }

    /**
     * Hasilkan nomor pengajuan unik dengan format ARC-YYYYMMDD-XXX.
     */
    protected function generateNomorPengajuan(): string
    {
        $dateStr = date('Ymd');
        $seq = RiceApplication::where('nomor_pengajuan', 'like', "ARC-{$dateStr}-%")->count() + 1;

        do {
            $kode = sprintf('ARC-%s-%03d', $dateStr, $seq);
            $seq++;
        } while (RiceApplication::where('nomor_pengajuan', $kode)->exists());

        return $kode;
    }

    public function create()
    {
        $user = Auth::user();
        $agent = $user->agen;
        $daftarAgen = $agent ? collect([]) : Agent::where('status', 'Aktif')->orderBy('nama_toko')->get();

        $currentPeriod = date('Y-m');
        $periodDisplay = \Carbon\Carbon::now()->translatedFormat('F Y');

        // Batasi hanya jika masih ada pengajuan berstatus 'Diajukan' yang belum diverifikasi Admin (untuk akun Agen).
        $pendingApplication = $agent
            ? RiceApplication::where('id_agen', $agent->id_agen)
                ->where('status', 'Diajukan')
                ->latest()
                ->first()
            : null;

        $suggestedCode = $this->generateNomorPengajuan();

        return view('agent.applications.create', compact(
            'agent',
            'daftarAgen',
            'suggestedCode',
            'currentPeriod',
            'periodDisplay',
            'pendingApplication'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agen;

        if (!$agent) {
            $request->validate([
                'id_agen' => 'required|exists:agen,id_agen',
            ], [
                'id_agen.required' => 'Silakan pilih agen / toko tujuan pengajuan.',
                'id_agen.exists' => 'Data agen yang dipilih tidak ditemukan.',
            ]);
            $agent = Agent::findOrFail((int) $request->input('id_agen'));
        }

        // Batasi hanya jika masih ada pengajuan berstatus 'Diajukan' yang belum diverifikasi Admin
        $existingPending = RiceApplication::where('id_agen', $agent->id_agen)
            ->where('status', 'Diajukan')
            ->latest()
            ->first();

        if ($existingPending) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Anda masih memiliki pengajuan berstatus 'Diajukan' ({$existingPending->nomor_pengajuan} - Periode {$existingPending->periode}) yang belum diverifikasi Admin BULOG. Mohon tunggu verifikasi selesai sebelum mengirim pengajuan baru.");
        }

        $validated = $request->validate([
            'periode' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'jumlah_kebutuhan_kg' => 'required|numeric|min:1',
            'stok_tersisa' => 'required|numeric|min:0',
            'tanggal_dibutuhkan' => 'nullable|date',
            'catatan_agen' => 'nullable|string|max:1000',
        ], [
            'periode.required' => 'Periode pengajuan wajib dipilih.',
            'periode.regex' => 'Format periode tidak valid (gunakan format Bulan/Tahun YYYY-MM).',
            'jumlah_kebutuhan_kg.required' => 'Jumlah kebutuhan beras wajib diisi.',
            'jumlah_kebutuhan_kg.min' => 'Jumlah kebutuhan beras harus lebih dari nol (angka positif).',
            'stok_tersisa.required' => 'Stok beras tersisa di toko wajib diisi.',
            'stok_tersisa.min' => 'Stok tersisa tidak boleh bernilai negatif.',
        ]);

        $appNumber = $this->generateNomorPengajuan();

        $application = RiceApplication::create([
            'nomor_pengajuan' => $appNumber,
            'id_agen' => $agent->id_agen,
            'jumlah_kebutuhan_kg' => $validated['jumlah_kebutuhan_kg'],
            'stok_tersisa' => $validated['stok_tersisa'],
            'tanggal_dibutuhkan' => $validated['tanggal_dibutuhkan'] ?? date('Y-m-d', strtotime('+3 days')),
            'periode' => $validated['periode'],
            'status' => 'Diajukan',
            'catatan_agen' => $validated['catatan_agen'] ?? null,
        ]);

        return redirect()->route('agent.applications.index')
            ->with('success', "Pengajuan kebutuhan beras nomor {$application->nomor_pengajuan} untuk periode {$application->periode} berhasil dikirim (Status: Diajukan) dan menunggu verifikasi Admin BULOG.");
    }

    public function show($id)
    {
        $user = Auth::user();
        $agent = $user->agen;

        $application = RiceApplication::with([
            'agen',
            'verifikator',
            'distribusi.batchBeras',
            'distribusi.penerimaan',
            'distribusi.dokumentasi',
            'distribusi.csat',
        ])->findOrFail($id);

        // Jika akun terhubung sebagai Agen spesifik, batasi hanya ke pengajuan miliknya.
        // Jika akses lintas-modul via RBAC (misal Admin dengan izin agen.pengajuan), izinkan melihat detail.
        if ($agent && (int) $application->id_agen !== (int) $agent->id_agen) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan agen lain.');
        }

        return view('agent.applications.show', compact('application'));
    }
}
