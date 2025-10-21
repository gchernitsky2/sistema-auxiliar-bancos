<?php

namespace App\Http\Controllers;

use App\Models\Insurance;
use App\Models\InsuranceClaim;
use App\Models\Propiedad;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InsuranceController extends Controller
{
    /**
     * Display a listing of the insurance policies.
     */
    public function index()
    {
        $insurances = Insurance::with('propiedad')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $estadisticas = [
            'total' => Insurance::count(),
            'active' => Insurance::active()->count(),
            'expiring' => Insurance::expiring(30)->count(),
            'expired' => Insurance::expired()->count(),
            'total_coverage' => Insurance::active()->sum('coverage_amount'),
            'total_premium' => Insurance::active()->sum('premium_amount')
        ];

        return view('insurance.index', compact('insurances', 'estadisticas'));
    }

    /**
     * Show the form for creating a new insurance policy.
     */
    public function create()
    {
        $propiedades = Propiedad::orderBy('nombre')->get();

        return view('insurance.create', compact('propiedades'));
    }

    /**
     * Store a newly created insurance policy in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'policy_number' => 'required|string|max:100|unique:insurances',
            'insurance_company' => 'required|string|max:255',
            'policy_type' => 'required|string|in:property,liability,fire,flood,earthquake,comprehensive,other',
            'coverage_amount' => 'required|numeric|min:0',
            'premium_amount' => 'required|numeric|min:0',
            'payment_frequency' => 'required|string|in:monthly,quarterly,semi-annual,annual',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after:start_date',
            'renewal_date' => 'nullable|date',
            'status' => 'required|string|in:active,inactive,cancelled,expired',
            'deductible' => 'nullable|numeric|min:0',
            'coverage_details' => 'nullable|string',
            'agent_name' => 'nullable|string|max:255',
            'agent_contact' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'auto_renew' => 'boolean',
            'notification_days' => 'nullable|integer|min:1|max:365'
        ]);

        Insurance::create($validated);

        return redirect()->route('insurance.index')
            ->with('success', 'Póliza de seguro creada exitosamente.');
    }

    /**
     * Display the specified insurance policy.
     */
    public function show(Insurance $insurance)
    {
        $insurance->load(['propiedad', 'claims']);

        $claimStats = [
            'total' => $insurance->claims->count(),
            'pending' => $insurance->claims->where('status', 'pending')->count(),
            'approved' => $insurance->claims->where('status', 'approved')->count(),
            'rejected' => $insurance->claims->where('status', 'rejected')->count(),
            'total_claimed' => $insurance->claims->sum('claim_amount'),
            'total_approved' => $insurance->claims->where('status', 'approved')->sum('approved_amount')
        ];

        return view('insurance.show', compact('insurance', 'claimStats'));
    }

    /**
     * Show the form for editing the specified insurance policy.
     */
    public function edit(Insurance $insurance)
    {
        $propiedades = Propiedad::orderBy('nombre')->get();

        return view('insurance.edit', compact('insurance', 'propiedades'));
    }

    /**
     * Update the specified insurance policy in storage.
     */
    public function update(Request $request, Insurance $insurance)
    {
        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'policy_number' => 'required|string|max:100|unique:insurances,policy_number,' . $insurance->id,
            'insurance_company' => 'required|string|max:255',
            'policy_type' => 'required|string|in:property,liability,fire,flood,earthquake,comprehensive,other',
            'coverage_amount' => 'required|numeric|min:0',
            'premium_amount' => 'required|numeric|min:0',
            'payment_frequency' => 'required|string|in:monthly,quarterly,semi-annual,annual',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after:start_date',
            'renewal_date' => 'nullable|date',
            'status' => 'required|string|in:active,inactive,cancelled,expired',
            'deductible' => 'nullable|numeric|min:0',
            'coverage_details' => 'nullable|string',
            'agent_name' => 'nullable|string|max:255',
            'agent_contact' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'auto_renew' => 'boolean',
            'notification_days' => 'nullable|integer|min:1|max:365'
        ]);

        $insurance->update($validated);

        return redirect()->route('insurance.show', $insurance)
            ->with('success', 'Póliza de seguro actualizada exitosamente.');
    }

    /**
     * Remove the specified insurance policy from storage.
     */
    public function destroy(Insurance $insurance)
    {
        $insurance->delete();

        return redirect()->route('insurance.index')
            ->with('success', 'Póliza de seguro eliminada exitosamente.');
    }

    /**
     * Store a new claim for the specified insurance policy.
     */
    public function storeClaim(Request $request, Insurance $insurance)
    {
        $validated = $request->validate([
            'claim_number' => 'required|string|max:100|unique:insurance_claims',
            'claim_date' => 'required|date',
            'incident_date' => 'required|date|before_or_equal:claim_date',
            'claim_type' => 'required|string|in:property_damage,theft,fire,flood,liability,other',
            'claim_amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|string|in:pending,approved,rejected,in_review',
            'notes' => 'nullable|string'
        ]);

        $validated['insurance_id'] = $insurance->id;

        InsuranceClaim::create($validated);

        return redirect()->route('insurance.show', $insurance)
            ->with('success', 'Reclamo registrado exitosamente.');
    }

    /**
     * Update the specified claim.
     */
    public function updateClaim(Request $request, InsuranceClaim $claim)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected,in_review',
            'approved_amount' => 'nullable|numeric|min:0',
            'resolution_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        $claim->update($validated);

        return redirect()->route('insurance.show', $claim->insurance)
            ->with('success', 'Reclamo actualizado exitosamente.');
    }
}
