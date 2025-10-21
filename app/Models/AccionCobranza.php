<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccionCobranza extends Model
{
    protected $table = 'acciones_cobranza';

    protected $fillable = [
        'cliente_nombre',
        'renta_id',
        'estrategia_id',
        'tipo',
        'estado',
        'detalle',
        'monto_adeudo',
        'dias_vencido',
        'programada_para',
        'ejecutada_en',
        'ejecutada_por',
        'resultado',
    ];

    protected $casts = [
        'monto_adeudo' => 'decimal:2',
        'dias_vencido' => 'integer',
        'programada_para' => 'datetime',
        'ejecutada_en' => 'datetime',
    ];

    // Relaciones
    public function estrategia()
    {
        return $this->belongsTo(EstrategiaCobranza::class, 'estrategia_id');
    }

    public function renta()
    {
        return $this->belongsTo(RelacionPagoRenta::class, 'renta_id');
    }

    public function ejecutor()
    {
        return $this->belongsTo(User::class, 'ejecutada_por');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeEjecutadas($query)
    {
        return $query->where('estado', 'ejecutada');
    }

    public function scopeExitosas($query)
    {
        return $query->where('estado', 'exitosa');
    }

    public function scopeFallidas($query)
    {
        return $query->where('estado', 'fallida');
    }

    public function scopeProgramadasHoy($query)
    {
        return $query->whereDate('programada_para', today());
    }

    public function scopeVencidas($query)
    {
        return $query->where('programada_para', '<', now())
                     ->where('estado', 'pendiente');
    }

    public function scopePorCliente($query, $clienteNombre)
    {
        return $query->where('cliente_nombre', $clienteNombre);
    }

    // Métodos
    public function ejecutar($userId, $resultado = null)
    {
        $this->update([
            'estado' => 'ejecutada',
            'ejecutada_en' => now(),
            'ejecutada_por' => $userId,
            'resultado' => $resultado,
        ]);
    }

    public function marcarExitosa($resultado = null)
    {
        $this->update([
            'estado' => 'exitosa',
            'resultado' => $resultado,
        ]);
    }

    public function marcarFallida($motivo = null)
    {
        $this->update([
            'estado' => 'fallida',
            'resultado' => $motivo,
        ]);
    }

    public function reprogramar($nuevaFecha)
    {
        $this->update([
            'programada_para' => $nuevaFecha,
            'estado' => 'pendiente',
        ]);
    }
}
