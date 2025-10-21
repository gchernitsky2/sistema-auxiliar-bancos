<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdeudoConsolidado extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'adeudos_consolidados';

    protected $fillable = [
        'cliente_id',
        'inquilino_id',
        'cliente_nombre',
        'categoria',
        'descripcion',
        'renta_id',
        'agua_id',
        'servicio_id',
        'pago_id',
        'monto_original',
        'monto_pagado',
        'monto_pendiente',
        'fecha_generacion',
        'fecha_vencimiento',
        'fecha_ultimo_pago',
        'estado',
        'dias_atraso',
        'propiedad_id',
        'propiedad_nombre',
        'notas'
    ];

    protected $casts = [
        'fecha_generacion' => 'date',
        'fecha_vencimiento' => 'date',
        'fecha_ultimo_pago' => 'date',
        'monto_original' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'monto_pendiente' => 'decimal:2',
    ];

    // Relaciones
    public function inquilino()
    {
        return $this->belongsTo(Inquilino::class);
    }

    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function pagos()
    {
        return $this->hasMany(AdeudoPago::class, 'adeudo_consolidado_id');
    }

    public function renta()
    {
        return $this->belongsTo(RentaGenerada::class, 'renta_id');
    }

    public function servicio()
    {
        return $this->belongsTo(Service::class, 'servicio_id');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->whereIn('estado', ['pendiente', 'parcial', 'vencido']);
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', 'vencido');
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopePorCliente($query, $clienteId)
    {
        return $query->where(function($q) use ($clienteId) {
            $q->where('cliente_id', $clienteId)
              ->orWhere('inquilino_id', $clienteId);
        });
    }

    // Métodos auxiliares
    public function calcularDiasAtraso()
    {
        if (!$this->fecha_vencimiento) {
            return 0;
        }

        $dias = now()->diffInDays($this->fecha_vencimiento, false);
        return $dias < 0 ? abs($dias) : 0;
    }

    public function actualizarEstado()
    {
        $this->dias_atraso = $this->calcularDiasAtraso();

        if ($this->monto_pendiente <= 0) {
            $this->estado = 'pagado';
        } elseif ($this->dias_atraso > 0) {
            $this->estado = 'vencido';
        } elseif ($this->monto_pagado > 0) {
            $this->estado = 'parcial';
        } else {
            $this->estado = 'pendiente';
        }

        $this->save();
    }

    public function registrarPago($monto, $fecha, $metodo = null, $referencia = null, $movimientoId = null)
    {
        // Crear el registro de pago
        $pago = $this->pagos()->create([
            'monto' => $monto,
            'fecha_pago' => $fecha,
            'metodo_pago' => $metodo,
            'referencia' => $referencia,
            'movimiento_id' => $movimientoId
        ]);

        // Actualizar montos
        $this->monto_pagado += $monto;
        $this->monto_pendiente -= $monto;
        $this->fecha_ultimo_pago = $fecha;

        // Actualizar estado
        $this->actualizarEstado();

        return $pago;
    }

    /**
     * Sincroniza los adeudos desde las rentas generadas
     */
    public static function sincronizarDesdeRentas()
    {
        $rentasGeneradas = \App\Models\RentaGenerada::whereNotIn('estado', ['pagado', 'cancelado'])->get();

        foreach ($rentasGeneradas as $renta) {
            self::updateOrCreate(
                [
                    'categoria' => 'renta',
                    'renta_id' => $renta->id
                ],
                [
                    'inquilino_id' => $renta->inquilino_id,
                    'cliente_nombre' => $renta->inquilino->nombre ?? 'Sin nombre',
                    'descripcion' => "Renta de {$renta->propiedad->nombre}",
                    'monto_original' => $renta->monto_renta,
                    'monto_pendiente' => $renta->monto_renta - ($renta->monto_pagado ?? 0),
                    'monto_pagado' => $renta->monto_pagado ?? 0,
                    'fecha_generacion' => $renta->fecha_generacion,
                    'fecha_vencimiento' => $renta->fecha_vencimiento,
                    'estado' => $renta->estado,
                    'propiedad_id' => $renta->propiedad_id,
                    'propiedad_nombre' => $renta->propiedad->nombre ?? null,
                ]
            );
        }
    }

    /**
     * Sincroniza los adeudos desde pagos pendientes
     */
    public static function sincronizarDesdePagos()
    {
        $pagosPendientes = Pago::whereIn('estado', ['pendiente', 'vencido'])->get();

        foreach ($pagosPendientes as $pago) {
            self::updateOrCreate(
                [
                    'categoria' => 'servicio',
                    'pago_id' => $pago->id
                ],
                [
                    'cliente_nombre' => $pago->beneficiario,
                    'descripcion' => $pago->concepto,
                    'monto_original' => $pago->monto,
                    'monto_pendiente' => $pago->monto,
                    'monto_pagado' => 0,
                    'fecha_generacion' => $pago->created_at,
                    'fecha_vencimiento' => $pago->fecha_vencimiento,
                    'estado' => $pago->estado,
                ]
            );
        }
    }
}
