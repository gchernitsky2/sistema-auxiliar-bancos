<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContabilidadController;
use App\Http\Controllers\SATController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\PortalClienteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ========================================
// PORTAL DEL CLIENTE - Rutas Públicas
// ========================================
Route::prefix('portal')->name('portal.')->group(function () {
    // Autenticación
    Route::post('/login', [PortalClienteController::class, 'login'])->name('login');
    Route::post('/register', [PortalClienteController::class, 'register'])->name('register');

    // Rutas protegidas con JWT
    Route::middleware('jwt.auth')->group(function () {
        Route::get('/dashboard', [PortalClienteController::class, 'dashboard'])->name('dashboard');
        Route::get('/estado-cuenta', [PortalClienteController::class, 'estadoCuenta'])->name('estado-cuenta');
        Route::get('/tickets', [PortalClienteController::class, 'tickets'])->name('tickets');
        Route::post('/tickets', [PortalClienteController::class, 'crearTicket'])->name('tickets.crear');
        Route::post('/tickets/{id}/mensaje', [PortalClienteController::class, 'agregarMensaje'])->name('tickets.mensaje');
        Route::get('/documentos', [PortalClienteController::class, 'documentos'])->name('documentos');
        Route::get('/documentos/{id}/download', [PortalClienteController::class, 'descargarDocumento'])->name('documentos.download');
        Route::post('/pagar-en-linea', [PortalClienteController::class, 'pagarEnLinea'])->name('pagar');
        Route::get('/perfil', [PortalClienteController::class, 'obtenerPerfil'])->name('perfil');
        Route::put('/perfil', [PortalClienteController::class, 'actualizarPerfil'])->name('perfil.actualizar');
        Route::post('/logout', [PortalClienteController::class, 'logout'])->name('logout');
    });
});

// ========================================
// CONTABILIDAD
// ========================================
Route::prefix('contabilidad')->name('contabilidad.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ContabilidadController::class, 'dashboard'])->name('dashboard');

    // Catálogo de Cuentas
    Route::get('/catalogo-cuentas', [ContabilidadController::class, 'getCatalogoCuentas'])->name('catalogo.index');
    Route::post('/catalogo-cuentas', [ContabilidadController::class, 'storeCatalogoCuenta'])->name('catalogo.store');
    Route::put('/catalogo-cuentas/{id}', [ContabilidadController::class, 'updateCatalogoCuenta'])->name('catalogo.update');
    Route::delete('/catalogo-cuentas/{id}', [ContabilidadController::class, 'destroyCatalogoCuenta'])->name('catalogo.destroy');
    Route::get('/catalogo-cuentas/arbol', [ContabilidadController::class, 'getCatalogoCuentasArbol'])->name('catalogo.arbol');

    // Pólizas
    Route::get('/polizas', [ContabilidadController::class, 'getPolizas'])->name('polizas.index');
    Route::post('/polizas', [ContabilidadController::class, 'storePoliza'])->name('polizas.store');
    Route::get('/polizas/{id}', [ContabilidadController::class, 'showPoliza'])->name('polizas.show');
    Route::put('/polizas/{id}', [ContabilidadController::class, 'updatePoliza'])->name('polizas.update');
    Route::post('/polizas/{id}/aprobar', [ContabilidadController::class, 'aprobarPoliza'])->name('polizas.aprobar');
    Route::delete('/polizas/{id}', [ContabilidadController::class, 'destroyPoliza'])->name('polizas.destroy');

    // Períodos Contables
    Route::get('/periodos', [ContabilidadController::class, 'getPeriodos'])->name('periodos.index');
    Route::post('/periodos', [ContabilidadController::class, 'storePeriodo'])->name('periodos.store');
    Route::post('/periodos/{id}/cerrar', [ContabilidadController::class, 'cerrarPeriodo'])->name('periodos.cerrar');

    // Reportes
    Route::get('/balanza', [ContabilidadController::class, 'balanza'])->name('balanza');
    Route::post('/balanza/generar', [ContabilidadController::class, 'generarBalanza'])->name('balanza.generar');
    Route::get('/estado-resultados', [ContabilidadController::class, 'estadoResultados'])->name('estado-resultados');
    Route::get('/balance-general', [ContabilidadController::class, 'balanceGeneral'])->name('balance-general');
    Route::get('/libro-mayor', [ContabilidadController::class, 'libroMayor'])->name('libro-mayor');

    // Exportar
    Route::get('/exportar/balanza', [ContabilidadController::class, 'exportarBalanza'])->name('exportar.balanza');
    Route::get('/exportar/estado-resultados', [ContabilidadController::class, 'exportarEstadoResultados'])->name('exportar.estado-resultados');
    Route::get('/exportar/balance-general', [ContabilidadController::class, 'exportarBalanceGeneral'])->name('exportar.balance-general');
});

