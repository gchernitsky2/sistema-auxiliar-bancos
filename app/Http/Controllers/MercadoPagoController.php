<?php

namespace App\Http\Controllers;

use App\Services\MercadoPagoService;
use App\Models\MercadoPagoPago;
use App\Models\MercadoPagoWebhook;
use Illuminate\Http\Request;

class MercadoPagoController extends Controller
{
    protected $mercadoPagoService;

    public function __construct(MercadoPagoService $mercadoPagoService)
    {
        $this->mercadoPagoService = $mercadoPagoService;
    }

    /**
     * Crear preferencia de pago
     */
    public function crearPreferencia(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string',
            'monto' => 'required|numeric|min:1',
            'referencia_externa' => 'required|string',
            'cliente_nombre' => 'required|string',
            'cliente_email' => 'required|email',
        ]);

        $resultado = $this->mercadoPagoService->crearPreferenciaPago([
            'titulo' => $request->titulo,
            'monto' => $request->monto,
            'referencia_externa' => $request->referencia_externa,
            'cliente_nombre' => $request->cliente_nombre,
            'cliente_email' => $request->cliente_email,
        ]);

        if ($resultado['success']) {
            return response()->json([
                'message' => 'Preferencia creada exitosamente',
                'preference_id' => $resultado['preference_id'],
                'init_point' => $resultado['init_point'],
                'sandbox_init_point' => $resultado['sandbox_init_point'],
            ]);
        }

        return response()->json([
            'message' => 'Error al crear preferencia',
            'error' => $resultado['error'] ?? 'Error desconocido',
        ], 400);
    }

    /**
     * Webhook de MercadoPago
     */
    public function webhook(Request $request)
    {
        // Registrar webhook
        MercadoPagoWebhook::create([
            'mp_id' => $request->input('id'),
            'tipo' => $request->input('type'),
            'accion' => $request->input('action'),
            'payload' => json_encode($request->all()),
            'procesado' => false,
        ]);

        // Procesar webhook
        if ($request->input('type') === 'payment') {
            $resultado = $this->mercadoPagoService->procesarWebhook([
                'type' => $request->input('type'),
                'data' => [
                    'id' => $request->input('data.id'),
                ],
            ]);

            if ($resultado['success']) {
                MercadoPagoWebhook::where('mp_id', $request->input('id'))
                    ->update(['procesado' => true]);
            }
        }

        return response()->json(['status' => 'ok'], 200);
    }

    /**
     * Success callback
     */
    public function success(Request $request)
    {
        $paymentId = $request->input('payment_id');
        $externalReference = $request->input('external_reference');

        $pago = MercadoPagoPago::where('mp_payment_id', $paymentId)->first();

        return view('mercadopago.success', compact('pago'));
    }

    /**
     * Failure callback
     */
    public function failure(Request $request)
    {
        $externalReference = $request->input('external_reference');

        return view('mercadopago.failure', compact('externalReference'));
    }

    /**
     * Pending callback
     */
    public function pending(Request $request)
    {
        $paymentId = $request->input('payment_id');
        $externalReference = $request->input('external_reference');

        $pago = MercadoPagoPago::where('mp_payment_id', $paymentId)->first();

        return view('mercadopago.pending', compact('pago'));
    }

    /**
     * Listar pagos
     */
    public function index(Request $request)
    {
        $query = MercadoPagoPago::query();

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('fecha_desde')) {
            $query->whereDate('fecha_creacion', '>=', $request->fecha_desde);
        }

        if ($request->has('fecha_hasta')) {
            $query->whereDate('fecha_creacion', '<=', $request->fecha_hasta);
        }

        $pagos = $query->orderBy('fecha_creacion', 'desc')
                       ->paginate(20);

        return response()->json(['pagos' => $pagos]);
    }

    /**
     * Reembolsar pago
     */
    public function reembolsar(Request $request, $paymentId)
    {
        $request->validate([
            'monto' => 'nullable|numeric|min:0',
        ]);

        $resultado = $this->mercadoPagoService->reembolsar(
            $paymentId,
            $request->input('monto')
        );

        if ($resultado['success']) {
            return response()->json([
                'message' => 'Reembolso procesado exitosamente',
                'refund_id' => $resultado['refund_id'],
            ]);
        }

        return response()->json([
            'message' => 'Error al procesar reembolso',
        ], 400);
    }
}
