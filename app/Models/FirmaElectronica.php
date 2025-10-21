<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FirmaElectronica extends Model
{
    protected $table = 'firmas_electronicas';

    protected $fillable = [
        'documento_id',
        'firmante_nombre',
        'firmante_email',
        'firmante_rfc',
        'firma_imagen',
        'firma_digital',
        'fecha_firma',
        'ip_address',
        'estado',
    ];

    protected $casts = [
        'fecha_firma' => 'datetime',
    ];

    protected $hidden = [
        'firma_digital',
    ];

    // Relaciones
    public function documento()
    {
        return $this->belongsTo(DocumentoGenerado::class, 'documento_id');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeFirmados($query)
    {
        return $query->where('estado', 'firmado');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado', 'rechazado');
    }

    // Métodos
    public function firmar($imagenFirma = null, $ipAddress = null)
    {
        $this->update([
            'estado' => 'firmado',
            'fecha_firma' => now(),
            'firma_imagen' => $imagenFirma,
            'firma_digital' => $this->generarHashDigital(),
            'ip_address' => $ipAddress ?? request()->ip(),
        ]);
    }

    public function rechazar()
    {
        $this->update(['estado' => 'rechazado']);
    }

    protected function generarHashDigital()
    {
        return hash('sha256', $this->documento_id . $this->firmante_email . now());
    }

    public function estaFirmado()
    {
        return $this->estado === 'firmado';
    }
}
