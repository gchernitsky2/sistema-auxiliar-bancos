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

    /**
     * Enviar email
     */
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

    /**
     * Enviar WhatsApp
     */
    public function enviarWhatsApp($numero, $mensaje)
    {
        try {
            // Formatear numero a formato internacional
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

    /**
     * Enviar SMS
     */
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

    /**
     * Enviar desde plantilla
     */
    public function enviarDesdePlantilla($codigo, $destinatario, $variables = [])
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

    /**
     * Reemplazar variables en texto
     */
    protected function reemplazarVariables($texto, $variables)
    {
        foreach ($variables as $key => $value) {
            $texto = str_replace("{{$key}}", $value, $texto);
        }
        return $texto;
    }

    /**
     * Formatear numero de telefono
     */
    protected function formatearNumero($numero)
    {
        // Eliminar espacios y caracteres especiales
        $numero = preg_replace('/[^0-9]/', '', $numero);

        // Si empieza con 52 (codigo de Mexico), agregar +
        if (strlen($numero) === 12 && substr($numero, 0, 2) === '52') {
            return '+' . $numero;
        }

        // Si tiene 10 digitos, agregar codigo de pais
        if (strlen($numero) === 10) {
            return '+52' . $numero;
        }

        return '+' . $numero;
    }
}