// ========================================
// SAT - FACTURACIÓN CFDI
// ========================================
Route::prefix('sat')->name('sat.')->group(function () {
    // Facturas
    Route::get('/facturas', [SATController::class, 'index'])->name('facturas.index');
    Route::post('/facturas/timbrar', [SATController::class, 'timbrar'])->name('facturas.timbrar');
    Route::post('/facturas/{uuid}/cancelar', [SATController::class, 'cancelar'])->name('facturas.cancelar');
    Route::get('/facturas/{uuid}/xml', [SATController::class, 'descargarXML'])->name('facturas.xml');
    Route::get('/facturas/{uuid}/pdf', [SATController::class, 'descargarPDF'])->name('facturas.pdf');
    Route::get('/facturas/{uuid}/estado', [SATController::class, 'consultarEstado'])->name('facturas.estado');

    // Utilidades
    Route::post('/validar-rfc', [SATController::class, 'validarRFC'])->name('validar-rfc');
    Route::get('/certificados', [SATController::class, 'getCertificados'])->name('certificados.index');
    Route::post('/certificados', [SATController::class, 'uploadCertificado'])->name('certificados.upload');

    // Complementos de Pago
    Route::post('/complementos-pago', [SATController::class, 'crearComplementoPago'])->name('complementos.crear');
    Route::get('/complementos-pago/{id}', [SATController::class, 'getComplementoPago'])->name('complementos.show');
});

