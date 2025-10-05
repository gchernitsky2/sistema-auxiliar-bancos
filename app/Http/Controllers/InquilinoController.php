<?php

namespace App\Http\Controllers;

use App\Models\Inquilino;
use App\Models\Propiedad;
use Illuminate\Http\Request;

class InquilinoController extends Controller
{
    public function index()
    {
        $inquilinos = Inquilino::with('propiedad')->get();

        $estadisticas = [
            'total' => $inquilinos->count(),
            'activos' => $inquilinos->where('estado', 'activo')->count(),
            'pendientes' => $inquilinos->where('estado', 'pendiente')->count(),
            'inactivos' => $inquilinos->where('estado', 'inactivo')->count(),
            'al_corriente' => $inquilinos->where('estado_pago', 'al_corriente')->count(),
            'atrasados' => $inquilinos->where('estado_pago', 'atrasado')->count(),
        ];

        return view('inquilinos.index-gray', compact('inquilinos', 'estadisticas'));
    }

    public function create()
    {
        $propiedades = Propiedad::where('estado_ocupacion', 'disponible')->get();
        return view('inquilinos.create-gray', compact('propiedades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'telefono_emergencia' => 'nullable|string|max:20',
            'estado' => 'required|in:activo,pendiente,inactivo',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'renta_mensual' => 'required|numeric|min:0',
            'deposito' => 'nullable|numeric|min:0',
            'estado_pago' => 'required|in:al_corriente,atrasado,pendiente',
            'dia_pago' => 'nullable|integer|min:1|max:31',
            'notas' => 'nullable|string',
            'referencia_1' => 'nullable|string|max:255',
            'referencia_2' => 'nullable|string|max:255',
        ]);

        $inquilino = Inquilino::create($validated);

        // Actualizar estado de la propiedad
        if ($inquilino->estado === 'activo') {
            $propiedad = Propiedad::find($validated['propiedad_id']);
            $propiedad->update(['estado_ocupacion' => 'ocupada']);
        }

        return redirect()->route('inquilinos.index')->with('success', 'Inquilino creado exitosamente');
    }

    public function show($id)
    {
        $inquilino = Inquilino::with('propiedad')->findOrFail($id);
        return view('inquilinos.show-gray', compact('inquilino'));
    }

    public function edit($id)
    {
        $inquilino = Inquilino::findOrFail($id);
        $propiedades = Propiedad::all();
        return view('inquilinos.edit-gray', compact('inquilino', 'propiedades'));
    }

    public function update(Request $request, $id)
    {
        $inquilino = Inquilino::findOrFail($id);
        $propiedadAnterior = $inquilino->propiedad_id;

        $validated = $request->validate([
            'propiedad_id' => 'required|exists:propiedades,id',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'telefono_emergencia' => 'nullable|string|max:20',
            'estado' => 'required|in:activo,pendiente,inactivo',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'renta_mensual' => 'required|numeric|min:0',
            'deposito' => 'nullable|numeric|min:0',
            'estado_pago' => 'required|in:al_corriente,atrasado,pendiente',
            'dia_pago' => 'nullable|integer|min:1|max:31',
            'notas' => 'nullable|string',
            'referencia_1' => 'nullable|string|max:255',
            'referencia_2' => 'nullable|string|max:255',
        ]);

        $inquilino->update($validated);

        // Actualizar estado de propiedades
        if ($inquilino->estado === 'inactivo' && $propiedadAnterior) {
            $propiedadAnteriorModel = Propiedad::find($propiedadAnterior);
            if ($propiedadAnteriorModel) {
                $propiedadAnteriorModel->update(['estado_ocupacion' => 'disponible']);
            }
        }

        if ($inquilino->estado === 'activo') {
            $propiedad = Propiedad::find($validated['propiedad_id']);
            $propiedad->update(['estado_ocupacion' => 'ocupada']);
        }

        return redirect()->route('inquilinos.index')->with('success', 'Inquilino actualizado exitosamente');
    }

    public function destroy($id)
    {
        $inquilino = Inquilino::findOrFail($id);
        $propiedad = $inquilino->propiedad;

        $inquilino->delete();

        // Actualizar estado de la propiedad si no tiene más inquilinos activos
        if ($propiedad && !$propiedad->inquilinoActual) {
            $propiedad->update(['estado_ocupacion' => 'disponible']);
        }

        return redirect()->route('inquilinos.index')->with('success', 'Inquilino eliminado exitosamente');
    }

    public function updateField(Request $request, $id)
    {
        $inquilino = Inquilino::findOrFail($id);
        $field = $request->input('field');
        $value = $request->input('value');

        $inquilino->update([$field => $value]);

        return response()->json(['success' => true, 'message' => 'Campo actualizado exitosamente']);
    }
}
