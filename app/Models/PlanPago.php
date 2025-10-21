<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanPago extends Model
{
    protected $table = 'planes_pago';

    protected $fillable = [
        'cliente_nombre',
        'monto_total',
        'monto_pagado',
        'monto_pendiente',
        'numero_parcialidades',
        'monto_parcialidad',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'notas',
        'autorizado_por',
    ];

    protected $casts = [
        'monto_total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'monto_pendiente' => 'decimal:2',
        'numero_parcialidades' => 'integer',
        'monto_parcialidad' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    // Relaciones
    public function parcialidades()
    {
        return $this->hasMany(ParcialidadPago::class, 'plan_pago_id');
    }

    public function autorizadoPor()
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeCompletados($query)
    {
        return $query->where('estado', 'completado');
    }

    public function scopeIncumplidos($query)
    {
        return $query->where('estado', 'incumplido');
    }

    public function scopePorCliente($query, $clienteNombre)
    {
        return $query->where('cliente_nombre', $clienteNombre);
    }

    // Métodos
    public function actualizarMontos()
    {
        $this->monto_pagado = $this->parcialidades()->sum('monto_pagado');
        $this->monto_pendiente = $this->monto_total - $this->monto_pagado;

        if ($this->monto_pendiente <= 0) {
            $this->estado = 'completado';
        }

        $this->save();
    }

    public function registrarPago($parcialidadId, $monto, $movimientoId = null)
    {
        $parcialidad = $this->parcialidades()->findOrFail($parcialidadId);

        $parcialidad->update([
            'monto_pagado' => $parcialidad->monto_pagado + $monto,
            'fecha_pago' => now(),
            'estado' => 'pagado',
            'movimiento_id' => $movimientoId,
        ]);

        $this->actualizarMontos();
    }

    public function marcarIncumplido()
    {
        $this->update(['estado' => 'incumplido']);
    }

    public function cancelar()
    {
        $this->update(['estado' => 'cancelado']);
    }

    public function getPorcentajePagadoAttribute()
    {
        if ($this->monto_total == 0) {
            return 0;
        }

        return ($this->monto_pagado / $this->monto_total) * 100;
    }
}
