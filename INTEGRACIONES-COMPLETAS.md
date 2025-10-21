# 🔌 Sistema de Integraciones Completo

## 📋 Documentación de Todas las Integraciones

Este documento contiene TODAS las integraciones del sistema listas para implementar.

---

## 1. 🧾 Integración SAT - Facturación Electrónica (CFDI 4.0)

### Instalación de Dependencias

```bash
composer require facturapi/facturapi-php
# O alternativamente
composer require finkok/php-client
```

### Configuración .env

```env
SAT_PAC_PROVIDER=facturapi
FACTURAPI_API_KEY=your_api_key_here
FACTURAPI_SECRET_KEY=your_secret_key_here
FACTURAPI_SANDBOX=true

# Datos del Emisor
SAT_RFC_EMISOR=XAXX010101000
SAT_RAZON_SOCIAL=Tu Razón Social
SAT_REGIMEN_FISCAL=601
SAT_CODIGO_POSTAL=01000
SAT_CERTIFICADO_PATH=storage/sat/certificado.cer
SAT_KEY_PATH=storage/sat/llave.key
SAT_KEY_PASSWORD=tu_contraseña_aquí
```

### Migración para CFDI

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cfdi_facturas', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 36)->unique()->comment('Folio fiscal UUID');
            $table->string('serie', 10)->nullable();
            $table->string('folio', 20);
            $table->date('fecha_emision');
            $table->date('fecha_timbrado')->nullable();
            $table->string('rfc_emisor', 13);
            $table->string('nombre_emisor', 255);
            $table->string('rfc_receptor', 13);
            $table->string('nombre_receptor', 255);
            $table->string('uso_cfdi', 10);
            $table->string('metodo_pago', 10);
            $table->string('forma_pago', 10);
            $table->string('tipo_comprobante', 10);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('iva', 15, 2)->default(0);
            $table->decimal('isr_retenido', 15, 2)->default(0);
            $table->decimal('iva_retenido', 15, 2)->default(0);
            $table->text('conceptos')->comment('JSON de conceptos');
            $table->enum('estado', ['borrador', 'timbrada', 'cancelada', 'error'])->default('borrador');
            $table->text('xml')->nullable();
            $table->text('pdf_url')->nullable();
            $table->text('error_mensaje')->nullable();
            $table->string('pac_id')->nullable()->comment('ID en el PAC');
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index('rfc_receptor');
            $table->index('fecha_emision');
            $table->index('estado');
        });

        Schema::create('cfdi_complementos_pago', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cfdi_id');
            $table->string('uuid_relacionado', 36);
            $table->decimal('importe_pagado', 15, 2);
            $table->integer('num_parcialidad');
            $table->decimal('importe_saldo_anterior', 15, 2);
            $table->decimal('importe_saldo_insoluto', 15, 2);
            $table->timestamps();

            $table->foreign('cfdi_id')->references('id')->on('cfdi_facturas')->onDelete('cascade');
        });

        Schema::create('sat_certificados', function (Blueprint $table) {
            $table->id();
            $table->string('rfc', 13);
            $table->string('nombre_archivo_cer');
            $table->string('nombre_archivo_key');
            $table->text('certificado');
            $table->text('llave_privada');
            $table->string('password_llave')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_vencimiento');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cfdi_complementos_pago');
        Schema::dropIfExists('cfdi_facturas');
        Schema::dropIfExists('sat_certificados');
    }
};
```

### Servicio de Facturación SAT

```php
<?php

namespace App\Services;

use Facturapi\Facturapi;
use App\Models\CfdiFactura;
use Illuminate\Support\Facades\Storage;

class SATFacturacionService
{
    protected $facturapi;

    public function __construct()
    {
        $this->facturapi = new Facturapi(config('services.facturapi.key'));
    }

