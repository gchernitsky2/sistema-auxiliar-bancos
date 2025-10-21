<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionConfiguracion extends Model
{
    protected $table = 'notificaciones_configuracion';

    protected $fillable = [
        'evento',
        'nombre',
        'email_activo',
        'whatsapp_activo',
        'sms_activo',
        'dias_anticipacion',
        'hora_envio',
        'descripcion',
    ];

    protected $casts = [
        'email_activo' => 'boolean',
        'whatsapp_activo' => 'boolean',
        'sms_activo' => 'boolean',
        'dias_anticipacion' => 'integer',
    ];

    // Scopes
    public function scopeEmailActivo($query)
    {
        return $query->where('email_activo', true);
    }

    public function scopeWhatsappActivo($query)
    {
        return $query->where('whatsapp_activo', true);
    }

    public function scopeSmsActivo($query)
    {
        return $query->where('sms_activo', true);
    }

    public function scopePorEvento($query, $evento)
    {
        return $query->where('evento', $evento);
    }

    // Métodos
    public function tieneNotificacionesActivas()
    {
        return $this->email_activo || $this->whatsapp_activo || $this->sms_activo;
    }

    public function getCanalesActivos()
    {
        $canales = [];

        if ($this->email_activo) {
            $canales[] = 'email';
        }

        if ($this->whatsapp_activo) {
            $canales[] = 'whatsapp';
        }

        if ($this->sms_activo) {
            $canales[] = 'sms';
        }

        return $canales;
    }
}
