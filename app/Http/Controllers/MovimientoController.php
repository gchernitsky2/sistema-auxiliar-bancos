<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use App\Models\TipoMovimiento;
use App\Models\Adeudo;
use App\Models\Propiedad;
use App\Models\Inquilino;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
        // Convertir campos booleanos antes de la validación
        $booleanFields = ['es_www', 'es_prestamo_socio', 'es_renta', 'es_agua', 'tiene_iva',
                          'iva_desglosado', 'www_pago', 'www_regreso', 'www_comision'];

        foreach ($booleanFields as $field) {
            if ($request->has($field)) {
                $value = $request->input($field);
                // Convertir "on", "1", 1, true a booleano true, todo lo demás a false
                $request->merge([
                    $field => filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false
                ]);
            }
        }

        $validated = $request->validate([
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'tipo_movimiento_id' => 'nullable|exists:tipos_movimiento,id',
            'tipo_operacion' => 'required|in:ingreso,egreso,traspaso',
            'fecha_movimiento' => 'required|date',
            'numero_documento' => 'nullable|string|max:50',
            'concepto' => 'required|string',
            'referencia' => 'nullable|string|max:100',
            'beneficiario' => 'nullable|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'observaciones' => 'nullable|string',
            'es_www' => 'nullable|boolean',
            'es_prestamo_socio' => 'nullable|boolean',
            'es_renta' => 'nullable|boolean',
            'es_agua' => 'nullable|boolean',
            'tiene_iva' => 'nullable|boolean',
            'iva_desglosado' => 'nullable|boolean',
            'porcentaje_iva' => 'nullable|numeric',
            'monto_neto' => 'nullable|numeric',
            'monto_iva' => 'nullable|numeric',
            'clase' => 'nullable|string',
            'categoria' => 'nullable|string',
            'cliente' => 'nullable|string',
            'inmueble' => 'nullable|string',
            'oficina_local' => 'nullable|string',
            'metodo_pago' => 'nullable|string',
            'www_pago' => 'nullable|boolean',
            'www_regreso' => 'nullable|boolean',
            'www_comision' => 'nullable|boolean',
            'mes_renta' => 'nullable|integer|min:1|max:12',
            'ano_renta' => 'nullable|integer',
            'tipo_pago_renta' => 'nullable|string',
            'traspaso_direccion' => 'nullable|string',
            'return_url' => 'nullable|string'
        ]);

        DB::transaction(function () use ($validated, $request) {
            $cuenta = CuentaBancaria::findOrFail($validated['cuenta_bancaria_id']);

            $saldoAnterior = $cuenta->saldo_actual;

            // Si no hay tipo_movimiento_id, dejarlo como null
            if (empty($validated['tipo_movimiento_id'])) {
                $validated['tipo_movimiento_id'] = null;
            }

            // Determinar tipo basado en el tipo de operación del formulario
            $tipoOperacion = $validated['tipo_operacion'];

            if ($tipoOperacion === 'egreso') {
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
            $validated['es_renta'] = $validated['es_renta'] ?? false;
            $validated['es_agua'] = $validated['es_agua'] ?? false;
            $validated['www_pago'] = $validated['www_pago'] ?? false;
            $validated['www_regreso'] = $validated['www_regreso'] ?? false;
            $validated['www_comision'] = $validated['www_comision'] ?? false;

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
            
            $movimiento = Movimiento::create($validated);
            $cuenta->save();

            // Si es un cobro de renta (ingreso + es_renta = true), marcar adeudo como pagado
            if ($validated['es_renta'] && $tipoOperacion === 'ingreso') {
                $this->procesarCobroRenta($movimiento, $validated);
            }
        });

        // Determinar la URL de retorno
        $returnUrl = $request->input('return_url');

        // Validar que la URL de retorno sea segura (dentro del dominio)
        if ($returnUrl && filter_var($returnUrl, FILTER_VALIDATE_URL)) {
            // Verificar que la URL pertenezca al mismo dominio
            $parsedUrl = parse_url($returnUrl);
            $currentHost = parse_url(url('/'), PHP_URL_HOST);

            if (isset($parsedUrl['host']) && $parsedUrl['host'] === $currentHost) {
                return redirect($returnUrl)
                    ->with('success', 'Movimiento registrado exitosamente.');
            }
        }

        // Si no hay URL de retorno válida, usar la ruta por defecto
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

    /**
     * Procesar cobro de renta automáticamente
     * Busca y marca como pagado el adeudo de renta correspondiente
     */
    private function procesarCobroRenta($movimiento, $validated)
    {
        try {
            // Intentar obtener información del movimiento
            $mesRenta = $validated['mes_renta'] ?? null;
            $anoRenta = $validated['ano_renta'] ?? null;
            $inmueble = $validated['inmueble'] ?? $validated['cliente'] ?? null;

            // Si no hay mes/año específico, usar el mes actual
            if (!$mesRenta || !$anoRenta) {
                $mesRenta = now()->month;
                $anoRenta = now()->year;
            }

            // Buscar adeudo de renta pendiente o vencido
            $adeudo = null;

            // Opción 1: Buscar por mes/año y propiedad/inquilino si está especificado
            if ($inmueble) {
                // Intentar buscar por propiedad
                $propiedad = Propiedad::where('nombre', 'LIKE', "%{$inmueble}%")->first();
                if ($propiedad) {
                    $adeudo = Adeudo::where('tipo', 'renta')
                        ->where('propiedad_id', $propiedad->id)
                        ->whereIn('estado', ['pendiente', 'vencido', 'parcial'])
                        ->whereMonth('fecha_vencimiento', $mesRenta)
                        ->whereYear('fecha_vencimiento', $anoRenta)
                        ->first();
                }

                // Si no se encontró, buscar por inquilino
                if (!$adeudo) {
                    $inquilino = Inquilino::where('nombre', 'LIKE', "%{$inmueble}%")->first();
                    if ($inquilino) {
                        $adeudo = Adeudo::where('tipo', 'renta')
                            ->where('inquilino_id', $inquilino->id)
                            ->whereIn('estado', ['pendiente', 'vencido', 'parcial'])
                            ->whereMonth('fecha_vencimiento', $mesRenta)
                            ->whereYear('fecha_vencimiento', $anoRenta)
                            ->first();
                    }
                }
            }

            // Opción 2: Si no se especificó inmueble o no se encontró, buscar por mes/año/monto
            if (!$adeudo) {
                $adeudo = Adeudo::where('tipo', 'renta')
                    ->whereIn('estado', ['pendiente', 'vencido', 'parcial'])
                    ->whereMonth('fecha_vencimiento', $mesRenta)
                    ->whereYear('fecha_vencimiento', $anoRenta)
                    ->where('monto', '<=', $movimiento->monto * 1.05) // Tolerancia del 5%
                    ->where('monto', '>=', $movimiento->monto * 0.95)
                    ->first();
            }

            // Opción 3: Buscar el adeudo más antiguo pendiente del mismo monto aproximado
            if (!$adeudo) {
                $adeudo = Adeudo::where('tipo', 'renta')
                    ->whereIn('estado', ['pendiente', 'vencido', 'parcial'])
                    ->where('monto', '<=', $movimiento->monto * 1.05)
                    ->where('monto', '>=', $movimiento->monto * 0.95)
                    ->orderBy('fecha_vencimiento', 'asc')
                    ->first();
            }

            // Si se encontró un adeudo, marcarlo como pagado
            if ($adeudo) {
                $adeudo->estado = 'pagado';
                $adeudo->fecha_pago = $movimiento->fecha_movimiento;
                $adeudo->notas = ($adeudo->notas ? $adeudo->notas . "\n" : '') .
                    "Pagado automáticamente desde movimiento #{$movimiento->id} el " .
                    now()->format('d/m/Y H:i');
                $adeudo->save();

                \Log::info("Adeudo de renta marcado como pagado automáticamente", [
                    'adeudo_id' => $adeudo->id,
                    'movimiento_id' => $movimiento->id,
                    'monto' => $movimiento->monto,
                    'mes' => $mesRenta,
                    'ano' => $anoRenta
                ]);
            } else {
                \Log::warning("No se encontró adeudo de renta para marcar como pagado", [
                    'movimiento_id' => $movimiento->id,
                    'monto' => $movimiento->monto,
                    'mes' => $mesRenta,
                    'ano' => $anoRenta,
                    'inmueble' => $inmueble
                ]);
            }

        } catch (\Exception $e) {
            \Log::error("Error al procesar cobro de renta automático: " . $e->getMessage(), [
                'movimiento_id' => $movimiento->id ?? null,
                'exception' => $e
            ]);
        }
    }
}
