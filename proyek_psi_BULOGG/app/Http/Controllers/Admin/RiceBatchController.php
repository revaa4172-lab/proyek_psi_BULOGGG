<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiceBatch;
use Illuminate\Http\Request;

class RiceBatchController extends Controller
{
    /**
     * Display a listing of rice batches.
     */
    public function index(Request $request)
    {
        $query = RiceBatch::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_code', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $batches = $query->orderBy('received_date', 'desc')->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $totalStock = RiceBatch::sum('remaining_quantity_kg');
        $totalBatches = RiceBatch::count();

        return view('admin.batches.index', compact('batches', 'totalStock', 'totalBatches'));
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create()
    {
        $year = date('Y');
        $countThisYear = RiceBatch::whereYear('received_date', $year)->count() + 1;
        $suggestedCode = sprintf('BTH-%s-%03d', $year, $countThisYear);

        return view('admin.batches.create', compact('suggestedCode'));
    }

    /**
     * Store a newly created batch in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_code' => 'required|string|max:50|unique:rice_batches,batch_code',
            'product_name' => 'nullable|string|max:255',
            'rice_type' => 'nullable|string|max:255',
            'initial_quantity_kg' => 'required|numeric|min:1',
            'received_date' => 'nullable|date',
            'entry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'description' => 'nullable|string',
        ], [
            'batch_code.required' => 'Kode batch beras wajib diisi.',
            'batch_code.unique' => 'Kode batch sudah pernah digunakan.',
            'initial_quantity_kg.required' => 'Jumlah stok masuk wajib diisi.',
            'initial_quantity_kg.min' => 'Jumlah stok minimal 1 kg.',
        ]);

        $productName = $validated['product_name'] ?? $validated['rice_type'] ?? 'Beras SPHP Medium 5kg';
        $receivedDate = $validated['received_date'] ?? $validated['entry_date'] ?? date('Y-m-d');
        $notes = $validated['notes'] ?? $validated['description'] ?? null;

        RiceBatch::create([
            'batch_code' => $validated['batch_code'],
            'product_name' => $productName,
            'initial_quantity_kg' => $validated['initial_quantity_kg'],
            'remaining_quantity_kg' => $validated['initial_quantity_kg'],
            'received_date' => $receivedDate,
            'status' => 'available',
            'notes' => $notes,
        ]);

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil ditambahkan ke inventaris.');
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit($id)
    {
        $batch = RiceBatch::findOrFail($id);
        return view('admin.batches.edit', compact('batch'));
    }

    /**
     * Update the specified batch in storage.
     */
    public function update(Request $request, $id)
    {
        $batch = RiceBatch::findOrFail($id);

        $validated = $request->validate([
            'batch_code' => 'required|string|max:50|unique:rice_batches,batch_code,' . $batch->id,
            'product_name' => 'nullable|string|max:255',
            'rice_type' => 'nullable|string|max:255',
            'initial_quantity_kg' => 'required|numeric|min:1',
            'received_date' => 'nullable|date',
            'entry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $productName = $validated['product_name'] ?? $validated['rice_type'] ?? $batch->product_name;
        $receivedDate = $validated['received_date'] ?? $validated['entry_date'] ?? $batch->received_date;
        $notes = $validated['notes'] ?? $validated['description'] ?? $batch->notes;

        $distributedAmount = (float) $batch->initial_quantity_kg - (float) $batch->remaining_quantity_kg;
        if ($validated['initial_quantity_kg'] < $distributedAmount) {
            return back()->withInput()->with('error', "Stok awal tidak boleh lebih kecil dari jumlah beras yang sudah terdistribusi ({$distributedAmount} kg).");
        }

        $remainingQuantity = $validated['initial_quantity_kg'] - $distributedAmount;
        $status = $remainingQuantity > 0 ? 'available' : 'depleted';

        $batch->update([
            'batch_code' => $validated['batch_code'],
            'product_name' => $productName,
            'initial_quantity_kg' => $validated['initial_quantity_kg'],
            'remaining_quantity_kg' => $remainingQuantity,
            'received_date' => $receivedDate,
            'status' => $status,
            'notes' => $notes,
        ]);

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil diperbarui.');
    }

    /**
     * Remove the specified batch from storage.
     */
    public function destroy($id)
    {
        $batch = RiceBatch::findOrFail($id);

        if ($batch->distributions()->exists()) {
            return redirect()->route('admin.batches.index')->with('error', 'Batch ini tidak dapat dihapus karena sudah memiliki catatan riwayat distribusi.');
        }

        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Data batch beras berhasil dihapus.');
    }
}
