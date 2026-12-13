<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceApplication;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $agent = $user->agen;

        $appQuery = RiceApplication::query();
        $distQuery = Distribution::query();
        $receiptQuery = Receipt::query();

        if ($agent) {
            $appQuery->where('id_agen', $agent->id_agen);
            $distQuery->where('id_agen', $agent->id_agen);
            $receiptQuery->where('id_agen', $agent->id_agen);
        }

        $activeApplicationsCount = (clone $appQuery)
            ->whereIn('status', ['Diajukan', 'Diverifikasi'])
            ->count();

        $allDistributions = (clone $distQuery)
            ->with(['batchBeras', 'agen', 'penerimaan', 'dokumentasi', 'csat'])
            ->orderBy('created_at', 'desc')
            ->get();

        $inTransitDeliveries = $allDistributions
            ->filter(fn ($d) => $d->status !== 'Ditolak' && !$d->sudahDikonfirmasiLengkap())
            ->values();

        $inTransitDistributionsCount = $inTransitDeliveries->count();
        $completedReceiptsCount = $allDistributions
            ->filter(fn ($d) => $d->sudahDikonfirmasiLengkap())
            ->count();

        $totalReceivedKg = (float) (clone $receiptQuery)->sum('jumlah_diterima');

        $currentPeriod = date('Y-m');
        $currentApplication = (clone $appQuery)
            ->where('periode', $currentPeriod)
            ->latest()
            ->first();

        $recentApplications = (clone $appQuery)
            ->with('agen')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $stats = [
            'active_applications' => $activeApplicationsCount,
            'in_transit_distributions' => $inTransitDistributionsCount,
            'completed_receipts' => $completedReceiptsCount,
            'total_received_kg' => $totalReceivedKg,
            'current_quota_kg' => $currentApplication ? (float) $currentApplication->kuota_disetujui : 0,
        ];

        return view('agent.dashboard', compact(
            'user',
            'agent',
            'stats',
            'recentApplications',
            'inTransitDeliveries',
            'currentApplication'
        ));
    }
}
