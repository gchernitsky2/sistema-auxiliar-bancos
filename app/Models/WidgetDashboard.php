<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WidgetDashboard extends Model
{
    protected $table = 'widgets_dashboard';

    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion',
        'configuracion',
        'fuente_datos',
        'query',
        'orden',
        'ancho',
        'color',
        'icono',
        'activo',
        'user_id',
    ];

    protected $casts = [
        'configuracion' => 'array',
        'orden' => 'integer',
        'ancho' => 'integer',
        'activo' => 'boolean',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden');
    }

    // Métodos
    public function obtenerDatos()
    {
        switch ($this->fuente_datos) {
            case 'query':
                return $this->ejecutarQuery();
            case 'modelo':
                return $this->obtenerDeModelo();
            case 'api':
                return $this->obtenerDeApi();
            default:
                return [];
        }
    }

    protected function ejecutarQuery()
    {
        if (empty($this->query)) {
            return [];
        }

        try {
            return \DB::select($this->query);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    protected function obtenerDeModelo()
    {
        // Implementar lógica según modelo
        return [];
    }

    protected function obtenerDeApi()
    {
        // Implementar lógica de API
        return [];
    }

    public function getClaseColorAttribute()
    {
        return $this->color ?? 'primary';
    }
}
