<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MercadoPagoWebhook extends Model
{
    protected $table = 'mercadopago_webhooks';

    protected $fillable = [
        'mp_id',
        'tipo',
        'accion',
        'payload',
        'procesado',
        'error',
    ];

    protected $casts = [
        'payload' => 'array',
        'procesado' => 'boolean',
    ];

    // Scopes
    public function scopeProcesados($query)
    {
        return $query->where('procesado', true);
    }

    public function scopePendientes($query)
    {
        return $query->where('procesado', false);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // Métodos
    public function marcarProcesado()
    {
        $this->update(['procesado' => true]);
    }

    public function registrarError($mensaje)
    {
        $this->update([
            'procesado' => false,
            'error' => $mensaje,
        ]);
    }
}
