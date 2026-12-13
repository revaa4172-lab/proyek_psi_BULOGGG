<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiceApplication;
use App\Services\CriteriaDataCollectorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiceApplicationController extends Controller
{
    protected CriteriaDataCollectorService $criteriaCollector;

    public function __construct(CriteriaDataCollectorService $criteriaCollector)
    {
        $this->criteriaCollector = $criteriaCollector;
    }

    public function index(Request $request)
    {
        $query = RiceApplication::with(['agen', 'verifikator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhereHas('agen', function ($agentQuery) use ($search) {
                        $agentQuery->where('nama_toko', 'like', "%{$search}%")
                            ->orWhere('kode_agen', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Diajukan', 'Diverifikasi', 'Disetujui', 'Ditolak'])) {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $pendingCount = RiceApplication::where('status', 'Diajukan')->count();
        $verifiedCount = RiceApplication::where('status', 'Diverifikasi')->count();
        $approvedCount = RiceApplication::where('status', 'Disetujui')->count();
        $rejectedCount = RiceApplication::where('status', 'Ditolak')->count();

        return view('admin.applications.index', compact(
            'applications',
            'pendingCount',
            'verifiedCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function show($id)
    {
        $application = RiceApplication::with(['agen.pengguna', 'verifikator'])->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    public function verify(Request $request, $id)
    {
        $application = RiceApplication::with('agen')->findOrFail($id);

        $request->validate([
            'catatan_verifikasi' => 'nullable|string|max:500',
        ]);

        $application->update([
            'status' => 'Diverifikasi',
            'id_verifikator' => Auth::id(),
            'waktu_verifikasi' => now(),
            'catatan_verifikasi' => $request->input('catatan_verifikasi', 'Data pengajuan telah diperiksa dan dinyatakan valid.'),
            'alasan_penolakan' => null,
        ]);

        // Sinkronisasi otomatis nilai kriteria (C1-C4) ke tabel nilai_kriteria_agen
        $this->criteriaCollector->syncApplicationCriteria($application);

        $namaToko = $application->agen?->nama_toko ?? 'Agen';

        return redirect()->route('admin.applications.index')
            ->with('success', "Pengajuan No. {$application->nomor_pengajuan} milik {$namaToko} berhasil diverifikasi dan masuk ke perhitungan ROC & MOORA.");
    }

    public function reject(Request $request, $id)
    {
        $application = RiceApplication::with('agen')->findOrFail($id);

        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan pengajuan wajib diisi.',
        ]);

        $application->update([
            'status' => 'Ditolak',
            'id_verifikator' => Auth::id(),
            'waktu_verifikasi' => now(),
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->route('admin.applications.index')
            ->with('warning', "Pengajuan No. {$application->nomor_pengajuan} telah ditolak dengan alasan: {$request->alasan_penolakan}");
    }
}
