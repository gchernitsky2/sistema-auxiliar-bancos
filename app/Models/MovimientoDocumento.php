<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoDocumento extends Model
{
    protected $fillable = [
        'movimiento_id',
        'tipo',
        'nombre',
        'ruta',
        'url',
        'tipo_archivo',
        'tamano',
        'descripcion'
    ];

    protected $casts = [
        'tamano' => 'integer'
    ];

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    // Accessor para obtener la URL completa del archivo
    public function getUrlCompletaAttribute()
    {
        if ($this->tipo === 'link') {
            return $this->url;
        }

        if ($this->ruta) {
            return asset('storage/' . $this->ruta);
        }

        return null;
    }

    // Método para obtener icono según tipo de archivo
    public function getIconoAttribute()
    {
        if ($this->tipo === 'link') {
            return 'fas fa-link';
        }

        $extension = strtolower($this->tipo_archivo ?? '');

        $iconos = [
            'pdf' => 'fas fa-file-pdf',
            'doc' => 'fas fa-file-word',
            'docx' => 'fas fa-file-word',
            'xls' => 'fas fa-file-excel',
            'xlsx' => 'fas fa-file-excel',
            'jpg' => 'fas fa-file-image',
            'jpeg' => 'fas fa-file-image',
            'png' => 'fas fa-file-image',
            'gif' => 'fas fa-file-image',
            'zip' => 'fas fa-file-archive',
            'rar' => 'fas fa-file-archive',
            'txt' => 'fas fa-file-alt',
        ];

        return $iconos[$extension] ?? 'fas fa-file';
    }
}
