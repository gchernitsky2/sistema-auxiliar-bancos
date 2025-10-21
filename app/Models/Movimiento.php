<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Movimiento extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'cuenta_bancaria_id',
        'tipo_movimiento_id',
        'fecha_movimiento',
        'fecha_registro',
        'numero_documento',
        'concepto',
        'referencia',
        'beneficiario',
        'monto',
        'tipo',
        'saldo_despues',
        'estado',
        'conciliacion_id',
        'user_id',
        'observaciones',
        'es_www',
        'es_prestamo_socio',
        'es_renta',
        'es_agua',
        'tiene_iva',
        'monto_neto',
        'monto_iva',
        'porcentaje_iva',
        'clase',
        'categoria',
        'cliente',
        'inmueble',
        'oficina_local',
        'metodo_pago',
        'mes_renta',
        'ano_renta',
        'tipo_pago_renta',
        'traspaso_direccion',
        'documento_url'
    ];

    protected $casts = [
        'fecha_movimiento' => 'date',
        'fecha_registro' => 'date',
        'monto' => 'decimal:2',
        'saldo_despues' => 'decimal:2',
        'es_www' => 'boolean',
        'es_prestamo_socio' => 'boolean',
        'es_renta' => 'boolean',
        'es_agua' => 'boolean',
        'tiene_iva' => 'boolean',
        'monto_neto' => 'decimal:2',
        'monto_iva' => 'decimal:2',
        'porcentaje_iva' => 'decimal:2',
        'mes_renta' => 'integer',
        'ano_renta' => 'integer'
    ];

    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

    public function tipoMovimiento()
    {
        return $this->belongsTo(TipoMovimiento::class);
    }

    public function conciliacion()
    {
        return $this->belongsTo(Conciliacion::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documentos()
    {
        return $this->hasMany(MovimientoDocumento::class);
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeConciliados($query)
    {
        return $query->where('estado', 'conciliado');
    }

    public function scopePorPeriodo($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_movimiento', [$fechaInicio, $fechaFin]);
    }
}
