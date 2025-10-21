<?php

namespace App\Http\Controllers;

use App\Services\SATFacturacionService;
use App\Models\CfdiFactura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SATController extends Controller
{
    protected $satService;

    public function __construct(SATFacturacionService $satService)
    {
        $this->satService = $satService;
    }

    /**
     * Listar facturas
     */
    public function index(Request $request)
    {
        $query = CfdiFactura::query();

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('fecha_desde')) {
            $query->whereDate('fecha_emision', '>=', $request->fecha_desde);
        }

        if ($request->has('fecha_hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->fecha_hasta);
        }

        if ($request->has('rfc_receptor')) {
            $query->where('rfc_receptor', 'like', '%' . $request->rfc_receptor . '%');
        }

        $facturas = $query->orderBy('fecha_emision', 'desc')
                          ->paginate(20);

        return response()->json([
            'facturas' => $facturas,
        ]);
    }

    /**
     * Timbrar factura
     */
    public function timbrar(Request $request)
    {
        $request->validate([
            'nombre_receptor' => 'required|string',
            'rfc_receptor' => 'required|string|size:13',
            'email_receptor' => 'required|email',
            'uso_cfdi' => 'required|string',
            'forma_pago' => 'required|string',
            'metodo_pago' => 'required|string',
            'conceptos' => 'required|array',
            'conceptos.*.cantidad' => 'required|numeric',
            'conceptos.*.descripcion' => 'required|string',
            'conceptos.*.precio_unitario' => 'required|numeric',
            'conceptos.*.clave_producto_servicio' => 'required|string',
        ]);

        $resultado = $this->satService->timbrarFactura($request->all());

        if ($resultado['success']) {
            return response()->json([
                'message' => 'Factura timbrada exitosamente',
                'uuid' => $resultado['uuid'],
                'cfdi' => $resultado['cfdi'],
            ], 201);
        }

        return response()->json([
            'message' => 'Error al timbrar factura',
            'error' => $resultado['error'],
        ], 400);
    }

    /**
     * Cancelar factura
     */
    public function cancelar(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string|size:36',
            'motivo' => 'required|string',
        ]);

        $resultado = $this->satService->cancelarFactura(
            $request->uuid,
            $request->motivo
        );

        if ($resultado['success']) {
            return response()->json([
                'message' => 'Factura cancelada exitosamente',
            ]);
        }

        return response()->json([
            'message' => 'Error al cancelar factura',
            'error' => $resultado['error'],
        ], 400);
    }

    /**
     * Descargar XML
     */
    public function descargarXML($uuid)
    {
        $cfdi = CfdiFactura::where('uuid', $uuid)->firstOrFail();

        $rutaXML = storage_path("app/cfdi/{$uuid}.xml");

        if (!file_exists($rutaXML)) {
            return response()->json([
                'message' => 'Archivo XML no encontrado',
            ], 404);
        }

        return response()->download($rutaXML);
    }

    /**
     * Descargar PDF
     */
    public function descargarPDF($uuid)
    {
        $cfdi = CfdiFactura::where('uuid', $uuid)->firstOrFail();

        $rutaPDF = storage_path("app/cfdi/{$uuid}.pdf");

        if (!file_exists($rutaPDF)) {
            return response()->json([
                'message' => 'Archivo PDF no encontrado',
            ], 404);
        }

        return response()->download($rutaPDF);
    }

    /**
     * Consultar estado en SAT
     */
    public function consultarEstado($uuid)
    {
        $resultado = $this->satService->consultarEstadoSAT($uuid);

        return response()->json($resultado);
    }

    /**
     * Validar RFC
     */
    public function validarRFC(Request $request)
    {
        $request->validate([
            'rfc' => 'required|string',
        ]);

        $valido = $this->satService->validarRFC($request->rfc);

        return response()->json([
            'valido' => $valido,
            'rfc' => $request->rfc,
        ]);
    }
}
