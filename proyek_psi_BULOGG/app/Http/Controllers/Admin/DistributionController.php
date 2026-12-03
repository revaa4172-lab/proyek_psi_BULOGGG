<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Distribution;
use App\Models\RiceApplication;
use App\Models\RiceBatch;
use App\Services\IntegrityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{
    protected IntegrityService $integrityService;

    public function __construct(IntegrityService $integrityService)
    {
        $this->integrityService = $integrityService;
    }

    /**
     * Display list of distributions with filtering and summary metrics.
     */
    public function index(Request $request)
    {
        $query = Distribution::with(['agent', 'riceBatch', 'application', 'receipt']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter agent
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        // Search code, driver, or plate
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('distribution_code', 'like', "%{$search}%")
                  ->orWhere('driver_name', 'like', "%{$search}%")
                  ->orWhere('vehicle_plate_number', 'like', "%{$search}%")
                  ->orWhereHas('agent', function ($aq) use ($search) {
                      $aq->where('store_name', 'like', "%{$search}%");
                  });
            });
        }

        $distributions = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Metrics for dashboard cards (Mockup Gambar B.7)
        $totalDistributions = Distribution::count();
        $inTransitCount = Distribution::where('status', 'in_transit')->count();
        $deliveredCount = Distribution::where('status', 'delivered')->count();
        $totalQuantityKg = Distribution::where('status', '!=', 'cancelled')->sum('quantity_kg');

        // Data for new distribution modal/form
        $agents = Agent::where('status', 'verified')->orderBy('store_name')->get();
        $batches = RiceBatch::where('remaining_quantity_kg', '>', 0)->orderBy('batch_code')->get();
        $approvedApplications = RiceApplication::with('agent')
            ->where('status', 'approved')
            ->where('approved_quota_kg', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.distributions.index', compact(
            'distributions',
            'totalDistributions',
            'inTransitCount',
            'deliveredCount',
            'totalQuantityKg',
            'agents',
            'batches',
            'approvedApplications'
        ));
    }

    /**
     * Show form for creating a new distribution.
     */
    public function create()
    {
        $agents = Agent::where('status', 'verified')->orderBy('store_name')->get();
        $batches = RiceBatch::where('remaining_quantity_kg', '>', 0)->orderBy('batch_code')->get();
        $approvedApplications = RiceApplication::with('agent')
            ->where('status', 'approved')
            ->where('approved_quota_kg', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.distributions.create', compact('agents', 'batches', 'approvedApplications'));
    }

    /**
     * Store newly created distribution and sign with HMAC.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:rice_applications,id',
            'rice_batch_id' => 'required|exists:rice_batches,id',
            'quantity_kg' => 'required|numeric|min:50',
            'departure_date' => 'required|date',
            'driver_name' => 'required|string|max:100',
            'vehicle_plate_number' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        $application = RiceApplication::findOrFail($validated['application_id']);
        if ($application->status !== 'approved') {
            return redirect()->back()->withInput()->with('error', 'Distribusi hanya dapat dibuat untuk pengajuan yang telah disetujui (Approved).');
        }

        // Check quota availability
        $alreadyDistributed = Distribution::where('application_id', $application->id)
            ->where('status', '!=', 'cancelled')
            ->sum('quantity_kg');
        $remainingQuota = (float) $application->approved_quota_kg - (float) $alreadyDistributed;

        if ((float) $validated['quantity_kg'] > $remainingQuota) {
            return redirect()->back()->withInput()->with(
                'error', 
                "Kuantitas kirim (" . number_format($validated['quantity_kg'], 0, ',', '.') . " kg) melebihi sisa kuota yang disetujui (" . number_format($remainingQuota, 0, ',', '.') . " kg)."
            );
        }

        // Check batch remaining stock
        $batch = RiceBatch::findOrFail($validated['rice_batch_id']);
        if ((float) $validated['quantity_kg'] > (float) $batch->remaining_quantity_kg) {
            return redirect()->back()->withInput()->with(
                'error', 
                "Stok pada batch {$batch->batch_code} tidak mencukupi (Tersedia: " . number_format($batch->remaining_quantity_kg, 0, ',', '.') . " kg)."
            );
        }

        DB::transaction(function () use ($validated, $application, $batch) {
            // Generate distribution code: DST-YYYYMM-XXX
            $datePrefix = date('Ym');
            $countThisMonth = Distribution::where('distribution_code', 'like', "DST-{$datePrefix}-%")->count() + 1;
            $code = sprintf("DST-%s-%03d", $datePrefix, $countThisMonth);

            $distribution = new Distribution();
            $distribution->distribution_code = $code;
            $distribution->application_id = $application->id;
            $distribution->agent_id = $application->agent_id;
            $distribution->rice_batch_id = $batch->id;
            $distribution->created_by_user_id = Auth::id() ?? 1;
            $distribution->quantity_kg = (float) $validated['quantity_kg'];
            $distribution->departure_date = $validated['departure_date'];
            $distribution->distribution_date = $validated['departure_date'];
            $distribution->status = 'in_transit';
            $distribution->driver_name = $validated['driver_name'];
            $distribution->vehicle_plate_number = strtoupper($validated['vehicle_plate_number']);
            $distribution->notes = $validated['notes'] ?? 'Pengiriman beras dari Gudang BULOG Parepare.';

            // Sign HMAC-SHA256 signature
            $distribution->signRecord();
            $distribution->save();

            // Deduct batch remaining stock
            $batch->remaining_quantity_kg = max(0, (float) $batch->remaining_quantity_kg - (float) $validated['quantity_kg']);
            $batch->save();
        });

        return redirect()->route('admin.distributions.index')->with('success', 'Data distribusi dan surat jalan berhasil dicatat serta ditandatangani dengan HMAC-SHA256.');
    }

    /**
     * Display detailed distribution information.
     */
    public function show($id)
    {
        $distribution = Distribution::with(['agent', 'riceBatch', 'application', 'receipt.confirmedBy', 'createdBy'])->findOrFail($id);
        $audit = $this->integrityService->auditTraceabilityChain($distribution);

        return view('admin.distributions.show', compact('distribution', 'audit'));
    }

    /**
     * Update distribution status.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:processed,in_transit,delivered,cancelled',
            'notes' => 'nullable|string',
        ]);

        $distribution = Distribution::findOrFail($id);
        $oldStatus = $distribution->status;
        $distribution->status = $validated['status'];
        if ($request->filled('notes')) {
            $distribution->notes = $distribution->notes . " | " . $validated['notes'];
        }

        // Re-sign record with updated status
        $distribution->signRecord();
        $distribution->save();

        return redirect()->back()->with('success', "Status distribusi berhasil diperbarui dari '{$oldStatus}' menjadi '{$distribution->status}'.");
    }
}
