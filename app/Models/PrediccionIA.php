<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrediccionIA extends Model
{
    protected $table = 'predicciones_ia';

    protected $fillable = [
        'tipo',
        'entidad_tipo',
        'entidad_id',
        'periodo_prediccion',
        'valor_predicho',
        'confianza',
        'factores',
        'datos_entrenamiento',
        'calculado_en',
    ];

    protected $casts = [
        'periodo_prediccion' => 'date',
        'valor_predicho' => 'decimal:2',
        'confianza' => 'decimal:2',
        'factores' => 'array',
        'datos_entrenamiento' => 'array',
        'calculado_en' => 'datetime',
    ];

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorEntidad($query, $tipo, $id)
    {
        return $query->where('entidad_tipo', $tipo)
                     ->where('entidad_id', $id);
    }

    public function scopePorPeriodo($query, $periodo)
    {
        return $query->where('periodo_prediccion', $periodo);
    }

    public function scopeAltaConfianza($query, $minimo = 70)
    {
        return $query->where('confianza', '>=', $minimo);
    }

    public function scopeRecientes($query, $dias = 30)
    {
        return $query->where('calculado_en', '>=', now()->subDays($dias));
    }

    // Métodos
    public function getConfianzaClasificacionAttribute()
    {
        if ($this->confianza >= 80) {
            return 'alta';
        } elseif ($this->confianza >= 60) {
            return 'media';
        } else {
            return 'baja';
        }
    }

    public function esConfiable($minimoConfianza = 70)
    {
        return $this->confianza >= $minimoConfianza;
    }
}
