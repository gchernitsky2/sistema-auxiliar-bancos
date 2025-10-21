<?php

namespace App\Services;

use MercadoPago\SDK;
use MercadoPago\Payment;
use MercadoPago\Preference;
use MercadoPago\Item;
use App\Models\MercadoPagoPago;
use App\Models\Movimiento;

class MercadoPagoService
{
    public function __construct()
    {
        SDK::setAccessToken(config('services.mercadopago.access_token'));
    }

    /**
     * Crear preferencia de pago
     */
    public function crearPreferenciaPago($data)
    {
        $preference = new Preference();

        // Item
        $item = new Item();
        $item->title = $data['titulo'];
        $item->quantity = 1;
        $item->unit_price = $data['monto'];
        $item->currency_id = 'MXN';

        $preference->items = [$item];

        // Datos adicionales
        $preference->external_reference = $data['referencia_externa'];
        $preference->payer = [
            'name' => $data['cliente_nombre'],
            'email' => $data['cliente_email'],
        ];

        // URLs de retorno
        $preference->back_urls = [
            'success' => route('mercadopago.success'),
            'failure' => route('mercadopago.failure'),
            'pending' => route('mercadopago.pending'),
        ];

        $preference->auto_return = 'approved';
        $preference->notification_url = route('mercadopago.webhook');

        $preference->save();

        return [
            'success' => true,
            'preference_id' => $preference->id,
            'init_point' => $preference->init_point,
            'sandbox_init_point' => $preference->sandbox_init_point,
        ];
    }

    /**
     * Crear pago directo
     */
    public function crearPagoDirecto($data)
    {
        $payment = new Payment();

        $payment->transaction_amount = $data['monto'];
        $payment->token = $data['token'];
        $payment->description = $data['descripcion'];
        $payment->installments = $data['cuotas'] ?? 1;
        $payment->payment_method_id = $data['metodo_pago'];
        $payment->payer = [
            'email' => $data['email'],
        ];

        $payment->save();

        if ($payment->status === 'approved') {
            return $this->guardarPago($payment);
        }

        return [
            'success' => false,
            'status' => $payment->status,
            'status_detail' => $payment->status_detail,
        ];
    }

    /**
     * Procesar webhook
     */
    public function procesarWebhook($data)
    {
        if ($data['type'] === 'payment') {
            $payment = Payment::find_by_id($data['data']['id']);

            return $this->guardarPago($payment);
        }

        return ['success' => false, 'message' => 'Tipo de webhook no soportado'];
    }

    /**
     * Guardar pago en base de datos
     */
    protected function guardarPago($payment)
    {
        $pago = MercadoPagoPago::updateOrCreate(
            ['mp_payment_id' => $payment->id],
            [
                'mp_external_reference' => $payment->external_reference,
                'estado' => $payment->status,
                'estado_detalle' => $payment->status_detail,
                'monto' => $payment->transaction_amount,
                'metodo_pago' => $payment->payment_method_id,
                'tipo_pago' => $payment->payment_type_id,
                'cliente_email' => $payment->payer->email ?? null,
                'descripcion' => $payment->description,
                'fecha_aprobacion' => $payment->date_approved,
                'fecha_creacion' => $payment->date_created,
                'mp_response' => json_encode($payment),
            ]
        );

        // Si el pago fue aprobado, crear movimiento automaticamente
        if ($payment->status === 'approved') {
            $this->crearMovimientoAutomatico($pago);
        }

        return [
            'success' => true,
            'pago' => $pago,
            'payment' => $payment,
        ];
    }

    /**
     * Crear movimiento automatico
     */
    protected function crearMovimientoAutomatico($pago)
    {
        // Buscar si ya existe movimiento
        if ($pago->movimiento_id) {
            return;
        }

        // Crear movimiento
        $movimiento = Movimiento::create([
            'cuenta_bancaria_id' => config('mercadopago.cuenta_default_id'),
            'fecha_movimiento' => now(),
            'tipo' => 'abono',
            'concepto' => "Pago MercadoPago - {$pago->descripcion}",
            'monto' => $pago->monto,
            'metodo_pago' => 'mercadopago',
            'referencia' => $pago->mp_payment_id,
            'estado' => 'conciliado',
        ]);

        $pago->update(['movimiento_id' => $movimiento->id]);
    }

    /**
     * Reembolsar pago
     */
    public function reembolsar($paymentId, $monto = null)
    {
        $refund = new \MercadoPago\Refund();
        $refund->payment_id = $paymentId;

        if ($monto) {
            $refund->amount = $monto;
        }

        $refund->save();

        return [
            'success' => true,
            'refund_id' => $refund->id,
            'status' => $refund->status,
        ];
    }
}
