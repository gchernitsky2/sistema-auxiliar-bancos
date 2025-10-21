<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionLista extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'clave',
        'valor',
        'website',
        'telefono',
        'atencion',
        'email',
        'direccion',
        'rfc',
        'notas',
        'padre',
        'orden',
        'activo',
        'synced_id'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer'
    ];

    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('valor', 'asc');
    }

    public static function obtenerLista($tipo, $padre = null)
    {
        $query = self::tipo($tipo)->activo()->ordenado();
        
        if ($padre !== null) {
            $query->where('padre', $padre);
        }
        
        return $query->get();
    }

    public static function agregarItem($tipo, $valor, $clave = null, $padre = null)
    {
        return self::create([
            'tipo' => $tipo,
            'valor' => $valor,
            'clave' => $clave ?: str_slug($valor, '_'),
            'padre' => $padre
        ]);
    }
}