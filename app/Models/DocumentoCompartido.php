<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoCompartido extends Model
{
    use SoftDeletes;

    protected $table = 'documentos_compartidos';

    protected $fillable = [
        'usuario_cliente_id',
        'nombre',
        'tipo',
        'archivo_url',
        'archivo_nombre_original',
        'tamano',
        'descripcion',
        'visto',
        'visto_en',
        'subido_por',
    ];

    protected $casts = [
        'tamano' => 'integer',
        'visto' => 'boolean',
        'visto_en' => 'datetime',
    ];

    // Relaciones
    public function usuarioCliente()
    {
        return $this->belongsTo(UsuarioCliente::class);
    }

    public function subidoPor()
    {
        return $this->belongsTo(User::class, 'subido_por');
    }

    // Scopes
    public function scopeNoVistos($query)
    {
        return $query->where('visto', false);
    }

    public function scopeVistos($query)
    {
        return $query->where('visto', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorCliente($query, $clienteId)
    {
        return $query->where('usuario_cliente_id', $clienteId);
    }

    // Métodos
    public function marcarVisto()
    {
        $this->update([
            'visto' => true,
            'visto_en' => now(),
        ]);
    }

    public function getRutaCompletaAttribute()
    {
        return storage_path('app/' . $this->archivo_url);
    }

    public function getTamanoFormateadoAttribute()
    {
        $bytes = $this->tamano;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}
