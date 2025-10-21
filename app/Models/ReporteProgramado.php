<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReporteProgramado extends Model
{
    protected $table = 'reportes_programados';

    protected $fillable = [
        'reporte_id',
        'nombre',
        'frecuencia',
        'dia_semana',
        'dia_mes',
        'hora',
        'destinatarios',
        'formato',
        'filtros',
        'activo',
        'ultima_ejecucion',
        'proxima_ejecucion',
    ];

    protected $casts = [
        'destinatarios' => 'array',
        'filtros' => 'array',
        'activo' => 'boolean',
        'ultima_ejecucion' => 'datetime',
        'proxima_ejecucion' => 'datetime',
        'dia_mes' => 'integer',
    ];

    // Relaciones
    public function reporte()
    {
        return $this->belongsTo(ReportePersonalizado::class, 'reporte_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorEjecutar($query)
    {
        return $query->where('activo', true)
                     ->where('proxima_ejecucion', '<=', now());
    }

    public function scopePorFrecuencia($query, $frecuencia)
    {
        return $query->where('frecuencia', $frecuencia);
    }

    // Métodos
    public function calcularProximaEjecucion()
    {
        $fecha = now();

        switch ($this->frecuencia) {
            case 'diario':
                $fecha = now()->addDay();
                break;
            case 'semanal':
                $fecha = now()->next($this->dia_semana);
                break;
            case 'quincenal':
                $fecha = now()->addDays(15);
                break;
            case 'mensual':
                $fecha = now()->addMonth()->day($this->dia_mes);
                break;
            case 'trimestral':
                $fecha = now()->addMonths(3);
                break;
        }

        // Agregar hora específica
        $horaPartes = explode(':', $this->hora);
        $fecha->setTime($horaPartes[0], $horaPartes[1] ?? 0);

        $this->proxima_ejecucion = $fecha;
        $this->save();

        return $fecha;
    }

    public function ejecutar()
    {
        // Ejecutar el reporte
        $resultado = $this->reporte->ejecutar($this->filtros);

        // Actualizar fechas
        $this->update([
            'ultima_ejecucion' => now(),
        ]);

        $this->calcularProximaEjecucion();

        // Enviar por email a destinatarios
        // Implementar lógica de envío

        return $resultado;
    }
}
