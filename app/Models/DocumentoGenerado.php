<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoGenerado extends Model
{
    use SoftDeletes;

    protected $table = 'documentos_generados';

    protected $fillable = [
        'plantilla_id',
        'tipo_documento',
        'numero_documento',
        'titulo',
        'archivo_url',
        'archivo_nombre_original',
        'tamano',
        'variables_usadas',
        'referencia_tipo',
        'referencia_id',
        'user_id',
        'cliente_id',
        'generado_en',
        'enviado_en',
    ];

    protected $casts = [
        'variables_usadas' => 'array',
        'generado_en' => 'datetime',
        'enviado_en' => 'datetime',
        'tamano' => 'integer',
    ];

    // Relaciones
    public function plantilla()
    {
        return $this->belongsTo(PlantillaDocumento::class, 'plantilla_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cliente()
    {
        return $this->belongsTo(UsuarioCliente::class, 'cliente_id');
    }

    public function firmas()
    {
        return $this->hasMany(FirmaElectronica::class, 'documento_id');
    }

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_documento', $tipo);
    }

    public function scopeEnviados($query)
    {
        return $query->whereNotNull('enviado_en');
    }

    public function scopeNoEnviados($query)
    {
        return $query->whereNull('enviado_en');
    }

    // Métodos
    public function getRutaCompletaAttribute()
    {
        return storage_path('app/' . $this->archivo_url);
    }

    public function marcarEnviado()
    {
        $this->update(['enviado_en' => now()]);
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
