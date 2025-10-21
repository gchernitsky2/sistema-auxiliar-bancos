<?php

namespace App\Services;

use Facturapi\Facturapi;
use App\Models\CfdiFactura;
use Illuminate\Support\Facades\Storage;

class SATFacturacionService
{
    protected $facturapi;

    public function __construct()
    {
        $this->facturapi = new Facturapi(config('services.facturapi.key'));
    }

    /**
     * Timbrar factura
     */
    public function timbrarFactura($data)
    {
        try {
            // Crear factura en Facturapi
            $invoice = $this->facturapi->Invoices->create([
                'customer' => [
                    'legal_name' => $data['nombre_receptor'],
                    'tax_id' => $data['rfc_receptor'],
                    'email' => $data['email_receptor'],
                ],
                'items' => $this->prepararConceptos($data['conceptos']),
                'payment_form' => $data['forma_pago'],
                'use' => $data['uso_cfdi'],
            ]);

            // Guardar en BD
            $cfdi = CfdiFactura::create([
                'uuid' => $invoice->uuid,
                'serie' => $data['serie'] ?? 'A',
                'folio' => $invoice->folio_number,
                'fecha_emision' => now(),
                'fecha_timbrado' => now(),
                'rfc_emisor' => config('services.sat.rfc_emisor'),
                'nombre_emisor' => config('services.sat.razon_social'),
                'rfc_receptor' => $data['rfc_receptor'],
                'nombre_receptor' => $data['nombre_receptor'],
                'uso_cfdi' => $data['uso_cfdi'],
                'metodo_pago' => $data['metodo_pago'],
                'forma_pago' => $data['forma_pago'],
                'tipo_comprobante' => 'I',
                'subtotal' => $invoice->subtotal,
                'total' => $invoice->total,
                'iva' => $invoice->taxes[0]['amount'] ?? 0,
                'conceptos' => json_encode($data['conceptos']),
                'estado' => 'timbrada',
                'xml' => $invoice->verification_url,
                'pdf_url' => $invoice->pdf_custom_section,
                'pac_id' => $invoice->id,
                'user_id' => auth()->id(),
            ]);

            // Descargar XML y PDF
            $this->descargarArchivos($cfdi, $invoice);

            return [
                'success' => true,
                'cfdi' => $cfdi,
                'uuid' => $invoice->uuid,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Preparar conceptos para Facturapi
     */
    protected function prepararConceptos($conceptos)
    {
        $items = [];
        foreach ($conceptos as $concepto) {
            $items[] = [
                'quantity' => $concepto['cantidad'],
                'product' => [
                    'description' => $concepto['descripcion'],
                    'product_key' => $concepto['clave_producto_servicio'],
                    'price' => $concepto['precio_unitario'],
                ],
            ];
        }
        return $items;
    }

    /**
     * Descargar archivos XML y PDF
     */
    protected function descargarArchivos($cfdi, $invoice)
    {
        // Descargar XML
        $xmlContent = file_get_contents($invoice->verification_url);
        Storage::disk('local')->put("cfdi/{$cfdi->uuid}.xml", $xmlContent);

        // Descargar PDF
        $pdfContent = file_get_contents($invoice->pdf_custom_section);
        Storage::disk('local')->put("cfdi/{$cfdi->uuid}.pdf", $pdfContent);
    }

    /**
     * Cancelar factura
     */
    public function cancelarFactura($uuid, $motivo)
    {
        try {
            $cfdi = CfdiFactura::where('uuid', $uuid)->firstOrFail();

            // Cancelar en Facturapi
            $this->facturapi->Invoices->cancel($cfdi->pac_id, [
                'motive' => $motivo,
            ]);

            $cfdi->update(['estado' => 'cancelada']);

            return ['success' => true];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Validar RFC
     */
    public function validarRFC($rfc)
    {
        // Validacion basica de RFC
        $pattern = '/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/';
        return preg_match($pattern, $rfc);
    }

    /**
     * Consultar estado en SAT
     */
    public function consultarEstadoSAT($uuid)
    {
        try {
            $invoice = $this->facturapi->Invoices->retrieve($uuid);
            return [
                'success' => true,
                'estado' => $invoice->status,
                'fecha_cancelacion' => $invoice->cancellation_date ?? null,
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
