<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificacionPlantilla extends Model
{
    protected $table = 'notificaciones_plantillas';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'asunto',
        'contenido',
        'variables',
        'activa',
    ];

    protected $casts = [
        'variables' => 'array',
        'activa' => 'boolean',
    ];

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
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
    public function reemplazarVariables($variables)
    {
        $contenido = $this->contenido;
        $asunto = $this->asunto;

        foreach ($variables as $key => $value) {
            $contenido = str_replace("{{" . $key . "}}", $value, $contenido);
            $asunto = str_replace("{{" . $key . "}}", $value, $asunto);
        }

        return [
            'asunto' => $asunto,
            'contenido' => $contenido,
        ];
    }

    public function getVariablesDisponibles()
    {
        return $this->variables ?? [];
    }
}
