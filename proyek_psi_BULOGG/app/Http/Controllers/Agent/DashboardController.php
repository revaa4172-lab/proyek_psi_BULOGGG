<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Receipt;
use App\Models\RiceApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the Agent Dashboard (Mockup Gambar B.11).
     */
    public function index()
    {
        $user = Auth::user();
        $agent = $user->agent;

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

        $activeApplicationsCount = RiceApplication::where('agent_id', $agent->id)
            ->whereIn('status', ['pending', 'Diajukan', 'verified', 'Diverifikasi'])
            ->count();

        $inTransitDistributionsCount = Distribution::where('agent_id', $agent->id)
            ->whereIn('status', ['in_transit', 'Dikirim'])
            ->count();

        $completedReceiptsCount = Distribution::where('agent_id', $agent->id)
            ->whereIn('status', ['delivered', 'Diterima'])
            ->count();

        $totalReceivedKg = (float) Receipt::where('agent_id', $agent->id)->sum('received_quantity_kg');

        // Current period application
        $currentPeriod = date('Y-m');
        $currentApplication = RiceApplication::where('agent_id', $agent->id)
            ->where('period', $currentPeriod)
            ->first();

        $recentApplications = RiceApplication::where('agent_id', $agent->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $inTransitDeliveries = Distribution::with(['riceBatch'])
            ->where('agent_id', $agent->id)
            ->whereIn('status', ['in_transit', 'Dikirim'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'active_applications' => $activeApplicationsCount,
            'in_transit_distributions' => $inTransitDistributionsCount,
            'completed_receipts' => $completedReceiptsCount,
            'total_received_kg' => $totalReceivedKg,
            'current_quota_kg' => $currentApplication ? (float) $currentApplication->approved_quota_kg : 0,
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
