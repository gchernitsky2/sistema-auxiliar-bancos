<?php

namespace App\Services;

use App\Models\PlantillaDocumento;
use App\Models\DocumentoGenerado;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DocumentGeneratorService
{
    /**
     * Generar documento desde template
     */
    public function generarDesdeTemplate($codigoPlantilla, $variables, $datos = [])
    {
        $plantilla = PlantillaDocumento::where('codigo', $codigoPlantilla)
                                       ->where('activa', true)
                                       ->firstOrFail();

        // Generar HTML con variables reemplazadas
        $htmlContenido = $this->reemplazarVariables($plantilla->contenido_html, $variables);
        $htmlHeader = $this->reemplazarVariables($plantilla->contenido_header, $variables);
        $htmlFooter = $this->reemplazarVariables($plantilla->contenido_footer, $variables);

        // HTML completo
        $htmlCompleto = $this->construirHtmlCompleto(
            $htmlContenido,
            $htmlHeader,
            $htmlFooter,
            $plantilla->estilos_css
        );

        // Generar PDF
        $pdf = Pdf::loadHTML($htmlCompleto)
                  ->setPaper($plantilla->tamano_pagina, $plantilla->orientacion)
                  ->setOptions([
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => true,
                      'defaultFont' => 'sans-serif',
                  ]);

        // Guardar archivo
        $nombreArchivo = $this->generarNombreArchivo($plantilla->tipo, $datos);
        $rutaArchivo = "documentos/{$plantilla->tipo}/" . date('Y/m') . "/{$nombreArchivo}";

        Storage::put($rutaArchivo, $pdf->output());

        // Registrar en BD
        $documento = DocumentoGenerado::create([
            'plantilla_id' => $plantilla->id,
            'tipo_documento' => $plantilla->tipo,
            'numero_documento' => $datos['numero'] ?? null,
            'titulo' => $datos['titulo'] ?? $plantilla->nombre,
            'archivo_url' => $rutaArchivo,
            'archivo_nombre_original' => $nombreArchivo,
            'tamano' => Storage::size($rutaArchivo),
            'variables_usadas' => $variables,
            'referencia_tipo' => $datos['referencia_tipo'] ?? null,
            'referencia_id' => $datos['referencia_id'] ?? null,
            'user_id' => auth()->id(),
            'cliente_id' => $datos['cliente_id'] ?? null,
            'generado_en' => now(),
        ]);

        return [
            'success' => true,
            'documento' => $documento,
            'url' => Storage::url($rutaArchivo),
            'ruta' => storage_path('app/' . $rutaArchivo),
        ];
    }

    /**
     * Generar contrato de arrendamiento
     */
    public function generarContratoArrendamiento($datosContrato)
    {
        $variables = [
            'fecha_contrato' => Carbon::parse($datosContrato['fecha'])->translatedFormat('d \\d\\e F \\d\\e Y'),
            'arrendador_nombre' => $datosContrato['arrendador_nombre'],
            'arrendador_rfc' => $datosContrato['arrendador_rfc'],
            'arrendador_direccion' => $datosContrato['arrendador_direccion'],
            'arrendatario_nombre' => $datosContrato['arrendatario_nombre'],
            'arrendatario_rfc' => $datosContrato['arrendatario_rfc'],
            'arrendatario_direccion' => $datosContrato['arrendatario_direccion'],
            'inmueble_direccion' => $datosContrato['inmueble_direccion'],
            'inmueble_descripcion' => $datosContrato['inmueble_descripcion'],
            'renta_mensual' => '$' . number_format($datosContrato['renta_mensual'], 2),
            'renta_mensual_letra' => $this->numeroALetras($datosContrato['renta_mensual']),
            'dia_pago' => $datosContrato['dia_pago'],
            'vigencia_inicio' => Carbon::parse($datosContrato['vigencia_inicio'])->format('d/m/Y'),
            'vigencia_fin' => Carbon::parse($datosContrato['vigencia_fin'])->format('d/m/Y'),
            'deposito_garantia' => '$' . number_format($datosContrato['deposito_garantia'], 2),
            'uso_inmueble' => $datosContrato['uso_inmueble'],
            'clausulas_especiales' => $datosContrato['clausulas_especiales'] ?? '',
        ];

        return $this->generarDesdeTemplate('contrato-arrendamiento', $variables, [
            'titulo' => 'Contrato de Arrendamiento',
            'numero' => $datosContrato['numero_contrato'] ?? null,
            'referencia_tipo' => 'contrato',
            'referencia_id' => $datosContrato['id'] ?? null,
            'cliente_id' => $datosContrato['cliente_id'] ?? null,
        ]);
    }

    /**
     * Generar recibo de pago
     */
    public function generarReciboPago($datosPago)
    {
        $variables = [
            'folio' => $datosPago['folio'],
            'fecha' => Carbon::parse($datosPago['fecha'])->translatedFormat('d \\d\\e F \\d\\e Y'),
            'cliente_nombre' => $datosPago['cliente_nombre'],
            'cliente_rfc' => $datosPago['cliente_rfc'] ?? 'N/A',
            'concepto' => $datosPago['concepto'],
            'monto' => '$' . number_format($datosPago['monto'], 2),
            'monto_letra' => $this->numeroALetras($datosPago['monto']) . ' PESOS M.N.',
            'metodo_pago' => $datosPago['metodo_pago'],
            'referencia' => $datosPago['referencia'] ?? 'N/A',
            'periodo' => $datosPago['periodo'] ?? '',
            'recibido_por' => $datosPago['recibido_por'] ?? config('app.name'),
        ];

        return $this->generarDesdeTemplate('recibo-pago', $variables, [
            'titulo' => "Recibo de Pago - {$datosPago['folio']}",
            'numero' => $datosPago['folio'],
            'referencia_tipo' => 'movimiento',
            'referencia_id' => $datosPago['movimiento_id'] ?? null,
            'cliente_id' => $datosPago['cliente_id'] ?? null,
        ]);
    }

    /**
     * Generar estado de cuenta
     */
    public function generarEstadoCuenta($datosEstado)
    {
        $variables = [
            'periodo' => $datosEstado['periodo'],
            'cliente_nombre' => $datosEstado['cliente_nombre'],
            'cliente_direccion' => $datosEstado['cliente_direccion'] ?? '',
            'fecha_generacion' => Carbon::now()->translatedFormat('d \\d\\e F \\d\\e Y'),
            'tabla_movimientos' => $this->generarTablaMovimientos($datosEstado['movimientos']),
            'saldo_anterior' => '$' . number_format($datosEstado['saldo_anterior'], 2),
            'total_cargos' => '$' . number_format($datosEstado['total_cargos'], 2),
            'total_abonos' => '$' . number_format($datosEstado['total_abonos'], 2),
            'saldo_actual' => '$' . number_format($datosEstado['saldo_actual'], 2),
        ];

        return $this->generarDesdeTemplate('estado-cuenta', $variables, [
            'titulo' => "Estado de Cuenta - {$datosEstado['periodo']}",
            'cliente_id' => $datosEstado['cliente_id'] ?? null,
        ]);
    }

    /**
     * Reemplazar variables en HTML
     */
    protected function reemplazarVariables($html, $variables)
    {
        if (!$html) return '';

        foreach ($variables as $key => $value) {
            $html = str_replace("{{" . $key . "}}", $value, $html);
        }

        return $html;
    }

    /**
     * Construir HTML completo
     */
    protected function construirHtmlCompleto($contenido, $header, $footer, $css)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    font-size: 12pt;
                    line-height: 1.6;
                    color: #333;
                }
                .header {
                    margin-bottom: 30px;
                    padding-bottom: 20px;
                    border-bottom: 2px solid #333;
                }
                .footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #ccc;
                    font-size: 10pt;
                    text-align: center;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 20px 0;
                }
                table th, table td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                }
                table th {
                    background-color: #f2f2f2;
                    font-weight: bold;
                }
                .text-right {
                    text-align: right;
                }
                .text-center {
                    text-align: center;
                }
                .bold {
                    font-weight: bold;
                }
                {$css}
            </style>
        </head>
        <body>
            {$header}
            <div class='content'>
                {$contenido}
            </div>
            {$footer}
        </body>
        </html>
        ";
    }

    /**
     * Generar nombre de archivo
     */
    protected function generarNombreArchivo($tipo, $datos)
    {
        $timestamp = now()->format('YmdHis');
        $numero = $datos['numero'] ?? $timestamp;
        return "{$tipo}_{$numero}_{$timestamp}.pdf";
    }

    /**
     * Generar tabla de movimientos HTML
     */
    protected function generarTablaMovimientos($movimientos)
    {
        $html = '<table>';
        $html .= '<thead><tr><th>Fecha</th><th>Concepto</th><th>Cargo</th><th>Abono</th><th>Saldo</th></tr></thead>';
        $html .= '<tbody>';

        foreach ($movimientos as $mov) {
            $html .= '<tr>';
            $html .= '<td>' . $mov['fecha'] . '</td>';
            $html .= '<td>' . $mov['concepto'] . '</td>';
            $html .= '<td class="text-right">' . ($mov['cargo'] > 0 ? '$' . number_format($mov['cargo'], 2) : '-') . '</td>';
            $html .= '<td class="text-right">' . ($mov['abono'] > 0 ? '$' . number_format($mov['abono'], 2) : '-') . '</td>';
            $html .= '<td class="text-right">$' . number_format($mov['saldo'], 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        return $html;
    }

    /**
     * Convertir numero a letras
     */
    protected function numeroALetras($numero)
    {
        // Implementacion basica - se puede mejorar con una libreria
        $formatter = new \NumberFormatter('es', \NumberFormatter::SPELLOUT);
        return strtoupper($formatter->format($numero));
    }
}
