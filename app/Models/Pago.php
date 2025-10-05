<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha_pago',
        'concepto',
        'categoria',
        'beneficiario',
        'importe',
        'estado',
        'notas'
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'importe' => 'decimal:2'
    ];

    public function getEstadoAttribute($value)
    {
        $fechaPago = Carbon::parse($this->fecha_pago);
        $hoy = Carbon::today();
        
        if ($value === 'pagado') {
            return 'pagado';
        }
        
        if ($fechaPago->lt($hoy)) {
            return 'vencido';
        }
        
        if ($fechaPago->eq($hoy)) {
            return 'hoy';
        }
        
        return 'pendiente';
    }
    
    public function getEstadoColorAttribute()
    {
        return match($this->estado) {
            'vencido' => 'red',
            'hoy' => 'orange',
            'pendiente' => 'green',
            'pagado' => 'gray',
            default => 'gray'
        };
    }
}