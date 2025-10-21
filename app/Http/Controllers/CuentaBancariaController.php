<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\Banco;

class CuentaBancariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuentas = CuentaBancaria::with('banco')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('cuentas.index', compact('cuentas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bancos = Banco::activos()->orderBy('nombre')->get();
        return view('cuentas.create', compact('bancos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'banco_id' => 'required|exists:bancos,id',
            'numero_cuenta' => 'required|string|max:50|unique:cuentas_bancarias',
            'nombre_cuenta' => 'required|string|max:255',
            'tipo_cuenta' => 'required|in:corriente,ahorros,inversion,credito',
            'moneda' => 'required|string|max:3',
            'saldo_inicial' => 'required|numeric|min:0',
            'fecha_apertura' => 'nullable|date',
            'titular' => 'nullable|string|max:255',
            'clabe' => 'nullable|string|max:20',
            'descripcion' => 'nullable|string',
            'activa' => 'boolean'
        ]);

        $validated['saldo_actual'] = $validated['saldo_inicial'];
        $validated['activa'] = $request->has('activa') ? true : false;

        CuentaBancaria::create($validated);

        return redirect()->route('cuentas.index')
            ->with('success', 'Cuenta bancaria creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cuenta = CuentaBancaria::with(['banco', 'movimientos' => function($query) {
            $query->orderBy('fecha_movimiento', 'desc')->limit(10);
        }])->findOrFail($id);
        
        return view('cuentas.show', compact('cuenta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cuenta = CuentaBancaria::findOrFail($id);
        $bancos = Banco::activos()->orderBy('nombre')->get();
        
        return view('cuentas.edit', compact('cuenta', 'bancos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cuenta = CuentaBancaria::findOrFail($id);
        
        $validated = $request->validate([
            'banco_id' => 'required|exists:bancos,id',
            'numero_cuenta' => 'required|string|max:50|unique:cuentas_bancarias,numero_cuenta,'.$id,
            'nombre_cuenta' => 'required|string|max:255',
            'tipo_cuenta' => 'required|in:corriente,ahorros,inversion,credito',
            'moneda' => 'required|string|max:3',
            'saldo_inicial' => 'required|numeric|min:0',
            'fecha_apertura' => 'nullable|date',
            'titular' => 'nullable|string|max:255',
            'clabe' => 'nullable|string|max:20',
            'descripcion' => 'nullable|string',
            'activa' => 'boolean'
        ]);

        $validated['activa'] = $request->has('activa') ? true : false;
        
        // Recalcular saldo actual si cambió el saldo inicial
        if ($cuenta->saldo_inicial != $validated['saldo_inicial']) {
            $diferencia = $validated['saldo_inicial'] - $cuenta->saldo_inicial;
            $validated['saldo_actual'] = $cuenta->saldo_actual + $diferencia;
        }

        $cuenta->update($validated);

        return redirect()->route('cuentas.index')
            ->with('success', 'Cuenta bancaria actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cuenta = CuentaBancaria::findOrFail($id);
        
        if ($cuenta->movimientos()->exists()) {
            return redirect()->route('cuentas.index')
                ->with('error', 'No se puede eliminar la cuenta porque tiene movimientos asociados.');
        }
        
        $cuenta->delete();

        return redirect()->route('cuentas.index')
            ->with('success', 'Cuenta bancaria eliminada exitosamente.');
    }
    
    /**
     * Set account as principal
     */
    public function setPrincipal(Request $request, string $id)
    {
        try {
            $cuenta = CuentaBancaria::findOrFail($id);

            // Desmarcar todas las otras cuentas como principal
            CuentaBancaria::where('id', '!=', $id)->update(['es_principal' => false]);

            // Marcar esta cuenta como principal
            $cuenta->es_principal = true;
            $cuenta->save();

            return response()->json([
                'success' => true,
                'message' => 'Cuenta principal actualizada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la cuenta principal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Set account as default (por defecto)
     */
    public function setPorDefecto(Request $request, string $id)
    {
        try {
            $cuenta = CuentaBancaria::findOrFail($id);
            $esCuentaPorDefecto = $request->input('es_cuenta_por_defecto', false);

            if ($esCuentaPorDefecto) {
                // Desmarcar todas las otras cuentas como por defecto
                CuentaBancaria::where('id', '!=', $id)->update(['es_cuenta_por_defecto' => false]);

                // Marcar esta cuenta como por defecto
                $cuenta->es_cuenta_por_defecto = true;
                $cuenta->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Cuenta por defecto actualizada exitosamente'
                ]);
            } else {
                // Solo desmarcar esta cuenta
                $cuenta->es_cuenta_por_defecto = false;
                $cuenta->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Cuenta desmarcada como por defecto'
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la cuenta por defecto: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update a single field via AJAX
     */
    public function updateField(Request $request, string $id)
    {
        try {
            $cuenta = CuentaBancaria::findOrFail($id);
            $field = $request->input('field');
            $value = $request->input('value');
            
            // Validar el campo
            $allowedFields = ['numero_cuenta', 'nombre_cuenta', 'saldo_actual', 'saldo_inicial', 
                            'tipo_cuenta', 'moneda', 'titular', 'clabe', 'descripcion', 'activa'];
            
            if (!in_array($field, $allowedFields)) {
                return response()->json(['success' => false, 'message' => 'Campo no permitido'], 403);
            }
            
            // Validación específica por campo
            if ($field === 'saldo_actual' || $field === 'saldo_inicial') {
                $value = floatval($value);
            }
            
            if ($field === 'activa') {
                $value = $value === 'true' || $value === '1' || $value === true;
            }
            
            // Actualizar el campo
            $cuenta->$field = $value;
            $cuenta->save();
            
            // Formatear valor para mostrar
            $displayValue = $value;
            if ($field === 'saldo_actual' || $field === 'saldo_inicial') {
                $displayValue = '$' . number_format($value, 2);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Campo actualizado exitosamente',
                'display_value' => $displayValue,
                'value' => $value
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }
}