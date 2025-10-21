<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Adeudo extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'descripcion',
        'monto',
        'fecha_vencimiento',
        'fecha_pago',
        'estado',
        'prioridad',
        'proveedor',
        'numero_cuenta',
        'referencia',
        'notas',
        'recurrente',
        'frecuencia',
        'dias_alerta',
        'propiedad_id',
        'inquilino_id'
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'recurrente' => 'boolean',
        'monto' => 'decimal:2',
    ];

    // Scope para obtener adeudos pendientes o vencidos
    public function scopeAlerta($query)
    {
        return $query->whereIn('estado', ['pendiente', 'vencido', 'parcial'])
                     ->orderBy('fecha_vencimiento', 'asc');
    }

    // Scope para obtener adeudos que necesitan alerta
    public function scopeNecesitaAlerta($query)
    {
        $hoy = Carbon::today();
        return $query->where('estado', '!=', 'pagado')
                     ->where(function($q) use ($hoy) {
                         // Vencidos
                         $q->where('fecha_vencimiento', '<', $hoy)
                           // O próximos a vencer (dentro del período de alerta)
                           ->orWhereRaw('fecha_vencimiento <= DATE_ADD(?, INTERVAL dias_alerta DAY)', [$hoy]);
                     });
    }

    // Método para verificar si el adeudo está vencido
    public function estaVencido()
    {
        return Carbon::now()->greaterThan($this->fecha_vencimiento);
    }

    // Método para obtener los días restantes hasta el vencimiento
    public function diasHastaVencimiento()
    {
        return Carbon::now()->diffInDays($this->fecha_vencimiento, false);
    }

    // Método para actualizar el estado automáticamente
    public function actualizarEstado()
    {
        if ($this->fecha_pago) {
            $this->estado = 'pagado';
        } elseif ($this->estaVencido()) {
            $this->estado = 'vencido';
        }
        $this->save();
    }

    // Obtener el color según el estado
    public function getColorEstado()
    {
        return match($this->estado) {
            'pagado' => '#22c55e',
            'vencido' => '#ef4444',
            'parcial' => '#f59e0b',
            'pendiente' => '#3b82f6',
            default => '#6b7280'
        };
    }

    // Obtener el color según la prioridad
    public function getColorPrioridad()
    {
        return match($this->prioridad) {
            'urgente' => '#ef4444',
            'alta' => '#f97316',
            'media' => '#f59e0b',
            'baja' => '#6b7280',
            default => '#6b7280'
        };
    }

    // Obtener el ícono según el tipo de adeudo
    public function getIcono()
    {
        return match(strtolower($this->tipo)) {
            'renta' => 'fa-home',
            'agua' => 'fa-tint',
            'luz', 'electricidad', 'cfe' => 'fa-bolt',
            'predial' => 'fa-building',
            'seguro' => 'fa-shield-alt',
            'internet' => 'fa-wifi',
            'telefono' => 'fa-phone',
            'gas' => 'fa-fire',
            default => 'fa-file-invoice-dollar'
        };
    }

    // Relaciones
    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function inquilino()
    {
        return $this->belongsTo(Inquilino::class);
    }
}