<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketMensaje extends Model
{
    protected $table = 'tickets_mensajes';

    protected $fillable = [
        'ticket_id',
        'remitente_tipo',
        'remitente_id',
        'mensaje',
        'archivo_adjunto',
        'leido',
        'leido_en',
    ];

    protected $casts = [
        'leido' => 'boolean',
        'leido_en' => 'datetime',
    ];

    // Relaciones
    public function ticket()
    {
        return $this->belongsTo(TicketSoporte::class, 'ticket_id');
    }

    public function remitente()
    {
        if ($this->remitente_tipo === 'cliente') {
            return $this->belongsTo(UsuarioCliente::class, 'remitente_id');
        }
        return $this->belongsTo(User::class, 'remitente_id');
    }

    // Scopes
    public function scopeNoLeidos($query)
    {
        return $query->where('leido', false);
    }

    public function scopeLeidos($query)
    {
        return $query->where('leido', true);
    }

    public function scopeDeCliente($query)
    {
        return $query->where('remitente_tipo', 'cliente');
    }

    public function scopeDeAdmin($query)
    {
        return $query->where('remitente_tipo', 'admin');
    }

    // Métodos
    public function marcarLeido()
    {
        $this->update([
            'leido' => true,
            'leido_en' => now(),
        ]);
    }

    public function tieneAdjunto()
    {
        return !empty($this->archivo_adjunto);
    }
}
