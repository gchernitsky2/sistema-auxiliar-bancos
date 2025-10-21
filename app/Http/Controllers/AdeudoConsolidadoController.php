<?php

namespace App\Http\Controllers;

use App\Models\AdeudoConsolidado;
use App\Models\Inquilino;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdeudoConsolidadoController extends Controller
{
    /**
     * Dashboard principal de adeudos consolidados
     */
    public function index(Request $request)
    {
        // Sincronizar adeudos
        AdeudoConsolidado::sincronizarDesdeRentas();
        AdeudoConsolidado::sincronizarDesdePagos();

        // Actualizar estados y días de atraso
        AdeudoConsolidado::pendientes()->get()->each->actualizarEstado();

        // Obtener filtros
        $categoria = $request->get('categoria');
        $estado = $request->get('estado');
        $clienteId = $request->get('cliente_id');

        // Query base
        $query = AdeudoConsolidado::query();

        // Aplicar filtros
        if ($categoria) {
            $query->where('categoria', $categoria);
        }
        if ($estado) {
            $query->where('estado', $estado);
        }
        if ($clienteId) {
            $query->porCliente($clienteId);
        }

        // Obtener adeudos
        $adeudos = $query->with(['inquilino', 'propiedad', 'pagos'])
            ->orderBy('fecha_vencimiento', 'asc')
            ->orderBy('estado', 'desc')
            ->paginate(50);

        // Estadísticas generales
        $estadisticas = [
            'total_adeudos' => AdeudoConsolidado::pendientes()->count(),
            'monto_total_pendiente' => AdeudoConsolidado::pendientes()->sum('monto_pendiente'),
            'adeudos_vencidos' => AdeudoConsolidado::vencidos()->count(),
            'monto_vencido' => AdeudoConsolidado::vencidos()->sum('monto_pendiente'),
        ];

        // Estadísticas por categoría
        $porCategoria = AdeudoConsolidado::pendientes()
            ->select('categoria', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(monto_pendiente) as monto'))
            ->groupBy('categoria')
            ->get();

        // Top deudores
        $topDeudores = AdeudoConsolidado::pendientes()
            ->select('cliente_nombre', 'inquilino_id', DB::raw('SUM(monto_pendiente) as deuda_total'), DB::raw('COUNT(*) as cantidad_adeudos'))
            ->groupBy('cliente_nombre', 'inquilino_id')
            ->orderBy('deuda_total', 'desc')
            ->limit(10)
            ->get();

        // Lista de clientes para el filtro
        $clientes = Inquilino::orderBy('nombre')->get();

        return view('adeudos.index', compact(
            'adeudos',
            'estadisticas',
            'porCategoria',
            'topDeudores',
            'clientes',
            'categoria',
            'estado',
            'clienteId'
        ));
    }

    /**
     * Vista detallada de un cliente con todos sus adeudos
     */
    public function porCliente($clienteId)
    {
        $cliente = Inquilino::findOrFail($clienteId);

        $adeudos = AdeudoConsolidado::porCliente($clienteId)
            ->with(['propiedad', 'pagos'])
            ->orderBy('fecha_vencimiento', 'asc')
            ->get();

        // Agrupar por categoría
        $porCategoria = $adeudos->groupBy('categoria')->map(function($grupo) {
            return [
                'cantidad' => $grupo->count(),
                'monto_total' => $grupo->sum('monto_pendiente'),
                'adeudos' => $grupo
            ];
        });

        // Totales
        $totalAdeudos = $adeudos->count();
        $totalMonto = $adeudos->sum('monto_pendiente');
        $totalPagado = $adeudos->sum('monto_pagado');

        return view('adeudos.por-cliente', compact(
            'cliente',
            'adeudos',
            'porCategoria',
            'totalAdeudos',
            'totalMonto',
            'totalPagado'
        ));
    }

    /**
     * Registrar un pago a un adeudo
     */
    public function registrarPago(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'nullable|string',
            'referencia' => 'nullable|string',
            'movimiento_id' => 'nullable|exists:movimientos,id'
        ]);

        $adeudo = AdeudoConsolidado::findOrFail($id);

        if ($request->monto > $adeudo->monto_pendiente) {
            return back()->with('error', 'El monto del pago no puede ser mayor al monto pendiente.');
        }

        $adeudo->registrarPago(
            $request->monto,
            $request->fecha_pago,
            $request->metodo_pago,
            $request->referencia,
            $request->movimiento_id
        );

        return back()->with('success', 'Pago registrado exitosamente.');
    }

    /**
     * Vista para registrar un pago
     */
    public function mostrarFormularioPago($id)
    {
        $adeudo = AdeudoConsolidado::with(['inquilino', 'propiedad'])->findOrFail($id);

        return view('adeudos.pagar', compact('adeudo'));
    }

    /**
     * Sincronizar manualmente todos los adeudos
     */
    public function sincronizar()
    {
        AdeudoConsolidado::sincronizarDesdeRentas();
        AdeudoConsolidado::sincronizarDesdePagos();

        // Actualizar estados
        AdeudoConsolidado::all()->each->actualizarEstado();

        return back()->with('success', 'Adeudos sincronizados exitosamente.');
    }

    /**
     * Exportar reporte de adeudos
     */
    public function exportar(Request $request)
    {
        $categoria = $request->get('categoria');
        $estado = $request->get('estado');

        $query = AdeudoConsolidado::query();

        if ($categoria) {
            $query->where('categoria', $categoria);
        }
        if ($estado) {
            $query->where('estado', $estado);
        }

        $adeudos = $query->with(['inquilino', 'propiedad'])->get();

        // Aquí puedes implementar la exportación a Excel/PDF
        // Por ahora retornamos un JSON para probar

        return response()->json($adeudos);
    }

    /**
     * Obtener estadísticas en tiempo real
     */
    public function estadisticas()
    {
        return response()->json([
            'total_pendiente' => AdeudoConsolidado::pendientes()->sum('monto_pendiente'),
            'total_vencido' => AdeudoConsolidado::vencidos()->sum('monto_pendiente'),
            'por_categoria' => AdeudoConsolidado::pendientes()
                ->select('categoria', DB::raw('SUM(monto_pendiente) as monto'))
                ->groupBy('categoria')
                ->get(),
            'clientes_morosos' => AdeudoConsolidado::vencidos()
                ->select('cliente_nombre')
                ->distinct()
                ->count()
        ]);
    }
}
