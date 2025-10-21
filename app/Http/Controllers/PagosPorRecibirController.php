<?php

namespace App\Http\Controllers;

use App\Models\PagoPorRecibir;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;

class PagosPorRecibirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PagoPorRecibir::query();

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('cliente')) {
            $query->where('cliente', 'like', '%' . $request->cliente . '%');
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha_esperada', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_esperada', '<=', $request->fecha_hasta);
        }

        // Ordenar por fecha esperada
        $pagos = $query->orderBy('fecha_esperada', 'asc')
                      ->orderBy('prioridad', 'asc')
                      ->paginate(20);

        // Estadísticas
        $stats = [
            'total_pendiente' => PagoPorRecibir::pendientes()->sum('monto_pendiente'),
            'total_vencido' => PagoPorRecibir::vencidos()->sum('monto_pendiente'),
            'proximos_7_dias' => PagoPorRecibir::porVencer(7)->sum('monto'),
            'count_pendientes' => PagoPorRecibir::pendientes()->count(),
            'count_vencidos' => PagoPorRecibir::vencidos()->count(),
        ];

        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();

        return view('pagos-por-recibir.index', compact('pagos', 'stats', 'cuentasBancarias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();
        return view('pagos-por-recibir.create', compact('cuentasBancarias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'concepto' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_esperada' => 'required|date',
            'cliente' => 'nullable|string|max:255',
            'propiedad' => 'nullable|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
            'cuenta_destino' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'clase' => 'nullable|string|max:255',
            'prioridad' => 'nullable|integer|min:1|max:5',
            'notas' => 'nullable|string',
            'instrucciones_deposito' => 'nullable|string',
        ]);

        $validated['monto_pendiente'] = $validated['monto'];
        $validated['estado'] = 'pendiente';

        PagoPorRecibir::create($validated);

        return redirect()->route('pagos-por-recibir.index')
                        ->with('success', 'Pago por recibir registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(PagoPorRecibir $pagosPorRecibir)
    {
        return view('pagos-por-recibir.show', compact('pagosPorRecibir'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PagoPorRecibir $pagosPorRecibir)
    {
        $cuentasBancarias = CuentaBancaria::where('activa', true)->get();
        return view('pagos-por-recibir.edit', compact('pagosPorRecibir', 'cuentasBancarias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PagoPorRecibir $pagosPorRecibir)
    {
        $validated = $request->validate([
            'concepto' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'monto' => 'required|numeric|min:0.01',
            'fecha_esperada' => 'required|date',
            'cliente' => 'nullable|string|max:255',
            'propiedad' => 'nullable|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
            'cuenta_destino' => 'nullable|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'clase' => 'nullable|string|max:255',
            'prioridad' => 'nullable|integer|min:1|max:5',
            'notas' => 'nullable|string',
            'instrucciones_deposito' => 'nullable|string',
        ]);

        // Recalcular monto pendiente si cambió el monto total
        if ($validated['monto'] != $pagosPorRecibir->monto) {
            $diferencia = $validated['monto'] - $pagosPorRecibir->monto;
            $validated['monto_pendiente'] = $pagosPorRecibir->monto_pendiente + $diferencia;
        }

        $pagosPorRecibir->update($validated);

        return redirect()->route('pagos-por-recibir.index')
                        ->with('success', 'Pago por recibir actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PagoPorRecibir $pagosPorRecibir)
    {
        $pagosPorRecibir->delete();

        return redirect()->route('pagos-por-recibir.index')
                        ->with('success', 'Pago por recibir eliminado exitosamente');
    }

    /**
     * Marcar como recibido
     */
    public function marcarRecibido(Request $request, PagoPorRecibir $pagosPorRecibir)
    {
        $validated = $request->validate([
            'monto_recibido' => 'required|numeric|min:0.01',
            'movimiento_id' => 'nullable|exists:movimientos,id',
            'fecha_recibida' => 'nullable|date',
        ]);

        $pagosPorRecibir->marcarComoRecibido(
            $validated['monto_recibido'],
            $validated['movimiento_id'] ?? null
        );

        if (isset($validated['fecha_recibida'])) {
            $pagosPorRecibir->fecha_recibida = $validated['fecha_recibida'];
            $pagosPorRecibir->save();
        }

        return redirect()->route('pagos-por-recibir.index')
                        ->with('success', 'Pago marcado como recibido');
    }

    /**
     * Verificar vencimientos
     */
    public function verificarVencimientos()
    {
        $pagos = PagoPorRecibir::where('estado', 'pendiente')
                              ->where('fecha_esperada', '<', now()->toDateString())
                              ->get();

        foreach ($pagos as $pago) {
            $pago->verificarVencimiento();
        }

        return redirect()->route('pagos-por-recibir.index')
                        ->with('success', 'Vencimientos verificados');
    }
}
