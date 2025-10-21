<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SATCertificado extends Model
{
    protected $table = 'sat_certificados';

    protected $fillable = [
        'rfc',
        'nombre_archivo_cer',
        'nombre_archivo_key',
        'certificado',
        'llave_privada',
        'password_llave',
        'fecha_inicio',
        'fecha_vencimiento',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
        'activo' => 'boolean',
    ];

    protected $hidden = [
        'certificado',
        'llave_privada',
        'password_llave',
    ];

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeVigentes($query)
    {
        return $query->where('fecha_vencimiento', '>', now());
    }

    public function scopePorRfc($query, $rfc)
    {
        return $query->where('rfc', $rfc);
    }

    // Métodos
    public function estaVigente()
    {
        return $this->fecha_vencimiento > now();
    }

    public function diasParaVencer()
    {
        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    public function proximoAVencer($dias = 30)
    {
        return $this->diasParaVencer() <= $dias && $this->diasParaVencer() > 0;
    }
}
