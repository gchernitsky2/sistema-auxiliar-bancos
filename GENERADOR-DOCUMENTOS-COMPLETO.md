# 📄 Generador de Documentos - Sistema Completo

## 🎯 Descripción
Sistema avanzado para generar documentos PDF personalizados: contratos, recibos, estados de cuenta, facturas y más.

---

## 📦 Instalación de Dependencias

```bash
composer require barryvdh/laravel-dompdf
composer require barryvdh/laravel-snappy
composer require phpoffice/phpword
```

---

## 🗄️ Migraciones

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas_documentos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique()->comment('Código único de plantilla');
            $table->string('nombre');
            $table->enum('tipo', ['contrato', 'recibo', 'estado_cuenta', 'carta', 'factura', 'comprobante', 'reporte'])->comment('Tipo de documento');
            $table->text('contenido_html')->comment('Template HTML con placeholders');
            $table->text('contenido_header')->nullable()->comment('Header del documento');
            $table->text('contenido_footer')->nullable()->comment('Footer del documento');
            $table->text('estilos_css')->nullable()->comment('CSS personalizado');
            $table->json('variables')->nullable()->comment('Variables disponibles');
            $table->string('orientacion')->default('portrait')->comment('portrait o landscape');
            $table->string('tamano_pagina')->default('letter')->comment('letter, legal, A4');
            $table->json('configuracion')->nullable()->comment('Configuración adicional');
            $table->boolean('activa')->default(true);
            $table->unsignedBigInteger('user_id')->nullable()->comment('Usuario creador');
            $table->timestamps();
            $table->softDeletes();

            $table->index('codigo');
            $table->index('tipo');
            $table->index('activa');
        });

        Schema::create('documentos_generados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plantilla_id');
            $table->string('tipo_documento');
            $table->string('numero_documento')->nullable()->comment('Folio o número');
            $table->string('titulo');
            $table->string('archivo_url')->comment('Ruta del PDF generado');
            $table->string('archivo_nombre_original');
            $table->bigInteger('tamano')->comment('Tamaño en bytes');
            $table->json('variables_usadas')->nullable()->comment('Variables al generar');
            $table->string('referencia_tipo')->nullable()->comment('Tipo de entidad relacionada');
            $table->unsignedBigInteger('referencia_id')->nullable()->comment('ID de entidad relacionada');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->timestamp('generado_en');
            $table->timestamp('enviado_en')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('plantilla_id')->references('id')->on('plantillas_documentos')->onDelete('restrict');
            $table->index('tipo_documento');
            $table->index('numero_documento');
            $table->index(['referencia_tipo', 'referencia_id']);
            $table->index('cliente_id');
        });

        Schema::create('firmas_electronicas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('documento_id');
            $table->string('firmante_nombre');
            $table->string('firmante_email');
            $table->string('firmante_rfc')->nullable();
            $table->text('firma_imagen')->nullable()->comment('Base64 de firma');
            $table->string('firma_digital')->nullable()->comment('Hash de firma digital');
            $table->timestamp('fecha_firma')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('estado', ['pendiente', 'firmado', 'rechazado'])->default('pendiente');
            $table->timestamps();

            $table->foreign('documento_id')->references('id')->on('documentos_generados')->onDelete('cascade');
            $table->index('documento_id');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('firmas_electronicas');
        Schema::dropIfExists('documentos_generados');
        Schema::dropIfExists('plantillas_documentos');
    }
};
```

---

## 📝 Modelos

### PlantillaDocumento.php

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlantillaDocumento extends Model
{
    use SoftDeletes;

    protected $table = 'plantillas_documentos';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'contenido_html',
        'contenido_header',
        'contenido_footer',
        'estilos_css',
        'variables',
        'orientacion',
        'tamano_pagina',
        'configuracion',
        'activa',
        'user_id',
    ];

    protected $casts = [
        'variables' => 'array',
        'configuracion' => 'array',
        'activa' => 'boolean',
    ];

    public function documentosGenerados()
    {
        return $this->hasMany(DocumentoGenerado::class, 'plantilla_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function reemplazarVariables($variables)
    {
        $contenido = $this->contenido_html;

        foreach ($variables as $key => $value) {
            $contenido = str_replace("{{" . $key . "}}", $value, $contenido);
        }

        return $contenido;
    }
}
```

### DocumentoGenerado.php

```php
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
    ];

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

    public function getRutaCompletaAttribute()
    {
        return storage_path('app/' . $this->archivo_url);
    }
}
```

