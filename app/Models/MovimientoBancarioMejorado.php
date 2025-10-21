<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MovimientoBancarioMejorado extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'movimientos_bancarios_mejorado';

    protected $fillable = [
        'fecha',
        'concepto',
        'notas',
        'cuenta_bancaria_id',
        'clase',
        'categoria',
        'beneficiario',
        'metodo_pago',
        'cliente',
        'inmueble',
        'interior',
        'configuracion_renta_id',
        'tipo_movimiento',
        'ingreso',
        'egreso',
        'monto',
        'es_traspaso',
        'es_renta',
        'mes_renta',
        'anio_renta',
        'iva_desglosado',
        'importe_neto',
        'iva',
        'cuenta_destino_id',
        'movimiento_relacionado_id',
        'estado',
        'referencia',
        'archivo_comprobante',
        'link_archivo',
        'folio',
        'creado_por'
    ];

    protected $casts = [
        'fecha' => 'date',
        'ingreso' => 'decimal:2',
        'egreso' => 'decimal:2',
        'monto' => 'decimal:2',
        'es_traspaso' => 'boolean',
        'es_renta' => 'boolean',
        'iva_desglosado' => 'boolean',
        'importe_neto' => 'decimal:2',
        'iva' => 'decimal:2',
    ];

    // Relaciones
    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class, 'cuenta_bancaria_id');
    }

    public function cuentaDestino()
    {
        return $this->belongsTo(CuentaBancaria::class, 'cuenta_destino_id');
    }

    public function configuracionRenta()
    {
        return $this->belongsTo(RentaConfiguracion::class, 'configuracion_renta_id');
    }

    public function movimientoRelacionado()
    {
        return $this->belongsTo(MovimientoBancarioMejorado::class, 'movimiento_relacionado_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    // Scopes
    public function scopeIngresos($query)
    {
        return $query->where('tipo_movimiento', 'ingreso');
    }

    public function scopeEgresos($query)
    {
        return $query->where('tipo_movimiento', 'egreso');
    }

    public function scopeTraspasos($query)
    {
        return $query->where('tipo_movimiento', 'traspaso');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopePorCuenta($query, $cuentaId)
    {
        return $query->where('cuenta_bancaria_id', $cuentaId);
    }

    public function scopePorFecha($query, $fechaInicio, $fechaFin = null)
    {
        if ($fechaFin) {
            return $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
        }
        return $query->where('fecha', $fechaInicio);
    }

    public function scopePorClase($query, $clase)
    {
        return $query->where('clase', $clase);
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    // Métodos auxiliares

    /**
     * Determina automáticamente el tipo de movimiento y asigna los montos
     */
    public function determinarTipoYMontos()
    {
        // Si hay cuenta destino, es traspaso
        if ($this->cuenta_destino_id) {
            $this->tipo_movimiento = 'traspaso';
            $this->es_traspaso = true;
            $this->egreso = $this->monto;
            $this->ingreso = 0;
        }
        // Si la clase es 'Traspaso', es traspaso
        elseif ($this->clase === 'Traspaso') {
            $this->tipo_movimiento = 'traspaso';
            $this->es_traspaso = true;
            $this->egreso = $this->monto;
            $this->ingreso = 0;
        }
        // Si la clase es 'Ingresos', es ingreso
        elseif ($this->clase === 'Ingresos') {
            $this->tipo_movimiento = 'ingreso';
            $this->es_traspaso = false;
            $this->ingreso = $this->monto;
            $this->egreso = 0;
        }
        // Cualquier otra cosa es egreso
        else {
            $this->tipo_movimiento = 'egreso';
            $this->es_traspaso = false;
            $this->egreso = $this->monto;
            $this->ingreso = 0;
        }
    }

    /**
     * Crea el movimiento relacionado para traspasos
     */
    public function crearMovimientoTraspaso()
    {
        if (!$this->es_traspaso || !$this->cuenta_destino_id) {
            return null;
        }

        $movimientoDestino = self::create([
            'fecha' => $this->fecha,
            'concepto' => $this->concepto . ' (Traspaso recibido)',
            'notas' => $this->notas,
            'cuenta_bancaria_id' => $this->cuenta_destino_id,
            'clase' => 'Traspaso',
            'categoria' => $this->categoria,
            'beneficiario' => $this->beneficiario,
            'metodo_pago' => $this->metodo_pago,
            'tipo_movimiento' => 'ingreso',
            'ingreso' => $this->monto,
            'egreso' => 0,
            'monto' => $this->monto,
            'es_traspaso' => true,
            'cuenta_destino_id' => $this->cuenta_bancaria_id,
            'movimiento_relacionado_id' => $this->id,
            'estado' => $this->estado,
            'referencia' => $this->referencia,
            'creado_por' => $this->creado_por
        ]);

        // Actualizar este movimiento con el ID del relacionado
        $this->movimiento_relacionado_id = $movimientoDestino->id;
        $this->save();

        return $movimientoDestino;
    }

    /**
     * Cancela el movimiento y su relacionado si es traspaso
     */
    public function cancelar()
    {
        $this->estado = 'cancelado';
        $this->save();

        if ($this->es_traspaso && $this->movimiento_relacionado_id) {
            $relacionado = self::find($this->movimiento_relacionado_id);
            if ($relacionado) {
                $relacionado->estado = 'cancelado';
                $relacionado->save();
            }
        }

        // Actualizar saldo de la cuenta
        $this->cuentaBancaria->actualizarSaldo();
        if ($this->cuenta_destino_id) {
            $this->cuentaDestino->actualizarSaldo();
        }
    }

    // Eventos del modelo
    protected static function boot()
    {
        parent::boot();

        // Antes de crear, determinar tipo y montos
        static::creating(function ($movimiento) {
            $movimiento->determinarTipoYMontos();
        });

        // Después de crear, crear traspaso relacionado si aplica
        static::created(function ($movimiento) {
            if ($movimiento->es_traspaso && $movimiento->cuenta_destino_id && !$movimiento->movimiento_relacionado_id) {
                $movimiento->crearMovimientoTraspaso();
            }

            // Actualizar saldo de cuenta
            $movimiento->cuentaBancaria->actualizarSaldo();
        });

        // Después de actualizar, actualizar saldos
        static::updated(function ($movimiento) {
            $movimiento->cuentaBancaria->actualizarSaldo();
            if ($movimiento->cuenta_destino_id) {
                $movimiento->cuentaDestino->actualizarSaldo();
            }
        });
    }
}
