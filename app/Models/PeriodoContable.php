<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodoContable extends Model
{
    protected $table = 'periodos_contables';

    protected $fillable = [
        'anio',
        'mes',
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'activo',
        'cerrado_por',
        'fecha_cierre',
        'notas_cierre',
    ];

    protected $casts = [
        'anio' => 'integer',
        'mes' => 'integer',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
        'fecha_cierre' => 'datetime',
    ];

    // Relaciones
    public function polizas()
    {
        return $this->hasMany(PolizaContable::class);
    }

    public function balanzas()
    {
        return $this->hasMany(Balanza::class);
    }

    public function usuarioCierre()
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeAbiertos($query)
    {
        return $query->where('estado', 'abierto');
    }

    public function scopePorAnio($query, $anio)
    {
        return $query->where('anio', $anio);
    }

    // Métodos
    public function cerrar($userId, $notas = null)
    {
        $this->update([
            'estado' => 'cerrado',
            'cerrado_por' => $userId,
            'fecha_cierre' => now(),
            'notas_cierre' => $notas,
            'activo' => false,
        ]);
    }

    public function reabrir()
    {
        $this->update([
            'estado' => 'abierto',
            'activo' => true,
        ]);
    }

    public function bloquear()
    {
        $this->update(['estado' => 'bloqueado']);
    }
}
