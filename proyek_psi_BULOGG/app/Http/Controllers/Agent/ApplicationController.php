<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\RiceApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Display agent's applications status list (Mockup Gambar B.13).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Akun Anda belum terhubung dengan data profil agen.');
        }

        $query = RiceApplication::where('agent_id', $agent->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('application_number', 'like', "%{$search}%");
        }

        if ($request->filled('status') && in_array($request->status, ['pending', 'verified', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('period')) {
            $period = $request->period;
            $query->whereRaw("strftime('%Y-%m', needed_date) = ?", [$period]);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('agent.applications.index', compact('applications', 'agent'));
    }

    /**
     * Show form to create rice need application (Mockup Gambar B.12).
     */
    public function create()
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen belum terdaftar. Silakan hubungi Admin BULOG.');
        }

        $currentPeriod = date('Y-m');
        $periodDisplay = \Carbon\Carbon::now()->translatedFormat('F Y');

        // Check if there is already an active (pending or verified) application in the current period (FR-016)
        $activeApplication = RiceApplication::where('agent_id', $agent->id)
            ->whereIn('status', ['pending', 'verified'])
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->first();

        // Generate auto application number: ARC-YYYYMMDD-XXX
        $dateStr = date('Ymd');
        $countToday = RiceApplication::whereDate('created_at', date('Y-m-d'))->count() + 1;
        $suggestedCode = sprintf('ARC-%s-%03d', $dateStr, $countToday);

        return view('agent.applications.create', compact('agent', 'suggestedCode', 'currentPeriod', 'periodDisplay', 'activeApplication'));
    }

    /**
     * Store submitted rice application.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agent;

        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen belum terhubung.');
        }

        // Check single active application per period rule (FR-016)
        $existingActive = RiceApplication::where('agent_id', $agent->id)
            ->whereIn('status', ['pending', 'verified'])
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->first();

        if ($existingActive) {
            return redirect()->route('agent.applications.index')->with('error', "Anda sudah memiliki pengajuan aktif untuk periode ini ({$existingActive->application_number}). Hanya diperbolehkan satu pengajuan aktif per periode.");
        }

        $validated = $request->validate([
            'quantity_requested_kg' => 'required|numeric|min:1',
            'remaining_stock_kg' => 'required|numeric|min:0',
            'needed_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ], [
            'quantity_requested_kg.required' => 'Jumlah kebutuhan beras wajib diisi.',
            'quantity_requested_kg.min' => 'Jumlah kebutuhan beras harus lebih dari nol (angka positif).',
            'remaining_stock_kg.required' => 'Stok beras tersisa di toko wajib diisi.',
            'remaining_stock_kg.min' => 'Stok tersisa tidak boleh bernilai negatif.',
        ]);

        $dateStr = date('Ymd');
        $countToday = RiceApplication::whereDate('created_at', date('Y-m-d'))->count() + 1;
        $appNumber = sprintf('ARC-%s-%03d', $dateStr, $countToday);

        $application = RiceApplication::create([
            'application_number' => $appNumber,
            'agent_id' => $agent->id,
            'quantity_requested_kg' => $validated['quantity_requested_kg'],
            'remaining_stock_kg' => $validated['remaining_stock_kg'],
            'needed_date' => $validated['needed_date'] ?? date('Y-m-d', strtotime('+3 days')),
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('agent.applications.index')->with('success', "Pengajuan kebutuhan beras dengan nomor {$application->application_number} berhasil dikirim dan menunggu verifikasi Admin BULOG.");
    }

    /**
     * Show single application details.
     */
    public function show($id)
    {
        $user = Auth::user();
        $agent = $user->agent;

        $application = RiceApplication::with(['agent', 'verifiedBy'])->findOrFail($id);

        if (!$agent || $application->agent_id !== $agent->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan agen lain.');
        }

        return view('agent.applications.show', compact('application'));
    }
}