// ========================================
// MERCADO PAGO - PAGOS EN LÍNEA
// ========================================
Route::prefix('mercadopago')->name('mercadopago.')->group(function () {
    // Crear preferencia de pago
    Route::post('/preferencia', [MercadoPagoController::class, 'crearPreferencia'])->name('preferencia');

    // Webhooks (sin autenticación)
    Route::post('/webhook', [MercadoPagoController::class, 'webhook'])->name('webhook');

    // URLs de retorno
    Route::get('/success', [MercadoPagoController::class, 'success'])->name('success');
    Route::get('/failure', [MercadoPagoController::class, 'failure'])->name('failure');
    Route::get('/pending', [MercadoPagoController::class, 'pending'])->name('pending');

    // Consultas
    Route::get('/pagos', [MercadoPagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/{id}', [MercadoPagoController::class, 'show'])->name('pagos.show');

    // Reembolsos
    Route::post('/pagos/{id}/reembolsar', [MercadoPagoController::class, 'reembolsar'])->name('pagos.reembolsar');
});

// ========================================
// NOTIFICACIONES
// ========================================
Route::prefix('notificaciones')->name('notificaciones.')->group(function () {
    Route::get('/', function(Request $request) {
        return \App\Models\Notificacion::where('usuario_id', auth()->id())
                                        ->orderBy('created_at', 'desc')
                                        ->paginate(20);
    })->name('index');

    Route::post('/{id}/marcar-leida', function($id) {
        $notificacion = \App\Models\Notificacion::findOrFail($id);
        $notificacion->update([
            'estado' => 'leido',
            'fecha_lectura' => now()
        ]);
        return response()->json(['success' => true]);
    })->name('marcar-leida');

    Route::post('/marcar-todas-leidas', function() {
        \App\Models\Notificacion::where('usuario_id', auth()->id())
                                 ->where('estado', '!=', 'leido')
                                 ->update([
                                     'estado' => 'leido',
                                     'fecha_lectura' => now()
                                 ]);
        return response()->json(['success' => true]);
    })->name('marcar-todas-leidas');
});

// ========================================
// ANALYTICS E INTELIGENCIA ARTIFICIAL
// ========================================
Route::prefix('analytics')->name('analytics.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function() {
        $service = app(\App\Services\AnalyticsIAService::class);
        return response()->json([
            'metricas' => $service->obtenerMetricasActuales(),
            'predicciones' => $service->obtenerPrediccionesRecientes(),
            'alertas' => $service->obtenerAlertasActivas(),
        ]);
    })->name('dashboard');

    // Predicciones
    Route::post('/predecir/morosidad', function(Request $request) {
        $service = app(\App\Services\AnalyticsIAService::class);
        return $service->predecirMorosidad($request->cliente_id);
    })->name('predecir.morosidad');

    Route::post('/predecir/ingresos', function(Request $request) {
        $service = app(\App\Services\AnalyticsIAService::class);
        return $service->predecirIngresos($request->meses);
    })->name('predecir.ingresos');

    Route::post('/detectar/anomalias', function(Request $request) {
        $service = app(\App\Services\AnalyticsIAService::class);
        return $service->detectarAnomalias($request->tipo);
    })->name('detectar.anomalias');

    // Recomendaciones
    Route::get('/recomendaciones', function() {
        $service = app(\App\Services\AnalyticsIAService::class);
        return $service->generarRecomendaciones();
    })->name('recomendaciones');

    // Métricas
    Route::get('/metricas', function(Request $request) {
        return \App\Models\MetricaSistema::whereBetween('fecha', [
            $request->fecha_inicio,
            $request->fecha_fin
        ])->orderBy('fecha')->get();
    })->name('metricas');

    // Alertas
    Route::get('/alertas', function() {
        return \App\Models\AlertaInteligente::where('estado', 'activa')
                                             ->orderBy('severidad', 'desc')
                                             ->orderBy('created_at', 'desc')
                                             ->get();
    })->name('alertas');

    Route::post('/alertas/{id}/resolver', function($id) {
        $alerta = \App\Models\AlertaInteligente::findOrFail($id);
        $alerta->update(['estado' => 'resuelta']);
        return response()->json(['success' => true]);
    })->name('alertas.resolver');
});

// ========================================
// COBRANZA AVANZADA
// ========================================
Route::prefix('cobranza')->name('cobranza.')->group(function () {
    // Score de Clientes
    Route::get('/scores', function() {
        return \App\Models\ClienteScore::with('cliente')
                                        ->orderBy('score', 'asc')
                                        ->get();
    })->name('scores');

    Route::post('/scores/calcular', function(Request $request) {
        $service = app(\App\Services\CobranzaService::class);
        return $service->calcularScore($request->cliente_id);
    })->name('scores.calcular');

    // Estrategias
    Route::get('/estrategias', function() {
        return \App\Models\EstrategiaCobranza::where('activa', true)
                                              ->orderBy('dias_vencimiento_desde')
                                              ->get();
    })->name('estrategias');

    Route::post('/estrategias', function(Request $request) {
        $service = app(\App\Services\CobranzaService::class);
        return $service->crearEstrategia($request->all());
    })->name('estrategias.crear');

    // Acciones
    Route::get('/acciones', function(Request $request) {
        return \App\Models\AccionCobranza::with(['cliente', 'estrategia'])
                                          ->when($request->cliente_id, function($q) use ($request) {
                                              $q->where('cliente_id', $request->cliente_id);
                                          })
                                          ->orderBy('fecha_programada', 'desc')
                                          ->get();
    })->name('acciones');

    Route::post('/acciones/ejecutar', function(Request $request) {
        $service = app(\App\Services\CobranzaService::class);
        return $service->ejecutarAcciones($request->cliente_id);
    })->name('acciones.ejecutar');

    Route::post('/acciones/{id}/completar', function($id, Request $request) {
        $accion = \App\Models\AccionCobranza::findOrFail($id);
        $accion->update([
            'estado' => 'completada',
            'fecha_ejecucion' => now(),
            'resultado' => $request->resultado,
            'notas' => $request->notas,
        ]);
        return response()->json(['success' => true]);
    })->name('acciones.completar');

    // Planes de Pago
    Route::get('/planes', function(Request $request) {
        return \App\Models\PlanPago::with(['cliente', 'parcialidades'])
                                    ->when($request->cliente_id, function($q) use ($request) {
                                        $q->where('cliente_id', $request->cliente_id);
                                    })
                                    ->orderBy('created_at', 'desc')
                                    ->get();
    })->name('planes');

    Route::post('/planes', function(Request $request) {
        $service = app(\App\Services\CobranzaService::class);
        return $service->crearPlanPago($request->all());
    })->name('planes.crear');

    Route::post('/planes/{id}/aprobar', function($id) {
        $plan = \App\Models\PlanPago::findOrFail($id);
        $plan->update(['estado' => 'aprobado']);
        return response()->json(['success' => true]);
    })->name('planes.aprobar');

    // Parcialidades
    Route::post('/parcialidades/{id}/pagar', function($id, Request $request) {
        $parcialidad = \App\Models\ParcialidadPago::findOrFail($id);
        $parcialidad->update([
            'estado' => 'pagada',
            'fecha_pago' => now(),
            'monto_pagado' => $request->monto_pagado,
        ]);
        return response()->json(['success' => true]);
    })->name('parcialidades.pagar');
});

