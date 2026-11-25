<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiceBatch;
use Illuminate\Http\Request;

class RiceBatchController extends Controller
{
    public function index(Request $request)
    {
        $query = RiceBatch::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_batch', 'like', "%{$search}%")
                    ->orWhere('nama_produk', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $batches = $query->orderBy('tanggal_masuk', 'desc')->orderBy('id_batch', 'desc')->paginate(10)->withQueryString();
        $totalStock = (float) RiceBatch::sum('stok_tersisa');
        $totalBatches = RiceBatch::count();

        return view('admin.batches.index', compact('batches', 'totalStock', 'totalBatches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_batch' => 'required|string|max:50|unique:batch_beras,kode_batch',
            'nama_produk' => 'required|string|max:255',
            'jenis_beras' => 'nullable|string|max:100',
            'sumber_pemasok' => 'nullable|string|max:255',
            'kadar_air_persen' => 'nullable|numeric|min:0|max:100',
            'mutu_kualitas' => 'nullable|string|max:100',
            'stok_awal' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'kode_batch.required' => 'Kode batch beras wajib diisi.',
            'kode_batch.unique' => 'Kode batch sudah pernah digunakan.',
            'nama_produk.required' => 'Nama produk / jenis beras wajib diisi.',
            'stok_awal.required' => 'Jumlah stok masuk wajib diisi.',
            'stok_awal.min' => 'Jumlah stok minimal 1 kg.',
            'tanggal_masuk.required' => 'Tanggal masuk gudang wajib diisi.',
        ]);

        RiceBatch::create([
            'kode_batch' => $validated['kode_batch'],
            'nama_produk' => $validated['nama_produk'],
            'jenis_beras' => $validated['jenis_beras'] ?? 'Beras Medium SPHP',
            'sumber_pemasok' => $validated['sumber_pemasok'] ?? 'Mitra Pengadaan BULOG Wilayah Ajatappareng',
            'kadar_air_persen' => $validated['kadar_air_persen'] ?? 13.50,
            'mutu_kualitas' => $validated['mutu_kualitas'] ?? 'Standar SNI BULOG',
            'stok_awal' => $validated['stok_awal'],
            'stok_tersisa' => $validated['stok_awal'],
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'status' => 'Aktif',
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil ditambahkan ke inventaris gudang.');
    }

    public function update(Request $request, $id)
    {
        $batch = RiceBatch::findOrFail($id);

        $validated = $request->validate([
            'kode_batch' => 'required|string|max:50|unique:batch_beras,kode_batch,' . $batch->id_batch . ',id_batch',
            'nama_produk' => 'required|string|max:255',
            'stok_awal' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'kode_batch.unique' => 'Kode batch sudah digunakan oleh batch lain.',
            'stok_awal.min' => 'Jumlah stok awal minimal 1 kg.',
        ]);

        $sudahTerdistribusi = (float) $batch->stok_awal - (float) $batch->stok_tersisa;
        if ((float) $validated['stok_awal'] < $sudahTerdistribusi) {
            return back()->withInput()->with('error', "Stok awal tidak boleh lebih kecil dari jumlah beras yang sudah terdistribusi (" . number_format($sudahTerdistribusi, 0, ',', '.') . " kg).");
        }

        $stokTersisaBaru = (float) $validated['stok_awal'] - $sudahTerdistribusi;

        $batch->update([
            'kode_batch' => $validated['kode_batch'],
            'nama_produk' => $validated['nama_produk'],
            'stok_awal' => $validated['stok_awal'],
            'stok_tersisa' => $stokTersisaBaru,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'status' => $stokTersisaBaru > 0 ? 'Aktif' : 'Nonaktif',
            'keterangan' => $validated['keterangan'] ?? $batch->keterangan,
        ]);

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $batch = RiceBatch::findOrFail($id);

        if ($batch->distribusi()->exists()) {
            return redirect()->route('admin.batches.index')->with('error', 'Batch ini tidak dapat dihapus karena sudah memiliki riwayat distribusi.');
        }

        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil dihapus.');
    }
}
