<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HakAkses;
use App\Models\LogAkses;
use App\Models\Peran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RbacController extends Controller
{
    /**
     * Halaman Manajemen Role & Hak Akses (RBAC) + Log Audit & Penolakan Akses.
     */
    public function index(Request $request)
    {
        $peranList = Peran::withCount(['pengguna', 'hakAkses'])
            ->with('hakAkses')
            ->orderBy('id_peran', 'asc')
            ->get();

        $hakAksesGrouped = HakAkses::orderBy('grup_modul', 'asc')
            ->orderBy('id_hak_akses', 'asc')
            ->get()
            ->groupBy('grup_modul');

        // Peta matriks aktif: [id_peran => [id_hak_akses, ...]]
        $matriksAktif = [];
        foreach ($peranList as $peran) {
            $matriksAktif[$peran->id_peran] = $peran->hakAkses->pluck('id_hak_akses')->toArray();
        }

        // Log Audit & Penolakan Akses
        $logQuery = LogAkses::with('pengguna')->orderBy('waktu_akses', 'desc');
        if ($request->filled('status_akses') && in_array($request->status_akses, ['Ditolak', 'Diizinkan'])) {
            $logQuery->where('status_akses', $request->status_akses);
        }
        if ($request->filled('search_log')) {
            $s = $request->search_log;
            $logQuery->where(function ($q) use ($s) {
                $q->where('username', 'like', "%{$s}%")
                    ->orWhere('url_tujuan', 'like', "%{$s}%")
                    ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $logAksesList = $logQuery->paginate(10)->withQueryString();
        $totalPenolakan = LogAkses::where('status_akses', 'Ditolak')->count();

        return view('admin.rbac.index', compact(
            'peranList',
            'hakAksesGrouped',
            'matriksAktif',
            'logAksesList',
            'totalPenolakan'
        ));
    }

    /**
     * Simpan perubahan matriks hak akses (peran_hak_akses) langsung ke database.
     */
    public function updateMatrix(Request $request)
    {
        $inputMatriks = $request->input('izin', []);
        $peranList = Peran::all();
        $hakAksesRbac = HakAkses::where('kode_hak_akses', 'admin.rbac')->first();
        $hakAksesDashboardAdmin = HakAkses::where('kode_hak_akses', 'admin.dashboard')->first();

        DB::transaction(function () use ($peranList, $inputMatriks, $hakAksesRbac, $hakAksesDashboardAdmin) {
            foreach ($peranList as $peran) {
                $idIzinTerpilih = array_map('intval', $inputMatriks[$peran->id_peran] ?? []);

                // Pengaman: pastikan peran Admin selalu tetap memiliki izin manajemen RBAC dan Dashboard Admin
                if ($peran->kode_peran === 'admin') {
                    if ($hakAksesRbac && !in_array($hakAksesRbac->id_hak_akses, $idIzinTerpilih, true)) {
                        $idIzinTerpilih[] = $hakAksesRbac->id_hak_akses;
                    }
                    if ($hakAksesDashboardAdmin && !in_array($hakAksesDashboardAdmin->id_hak_akses, $idIzinTerpilih, true)) {
                        $idIzinTerpilih[] = $hakAksesDashboardAdmin->id_hak_akses;
                    }
                }

                $peran->hakAkses()->sync(array_unique($idIzinTerpilih));
            }
        });

        auth()->user()->resetCacheHakAkses();

        return redirect()->route('admin.rbac.index')
            ->with('success', 'Matriks Hak Akses RBAC berhasil disimpan ke database. Menu sidebar dan proteksi rute langsung menyesuaikan secara dinamis.');
    }

    /**
     * Ubah status peran (Aktif / Nonaktif), kecuali peran Admin.
     */
    public function toggleRoleStatus($id)
    {
        $peran = Peran::findOrFail($id);

        if ($peran->kode_peran === 'admin') {
            return redirect()->back()->with('error', 'Peran Admin tidak dapat dinonaktifkan demi keamanan akses sistem.');
        }

        $peran->status = $peran->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $peran->save();

        return redirect()->route('admin.rbac.index')
            ->with('success', "Status peran '{$peran->nama_peran}' berhasil diubah menjadi '{$peran->status}'.");
    }
}

