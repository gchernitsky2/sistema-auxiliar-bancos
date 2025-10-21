<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PolizaContable extends Model
{
    use SoftDeletes;

    protected $table = 'polizas_contables';

    protected $fillable = [
        'folio',
        'tipo',
        'fecha',
        'periodo_contable_id',
        'concepto',
        'descripcion',
        'total_debe',
        'total_haber',
        'cuadrada',
        'estado',
        'user_id',
        'aprobada_por',
        'fecha_aprobacion',
        'origen',
        'movimiento_id',
        'notas'
    ];

    protected $casts = [
        'fecha' => 'date',
        'cuadrada' => 'boolean',
        'total_debe' => 'decimal:2',
        'total_haber' => 'decimal:2',
        'fecha_aprobacion' => 'datetime',
    ];

    // Relaciones
    public function detalles()
    {
        return $this->hasMany(PolizaDetalle::class);
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoContable::class, 'periodo_contable_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobada_por');
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorPeriodo($query, $periodoId)
    {
        return $query->where('periodo_contable_id', $periodoId);
    }

    // Métodos
    public function calcularTotales()
    {
        $this->total_debe = $this->detalles()->sum('debe');
        $this->total_haber = $this->detalles()->sum('haber');
        $this->cuadrada = abs($this->total_debe - $this->total_haber) < 0.01;
        $this->save();
    }

    public function aprobar($userId)
    {
        if (!$this->cuadrada) {
            throw new \Exception('No se puede aprobar una póliza descuadrada');
        }

        $this->estado = 'aprobada';
        $this->aprobada_por = $userId;
        $this->fecha_aprobacion = now();
        $this->save();

        // Generar asientos contables
        $this->generarAsientos();
    }

    public function generarAsientos()
    {
        foreach ($this->detalles as $detalle) {
            if ($detalle->debe > 0) {
                AsientoContable::create([
                    'poliza_detalle_id' => $detalle->id,
                    'cuenta_codigo' => $detalle->cuenta_codigo,
                    'fecha' => $this->fecha,
                    'tipo' => 'cargo',
                    'monto' => $detalle->debe,
                    'saldo' => 0, // Se calcula después
                    'concepto' => $detalle->concepto,
                    'referencia' => $this->folio,
                ]);
            }

            if ($detalle->haber > 0) {
                AsientoContable::create([
                    'poliza_detalle_id' => $detalle->id,
                    'cuenta_codigo' => $detalle->cuenta_codigo,
                    'fecha' => $this->fecha,
                    'tipo' => 'abono',
                    'monto' => $detalle->haber,
                    'saldo' => 0, // Se calcula después
                    'concepto' => $detalle->concepto,
                    'referencia' => $this->folio,
                ]);
            }
        }
    }

    public static function generarFolio($tipo, $periodo)
    {
        $prefijos = [
            'ingreso' => 'PIN',
            'egreso' => 'PEG',
            'diario' => 'PDI',
        ];

        $prefijo = $prefijos[$tipo];
        $ultimaPoliza = static::where('tipo', $tipo)
                              ->where('periodo_contable_id', $periodo->id)
                              ->orderBy('id', 'desc')
                              ->first();

        $numero = $ultimaPoliza ? intval(substr($ultimaPoliza->folio, -5)) + 1 : 1;

        return sprintf('%s-%d-%02d-%05d', $prefijo, $periodo->anio, $periodo->mes, $numero);
    }
}
