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
}