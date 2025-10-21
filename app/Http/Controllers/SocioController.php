<?php

namespace App\Http\Controllers;

use App\Models\Socio;
use Illuminate\Http\Request;

class SocioController extends Controller
{
    public function index()
    {
        $socios = Socio::orderBy('nombre')->get();
        return response()->json([
            'success' => true,
            'socios' => $socios
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:socios,nombre',
            'porcentaje' => 'required|numeric|min:0|max:100',
            'activo' => 'boolean',
        ]);

        $socio = Socio::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Socio creado exitosamente',
            'socio' => $socio
        ]);
    }

    public function update(Request $request, $id)
    {
        $socio = Socio::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:socios,nombre,' . $id,
            'porcentaje' => 'required|numeric|min:0|max:100',
            'activo' => 'boolean',
        ]);

        $socio->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Socio actualizado exitosamente',
            'socio' => $socio
        ]);
    }

    public function destroy($id)
    {
        $socio = Socio::findOrFail($id);
        $socio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Socio eliminado exitosamente'
        ]);
    }
}
