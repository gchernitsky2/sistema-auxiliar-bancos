<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlantillaDocumento extends Model
{
    use SoftDeletes;

    protected $table = 'plantillas_documentos';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'contenido_html',
        'contenido_header',
        'contenido_footer',
        'estilos_css',
        'variables',
        'orientacion',
        'tamano_pagina',
        'configuracion',
        'activa',
        'user_id',
    ];

    protected $casts = [
        'variables' => 'array',
        'configuracion' => 'array',
        'activa' => 'boolean',
    ];

    // Relaciones
    public function documentosGenerados()
    {
        return $this->hasMany(DocumentoGenerado::class, 'plantilla_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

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
        $contenido = $this->contenido_html;

        foreach ($variables as $key => $value) {
            $contenido = str_replace("{{" . $key . "}}", $value, $contenido);
        }

        return $contenido;
    }

    public function getVariablesDisponibles()
    {
        return $this->variables ?? [];
    }
}
