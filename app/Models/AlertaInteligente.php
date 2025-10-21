<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertaInteligente extends Model
{
    protected $table = 'alertas_inteligentes';

    protected $fillable = [
        'tipo',
        'severidad',
        'titulo',
        'descripcion',
        'datos',
        'accion_recomendada',
        'leida',
        'leida_en',
        'resuelta',
        'resuelta_en',
    ];

    protected $casts = [
        'datos' => 'array',
        'leida' => 'boolean',
        'leida_en' => 'datetime',
        'resuelta' => 'boolean',
        'resuelta_en' => 'datetime',
    ];

    // Scopes
    public function scopeNoLeidas($query)
    {
        return $query->where('leida', false);
    }

    public function scopeLeidas($query)
    {
        return $query->where('leida', true);
    }

    public function scopeNoResueltas($query)
    {
        return $query->where('resuelta', false);
    }

    public function scopeResueltas($query)
    {
        return $query->where('resuelta', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorSeveridad($query, $severidad)
    {
        return $query->where('severidad', $severidad);
    }

    public function scopeCriticas($query)
    {
        return $query->where('severidad', 'critica');
    }

    public function scopeAltas($query)
    {
        return $query->where('severidad', 'alta');
    }

    // Métodos
    public function marcarLeida()
    {
        $this->update([
            'leida' => true,
            'leida_en' => now(),
        ]);
    }

    public function marcarResuelta()
    {
        $this->update([
            'resuelta' => true,
            'resuelta_en' => now(),
        ]);
    }

    public function esCritica()
    {
        return $this->severidad === 'critica';
    }

    public function getColorClaseAttribute()
    {
        return match($this->severidad) {
            'critica' => 'danger',
            'alta' => 'warning',
            'media' => 'info',
            'baja' => 'secondary',
            default => 'secondary',
        };
    }
}