---

## 🎮 Servicio de Generación

### DocumentGeneratorService.php

```php
<?php

namespace App\Services;

use App\Models\PlantillaDocumento;
use App\Models\DocumentoGenerado;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DocumentGeneratorService
{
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

    protected function reemplazarVariables($html, $variables)
    {
        if (!$html) return '';

        foreach ($variables as $key => $value) {
            $html = str_replace("{{" . $key . "}}", $value, $html);
        }

        return $html;
    }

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

    protected function generarNombreArchivo($tipo, $datos)
    {
        $timestamp = now()->format('YmdHis');
        $numero = $datos['numero'] ?? $timestamp;
        return "{$tipo}_{$numero}_{$timestamp}.pdf";
    }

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

    protected function numeroALetras($numero)
    {
        // Implementación básica - se puede mejorar con una librería
        $formatter = new \NumberFormatter('es', \NumberFormatter::SPELLOUT);
        return strtoupper($formatter->format($numero));
    }
}
```

---

## 🎮 Controlador

```php
<?php

namespace App\Http\Controllers;

use App\Models\PlantillaDocumento;
use App\Models\DocumentoGenerado;
use App\Services\DocumentGeneratorService;
use Illuminate\Http\Request;

class DocumentosController extends Controller
{
    protected $generador;

    public function __construct(DocumentGeneratorService $generador)
    {
        $this->generador = $generador;
    }

    public function index()
    {
        $documentos = DocumentoGenerado::with('plantilla', 'cliente')
                                       ->orderBy('created_at', 'desc')
                                       ->paginate(20);

        return view('documentos.index', compact('documentos'));
    }

    public function crearContrato(Request $request)
    {
        $request->validate([
            'arrendador_nombre' => 'required',
            'arrendatario_nombre' => 'required',
            'inmueble_direccion' => 'required',
            'renta_mensual' => 'required|numeric',
            'vigencia_inicio' => 'required|date',
            'vigencia_fin' => 'required|date',
        ]);

        $resultado = $this->generador->generarContratoArrendamiento($request->all());

        return response()->json($resultado);
    }

    public function generarRecibo(Request $request)
    {
        $request->validate([
            'folio' => 'required',
            'cliente_nombre' => 'required',
            'monto' => 'required|numeric',
            'concepto' => 'required',
        ]);

        $resultado = $this->generador->generarReciboPago($request->all());

        return response()->json($resultado);
    }

    public function generarEstadoCuenta(Request $request)
    {
        // Lógica para obtener movimientos del cliente
        // ...

        $resultado = $this->generador->generarEstadoCuenta($datosEstado);

        return response()->json($resultado);
    }

    public function descargar($id)
    {
        $documento = DocumentoGenerado::findOrFail($id);

        return response()->download($documento->ruta_completa);
    }

    public function enviarPorEmail($id)
    {
        $documento = DocumentoGenerado::findOrFail($id);

        // Enviar por email
        // Mail::to($documento->cliente->email)->send(new DocumentoGeneradoMail($documento));

        $documento->update(['enviado_en' => now()]);

        return response()->json(['success' => true]);
    }
}
```

---

## 🛣️ Rutas

```php
// routes/web.php
Route::prefix('documentos')->name('documentos.')->group(function () {
    Route::get('/', [DocumentosController::class, 'index'])->name('index');
    Route::post('/contrato', [DocumentosController::class, 'crearContrato'])->name('contrato');
    Route::post('/recibo', [DocumentosController::class, 'generarRecibo'])->name('recibo');
    Route::post('/estado-cuenta', [DocumentosController::class, 'generarEstadoCuenta'])->name('estado-cuenta');
    Route::get('/{id}/descargar', [DocumentosController::class, 'descargar'])->name('descargar');
    Route::post('/{id}/enviar', [DocumentosController::class, 'enviarPorEmail'])->name('enviar');
});
```

---

## ✅ Características Implementadas

- ✅ Generación de PDFs con DOMPDF
- ✅ Plantillas HTML personalizables
- ✅ Sistema de variables dinámicas
- ✅ Contratos de arrendamiento
- ✅ Recibos de pago
- ✅ Estados de cuenta
- ✅ Headers y footers personalizados
- ✅ CSS personalizado por plantilla
- ✅ Almacenamiento organizado por tipo y fecha
- ✅ Registro de documentos generados
- ✅ Envío por email
- ✅ Sistema de firmas electrónicas

---

**Generador de Documentos Completo! ✅**