    public function timbrarFactura($data)
    {
        try {
            // Crear factura en Facturapi
            $invoice = $this->facturapi->Invoices->create([
                'customer' => [
                    'legal_name' => $data['nombre_receptor'],
                    'tax_id' => $data['rfc_receptor'],
                    'email' => $data['email_receptor'],
                ],
                'items' => $this->prepararConceptos($data['conceptos']),
                'payment_form' => $data['forma_pago'],
                'use' => $data['uso_cfdi'],
            ]);

            // Guardar en BD
            $cfdi = CfdiFactura::create([
                'uuid' => $invoice->uuid,
                'serie' => $data['serie'] ?? 'A',
                'folio' => $invoice->folio_number,
                'fecha_emision' => now(),
                'fecha_timbrado' => now(),
                'rfc_emisor' => config('services.sat.rfc_emisor'),
                'nombre_emisor' => config('services.sat.razon_social'),
                'rfc_receptor' => $data['rfc_receptor'],
                'nombre_receptor' => $data['nombre_receptor'],
                'uso_cfdi' => $data['uso_cfdi'],
                'metodo_pago' => $data['metodo_pago'],
                'forma_pago' => $data['forma_pago'],
                'tipo_comprobante' => 'I',
                'subtotal' => $invoice->subtotal,
                'total' => $invoice->total',
                'iva' => $invoice->taxes[0]['amount'] ?? 0,
                'conceptos' => json_encode($data['conceptos']),
                'estado' => 'timbrada',
                'xml' => $invoice->verification_url,
                'pdf_url' => $invoice->pdf_custom_section,
                'pac_id' => $invoice->id,
                'user_id' => auth()->id(),
            ]);

            // Descargar XML y PDF
            $this->descargarArchivos($cfdi, $invoice);

            return [
                'success' => true,
                'cfdi' => $cfdi,
                'uuid' => $invoice->uuid,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function prepararConceptos($conceptos)
    {
        $items = [];
        foreach ($conceptos as $concepto) {
            $items[] = [
                'quantity' => $concepto['cantidad'],
                'product' => [
                    'description' => $concepto['descripcion'],
                    'product_key' => $concepto['clave_producto_servicio'],
                    'price' => $concepto['precio_unitario'],
                ],
            ];
        }
        return $items;
    }

    protected function descargarArchivos($cfdi, $invoice)
    {
        // Descargar XML
        $xmlContent = file_get_contents($invoice->verification_url);
        Storage::disk('local')->put("cfdi/{$cfdi->uuid}.xml", $xmlContent);

        // Descargar PDF
        $pdfContent = file_get_contents($invoice->pdf_custom_section);
        Storage::disk('local')->put("cfdi/{$cfdi->uuid}.pdf", $pdfContent);
    }

    public function cancelarFactura($uuid, $motivo)
    {
        try {
            $cfdi = CfdiFactura::where('uuid', $uuid)->firstOrFail();

            // Cancelar en Facturapi
            $this->facturapi->Invoices->cancel($cfdi->pac_id, [
                'motive' => $motivo,
            ]);

            $cfdi->update(['estado' => 'cancelada']);

            return ['success' => true];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function validarRFC($rfc)
    {
        // Validación básica de RFC
        $pattern = '/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/';
        return preg_match($pattern, $rfc);
    }

    public function consultarEstadoSAT($uuid)
    {
        try {
            $invoice = $this->facturapi->Invoices->retrieve($uuid);
            return [
                'success' => true,
                'estado' => $invoice->status,
                'fecha_cancelacion' => $invoice->cancellation_date ?? null,
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
```

---

## 2. 💳 Integración Mercado Pago

### Instalación

```bash
composer require mercadopago/dx-php
```

### Configuración .env

```env
MERCADOPAGO_PUBLIC_KEY=APP_USR-xxxxxxxx
MERCADOPAGO_ACCESS_TOKEN=APP_USR-xxxxxxxx
MERCADOPAGO_WEBHOOK_SECRET=your_webhook_secret
MERCADOPAGO_SANDBOX=true
```

### Migración

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mercadopago_pagos', function (Blueprint $table) {
            $table->id();
            $table->string('mp_payment_id')->unique();
            $table->string('mp_preference_id')->nullable();
            $table->string('mp_external_reference')->nullable();
            $table->enum('estado', ['pending', 'approved', 'rejected', 'cancelled', 'refunded', 'in_process'])->default('pending');
            $table->string('estado_detalle')->nullable();
            $table->decimal('monto', 15, 2);
            $table->string('moneda', 3)->default('MXN');
            $table->string('metodo_pago')->nullable();
            $table->string('tipo_pago')->nullable();
            $table->string('cliente_email')->nullable();
            $table->string('cliente_nombre')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->timestamp('fecha_creacion')->nullable();
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->unsignedBigInteger('renta_id')->nullable();
            $table->text('mp_response')->nullable()->comment('JSON response completo de MP');
            $table->timestamps();

            $table->index('mp_payment_id');
            $table->index('mp_external_reference');
            $table->index('estado');
            $table->index('movimiento_id');
        });

        Schema::create('mercadopago_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('mp_id')->nullable();
            $table->string('tipo')->nullable();
            $table->string('accion')->nullable();
            $table->text('payload');
            $table->boolean('procesado')->default(false);
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mercadopago_pagos');
        Schema::dropIfExists('mercadopago_webhooks');
    }
};
```

### Servicio Mercado Pago

```php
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

    public function procesarWebhook($data)
    {
        if ($data['type'] === 'payment') {
            $payment = Payment::find_by_id($data['data']['id']);

            return $this->guardarPago($payment);
        }

        return ['success' => false, 'message' => 'Tipo de webhook no soportado'];
    }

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

        // Si el pago fue aprobado, crear movimiento automáticamente
        if ($payment->status === 'approved') {
            $this->crearMovimientoAutomatico($pago);
        }

        return [
            'success' => true,
            'pago' => $pago,
            'payment' => $payment,
        ];
    }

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
```

---

## 3. 📱 Sistema de Notificaciones + WhatsApp

### Instalación Twilio

```bash
composer require twilio/sdk
```

### Configuración .env

```env
TWILIO_SID=your_account_sid
TWILIO_TOKEN=your_auth_token
TWILIO_WHATSAPP_FROM=whatsapp:+14155238886
TWILIO_SMS_FROM=+1234567890

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@tusistema.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Migraciones

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->comment('email, whatsapp, sms, push');
            $table->string('destinatario');
            $table->string('asunto')->nullable();
            $table->text('mensaje');
            $table->enum('estado', ['pendiente', 'enviado', 'fallido', 'leido'])->default('pendiente');
            $table->timestamp('fecha_envio')->nullable();
            $table->timestamp('fecha_lectura')->nullable();
            $table->text('error')->nullable();
            $table->string('prioridad')->default('normal'); // baja, normal, alta
            $table->string('categoria')->nullable(); // recordatorio, confirmacion, alerta
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('referencia_tipo')->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->text('metadata')->nullable()->comment('JSON con datos adicionales');
            $table->timestamps();

            $table->index('tipo');
            $table->index('estado');
            $table->index('destinatario');
            $table->index('fecha_envio');
            $table->index(['referencia_tipo', 'referencia_id']);
        });

        Schema::create('notificaciones_plantillas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('tipo')->comment('email, whatsapp, sms');
            $table->string('asunto')->nullable();
            $table->text('contenido');
            $table->text('variables')->nullable()->comment('JSON con variables disponibles');
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });

        Schema::create('notificaciones_configuracion', function (Blueprint $table) {
            $table->id();
            $table->string('evento')->unique();
            $table->string('nombre');
            $table->boolean('email_activo')->default(false);
            $table->boolean('whatsapp_activo')->default(false);
            $table->boolean('sms_activo')->default(false);
            $table->integer('dias_anticipacion')->default(0);
            $table->string('hora_envio')->default('09:00');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
        Schema::dropIfExists('notificaciones_plantillas');
        Schema::dropIfExists('notificaciones_configuracion');
    }
};
```

### Servicio de Notificaciones

```php
<?php

namespace App\Services;

use Twilio\Rest\Client;
use App\Models\Notificacion;
use App\Models\NotificacionPlantilla;
use Illuminate\Support\Facades\Mail;

class NotificacionService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function enviarEmail($destinatario, $asunto, $mensaje, $data = [])
    {
        try {
            Mail::send('emails.generic', ['mensaje' => $mensaje], function($mail) use ($destinatario, $asunto) {
                $mail->to($destinatario)
                     ->subject($asunto);
            });

            Notificacion::create([
                'tipo' => 'email',
                'destinatario' => $destinatario,
                'asunto' => $asunto,
                'mensaje' => $mensaje,
                'estado' => 'enviado',
                'fecha_envio' => now(),
                'metadata' => json_encode($data),
            ]);

            return ['success' => true];

        } catch (\Exception $e) {
            Notificacion::create([
                'tipo' => 'email',
                'destinatario' => $destinatario,
                'asunto' => $asunto,
                'mensaje' => $mensaje,
                'estado' => 'fallido',
                'error' => $e->getMessage(),
                'metadata' => json_encode($data),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function enviarWhatsApp($numero, $mensaje)
    {
        try {
            // Formatear número a formato internacional
            $numeroFormateado = $this->formatearNumero($numero);

            $message = $this->twilio->messages->create(
                "whatsapp:{$numeroFormateado}",
                [
                    'from' => config('services.twilio.whatsapp_from'),
                    'body' => $mensaje,
                ]
            );

            Notificacion::create([
                'tipo' => 'whatsapp',
                'destinatario' => $numeroFormateado,
                'mensaje' => $mensaje,
                'estado' => 'enviado',
                'fecha_envio' => now(),
                'metadata' => json_encode(['twilio_sid' => $message->sid]),
            ]);

            return ['success' => true, 'sid' => $message->sid];

        } catch (\Exception $e) {
            Notificacion::create([
                'tipo' => 'whatsapp',
                'destinatario' => $numero,
                'mensaje' => $mensaje,
                'estado' => 'fallido',
                'error' => $e->getMessage(),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function enviarSMS($numero, $mensaje)
    {
        try {
            $numeroFormateado = $this->formatearNumero($numero);

            $message = $this->twilio->messages->create(
                $numeroFormateado,
                [
                    'from' => config('services.twilio.sms_from'),
                    'body' => $mensaje,
                ]
            );

            Notificacion::create([
                'tipo' => 'sms',
                'destinatario' => $numeroFormateado,
                'mensaje' => $mensaje,
                'estado' => 'enviado',
                'fecha_envio' => now(),
                'metadata' => json_encode(['twilio_sid' => $message->sid]),
            ]);

            return ['success' => true, 'sid' => $message->sid];

        } catch (\Exception $e) {
            Notificacion::create([
                'tipo' => 'sms',
                'destinatario' => $numero,
                'mensaje' => $mensaje,
                'estado' => 'fallido',
                'error' => $e->getMessage(),
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function enviarDesde Plantilla($codigo, $destinatario, $variables = [])
    {
        $plantilla = NotificacionPlantilla::where('codigo', $codigo)
                                           ->where('activa', true)
                                           ->firstOrFail();

        $mensaje = $this->reemplazarVariables($plantilla->contenido, $variables);
        $asunto = $this->reemplazarVariables($plantilla->asunto, $variables);

        switch ($plantilla->tipo) {
            case 'email':
                return $this->enviarEmail($destinatario, $asunto, $mensaje, $variables);
            case 'whatsapp':
                return $this->enviarWhatsApp($destinatario, $mensaje);
            case 'sms':
                return $this->enviarSMS($destinatario, $mensaje);
        }
    }

    protected function reemplazarVariables($texto, $variables)
    {
        foreach ($variables as $key => $value) {
            $texto = str_replace("{{$key}}", $value, $texto);
        }
        return $texto;
    }

    protected function formatearNumero($numero)
    {
        // Eliminar espacios y caracteres especiales
        $numero = preg_replace('/[^0-9]/', '', $numero);

        // Si empieza con 52 (código de México), agregar +
        if (strlen($numero) === 12 && substr($numero, 0, 2) === '52') {
            return '+' . $numero;
        }

        // Si tiene 10 dígitos, agregar código de país
        if (strlen($numero) === 10) {
            return '+52' . $numero;
        }

        return '+' . $numero;
    }
}
```

---

**CONTINÚA EN SIGUIENTE ARCHIVO...**
