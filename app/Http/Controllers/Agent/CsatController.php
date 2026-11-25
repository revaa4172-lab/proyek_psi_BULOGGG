<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\CsatQuestionnaire;
use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CsatController extends Controller
{
    /**
     * Tampilkan riwayat penilaian CSAT & dokumentasi pesanan milik agen,
     * serta arahkan pesanan berstatus 'Dikirim' ke alur Konfirmasi Pesanan Terpadu.
     */
    public function create(Request $request)
    {
        $agent = Auth::user()->agen;
        if (!$agent) {
            return redirect()->route('agent.dashboard')->with('error', 'Profil agen tidak ditemukan.');
        }

        $pendingDistributions = Distribution::with('batchBeras')
            ->where('id_agen', $agent->id_agen)
            ->where('status', 'Dikirim')
            ->orderBy('created_at', 'desc')
            ->get();

        $riwayatCsat = CsatQuestionnaire::with(['distribusi.batchBeras', 'distribusi.dokumentasi', 'distribusi.penerimaan'])
            ->where('id_agen', $agent->id_agen)
            ->orderBy('tanggal_isi', 'desc')
            ->get();

        return view('agent.csat.create', compact('agent', 'pendingDistributions', 'riwayatCsat'));
    }

    public function store(Request $request)
    {
        return redirect()->route('agent.receipts.index')
            ->with('info', 'Pengisian dokumentasi pesanan dan penilaian CSAT dilakukan secara terpadu pada halaman Konfirmasi Penerimaan sebelum menyelesaikan pesanan.');
    }
}
