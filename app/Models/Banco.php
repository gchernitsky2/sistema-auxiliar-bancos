<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banco extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'swift',
        'direccion',
        'telefono',
        'email',
        'sitio_web',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function cuentasBancarias()
    {
        return $this->hasMany(CuentaBancaria::class);
    }
    
    // Alias para la relación cuentasBancarias
    public function cuentas()
    {
        return $this->hasMany(CuentaBancaria::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
