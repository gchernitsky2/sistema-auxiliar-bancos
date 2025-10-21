<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CfdiFactura extends Model
{
    use SoftDeletes;

    protected $table = 'cfdi_facturas';

    protected $fillable = [
        'uuid',
        'serie',
        'folio',
        'fecha_emision',
        'fecha_timbrado',
        'rfc_emisor',
        'nombre_emisor',
        'rfc_receptor',
        'nombre_receptor',
        'uso_cfdi',
        'metodo_pago',
        'forma_pago',
        'tipo_comprobante',
        'subtotal',
        'descuento',
        'total',
        'iva',
        'isr_retenido',
        'iva_retenido',
        'conceptos',
        'estado',
        'xml',
        'pdf_url',
        'error_mensaje',
        'pac_id',
        'movimiento_id',
        'user_id',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_timbrado' => 'date',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'iva' => 'decimal:2',
        'isr_retenido' => 'decimal:2',
        'iva_retenido' => 'decimal:2',
        'conceptos' => 'array',
    ];

    // Relaciones
    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function complementosPago()
    {
        return $this->hasMany(CfdiComplementoPago::class, 'cfdi_id');
    }

    // Scopes
    public function scopeTimbradas($query)
    {
        return $query->where('estado', 'timbrada');
    }

    public function scopeCanceladas($query)
    {
        return $query->where('estado', 'cancelada');
    }

    public function scopePorReceptor($query, $rfc)
    {
        return $query->where('rfc_receptor', $rfc);
    }

    public function scopePorFecha($query, $fechaInicio, $fechaFin = null)
    {
        if ($fechaFin) {
            return $query->whereBetween('fecha_emision', [$fechaInicio, $fechaFin]);
        }
        return $query->whereDate('fecha_emision', $fechaInicio);
    }

    // Métodos
    public function getUrlXmlAttribute()
    {
        return $this->xml ? asset('storage/cfdi/' . $this->uuid . '.xml') : null;
    }

    public function getUrlPdfAttribute()
    {
        return $this->pdf_url ? asset('storage/cfdi/' . $this->uuid . '.pdf') : null;
    }

    public function cancelar($motivo)
    {
        $this->update([
            'estado' => 'cancelada',
            'error_mensaje' => $motivo,
        ]);
    }
}