// ========================================
// REPORTES PERSONALIZADOS
// ========================================
Route::prefix('reportes')->name('reportes.')->group(function () {
    // Listar reportes
    Route::get('/', function() {
        return \App\Models\ReportePersonalizado::where('user_id', auth()->id())
                                                ->orWhere('compartido', true)
                                                ->orderBy('nombre')
                                                ->get();
    })->name('index');

    // Crear reporte
    Route::post('/', function(Request $request) {
        $service = app(\App\Services\ReportesService::class);
        return $service->crearReporte($request->all());
    })->name('crear');

    // Ejecutar reporte
    Route::post('/{id}/ejecutar', function($id, Request $request) {
        $service = app(\App\Services\ReportesService::class);
        return $service->generarReporte($id, $request->parametros ?? []);
    })->name('ejecutar');

    // Exportar
    Route::post('/{id}/exportar', function($id, Request $request) {
        $service = app(\App\Services\ReportesService::class);
        return $service->exportar($id, $request->formato, $request->parametros ?? []);
    })->name('exportar');

    // Programar
    Route::post('/{id}/programar', function($id, Request $request) {
        $service = app(\App\Services\ReportesService::class);
        return $service->programarReporte($id, $request->all());
    })->name('programar');

    // Eliminar
    Route::delete('/{id}', function($id) {
        \App\Models\ReportePersonalizado::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    })->name('eliminar');
});

// ========================================
// WIDGETS DE DASHBOARD
// ========================================
Route::prefix('widgets')->name('widgets.')->group(function () {
    Route::get('/', function() {
        return \App\Models\WidgetDashboard::where('user_id', auth()->id())
                                           ->orderBy('orden')
                                           ->get();
    })->name('index');

    Route::post('/', function(Request $request) {
        return \App\Models\WidgetDashboard::create($request->all());
    })->name('crear');

    Route::put('/{id}', function($id, Request $request) {
        $widget = \App\Models\WidgetDashboard::findOrFail($id);
        $widget->update($request->all());
        return $widget;
    })->name('actualizar');

    Route::delete('/{id}', function($id) {
        \App\Models\WidgetDashboard::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    })->name('eliminar');

    Route::get('/{id}/datos', function($id) {
        $widget = \App\Models\WidgetDashboard::findOrFail($id);
        $service = app(\App\Services\ReportesService::class);
        return $service->ejecutarWidget($widget);
    })->name('datos');
});

