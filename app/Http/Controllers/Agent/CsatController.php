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

        $pendingQuery = Distribution::with(['batchBeras', 'agen', 'penerimaan', 'dokumentasi', 'csat'])
            ->where('status', '!=', 'Ditolak')
            ->orderBy('created_at', 'desc');

        $csatQuery = CsatQuestionnaire::with(['distribusi.batchBeras', 'distribusi.dokumentasi', 'distribusi.penerimaan', 'agen'])
            ->orderBy('tanggal_isi', 'desc');

        if ($agent) {
            $pendingQuery->where('id_agen', $agent->id_agen);
            $csatQuery->where('id_agen', $agent->id_agen);
        }

        $pendingDistributions = $pendingQuery->get()->filter(fn ($d) => !$d->sudahDikonfirmasiLengkap())->values();
        $riwayatCsat = $csatQuery->get();

        return view('agent.csat.create', compact('agent', 'pendingDistributions', 'riwayatCsat'));
    }

    public function store(Request $request)
    {
        return redirect()->route('agent.receipts.index')
            ->with('info', 'Pengisian dokumentasi pesanan dan penilaian CSAT dilakukan secara terpadu pada halaman Konfirmasi Penerimaan sebelum menyelesaikan pesanan.');
    }
}
