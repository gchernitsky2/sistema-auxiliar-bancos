<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::orderBy('fecha_pago', 'asc')->get();
        
        $hoy = Carbon::today();
        $enSieteDias = Carbon::today()->addDays(7);
        
        $stats = [
            'vencidos' => Pago::where('fecha_pago', '<', $hoy)->where('estado', '!=', 'pagado')->count(),
            'hoy' => Pago::whereDate('fecha_pago', $hoy)->where('estado', '!=', 'pagado')->count(),
            'proximos' => Pago::whereBetween('fecha_pago', [$hoy->copy()->addDay(), $enSieteDias])->where('estado', '!=', 'pagado')->count(),
            'total' => Pago::where('estado', '!=', 'pagado')->sum('importe')
        ];
        
        // Obtener beneficiarios de la configuración
        $beneficiarios = \App\Models\ConfiguracionLista::obtenerLista('beneficiario');
        
        return view('pagos.index-gray', compact('pagos', 'stats', 'beneficiarios'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha_pago' => 'required|date',
            'concepto' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'beneficiario' => 'nullable|string|max:255',
            'importe' => 'required|numeric|min:0',
            'notas' => 'nullable|string'
        ]);
        
        Pago::create($validated);
        
        return redirect()->route('pagos.gray')->with('success', 'Pago registrado correctamente');
    }
    
    public function update(Request $request, $id)
    {
        $pago = Pago::findOrFail($id);
        
        $validated = $request->validate([
            'fecha_pago' => 'required|date',
            'concepto' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'beneficiario' => 'nullable|string|max:255',
            'importe' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,pagado,vencido',
            'notas' => 'nullable|string'
        ]);
        
        $pago->update($validated);
        
        return redirect()->route('pagos.gray')->with('success', 'Pago actualizado correctamente');
    }
    
    public function destroy($id)
    {
        $pago = Pago::findOrFail($id);
        $pago->delete();
        
        return redirect()->route('pagos.gray')->with('success', 'Pago eliminado correctamente');
    }
    
    public function marcarPagado($id)
    {
        $pago = Pago::findOrFail($id);
        $pago->estado = 'pagado';
        $pago->save();

        return redirect()->route('pagos.gray')->with('success', 'Pago marcado como pagado');
    }

    /**
     * Obtener relación entre rentas generadas y rentas cobradas
     */
    public function getRelacionRentas(Request $request)
    {
        $mes = $request->input('mes', date('n'));
        $ano = $request->input('ano', date('Y'));

        try {
            // Obtener rentas generadas del mes
            $rentasGeneradas = \DB::table('rentas_generadas')
                ->select(
                    'rentas_generadas.id',
                    'rentas_generadas.monto as renta_generada',
                    'rentas_generadas.periodo',
                    'rentas_generadas.created_at as fecha_generada',
                    'inmuebles.nombre as inmueble',
                    'inquilinos.nombre as inquilino',
                    'inmuebles.id as inmueble_id',
                    'inquilinos.id as inquilino_id'
                )
                ->leftJoin('inmuebles', 'rentas_generadas.inmueble_id', '=', 'inmuebles.id')
                ->leftJoin('inquilinos', 'rentas_generadas.inquilino_id', '=', 'inquilinos.id')
                ->whereMonth('rentas_generadas.periodo', $mes)
                ->whereYear('rentas_generadas.periodo', $ano)
                ->get();

            $relaciones = [];

            foreach ($rentasGeneradas as $rentaGenerada) {
                // Buscar cobros relacionados en el auxiliar bancario
                $cobros = \DB::table('movimientos')
                    ->join('tipos_movimiento', 'movimientos.tipo_movimiento_id', '=', 'tipos_movimiento.id')
                    ->select(
                        \DB::raw('SUM(movimientos.monto) as total_cobrado'),
                        \DB::raw('MAX(movimientos.fecha_movimiento) as fecha_cobro')
                    )
                    ->where('tipos_movimiento.tipo', 'ingreso')
                    ->where(function($query) use ($rentaGenerada) {
                        $query->where('movimientos.inmueble', $rentaGenerada->inmueble)
                              ->orWhere('movimientos.cliente', $rentaGenerada->inquilino)
                              ->orWhere('movimientos.concepto', 'LIKE', '%renta%')
                              ->orWhere('movimientos.concepto', 'LIKE', '%' . $rentaGenerada->inmueble . '%');
                    })
                    ->whereMonth('movimientos.fecha_movimiento', $mes)
                    ->whereYear('movimientos.fecha_movimiento', $ano)
                    ->first();

                $totalCobrado = $cobros->total_cobrado ?? 0;
                $fechaCobro = $cobros->fecha_cobro ?? null;

                // Determinar estado
                $estado = 'pendiente';
                if ($totalCobrado >= $rentaGenerada->renta_generada) {
                    $estado = 'cobrado';
                } elseif ($totalCobrado > 0) {
                    $estado = 'parcial';
                }

                $relaciones[] = [
                    'id' => $rentaGenerada->id,
                    'inmueble' => $rentaGenerada->inmueble ?? 'N/A',
                    'inquilino' => $rentaGenerada->inquilino ?? 'N/A',
                    'renta_generada' => $rentaGenerada->renta_generada,
                    'fecha_generada' => Carbon::parse($rentaGenerada->fecha_generada)->format('d/m/Y'),
                    'renta_cobrada' => $totalCobrado,
                    'fecha_cobro' => $fechaCobro ? Carbon::parse($fechaCobro)->format('d/m/Y') : null,
                    'estado' => $estado
                ];
            }

            return response()->json([
                'success' => true,
                'relaciones' => $relaciones
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la relación de rentas: ' . $e->getMessage(),
                'relaciones' => []
            ], 500);
        }
    }
}