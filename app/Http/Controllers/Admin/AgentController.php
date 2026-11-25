<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $query = Agent::with('pengguna');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_toko', 'like', "%{$search}%")
                    ->orWhere('kode_agen', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Aktif', 'Nonaktif'])) {
            $query->where('status', $request->status);
        }

        $agents = $query->orderBy('id_agen', 'desc')->paginate(10)->withQueryString();
        $activeCount = Agent::where('status', 'Aktif')->count();
        $totalCount = Agent::count();

        return view('admin.agents.index', compact('agents', 'activeCount', 'totalCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_agen' => 'required|string|max:50|unique:agen,kode_agen',
            'nama_toko' => 'required|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'alamat' => 'required|string',
            'kecamatan' => 'nullable|string|max:100',
            'nomor_telepon' => 'required|string|max:30',
            'jarak_ke_gudang_km' => 'required|numeric|min:0',
            'jumlah_pelanggan' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_agen.required' => 'Kode agen wajib diisi.',
            'kode_agen.unique' => 'Kode agen sudah terdaftar.',
            'nama_toko.required' => 'Nama toko/agen resmi wajib diisi.',
            'alamat.required' => 'Alamat lengkap toko wajib diisi.',
            'nomor_telepon.required' => 'Nomor kontak telepon/WhatsApp wajib diisi.',
            'jarak_ke_gudang_km.required' => 'Jarak ke gudang BULOG wajib diisi.',
            'jumlah_pelanggan.required' => 'Jumlah pelanggan / cakupan layanan wajib diisi.',
        ]);

        if (empty($validated['nama_pemilik'])) {
            $validated['nama_pemilik'] = $validated['nama_toko'];
        }

        Agent::create($validated);

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $agent = Agent::findOrFail($id);

        $validated = $request->validate([
            'kode_agen' => 'required|string|max:50|unique:agen,kode_agen,' . $agent->id_agen . ',id_agen',
            'nama_toko' => 'required|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'alamat' => 'required|string',
            'kecamatan' => 'nullable|string|max:100',
            'nomor_telepon' => 'required|string|max:30',
            'jarak_ke_gudang_km' => 'required|numeric|min:0',
            'jumlah_pelanggan' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_agen.unique' => 'Kode agen sudah digunakan oleh agen lain.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'jumlah_pelanggan.required' => 'Jumlah pelanggan wajib diisi.',
        ]);

        if (empty($validated['nama_pemilik'])) {
            $validated['nama_pemilik'] = $validated['nama_toko'];
        }

        $agent->update($validated);

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $agent = Agent::findOrFail($id);

        if ($agent->pengajuan()->exists() || $agent->distribusi()->exists()) {
            $agent->update(['status' => 'Nonaktif']);
            return redirect()->route('admin.agents.index')->with('warning', 'Agen memiliki riwayat pengajuan/distribusi. Status dialihkan menjadi Nonaktif demi menjaga riwayat traceability.');
        }

        $agent->delete();

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil dihapus.');
    }
}
