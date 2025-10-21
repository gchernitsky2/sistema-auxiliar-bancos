<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tymon\JWTAuth\Contracts\JWTSubject;

class UsuarioCliente extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    protected $table = 'usuarios_clientes';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'password',
        'rfc',
        'direccion',
        'activo',
        'email_verificado',
        'avatar_url',
        'preferencias',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'token_verificacion',
        'token_recuperacion',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'email_verificado' => 'boolean',
        'email_verificado_en' => 'datetime',
        'ultima_sesion' => 'datetime',
        'preferencias' => 'array',
    ];

    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'tipo' => 'cliente',
            'nombre' => $this->nombre,
            'email' => $this->email,
        ];
    }

    // Relaciones
    public function sesiones()
    {
        return $this->hasMany(SesionCliente::class);
    }

    public function tickets()
    {
        return $this->hasMany(TicketSoporte::class);
    }

    public function documentos()
    {
        return $this->hasMany(DocumentoCompartido::class);
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeVerificados($query)
    {
        return $query->where('email_verificado', true);
    }

    // Métodos
    public function enviarNotificacionEmail($asunto, $mensaje)
    {
        // Implementar envío de email
    }

    public function enviarNotificacionWhatsApp($mensaje)
    {
        // Implementar envío de WhatsApp
    }
}
