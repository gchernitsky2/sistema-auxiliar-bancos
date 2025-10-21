<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditoriaCambio;
use Illuminate\Support\Facades\DB;

class EdicionUniversalController extends Controller
{
    /**
     * Editar cualquier campo de cualquier modelo con auditoría
     */
    public function editarCampo(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string',
            'id' => 'required|integer',
            'campo' => 'required|string',
            'valor' => 'nullable'
        ]);

        try {
            $modelClass = "App\\Models\\" . $validated['modelo'];

            if (!class_exists($modelClass)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Modelo no encontrado'
                ], 404);
            }

            $registro = $modelClass::findOrFail($validated['id']);
            $valorAnterior = $registro->{$validated['campo']};

            // Guardar auditoría ANTES de cambiar
            AuditoriaCambio::create([
                'modelo' => $validated['modelo'],
                'modelo_id' => $validated['id'],
                'campo' => $validated['campo'],
                'valor_anterior' => $valorAnterior,
                'valor_nuevo' => $validated['valor'],
                'user_id' => 1, // Cambiar por auth()->id() cuando tengas autenticación
                'ip_address' => $request->ip(),
                'accion' => 'update',
                'descripcion' => "Campo '{$validated['campo']}' actualizado"
            ]);

            // Actualizar el registro
            $registro->{$validated['campo']} = $validated['valor'];
            $registro->save();

            return response()->json([
                'success' => true,
                'message' => 'Campo actualizado exitosamente',
                'valor_anterior' => $valorAnterior,
                'valor_nuevo' => $validated['valor'],
                'puede_revertir' => true
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de cambios de un registro (30 días)
     */
    public function obtenerHistorial(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string',
            'id' => 'required|integer',
            'dias' => 'nullable|integer|min:1|max:90'
        ]);

        $historial = AuditoriaCambio::historial(
            $validated['modelo'],
            $validated['id'],
            $validated['dias'] ?? 30
        );

        return response()->json([
            'success' => true,
            'historial' => $historial->map(function($cambio) {
                return [
                    'id' => $cambio->id,
                    'campo' => $cambio->campo,
                    'valor_anterior' => $cambio->valor_anterior,
                    'valor_nuevo' => $cambio->valor_nuevo,
                    'fecha' => $cambio->created_at->format('d/m/Y H:i:s'),
                    'hace' => $cambio->created_at->diffForHumans(),
                    'puede_revertir' => true
                ];
            })
        ]);
    }

    /**
     * Revertir un cambio específico
     */
    public function revertirCambio(Request $request, $auditoriaId)
    {
        try {
            $auditoria = AuditoriaCambio::findOrFail($auditoriaId);

            // Verificar que no haya pasado más de 30 días
            if ($auditoria->created_at < now()->subDays(30)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este cambio es muy antiguo para revertir (más de 30 días)'
                ], 403);
            }

            $modelClass = "App\\Models\\" . $auditoria->modelo;
            $registro = $modelClass::findOrFail($auditoria->modelo_id);

            // Guardar nueva auditoría de la reversión
            AuditoriaCambio::create([
                'modelo' => $auditoria->modelo,
                'modelo_id' => $auditoria->modelo_id,
                'campo' => $auditoria->campo,
                'valor_anterior' => $registro->{$auditoria->campo},
                'valor_nuevo' => $auditoria->valor_anterior,
                'user_id' => 1,
                'ip_address' => $request->ip(),
                'accion' => 'revert',
                'descripcion' => "Reversión de cambio ID: {$auditoriaId}"
            ]);

            // Revertir al valor anterior
            $registro->{$auditoria->campo} = $auditoria->valor_anterior;
            $registro->save();

            return response()->json([
                'success' => true,
                'message' => 'Cambio revertido exitosamente',
                'valor_restaurado' => $auditoria->valor_anterior
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al revertir: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener detalles completos de cualquier registro
     */
    public function obtenerDetalles(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string',
            'id' => 'required|integer'
        ]);

        try {
            $modelClass = "App\\Models\\" . $validated['modelo'];

            if (!class_exists($modelClass)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Modelo no encontrado'
                ], 404);
            }

            $registro = $modelClass::with([])
                ->findOrFail($validated['id']);

            // Obtener campos editables (excluir id, timestamps)
            $camposEditables = array_diff(
                array_keys($registro->getAttributes()),
                ['id', 'created_at', 'updated_at', 'deleted_at']
            );

            // Obtener historial reciente
            $historial = AuditoriaCambio::historial(
                $validated['modelo'],
                $validated['id'],
                7 // Últimos 7 días para el modal
            );

            return response()->json([
                'success' => true,
                'datos' => $registro,
                'campos_editables' => $camposEditables,
                'historial_reciente' => $historial->take(5),
                'total_cambios' => $historial->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener detalles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Autocompletar datos de cliente (inmueble, interior, renta)
     */
    public function autocompletarCliente(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string'
        ]);

        try {
            // Buscar en rentas predeterminadas
            $rentaPred = \App\Models\RentaPredeterminada::where('cliente', $validated['cliente'])
                ->first();

            if ($rentaPred) {
                return response()->json([
                    'success' => true,
                    'encontrado' => true,
                    'datos' => [
                        'cliente' => $rentaPred->cliente,
                        'inmueble_nombre' => $rentaPred->inmueble_nombre,
                        'interior' => $rentaPred->interior,
                        'renta_neto' => $rentaPred->renta_neto,
                        'renta_total' => $rentaPred->renta_total,
                        'iva_porcentaje' => $rentaPred->iva_porcentaje,
                        'iva_monto' => $rentaPred->iva_monto,
                        'incluye_iva' => $rentaPred->incluye_iva
                    ]
                ]);
            }

            // Buscar en rentas del mes más reciente
            $rentaMes = \App\Models\RentaMes::where('cliente', $validated['cliente'])
                ->orderBy('anio', 'desc')
                ->orderBy('mes', 'desc')
                ->first();

            if ($rentaMes) {
                return response()->json([
                    'success' => true,
                    'encontrado' => true,
                    'datos' => [
                        'cliente' => $rentaMes->cliente,
                        'inmueble_nombre' => $rentaMes->inmueble_nombre,
                        'interior' => $rentaMes->interior,
                        'renta_neto' => $rentaMes->renta_neto,
                        'renta_total' => $rentaMes->renta_total,
                        'iva_porcentaje' => $rentaMes->iva_porcentaje,
                        'iva_monto' => $rentaMes->iva_monto,
                        'incluye_iva' => $rentaMes->incluye_iva
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'encontrado' => false,
                'message' => 'Cliente no encontrado en el sistema'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al autocompletar: ' . $e->getMessage()
            ], 500);
        }
    }
}
