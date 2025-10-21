<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonorarioAdministracion extends Model
{
    protected $table = 'honorarios_administracion';

    protected $fillable = [
        'renta_mes_id',
        'cliente',
        'inmueble_nombre',
        'mes',
        'anio',
        'renta_base',
        'porcentaje_honorarios',
        'monto_honorarios',
        'estado',
        'fecha_cobro',
        'notas'
    ];

    protected $casts = [
        'renta_base' => 'decimal:2',
        'porcentaje_honorarios' => 'decimal:2',
        'monto_honorarios' => 'decimal:2',
        'mes' => 'integer',
        'anio' => 'integer',
        'fecha_cobro' => 'datetime'
    ];

    public function rentaMes()
    {
        return $this->belongsTo(RentaMes::class, 'renta_mes_id');
    }
}
