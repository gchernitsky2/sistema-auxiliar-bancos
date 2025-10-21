<?php

namespace App\Http\Controllers;

use App\Models\Adeudo;
use Illuminate\Http\Request;

class AdeudoController extends Controller
{
    public function crearRenta(Request $request)
    {
        try {
            $validated = $request->validate([
                'tipo' => 'required|string',
                'descripcion' => 'required|string',
                'monto' => 'required|numeric|min:0',
                'fecha_vencimiento' => 'required|date',
                'estado' => 'required|string',
                'prioridad' => 'required|string',
                'proveedor' => 'required|string',
                'recurrente' => 'boolean',
                'frecuencia' => 'nullable|string',
                'dias_alerta' => 'nullable|integer'
            ]);

            // Verificar si ya existe este adeudo
            $existe = Adeudo::where('tipo', 'renta')
                ->where('proveedor', $validated['proveedor'])
                ->where('fecha_vencimiento', $validated['fecha_vencimiento'])
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un adeudo de renta para este inquilino en esta fecha'
                ], 422);
            }

            $adeudo = Adeudo::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Adeudo creado exitosamente',
                'adeudo' => $adeudo
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear adeudo: ' . $e->getMessage()
            ], 500);
        }
    }
}
