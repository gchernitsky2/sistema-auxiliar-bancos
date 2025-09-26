<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoMovimiento extends Model
{
    protected $table = 'tipos_movimiento';
    
    protected $fillable = [
        'nombre',
        'naturaleza',
        'codigo',
        'descripcion',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
