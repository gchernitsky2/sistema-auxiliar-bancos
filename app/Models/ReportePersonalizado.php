<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportePersonalizado extends Model
{
    protected $table = 'reportes_personalizados';

    protected $fillable = [
        'nombre',
        'descripcion',
        'codigo',
        'tipo',
        'configuracion',
        'filtros_disponibles',
        'query_base',
        'modelo_principal',
        'relaciones',
        'publico',
        'user_id',
        'activo',
    ];

    protected $casts = [
        'configuracion' => 'array',
        'filtros_disponibles' => 'array',
        'relaciones' => 'array',
        'publico' => 'boolean',
        'activo' => 'boolean',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reportesProgramados()
    {
        return $this->hasMany(ReporteProgramado::class, 'reporte_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePublicos($query)
    {
        return $query->where('publico', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorCodigo($query, $codigo)
    {
        return $query->where('codigo', $codigo);
    }

    // Métodos
    public function ejecutar($filtros = [])
    {
        // Implementar lógica de ejecución del reporte
        // Esto dependerá de la configuración específica
        return [];
    }

    public function getColumnasAttribute()
    {
        return $this->configuracion['columnas'] ?? [];
    }

    public function getFiltrosAttribute()
    {
        return $this->configuracion['filtros'] ?? [];
    }
}
