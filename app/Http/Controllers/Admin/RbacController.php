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

        // Peta matriks aktif dengan tipe integer konsisten: [id_peran => [int id_hak_akses, ...]]
        $matriksAktif = [];
        foreach ($peranList as $peran) {
            $matriksAktif[(int) $peran->id_peran] = $peran->hakAkses
                ->pluck('id_hak_akses')
                ->map(fn ($id) => (int) $id)
                ->toArray();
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
        $validHakAksesIds = HakAkses::pluck('id_hak_akses')->map(fn ($id) => (int) $id)->toArray();

        $hakAksesRbac = HakAkses::where('kode_hak_akses', 'admin.rbac')->first();
        $hakAksesDashboardAdmin = HakAkses::where('kode_hak_akses', 'admin.dashboard')->first();

        DB::transaction(function () use ($peranList, $inputMatriks, $validHakAksesIds, $hakAksesRbac, $hakAksesDashboardAdmin) {
            foreach ($peranList as $peran) {
                $rawIds = $inputMatriks[$peran->id_peran] ?? $inputMatriks[(string) $peran->id_peran] ?? [];
                $idIzinTerpilih = array_values(array_intersect(
                    $validHakAksesIds,
                    array_map('intval', is_array($rawIds) ? $rawIds : [])
                ));

                // Pengaman: pastikan peran Admin selalu tetap memiliki izin manajemen RBAC dan Dashboard Admin
                if (strtolower((string) $peran->kode_peran) === 'admin') {
                    if ($hakAksesRbac && !in_array((int) $hakAksesRbac->id_hak_akses, $idIzinTerpilih, true)) {
                        $idIzinTerpilih[] = (int) $hakAksesRbac->id_hak_akses;
                    }
                    if ($hakAksesDashboardAdmin && !in_array((int) $hakAksesDashboardAdmin->id_hak_akses, $idIzinTerpilih, true)) {
                        $idIzinTerpilih[] = (int) $hakAksesDashboardAdmin->id_hak_akses;
                    }
                }

                $peran->hakAkses()->sync(array_values(array_unique($idIzinTerpilih)));
            }
        });

        auth()->user()->resetCacheHakAkses();

        if ($request->expectsJson()) {
            $counts = Peran::withCount('hakAkses')
                ->get()
                ->mapWithKeys(fn ($p) => [(int) $p->id_peran => (int) $p->hak_akses_count])
                ->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Matriks Hak Akses RBAC berhasil disimpan ke database. Menu navigasi dan proteksi rute langsung diperbarui.',
                'counts' => $counts,
                'sidebar_html' => view('partials.sidebar-menu-items')->render(),
            ]);
        }

        return redirect()->route('admin.rbac.index')
            ->with('success', 'Matriks Hak Akses RBAC berhasil disimpan ke database. Menu sidebar, Gate, dan proteksi rute langsung berlaku untuk seluruh peran.');
    }

    /**
     * Simpan perubahan satu checkbox hak akses secara langsung via AJAX ke tabel peran_hak_akses.
     */
    public function togglePermission(Request $request)
    {
        $validated = $request->validate([
            'id_peran' => 'required|integer|exists:peran,id_peran',
            'id_hak_akses' => 'required|integer|exists:hak_akses,id_hak_akses',
            'aktif' => 'required|boolean',
        ], [
            'id_peran.required' => 'ID peran wajib diisi.',
            'id_peran.exists' => 'Data peran tidak ditemukan di database.',
            'id_hak_akses.required' => 'ID hak akses wajib diisi.',
            'id_hak_akses.exists' => 'Data hak akses tidak ditemukan di database.',
            'aktif.required' => 'Status aktif hak akses wajib dikirim.',
        ]);

        $peran = Peran::findOrFail((int) $validated['id_peran']);
        $hakAkses = HakAkses::findOrFail((int) $validated['id_hak_akses']);
        $aktif = (bool) $validated['aktif'];

        // Lindungi hak akses inti Admin agar tidak terkunci dari sistem
        if (
            !$aktif &&
            strtolower((string) $peran->kode_peran) === 'admin' &&
            in_array($hakAkses->kode_hak_akses, ['admin.rbac', 'admin.dashboard'], true)
        ) {
            return response()->json([
                'success' => false,
                'message' => "Hak akses inti '{$hakAkses->nama_modul}' pada peran Admin tidak dapat dinonaktifkan.",
            ], 422);
        }

        DB::transaction(function () use ($peran, $hakAkses, $aktif) {
            if ($aktif) {
                $peran->hakAkses()->syncWithoutDetaching([(int) $hakAkses->id_hak_akses]);
            } else {
                $peran->hakAkses()->detach((int) $hakAkses->id_hak_akses);
            }
        });

        auth()->user()->resetCacheHakAkses();
        $jumlahAktif = (int) $peran->hakAkses()->count();

        $statusTeks = $aktif ? 'diaktifkan' : 'dinonaktifkan';

        return response()->json([
            'success' => true,
            'message' => "Hak akses '{$hakAkses->nama_modul}' ({$hakAkses->kode_hak_akses}) untuk peran {$peran->nama_peran} berhasil {$statusTeks}.",
            'id_peran' => (int) $peran->id_peran,
            'id_hak_akses' => (int) $hakAkses->id_hak_akses,
            'aktif' => $aktif,
            'hak_akses_count' => $jumlahAktif,
            'sidebar_html' => view('partials.sidebar-menu-items')->render(),
        ]);
    }

    /**
     * Ubah status peran (Aktif / Nonaktif), kecuali peran Admin.
     */
    public function toggleRoleStatus($id)
    {
        $peran = Peran::findOrFail($id);

        if (strtolower((string) $peran->kode_peran) === 'admin') {
            return redirect()->back()->with('error', 'Peran Admin tidak dapat dinonaktifkan demi keamanan akses sistem.');
        }

        $peran->status = $peran->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $peran->save();

        return redirect()->route('admin.rbac.index')
            ->with('success', "Status peran '{$peran->nama_peran}' berhasil diubah menjadi '{$peran->status}'.");
    }
}
