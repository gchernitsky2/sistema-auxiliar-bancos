<?php

namespace App\Http\Controllers;

use App\Models\Adeudo;
use App\Models\Propiedad;
use App\Models\Inquilino;
use App\Models\Movimiento;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentasGeneradasController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();
        $inicioMes = Carbon::now()->startOfMonth();
        $finMes = Carbon::now()->endOfMonth();

        // Obtener todas las propiedades y sus inquilinos
        $propiedades = Propiedad::with('inquilino')->get();
        $inquilinos = Inquilino::where('estado', 'activo')->get();

        // Rentas del mes actual
        $rentasMes = Adeudo::where('tipo', 'renta')
            ->whereBetween('fecha_vencimiento', [$inicioMes, $finMes])
            ->with('propiedad', 'inquilino')
            ->orderBy('fecha_vencimiento', 'desc')
            ->get();

        // Estadísticas
        $rentasGeneradas = $rentasMes->sum('monto');
        $rentasPagadas = Adeudo::where('tipo', 'renta')
            ->where('estado', 'pagado')
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
            ->sum('monto');
        $rentasPorPagar = $rentasGeneradas - $rentasPagadas;

        $rentasPendientes = $rentasMes->where('estado', 'pendiente')->count();
        $rentasVencidas = $rentasMes->where('estado', 'vencido')->count();
        $rentasCobradas = $rentasMes->where('estado', 'pagado')->count();

        // Obtener cuentas bancarias para registrar movimientos
        $cuentasBancarias = CuentaBancaria::all();

        return view('rentas-generadas.index', compact(
            'rentasMes',
            'propiedades',
            'inquilinos',
            'rentasGeneradas',
            'rentasPagadas',
            'rentasPorPagar',
            'rentasPendientes',
            'rentasVencidas',
            'rentasCobradas',
            'cuentasBancarias'
        ));
    }

    public function generarRentas(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $año = $request->input('año', Carbon::now()->year);

        // Obtener propiedades ocupadas
        $propiedades = Propiedad::where('estado', 'ocupada')
            ->with('inquilino')
            ->get();

        $rentasGeneradas = 0;

        foreach ($propiedades as $propiedad) {
            if (!$propiedad->inquilino) continue;

            // Verificar si ya existe una renta para esta propiedad en este mes
            $fechaVencimiento = Carbon::create($año, $mes, 10); // Vence el día 10 de cada mes

            $existe = Adeudo::where('tipo', 'renta')
                ->where('propiedad_id', $propiedad->id)
                ->whereYear('fecha_vencimiento', $año)
                ->whereMonth('fecha_vencimiento', $mes)
                ->exists();

            if (!$existe) {
                Adeudo::create([
                    'tipo' => 'renta',
                    'descripcion' => "Renta {$propiedad->nombre} - {$fechaVencimiento->format('F Y')}",
                    'monto' => $propiedad->renta_mensual ?? 0,
                    'fecha_vencimiento' => $fechaVencimiento,
                    'estado' => 'pendiente',
                    'prioridad' => 'alta',
                    'proveedor' => $propiedad->inquilino->nombre,
                    'propiedad_id' => $propiedad->id,
                    'inquilino_id' => $propiedad->inquilino->id,
                    'recurrente' => true,
                    'frecuencia' => 'mensual',
                    'dias_alerta' => 5
                ]);

                $rentasGeneradas++;
            }
        }

        return redirect()->back()->with('success', "Se generaron {$rentasGeneradas} rentas para " . Carbon::create($año, $mes, 1)->format('F Y'));
    }

    public function marcarPagada(Request $request, $id)
    {
        $adeudo = Adeudo::findOrFail($id);

        $request->validate([
            'cuenta_bancaria_id' => 'required|exists:cuenta_bancarias,id',
            'fecha_pago' => 'required|date',
            'notas' => 'nullable|string'
        ]);

        // Actualizar el adeudo
        $adeudo->update([
            'estado' => 'pagado',
            'fecha_pago' => $request->fecha_pago,
            'notas' => $request->notas
        ]);

        // Crear movimiento bancario
        Movimiento::create([
            'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
            'tipo' => 'abono',
            'monto' => $adeudo->monto,
            'descripcion' => "Pago de renta: {$adeudo->descripcion}",
            'fecha_movimiento' => $request->fecha_pago,
            'categoria' => 'Rentas',
            'subcategoria' => 'Cobro de Renta',
            'estado' => 'conciliado',
            'referencia' => "RENTA-{$adeudo->id}",
            'adeudo_id' => $adeudo->id
        ]);

        return redirect()->back()->with('success', 'Renta marcada como pagada y movimiento registrado');
    }

    public function destroy($id)
    {
        $adeudo = Adeudo::findOrFail($id);

        if ($adeudo->tipo !== 'renta') {
            return redirect()->back()->with('error', 'Solo se pueden eliminar adeudos de tipo renta');
        }

        $adeudo->delete();

        return redirect()->back()->with('success', 'Renta eliminada correctamente');
    }
}
