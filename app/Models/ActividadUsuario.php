<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadUsuario extends Model
{
    protected $table = 'actividad_usuarios';

    protected $fillable = [
        'user_id',
        'accion',
        'modulo',
        'descripcion',
        'ip_address',
        'user_agent',
        'datos_antes',
        'datos_despues',
    ];

    protected $casts = [
        'datos_antes' => 'array',
        'datos_despues' => 'array',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopePorUsuario($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePorModulo($query, $modulo)
    {
        return $query->where('modulo', $modulo);
    }

    public function scopePorAccion($query, $accion)
    {
        return $query->where('accion', $accion);
    }

    public function scopeRecientes($query, $dias = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($dias));
    }

    public function scopeHoy($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Métodos
    public static function registrar($accion, $modulo, $descripcion, $datosAntes = null, $datosDespues = null)
    {
        return static::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'modulo' => $modulo,
            'descripcion' => $descripcion,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'datos_antes' => $datosAntes,
            'datos_despues' => $datosDespues,
        ]);
    }

    public function getDiferenciasDatosAttribute()
    {
        if (!$this->datos_antes || !$this->datos_despues) {
            return [];
        }

        $diferencias = [];

        foreach ($this->datos_despues as $key => $value) {
            if (!isset($this->datos_antes[$key]) || $this->datos_antes[$key] != $value) {
                $diferencias[$key] = [
                    'antes' => $this->datos_antes[$key] ?? null,
                    'despues' => $value,
                ];
            }
        }

        return $diferencias;
    }
}
