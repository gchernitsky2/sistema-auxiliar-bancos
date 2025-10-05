<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\Movimiento;
use App\Models\Banco;
use Illuminate\Support\Facades\DB;

class SistemaIntegradoController extends Controller
{
    public function index(Request $request)
    {
        // Obtener métricas principales
        $balanceTotal = CuentaBancaria::sum('saldo_actual');
        $cuentasActivas = CuentaBancaria::where('activa', true)->count();
        
        // Obtener ingresos y egresos del mes actual
        $mesActual = now()->month;
        $anioActual = now()->year;
        
        $ingresosDelMes = Movimiento::where('tipo', 'abono')
            ->whereMonth('fecha_movimiento', $mesActual)
            ->whereYear('fecha_movimiento', $anioActual)
            ->sum('monto');
            
        $gastosDelMes = Movimiento::where('tipo', 'cargo')
            ->whereMonth('fecha_movimiento', $mesActual)
            ->whereYear('fecha_movimiento', $anioActual)
            ->sum('monto');
        
        // Obtener cuentas con sus saldos
        $cuentas = CuentaBancaria::with('banco')
            ->where('activa', true)
            ->get();
        
        // Obtener movimientos recientes
        $movimientosRecientes = Movimiento::with(['cuentaBancaria.banco', 'tipoMovimiento'])
            ->orderBy('fecha_movimiento', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Calcular presupuesto (simulado por ahora)
        $presupuestoAnual = 3200000; // $3.2M
        $presupuestoEjecutado = ($ingresosDelMes * 12 * 0.68); // 68% ejecutado
        
        // Calcular porcentajes de cambio (simulados)
        $cambioBalance = 12.5;
        $cambioIngresos = 8.3;
        $cambioGastos = 3.2;
        
        // Movimientos pendientes de conciliar
        $movimientosPendientes = Movimiento::where('estado', 'pendiente')->count();
        $porcentajeConciliado = $movimientosPendientes > 0 ? 
            round((Movimiento::where('estado', 'conciliado')->count() / Movimiento::count()) * 100) : 100;
        
        return view('sistema-integrado.index', compact(
            'balanceTotal',
            'cuentasActivas',
            'ingresosDelMes',
            'gastosDelMes',
            'presupuestoAnual',
            'presupuestoEjecutado',
            'cambioBalance',
            'cambioIngresos',
            'cambioGastos',
            'cuentas',
            'movimientosRecientes',
            'movimientosPendientes',
            'porcentajeConciliado'
        ));
    }
    
    public function guardarMovimiento(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:income,expense,transfer',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'cuenta_destino_id' => 'nullable|exists:cuentas_bancarias,id',
            'monto' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string',
            'fecha' => 'required|date',
            'referencia' => 'nullable|string',
            'categoria' => 'required|string'
        ]);
        
        DB::beginTransaction();
        
        try {
            // Crear movimiento principal
            $movimiento = new Movimiento();
            $movimiento->cuenta_bancaria_id = $validated['cuenta_bancaria_id'];
            $movimiento->tipo = $validated['tipo'] == 'income' ? 'abono' : 'cargo';
            $movimiento->monto = $validated['monto'];
            $movimiento->concepto = $validated['descripcion'];
            $movimiento->fecha_movimiento = $validated['fecha'];
            $movimiento->referencia = $validated['referencia'];
            $movimiento->estado = 'registrado';
            $movimiento->tipo_movimiento_id = 1; // Por defecto
            $movimiento->user_id = 1; // Usuario por defecto
            $movimiento->save();
            
            // Si es transferencia, crear movimiento en cuenta destino
            if ($validated['tipo'] == 'transfer' && $validated['cuenta_destino_id']) {
                $movimientoDestino = new Movimiento();
                $movimientoDestino->cuenta_bancaria_id = $validated['cuenta_destino_id'];
                $movimientoDestino->tipo = 'abono';
                $movimientoDestino->monto = $validated['monto'];
                $movimientoDestino->concepto = 'Transferencia desde cuenta: ' . $validated['descripcion'];
                $movimientoDestino->fecha_movimiento = $validated['fecha'];
                $movimientoDestino->referencia = $validated['referencia'];
                $movimientoDestino->estado = 'registrado';
                $movimientoDestino->tipo_movimiento_id = 1;
                $movimientoDestino->user_id = 1;
                $movimientoDestino->save();
            }
            
            // Actualizar saldos de cuentas
            $cuenta = CuentaBancaria::find($validated['cuenta_bancaria_id']);
            $cuenta->actualizarSaldo();
            
            if ($validated['tipo'] == 'transfer' && $validated['cuenta_destino_id']) {
                $cuentaDestino = CuentaBancaria::find($validated['cuenta_destino_id']);
                $cuentaDestino->actualizarSaldo();
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Movimiento registrado exitosamente'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el movimiento: ' . $e->getMessage()
            ], 500);
        }
    }
}