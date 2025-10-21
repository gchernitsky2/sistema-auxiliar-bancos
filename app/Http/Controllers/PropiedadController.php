<?php

namespace App\Http\Controllers;

use App\Models\Propiedad;
use Illuminate\Http\Request;

class PropiedadController extends Controller
{
    public function index()
    {
        $propiedades = Propiedad::with('inquilinoActual')->get();

        $estadisticas = [
            'total' => $propiedades->count(),
            'disponibles' => $propiedades->where('estado_ocupacion', 'disponible')->count(),
            'ocupadas' => $propiedades->where('estado_ocupacion', 'ocupada')->count(),
            'mantenimiento' => $propiedades->where('estado_ocupacion', 'mantenimiento')->count(),
        ];

        return view('propiedades.index-gray', compact('propiedades', 'estadisticas'));
    }

    public function create()
    {
        return view('propiedades.create-gray');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'tipo' => 'required|in:casa,departamento,oficina,local_comercial,terreno,otro',
            'estado_ocupacion' => 'required|in:disponible,ocupada,mantenimiento,reservada',
            'habitaciones' => 'nullable|integer|min:0',
            'banos' => 'nullable|integer|min:0',
            'metros_cuadrados' => 'nullable|numeric|min:0',
            'precio_renta' => 'nullable|numeric|min:0',
            'precio_venta' => 'nullable|numeric|min:0',
            'descripcion' => 'nullable|string',
            'fecha_adquisicion' => 'nullable|date',
            'valor_catastral' => 'nullable|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        Propiedad::create($validated);

        return redirect()->route('propiedades.index')->with('success', 'Propiedad creada exitosamente');
    }

    public function show($id)
    {
        $propiedad = Propiedad::with(['inquilinos', 'inquilinoActual'])->findOrFail($id);
        return view('propiedades.show-gray', compact('propiedad'));
    }

    public function edit($id)
    {
        $propiedad = Propiedad::findOrFail($id);
        return view('propiedades.edit-gray', compact('propiedad'));
    }

    public function update(Request $request, $id)
    {
        $propiedad = Propiedad::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:100',
            'codigo_postal' => 'nullable|string|max:10',
            'tipo' => 'required|in:casa,departamento,oficina,local_comercial,terreno,otro',
            'estado_ocupacion' => 'required|in:disponible,ocupada,mantenimiento,reservada',
            'habitaciones' => 'nullable|integer|min:0',
            'banos' => 'nullable|integer|min:0',
            'metros_cuadrados' => 'nullable|numeric|min:0',
            'precio_renta' => 'nullable|numeric|min:0',
            'precio_venta' => 'nullable|numeric|min:0',
            'descripcion' => 'nullable|string',
            'fecha_adquisicion' => 'nullable|date',
            'valor_catastral' => 'nullable|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        $propiedad->update($validated);

        return redirect()->route('propiedades.index')->with('success', 'Propiedad actualizada exitosamente');
    }

    public function destroy($id)
    {
        $propiedad = Propiedad::findOrFail($id);
        $propiedad->delete();

        return redirect()->route('propiedades.index')->with('success', 'Propiedad eliminada exitosamente');
    }

    public function updateField(Request $request, $id)
    {
        $propiedad = Propiedad::findOrFail($id);

        // Si viene un solo campo
        if ($request->has('field')) {
            $field = $request->input('field');
            $value = $request->input('value');
            $propiedad->update([$field => $value]);
        } else {
            // Si vienen múltiples campos (por ejemplo desde la tabla editable de rentas)
            $data = $request->only(['renta_neto', 'iva_porcentaje', 'incluye_iva', 'renta_total', 'dia_pago', 'proxima_fecha_pago']);
            $propiedad->update($data);
        }

        return response()->json(['success' => true, 'message' => 'Campo actualizado exitosamente']);
    }
}
