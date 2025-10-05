<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use App\Models\TipoMovimiento;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Movimiento::with(['cuentaBancaria.banco', 'tipoMovimiento', 'user']);
        
        // Si no hay filtro de cuenta, usar la principal por defecto
        if (!$request->filled('cuenta_id')) {
            $cuentaPrincipal = CuentaBancaria::principal()->first();
            if ($cuentaPrincipal) {
                $request->merge(['cuenta_id' => $cuentaPrincipal->id]);
            }
        }
        
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        
        if ($request->filled('fecha_desde')) {
            $query->where('fecha_movimiento', '>=', $request->fecha_desde);
        }
        
        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_movimiento', '<=', $request->fecha_hasta);
        }
        
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $movimientos = $query->orderBy('fecha_movimiento', 'desc')->paginate(20);
        $cuentas = CuentaBancaria::with('banco')->get();
        
        return view('movimientos.index', compact('movimientos', 'cuentas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cuentas = CuentaBancaria::activas()->get();
        $tiposMovimiento = TipoMovimiento::activos()->get();
        $cuentaPrincipal = CuentaBancaria::principal()->first();
        
        return view('movimientos.create', compact('cuentas', 'tiposMovimiento', 'cuentaPrincipal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'tipo_movimiento_id' => 'required|exists:tipos_movimiento,id',
            'fecha_movimiento' => 'required|date',
            'numero_documento' => 'nullable|string|max:50',
            'concepto' => 'required|string',
            'referencia' => 'nullable|string|max:100',
            'beneficiario' => 'nullable|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'observaciones' => 'nullable|string',
            'es_www' => 'nullable|boolean',
            'es_prestamo_socio' => 'nullable|boolean',
            'tiene_iva' => 'nullable|boolean',
            'porcentaje_iva' => 'nullable|numeric',
            'monto_neto' => 'nullable|numeric',
            'monto_iva' => 'nullable|numeric',
            'clase' => 'nullable|string',
            'categoria' => 'nullable|string',
            'cliente' => 'nullable|string',
            'inmueble' => 'nullable|string',
            'oficina_local' => 'nullable|string',
            'metodo_pago' => 'nullable|string'
        ]);

        DB::transaction(function () use ($validated) {
            $cuenta = CuentaBancaria::findOrFail($validated['cuenta_bancaria_id']);
            $tipoMovimiento = TipoMovimiento::findOrFail($validated['tipo_movimiento_id']);
            
            $saldoAnterior = $cuenta->saldo_actual;
            
            // Determinar tipo basado en el tipo de movimiento
            $validated['tipo'] = $tipoMovimiento->tipo;
            
            if ($validated['tipo'] === 'egreso') {
                $cuenta->saldo_actual -= $validated['monto'];
                $validated['tipo'] = 'cargo';
            } else {
                $cuenta->saldo_actual += $validated['monto'];
                $validated['tipo'] = 'abono';
            }
            
            $validated['saldo_despues'] = $cuenta->saldo_actual;
            $validated['user_id'] = 1; // Usuario por defecto
            $validated['estado'] = 'pendiente';
            
            // Asegurar valores por defecto para campos nuevos
            $validated['es_www'] = $validated['es_www'] ?? false;
            $validated['es_prestamo_socio'] = $validated['es_prestamo_socio'] ?? false;
            
            // Verificar si tiene IVA desglosado marcado
            $validated['tiene_iva'] = isset($request->iva_desglosado) && $request->iva_desglosado ? true : false;
            
            // Calcular IVA si está marcado el checkbox de IVA desglosado
            if ($validated['tiene_iva']) {
                $monto = $validated['monto'];
                $validated['porcentaje_iva'] = 16.00;
                // El IVA siempre está incluido en el monto cuando se marca IVA desglosado
                $validated['monto_neto'] = $monto / 1.16;
                $validated['monto_iva'] = $monto - $validated['monto_neto'];
            } else {
                $validated['monto_neto'] = $validated['monto'];
                $validated['monto_iva'] = 0;
                $validated['porcentaje_iva'] = 0;
            }
            
            Movimiento::create($validated);
            $cuenta->save();
        });

        return redirect()->route('movimientos.index')
            ->with('success', 'Movimiento registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $movimiento = Movimiento::with(['cuentaBancaria', 'tipoMovimiento', 'user', 'conciliacion'])
            ->findOrFail($id);
        
        return view('movimientos.show', compact('movimiento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $movimiento = Movimiento::findOrFail($id);
        
        if ($movimiento->estado === 'conciliado') {
            return redirect()->route('movimientos.index')
                ->with('error', 'No se puede editar un movimiento conciliado.');
        }
        
        $cuentas = CuentaBancaria::activas()->get();
        $tiposMovimiento = TipoMovimiento::activos()->get();
        
        return view('movimientos.edit', compact('movimiento', 'cuentas', 'tiposMovimiento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $movimiento = Movimiento::findOrFail($id);
        
        if ($movimiento->estado === 'conciliado') {
            return redirect()->route('movimientos.index')
                ->with('error', 'No se puede editar un movimiento conciliado.');
        }
        
        $validated = $request->validate([
            'fecha_movimiento' => 'required|date',
            'numero_documento' => 'nullable|string|max:50',
            'concepto' => 'required|string',
            'referencia' => 'nullable|string|max:100',
            'beneficiario' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string'
        ]);

        $movimiento->update($validated);

        return redirect()->route('movimientos.index')
            ->with('success', 'Movimiento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movimiento = Movimiento::findOrFail($id);
        
        if ($movimiento->estado === 'conciliado') {
            return redirect()->route('movimientos.index')
                ->with('error', 'No se puede eliminar un movimiento conciliado.');
        }
        
        DB::transaction(function () use ($movimiento) {
            $cuenta = $movimiento->cuentaBancaria;
            
            if ($movimiento->tipo === 'cargo') {
                $cuenta->saldo_actual += $movimiento->monto;
            } else {
                $cuenta->saldo_actual -= $movimiento->monto;
            }
            
            $cuenta->save();
            $movimiento->delete();
        });

        return redirect()->route('movimientos.index')
            ->with('success', 'Movimiento eliminado exitosamente.');
    }
    
    /**
     * Show the form for creating multiple movements.
     */
    public function createMultiple()
    {
        $cuentas = CuentaBancaria::with('banco')->activas()->get();
        $tiposMovimiento = TipoMovimiento::activos()->orderBy('nombre')->get();
        $cuentaPrincipal = CuentaBancaria::principal()->first();
        
        return view('movimientos.create-multiple', compact('cuentas', 'tiposMovimiento', 'cuentaPrincipal'));
    }
    
    /**
     * Store multiple movements in storage.
     */
    public function storeMultiple(Request $request)
    {
        $request->validate([
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'movimientos' => 'required|array|min:1',
            'movimientos.*.fecha_movimiento' => 'required|date',
            'movimientos.*.tipo' => 'required|in:cargo,abono',
            'movimientos.*.monto' => 'required|numeric|min:0.01',
            'movimientos.*.concepto' => 'required|string|max:255',
            'movimientos.*.referencia' => 'nullable|string|max:100',
            'movimientos.*.beneficiario' => 'nullable|string|max:255',
            'movimientos.*.es_www' => 'nullable|boolean',
            'movimientos.*.es_prestamo_socio' => 'nullable|boolean',
            'movimientos.*.tiene_iva' => 'nullable|boolean',
            'movimientos.*.porcentaje_iva' => 'nullable|numeric',
            'movimientos.*.monto_neto' => 'nullable|numeric',
            'movimientos.*.monto_iva' => 'nullable|numeric'
        ]);
        
        $cuenta = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);
        $totalCargos = 0;
        $totalAbonos = 0;
        $movimientosCreados = [];
        
        DB::beginTransaction();
        
        try {
            foreach ($request->movimientos as $movimientoData) {
                // Crear el movimiento
                $movimiento = new Movimiento();
                $movimiento->cuenta_bancaria_id = $request->cuenta_bancaria_id;
                $movimiento->tipo_movimiento_id = 1; // Tipo por defecto, ajustar según necesidad
                $movimiento->user_id = 1; // Usuario por defecto
                $movimiento->fecha_movimiento = $movimientoData['fecha_movimiento'];
                $movimiento->tipo = $movimientoData['tipo'];
                $movimiento->monto = $movimientoData['monto'];
                $movimiento->concepto = $movimientoData['concepto'];
                $movimiento->referencia = $movimientoData['referencia'] ?? null;
                $movimiento->beneficiario = $movimientoData['beneficiario'] ?? null;
                $movimiento->estado = 'pendiente';
                
                // Nuevos campos
                $movimiento->es_www = $movimientoData['es_www'] ?? false;
                $movimiento->es_prestamo_socio = $movimientoData['es_prestamo_socio'] ?? false;
                $movimiento->tiene_iva = $movimientoData['tiene_iva'] ?? false;
                
                if ($movimiento->tiene_iva) {
                    $movimiento->porcentaje_iva = $movimientoData['porcentaje_iva'] ?? 16;
                    $movimiento->monto_neto = $movimientoData['monto_neto'] ?? null;
                    $movimiento->monto_iva = $movimientoData['monto_iva'] ?? null;
                }
                
                $movimiento->save();
                
                $movimientosCreados[] = $movimiento;
                
                // Acumular totales
                if ($movimientoData['tipo'] === 'cargo') {
                    $totalCargos += $movimientoData['monto'];
                } else {
                    $totalAbonos += $movimientoData['monto'];
                }
            }
            
            // Actualizar saldo de la cuenta
            $cuenta->saldo_actual = $cuenta->saldo_actual + $totalAbonos - $totalCargos;
            $cuenta->save();
            
            DB::commit();
            
            return redirect()->route('movimientos.index')
                ->with('success', 'Se crearon ' . count($movimientosCreados) . ' movimientos exitosamente. Saldo actualizado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear los movimientos: ' . $e->getMessage());
        }
    }
    
    /**
     * Update a single field via AJAX
     */
    public function updateField(Request $request, string $id)
    {
        try {
            $movimiento = Movimiento::findOrFail($id);
            
            if ($movimiento->estado === 'conciliado') {
                return response()->json(['success' => false, 'message' => 'No se puede editar un movimiento conciliado'], 403);
            }
            
            $field = $request->input('field');
            $value = $request->input('value');
            
            // Validar el campo
            $allowedFields = ['concepto', 'monto', 'referencia', 'beneficiario', 'numero_documento', 'observaciones'];
            
            if (!in_array($field, $allowedFields)) {
                return response()->json(['success' => false, 'message' => 'Campo no permitido'], 403);
            }
            
            // Si se cambia el monto, actualizar el saldo de la cuenta
            if ($field === 'monto') {
                $oldMonto = $movimiento->monto;
                $newMonto = floatval($value);
                $diferencia = $newMonto - $oldMonto;
                
                $cuenta = $movimiento->cuentaBancaria;
                if ($movimiento->tipo === 'cargo') {
                    $cuenta->saldo_actual -= $diferencia;
                } else {
                    $cuenta->saldo_actual += $diferencia;
                }
                $cuenta->save();
            }
            
            // Actualizar el campo
            $movimiento->$field = $value;
            $movimiento->save();
            
            // Formatear valor para mostrar
            $displayValue = $value;
            if ($field === 'monto') {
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
