<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceReading;
use App\Models\ServiceBill;
use App\Models\Propiedad;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::with(['propiedad', 'bills', 'readings'])
            ->get();

        $estadisticas = [
            'total' => Service::count(),
            'active' => Service::active()->count(),
            'water' => Service::byType('water')->count(),
            'electricity' => Service::byType('electricity')->count(),
            'gas' => Service::byType('gas')->count(),
            'internet' => Service::byType('internet')->count(),
            'total_monthly_cost' => Service::active()->sum('monthly_base_cost'),
            'unpaid_bills' => ServiceBill::unpaid()->count(),
            'unpaid_amount' => ServiceBill::unpaid()->sum('total_amount')
        ];

        return view('services.index', compact('services', 'estadisticas'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $propiedades = Propiedad::orderBy('nombre')->get();

        return view('services.create', compact('propiedades'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'service_type' => 'required|string|in:water,electricity,gas,internet,phone,cable_tv,security,waste,other',
            'provider_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:100',
            'contract_number' => 'nullable|string|max:100',
            'monthly_base_cost' => 'nullable|numeric|min:0',
            'billing_cycle' => 'required|string|in:monthly,bi-monthly,quarterly',
            'payment_method' => 'nullable|string|in:cash,check,transfer,debit,credit,other',
            'auto_pay' => 'boolean',
            'service_address' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'status' => 'required|string|in:active,inactive,suspended,cancelled',
            'notes' => 'nullable|string'
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Servicio creado exitosamente.');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load(['propiedad', 'readings', 'bills']);

        $readingStats = [
            'total_readings' => $service->readings->count(),
            'average_consumption' => $service->readings->avg('consumption'),
            'last_reading' => $service->last_reading,
            'highest_consumption' => $service->readings->max('consumption'),
            'lowest_consumption' => $service->readings->where('consumption', '>', 0)->min('consumption')
        ];

        $billStats = [
            'total_bills' => $service->bills->count(),
            'unpaid_bills' => $service->bills->where('status', 'unpaid')->count(),
            'overdue_bills' => $service->bills->filter(fn($bill) => $bill->is_overdue)->count(),
            'total_unpaid' => $service->bills->where('status', 'unpaid')->sum('total_amount'),
            'total_paid' => $service->bills->where('status', 'paid')->sum('total_amount'),
            'average_bill' => $service->bills->avg('total_amount')
        ];

        return view('services.show', compact('service', 'readingStats', 'billStats'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $propiedades = Propiedad::orderBy('nombre')->get();

        return view('services.edit', compact('service', 'propiedades'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'service_type' => 'required|string|in:water,electricity,gas,internet,phone,cable_tv,security,waste,other',
            'provider_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:100',
            'contract_number' => 'nullable|string|max:100',
            'monthly_base_cost' => 'nullable|numeric|min:0',
            'billing_cycle' => 'required|string|in:monthly,bi-monthly,quarterly',
            'payment_method' => 'nullable|string|in:cash,check,transfer,debit,credit,other',
            'auto_pay' => 'boolean',
            'service_address' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'status' => 'required|string|in:active,inactive,suspended,cancelled',
            'notes' => 'nullable|string'
        ]);

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Servicio actualizado exitosamente.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Servicio eliminado exitosamente.');
    }

    /**
     * Store a new reading for the specified service.
     */
    public function storeReading(Request $request, Service $service)
    {
        $validated = $request->validate([
            'reading_date' => 'required|date',
            'previous_reading' => 'required|numeric|min:0',
            'current_reading' => 'required|numeric|min:0|gte:previous_reading',
            'unit' => 'required|string|in:m3,kWh,liters,GB,minutes,other',
            'reading_type' => 'required|string|in:manual,automatic,estimated',
            'notes' => 'nullable|string'
        ]);

        $validated['service_id'] = $service->id;
        $validated['consumption'] = $validated['current_reading'] - $validated['previous_reading'];

        ServiceReading::create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Lectura registrada exitosamente.');
    }

    /**
     * Store a new bill for the specified service.
     */
    public function storeBill(Request $request, Service $service)
    {
        $validated = $request->validate([
            'bill_number' => 'required|string|max:100',
            'bill_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:bill_date',
            'consumption' => 'nullable|numeric|min:0',
            'consumption_cost' => 'nullable|numeric|min:0',
            'fixed_charges' => 'nullable|numeric|min:0',
            'taxes' => 'nullable|numeric|min:0',
            'late_fees' => 'nullable|numeric|min:0',
            'previous_balance' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:unpaid,paid,overdue,cancelled',
            'notes' => 'nullable|string'
        ]);

        $validated['service_id'] = $service->id;

        // Calculate total amount
        $validated['amount'] = ($validated['consumption_cost'] ?? 0) + ($validated['fixed_charges'] ?? 0);
        $validated['total_amount'] = $validated['amount'] +
                                     ($validated['taxes'] ?? 0) +
                                     ($validated['late_fees'] ?? 0) +
                                     ($validated['previous_balance'] ?? 0);

        ServiceBill::create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Factura registrada exitosamente.');
    }

    /**
     * Update payment information for a bill.
     */
    public function updateBillPayment(Request $request, ServiceBill $bill)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:paid,unpaid,overdue,cancelled',
            'payment_date' => 'nullable|required_if:status,paid|date',
            'payment_method' => 'nullable|string|in:cash,check,transfer,debit,credit,other',
            'payment_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $bill->update($validated);

        return redirect()->route('services.show', $bill->service)
            ->with('success', 'Información de pago actualizada exitosamente.');
    }
}
