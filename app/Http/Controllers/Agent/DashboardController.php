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

        if (!$agent) {
            return view('agent.dashboard', [
                'user' => $user,
                'agent' => null,
                'stats' => [
                    'active_applications' => 0,
                    'in_transit_distributions' => 0,
                    'completed_receipts' => 0,
                    'total_received_kg' => 0,
                    'current_quota_kg' => 0,
                ],
                'recentApplications' => collect([]),
                'inTransitDeliveries' => collect([]),
                'currentApplication' => null,
            ]);
        }

        $activeApplicationsCount = RiceApplication::where('id_agen', $agent->id_agen)
            ->whereIn('status', ['Diajukan', 'Diverifikasi'])
            ->count();

        $inTransitDistributionsCount = Distribution::where('id_agen', $agent->id_agen)
            ->where('status', 'Dikirim')
            ->count();

        $completedReceiptsCount = Distribution::where('id_agen', $agent->id_agen)
            ->whereIn('status', ['Diterima', 'Diterima sebagian'])
            ->count();

        $totalReceivedKg = (float) Receipt::where('id_agen', $agent->id_agen)->sum('jumlah_diterima');

        $currentPeriod = date('Y-m');
        $currentApplication = RiceApplication::where('id_agen', $agent->id_agen)
            ->where('periode', $currentPeriod)
            ->latest()
            ->first();

        $recentApplications = RiceApplication::where('id_agen', $agent->id_agen)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $inTransitDeliveries = Distribution::with(['batchBeras'])
            ->where('id_agen', $agent->id_agen)
            ->where('status', 'Dikirim')
            ->orderBy('created_at', 'desc')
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
