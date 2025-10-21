<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuxiliarSecundario extends Model
{
    use SoftDeletes;

    protected $table = 'auxiliar_secundario';

    protected $fillable = [
        'fecha',
        'cuenta',
        'tipo_movimiento',
        'referencia',
        'beneficiario',
        'descripcion',
        'cliente',
        'mes_renta',
        'ano_renta',
        'monto',
        'iva_desglosado',
        'clase',
        'categoria',
        'inmueble',
        'archivo_origen',
        'fila_origen',
        'estado',
        'notas',
        'verificado',
        'veces_verificado'
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'iva_desglosado' => 'decimal:2',
        'verificado' => 'boolean',
        'veces_verificado' => 'integer',
        'fila_origen' => 'integer'
    ];

    /**
     * Scope para registros pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para registros revisados
     */
    public function scopeRevisados($query)
    {
        return $query->where('estado', 'revisado');
    }

    /**
     * Scope para registros aprobados
     */
    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    /**
     * Scope para registros ya importados
     */
    public function scopeImportados($query)
    {
        return $query->where('estado', 'importado');
    }

    /**
     * Incrementar contador de verificación
     */
    public function incrementarVerificacion()
    {
        $this->veces_verificado++;

        if ($this->veces_verificado >= 5) {
            $this->verificado = true;
        }

        $this->save();
        return $this;
    }

    /**
     * Verificar si está completamente verificado
     */
    public function estaCompletamenteVerificado()
    {
        return $this->verificado && $this->veces_verificado >= 5;
    }

    /**
     * Marcar como aprobado
     */
    public function aprobar()
    {
        $this->estado = 'aprobado';
        $this->save();
        return $this;
    }

    /**
     * Obtener badge de estado
     */
    public function getEstadoBadgeAttribute()
    {
        return match($this->estado) {
            'pendiente' => '<span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pendiente</span>',
            'revisado' => '<span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">Revisado</span>',
            'aprobado' => '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Aprobado</span>',
            'importado' => '<span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">Importado</span>',
            default => '<span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">Desconocido</span>'
        };
    }
}
