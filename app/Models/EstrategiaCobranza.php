<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstrategiaCobranza extends Model
{
    protected $table = 'estrategias_cobranza';

    protected $fillable = [
        'nombre',
        'descripcion',
        'dias_vencido_min',
        'dias_vencido_max',
        'tipo_accion',
        'canal',
        'mensaje_template',
        'automatica',
        'frecuencia_dias',
        'activa',
    ];

    protected $casts = [
        'dias_vencido_min' => 'integer',
        'dias_vencido_max' => 'integer',
        'automatica' => 'boolean',
        'frecuencia_dias' => 'integer',
        'activa' => 'boolean',
    ];

    // Relaciones
    public function acciones()
    {
        return $this->hasMany(AccionCobranza::class, 'estrategia_id');
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function scopeAutomaticas($query)
    {
        return $query->where('automatica', true);
    }

    public function scopePorRangoDias($query, $dias)
    {
        return $query->where('dias_vencido_min', '<=', $dias)
                     ->where(function($q) use ($dias) {
                         $q->whereNull('dias_vencido_max')
                           ->orWhere('dias_vencido_max', '>=', $dias);
                     });
    }

    // Métodos
    public function aplicaParaDias($diasVencido)
    {
        if ($this->dias_vencido_max === null) {
            return $diasVencido >= $this->dias_vencido_min;
        }

        return $diasVencido >= $this->dias_vencido_min
            && $diasVencido <= $this->dias_vencido_max;
    }

    public function generarMensaje($variables = [])
    {
        $mensaje = $this->mensaje_template;

        foreach ($variables as $key => $value) {
            $mensaje = str_replace("{{" . $key . "}}", $value, $mensaje);
        }

        return $mensaje;
    }
}
