<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiceApplication;
use App\Services\CriteriaDataCollectorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiceApplicationController extends Controller
{
    protected CriteriaDataCollectorService $criteriaCollector;

    public function __construct(CriteriaDataCollectorService $criteriaCollector)
    {
        $this->criteriaCollector = $criteriaCollector;
    }

    /**
     * Display list of submitted rice applications for verification (Mockup Gambar B.4).
     */
    public function index(Request $request)
    {
        $query = RiceApplication::with(['agent', 'verifiedBy']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhereHas('agent', function ($agentQuery) use ($search) {
                      $agentQuery->where('store_name', 'like', "%{$search}%")
                                 ->orWhere('agent_code', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && in_array($request->status, ['pending', 'verified', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $pendingCount = RiceApplication::where('status', 'pending')->count();
        $verifiedCount = RiceApplication::where('status', 'verified')->count();
        $approvedCount = RiceApplication::where('status', 'approved')->count();
        $rejectedCount = RiceApplication::where('status', 'rejected')->count();

        return view('admin.applications.index', compact(
            'applications',
            'pendingCount',
            'verifiedCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Show single application details for verification review.
     */
    public function show($id)
    {
        $application = RiceApplication::with(['agent.user', 'verifiedBy'])->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    /**
     * Verify / approve the rice application (FR-020, FR-021).
     * Synchronizes criteria assessment values for ROC & MOORA.
     */
    public function verify(Request $request, $id)
    {
        $application = RiceApplication::findOrFail($id);

        $request->validate([
            'verification_notes' => 'nullable|string|max:500',
        ]);

        $application->update([
            'status' => 'verified',
            'verified_by_user_id' => Auth::id(),
            'verified_at' => now(),
            'verification_notes' => $request->input('verification_notes', 'Data pengajuan telah diperiksa dan dinyatakan valid.'),
            'rejection_reason' => null,
        ]);

        // Auto-collect and synchronize criteria assessment values (C1-C4)
        $this->criteriaCollector->syncApplicationCriteria($application);

        return redirect()->route('admin.applications.index')
            ->with('success', "Pengajuan No. {$application->application_number} milik {$application->agent->store_name} berhasil diverifikasi dan siap diproses pada perankingan ROC & kuota MOORA.");
    }

    /**
     * Reject the rice application with formal reason (FR-020).
     */
    public function reject(Request $request, $id)
    {
        $application = RiceApplication::findOrFail($id);

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan pengajuan wajib diisi.',
        ]);

        $application->update([
            'status' => 'rejected',
            'verified_by_user_id' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('admin.applications.index')
            ->with('warning', "Pengajuan No. {$application->application_number} telah ditolak dengan alasan: {$request->rejection_reason}");
    }
}
