<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;

class SistemaIntegradoProController extends Controller
{
    public function index()
    {
        return view('sistema-integrado-pro.index-gray');
    }
    
    public function guardarMovimiento(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:abono,cargo,transferencia',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'monto' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string',
            'fecha_movimiento' => 'required|date',
            'categoria' => 'nullable|string',
            'referencia' => 'nullable|string',
            'cuenta_destino_id' => 'nullable|exists:cuentas_bancarias,id'
        ]);
        
        // Si es transferencia, crear dos movimientos
        if ($validated['tipo'] === 'transferencia') {
            // Cargo en cuenta origen
            Movimiento::create([
                'cuenta_bancaria_id' => $validated['cuenta_bancaria_id'],
                'tipo' => 'cargo',
                'monto' => $validated['monto'],
                'descripcion' => 'Transferencia a cuenta: ' . $validated['descripcion'],
                'fecha_movimiento' => $validated['fecha_movimiento'],
                'categoria' => 'TRANSFERENCIA',
                'referencia' => $validated['referencia'] ?? null,
                'estado' => 'pendiente'
            ]);
            
            // Abono en cuenta destino
            if (isset($validated['cuenta_destino_id'])) {
                Movimiento::create([
                    'cuenta_bancaria_id' => $validated['cuenta_destino_id'],
                    'tipo' => 'abono',
                    'monto' => $validated['monto'],
                    'descripcion' => 'Transferencia desde cuenta: ' . $validated['descripcion'],
                    'fecha_movimiento' => $validated['fecha_movimiento'],
                    'categoria' => 'TRANSFERENCIA',
                    'referencia' => $validated['referencia'] ?? null,
                    'estado' => 'pendiente'
                ]);
            }
        } else {
            // Movimiento normal
            Movimiento::create([
                'cuenta_bancaria_id' => $validated['cuenta_bancaria_id'],
                'tipo' => $validated['tipo'],
                'monto' => $validated['monto'],
                'descripcion' => $validated['descripcion'],
                'fecha_movimiento' => $validated['fecha_movimiento'],
                'categoria' => $validated['categoria'] ?? null,
                'referencia' => $validated['referencia'] ?? null,
                'estado' => 'pendiente'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Movimiento guardado exitosamente'
        ]);
    }
}