<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    /**
     * Display a listing of agents/official stores.
     */
    public function index(Request $request)
    {
        $query = Agent::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                  ->orWhere('agent_code', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        $agents = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $activeCount = Agent::where('status', 'active')->count();
        $totalCount = Agent::count();

        return view('admin.agents.index', compact('agents', 'activeCount', 'totalCount'));
    }

    /**
     * Show the form for creating a new agent.
     */
    public function create()
    {
        // Generate next suggested agent code: AG-00X
        $lastAgent = Agent::orderBy('id', 'desc')->first();
        $nextId = $lastAgent ? $lastAgent->id + 1 : 1;
        $suggestedCode = sprintf('AG-%03d', $nextId);

        return view('admin.agents.create', compact('suggestedCode'));
    }

    /**
     * Store a newly created agent in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'agent_code' => 'required|string|max:50|unique:agents,agent_code',
            'store_name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:30',
            'distance_to_warehouse_km' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ], [
            'agent_code.required' => 'Kode agen wajib diisi.',
            'agent_code.unique' => 'Kode agen sudah terdaftar.',
            'store_name.required' => 'Nama toko/agen resmi wajib diisi.',
            'address.required' => 'Alamat lengkap toko wajib diisi.',
            'phone_number.required' => 'Nomor kontak telepon/WhatsApp wajib diisi.',
            'distance_to_warehouse_km.required' => 'Jarak ke gudang BULOG wajib diisi.',
        ]);

        if (empty($validated['owner_name'])) {
            $validated['owner_name'] = $validated['store_name'];
        }

        Agent::create($validated);

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified agent.
     */
    public function edit($id)
    {
        $agent = Agent::findOrFail($id);
        return view('admin.agents.edit', compact('agent'));
    }

    /**
     * Update the specified agent in storage.
     */
    public function update(Request $request, $id)
    {
        $agent = Agent::findOrFail($id);

        $validated = $request->validate([
            'agent_code' => 'required|string|max:50|unique:agents,agent_code,' . $agent->id,
            'store_name' => 'required|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:30',
            'distance_to_warehouse_km' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if (empty($validated['owner_name'])) {
            $validated['owner_name'] = $validated['store_name'];
        }

        $agent->update($validated);

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil diperbarui.');
    }

    /**
     * Remove the specified agent from storage.
     */
    public function destroy($id)
    {
        $agent = Agent::findOrFail($id);

        // Check if agent has active distributions or applications
        if ($agent->applications()->exists() || $agent->distributions()->exists()) {
            // Soft deactivate instead of hard delete to preserve traceability history
            $agent->update(['status' => 'inactive']);
            return redirect()->route('admin.agents.index')->with('warning', 'Agen memiliki riwayat pengajuan/distribusi. Status dialihkan menjadi Nonaktif.');
        }

        $agent->delete();

        return redirect()->route('admin.agents.index')->with('success', 'Data agen/toko resmi berhasil dihapus.');
    }
}