// ========================================
// DOCUMENTOS
// ========================================
Route::prefix('documentos')->name('documentos.')->group(function () {
    // Plantillas
    Route::get('/plantillas', function() {
        return \App\Models\PlantillaDocumento::where('activa', true)
                                              ->orderBy('nombre')
                                              ->get();
    })->name('plantillas');

    // Generar documento
    Route::post('/generar', function(Request $request) {
        $service = app(\App\Services\DocumentGeneratorService::class);

        switch($request->tipo) {
            case 'contrato':
                return $service->generarContratoArrendamiento($request->datos);
            case 'recibo':
                return $service->generarReciboPago($request->datos);
            case 'estado_cuenta':
                return $service->generarEstadoCuenta($request->datos);
            default:
                return response()->json(['error' => 'Tipo de documento no soportado'], 400);
        }
    })->name('generar');

    // Historial
    Route::get('/generados', function(Request $request) {
        return \App\Models\DocumentoGenerado::with('plantilla')
                                             ->when($request->tipo, function($q) use ($request) {
                                                 $q->where('tipo_documento', $request->tipo);
                                             })
                                             ->orderBy('created_at', 'desc')
                                             ->paginate(20);
    })->name('generados');

    // Descargar
    Route::get('/generados/{id}/download', function($id) {
        $documento = \App\Models\DocumentoGenerado::findOrFail($id);
        return response()->download(storage_path('app/' . $documento->archivo_path));
    })->name('descargar');

    // Firmar
    Route::post('/generados/{id}/firmar', function($id, Request $request) {
        $documento = \App\Models\DocumentoGenerado::findOrFail($id);

        \App\Models\FirmaElectronica::create([
            'documento_id' => $documento->id,
            'tipo_firmante' => $request->tipo_firmante,
            'firmante_id' => $request->firmante_id,
            'firmante_nombre' => $request->firmante_nombre,
            'firma_data' => $request->firma_data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'estado' => 'firmado',
        ]);

        return response()->json(['success' => true]);
    })->name('firmar');
});

// ========================================
// PERMISOS Y ROLES
// ========================================
Route::prefix('permisos')->name('permisos.')->group(function () {
    // Verificar permiso
    Route::post('/verificar', function(Request $request) {
        $service = app(\App\Services\PermisosService::class);
        return response()->json([
            'tiene_permiso' => $service->verificarPermiso(
                $request->user_id,
                $request->modulo,
                $request->accion
            )
        ]);
    })->name('verificar');

    // Roles
    Route::get('/roles', function() {
        return \App\Models\Rol::with('permisos')->orderBy('nivel')->get();
    })->name('roles');

    Route::post('/roles/{id}/asignar', function($id, Request $request) {
        $service = app(\App\Services\PermisosService::class);
        return $service->asignarRol($request->user_id, $id);
    })->name('roles.asignar');

    // Permisos
    Route::get('/permisos', function() {
        return \App\Models\Permiso::orderBy('modulo')->orderBy('nombre')->get();
    })->name('permisos');

    // Actividad
    Route::get('/actividad', function(Request $request) {
        return \App\Models\ActividadUsuario::with('user')
                                            ->when($request->user_id, function($q) use ($request) {
                                                $q->where('user_id', $request->user_id);
                                            })
                                            ->when($request->modulo, function($q) use ($request) {
                                                $q->where('modulo', $request->modulo);
                                            })
                                            ->orderBy('created_at', 'desc')
                                            ->paginate(50);
    })->name('actividad');
});

// ========================================
// ESTADÍSTICAS GENERALES
// ========================================
Route::get('/stats', function() {
    return response()->json([
        'facturas_mes' => \App\Models\CfdiFactura::whereMonth('created_at', now()->month)->count(),
        'pagos_pendientes' => \App\Models\MercadoPagoPago::where('estado', 'pending')->count(),
        'tickets_abiertos' => \App\Models\TicketSoporte::where('estado', 'abierto')->count(),
        'alertas_activas' => \App\Models\AlertaInteligente::where('estado', 'activa')->count(),
        'clientes_riesgo' => \App\Models\ClienteScore::where('categoria_riesgo', 'alto')->count(),
    ]);
})->name('stats');
