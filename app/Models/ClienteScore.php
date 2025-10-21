<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteScore extends Model
{
    protected $table = 'clientes_score';

    protected $fillable = [
        'cliente_nombre',
        'score',
        'categoria',
        'pagos_tiempo',
        'pagos_tarde',
        'pagos_muy_tarde',
        'monto_total_pagado',
        'monto_adeudo_actual',
        'meses_antiguedad',
        'ultimo_pago',
        'dias_promedio_retraso',
        'historial_score',
    ];

    protected $casts = [
        'score' => 'integer',
        'pagos_tiempo' => 'integer',
        'pagos_tarde' => 'integer',
        'pagos_muy_tarde' => 'integer',
        'monto_total_pagado' => 'decimal:2',
        'monto_adeudo_actual' => 'decimal:2',
        'meses_antiguedad' => 'integer',
        'ultimo_pago' => 'date',
        'dias_promedio_retraso' => 'integer',
        'historial_score' => 'array',
    ];

    // Scopes
    public function scopeExcelentes($query)
    {
        return $query->where('categoria', 'excelente');
    }

    public function scopeBuenos($query)
    {
        return $query->where('categoria', 'bueno');
    }

    public function scopeRegulares($query)
    {
        return $query->where('categoria', 'regular');
    }

    public function scopeMalos($query)
    {
        return $query->where('categoria', 'malo');
    }

    public function scopeCriticos($query)
    {
        return $query->where('categoria', 'critico');
    }

    public function scopeConAdeudo($query)
    {
        return $query->where('monto_adeudo_actual', '>', 0);
    }

    // Métodos
    public function recalcularScore()
    {
        $score = 100;

        // Penalizar por pagos tarde
        $score -= ($this->pagos_tarde * 2);
        $score -= ($this->pagos_muy_tarde * 5);

        // Bonificar por pagos a tiempo
        $totalPagos = $this->pagos_tiempo + $this->pagos_tarde + $this->pagos_muy_tarde;
        if ($totalPagos > 0) {
            $tasaTiempo = ($this->pagos_tiempo / $totalPagos) * 100;
            if ($tasaTiempo > 90) {
                $score += 10;
            }
        }

        // Penalizar por días promedio de retraso
        $score -= ($this->dias_promedio_retraso / 2);

        // Asegurar que esté entre 0 y 100
        $score = max(0, min(100, $score));

        $this->score = $score;
        $this->categoria = $this->calcularCategoria($score);
        $this->save();

        return $score;
    }

    protected function calcularCategoria($score)
    {
        if ($score >= 90) return 'excelente';
        if ($score >= 75) return 'bueno';
        if ($score >= 50) return 'regular';
        if ($score >= 25) return 'malo';
        return 'critico';
    }

    public function agregarAlHistorial()
    {
        $historial = $this->historial_score ?? [];
        $historial[] = [
            'fecha' => now()->toDateString(),
            'score' => $this->score,
            'categoria' => $this->categoria,
        ];

        // Mantener solo últimos 12 registros
        if (count($historial) > 12) {
            $historial = array_slice($historial, -12);
        }

        $this->historial_score = $historial;
        $this->save();
    }
}
