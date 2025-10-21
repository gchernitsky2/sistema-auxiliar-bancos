<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaCambio extends Model
{
    protected $table = 'auditoria_cambios';

    protected $fillable = [
        'modelo',
        'modelo_id',
        'campo',
        'valor_anterior',
        'valor_nuevo',
        'user_id',
        'ip_address',
        'accion',
        'descripcion'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relación con usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener historial de un registro específico
     */
    public static function historial($modelo, $modeloId, $dias = 30)
    {
        return static::where('modelo', $modelo)
            ->where('modelo_id', $modeloId)
            ->where('created_at', '>=', now()->subDays($dias))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Limpiar registros antiguos (más de 30 días)
     */
    public static function limpiarAntiguos()
    {
        return static::where('created_at', '<', now()->subDays(30))->delete();
    }
}
