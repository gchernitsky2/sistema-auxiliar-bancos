<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CuentaBancariaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\ConciliacionController;
use App\Http\Controllers\AuxiliarController;
use App\Http\Controllers\HonorarioAdministracionController;

// Ruta raíz redirige a dashboard-gray
Route::get('/', function () {
    return redirect('/dashboard-gray');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard-luxury', function () {
    return view('dashboard-luxury');
})->name('dashboard.luxury');
Route::get('/dashboard-gray', function () {
    return view('dashboard-gray');
})->name('dashboard.gray');
Route::get('/dashboard-professional', function () {
    return view('dashboard-professional');
})->name('dashboard.professional');
Route::get('/dashboard-new', function () {
    return view('dashboard-new');
})->name('dashboard.new');

Route::resource('bancos', BancoController::class);
Route::resource('cuentas', CuentaBancariaController::class);
Route::get('/cuentas-gray', function () {
    return view('cuentas.index-gray');
})->name('cuentas.gray');
Route::get('/movimientos-gray', function () {
    return view('movimientos.index-gray');
})->name('movimientos.gray');
// Route::get('/tipos-movimiento-gray', function () {
//     return view('tipos-movimiento.index-gray');
// })->name('tipos-movimiento.gray');
// NOTA: Los tipos de movimiento ahora se gestionan desde /configuracion
Route::get('/bancos-gray', function () {
    return view('bancos.index-gray');
})->name('bancos.gray');
Route::get('/conciliaciones-gray', function () {
    return view('conciliaciones.index-gray');
})->name('conciliaciones.gray');
Route::get('/auxiliar-gray', function () {
    return view('auxiliar.index-gray');
})->name('auxiliar.gray');
Route::get('/sistema-integrado-gray', function () {
    return view('sistema-integrado.index-gray');
})->name('sistema-integrado.gray');
// Rutas para Pagos por Realizar
use App\Http\Controllers\PagoController;
Route::get('/pagos-gray', [PagoController::class, 'index'])->name('pagos.gray');
Route::post('/pagos', [PagoController::class, 'store'])->name('pagos.store');
Route::put('/pagos/{id}', [PagoController::class, 'update'])->name('pagos.update');
Route::delete('/pagos/{id}', [PagoController::class, 'destroy'])->name('pagos.destroy');
Route::post('/pagos/{id}/marcar-pagado', [PagoController::class, 'marcarPagado'])->name('pagos.marcar-pagado');

// Redirect movimientos to gray version
Route::get('/movimientos', function () {
    return view('movimientos.index-gray');
})->name('movimientos.index');
Route::get('/movimientos/create', function () {
    $beneficiarios = \App\Models\ConfiguracionLista::where('tipo', 'beneficiario')
        ->where('activo', true)
        ->orderBy('valor')
        ->pluck('valor');

    return view('movimientos.create-gray', compact('beneficiarios'));
})->name('movimientos.create');
Route::get('/movimientos/trashed', [MovimientoController::class, 'trashed'])->name('movimientos.trashed');
Route::post('/movimientos', [MovimientoController::class, 'store'])->name('movimientos.store');
Route::get('/movimientos/{id}', [MovimientoController::class, 'show'])->name('movimientos.show');
Route::get('/movimientos/{id}/edit', [MovimientoController::class, 'edit'])->name('movimientos.edit');
Route::put('/movimientos/{id}', [MovimientoController::class, 'update'])->name('movimientos.update');
Route::delete('/movimientos/{id}', [MovimientoController::class, 'destroy'])->name('movimientos.destroy');
Route::post('/movimientos/{id}/restore', [MovimientoController::class, 'restore'])->name('movimientos.restore');
Route::delete('/movimientos/{id}/force', [MovimientoController::class, 'forceDestroy'])->name('movimientos.force-destroy');
Route::post('/movimientos/{id}/upload-documento', [MovimientoController::class, 'uploadDocumento'])->name('movimientos.upload-documento');
Route::get('/movimientos-multiple/create', [MovimientoController::class, 'createMultiple'])->name('movimientos.create-multiple');
Route::post('/movimientos-multiple', [MovimientoController::class, 'storeMultiple'])->name('movimientos.store-multiple');

// Ruta para formulario estilo Property Sync
Route::get('/movimientos/create-property-style', function() {
    $cuentas = \App\Models\CuentaBancaria::with('banco')->get();
    return view('movimientos.create-property-style', compact('cuentas'));
})->name('movimientos.create.property');

Route::resource('tipos-movimiento', TipoMovimientoController::class);
Route::resource('conciliaciones', ConciliacionController::class);

// Rutas para Auxiliar Bancario
Route::get('/auxiliar', [AuxiliarController::class, 'index'])->name('auxiliar.index');
Route::post('/auxiliar/exportar', [AuxiliarController::class, 'exportar'])->name('auxiliar.exportar');
Route::post('/auxiliar/movimiento/{id}/toggle-conciliacion', [AuxiliarController::class, 'toggleConciliacion'])->name('auxiliar.toggle-conciliacion');
Route::post('/auxiliar/conciliar-masivo', [AuxiliarController::class, 'conciliarMasivo'])->name('auxiliar.conciliar-masivo');

// Rutas para Auxiliar Bancario Mejorado
use App\Http\Controllers\AuxiliarMejoradoController;
Route::prefix('auxiliar-mejorado')->name('auxiliar-mejorado.')->group(function () {
    Route::get('/', [AuxiliarMejoradoController::class, 'index'])->name('index');
    Route::get('/create', [AuxiliarMejoradoController::class, 'create'])->name('create');
    Route::post('/', [AuxiliarMejoradoController::class, 'store'])->name('store');
    Route::get('/{id}', [AuxiliarMejoradoController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AuxiliarMejoradoController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AuxiliarMejoradoController::class, 'update'])->name('update');
    Route::delete('/{id}', [AuxiliarMejoradoController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/copiar', [AuxiliarMejoradoController::class, 'copiar'])->name('copiar');
    Route::post('/{id}/cancelar', [AuxiliarMejoradoController::class, 'cancelar'])->name('cancelar');
    Route::get('/api/renta-config/{id}', [AuxiliarMejoradoController::class, 'getDatosRentaConfig'])->name('api.renta-config');
    Route::get('/api/rentas-cliente/{cliente}', [AuxiliarMejoradoController::class, 'getRentasPorCliente'])->name('api.rentas-cliente');
    Route::get('/exportar', [AuxiliarMejoradoController::class, 'exportar'])->name('exportar');
    Route::get('/estadisticas', [AuxiliarMejoradoController::class, 'estadisticas'])->name('estadisticas');
});

// Rutas para Sistema Integrado
use App\Http\Controllers\SistemaIntegradoController;
Route::get('/sistema-integrado', [SistemaIntegradoController::class, 'index'])->name('sistema-integrado.index');
Route::post('/sistema-integrado/guardar', [SistemaIntegradoController::class, 'guardarMovimiento'])->name('sistema-integrado.guardar');

// Rutas para Sistema Integrado Pro
use App\Http\Controllers\SistemaIntegradoProController;
Route::get('/sistema-integrado-pro', [SistemaIntegradoProController::class, 'index'])->name('sistema-integrado-pro.index');
Route::post('/sistema-integrado-pro/guardar', [SistemaIntegradoProController::class, 'guardarMovimiento'])->name('sistema-integrado-pro.guardar');

// Rutas para Reportes
use App\Http\Controllers\ReportesController;
Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');

// Rutas para Flujo y Proyecciones
use App\Http\Controllers\FlujoProyeccionesController;
Route::get('/flujo-proyecciones', [FlujoProyeccionesController::class, 'index'])->name('flujo-proyecciones.index');
Route::get('/flujo-proyecciones/obtener', [FlujoProyeccionesController::class, 'obtener'])->name('flujo-proyecciones.obtener');

// API para obtener cuentas bancarias
Route::get('/api/cuentas-bancarias', function() {
    $cuentas = \App\Models\CuentaBancaria::select('id', 'banco', 'numero_cuenta')
        ->orderBy('banco')
        ->get();

    return response()->json(['cuentas' => $cuentas]);
});

// Rutas para Configuración
use App\Http\Controllers\ConfiguracionController;
Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
Route::post('/configuracion/store', [ConfiguracionController::class, 'store'])->name('configuracion.store');
Route::get('/configuracion/oficinas-locales', [ConfiguracionController::class, 'obtenerOficinasLocales'])->name('configuracion.oficinas-locales');
Route::get('/configuracion/lista/{tipo}', [ConfiguracionController::class, 'obtenerLista'])->name('configuracion.lista');
Route::get('/configuracion/{id}', [ConfiguracionController::class, 'show'])->name('configuracion.show');
Route::put('/configuracion/{id}', [ConfiguracionController::class, 'update'])->name('configuracion.update');
Route::delete('/configuracion/{id}', [ConfiguracionController::class, 'destroy'])->name('configuracion.destroy');

// Rutas para Socios
use App\Http\Controllers\SocioController;
Route::get('/socios', [SocioController::class, 'index'])->name('socios.index');
Route::post('/socios', [SocioController::class, 'store'])->name('socios.store');
Route::put('/socios/{id}', [SocioController::class, 'update'])->name('socios.update');
Route::delete('/socios/{id}', [SocioController::class, 'destroy'])->name('socios.destroy');

// Rutas para edición inline AJAX
Route::post('/cuentas/{id}/update-field', [CuentaBancariaController::class, 'updateField'])->name('cuentas.update-field');
Route::post('/cuentas/{id}/set-principal', [CuentaBancariaController::class, 'setPrincipal'])->name('cuentas.set-principal');
Route::post('/cuentas/{id}/set-por-defecto', [CuentaBancariaController::class, 'setPorDefecto'])->name('cuentas.set-por-defecto');
Route::post('/movimientos/{id}/update-field', [MovimientoController::class, 'updateField'])->name('movimientos.update-field');
Route::post('/movimientos/{id}/field', [MovimientoController::class, 'updateField'])->name('movimientos.field');
Route::post('/movimientos/{id}/cambiar-tipo', [MovimientoController::class, 'cambiarTipo'])->name('movimientos.cambiar-tipo');
Route::get('/api/movimientos/{id}/documentos', [MovimientoController::class, 'getDocumentos'])->name('movimientos.documentos');
Route::delete('/api/movimientos/documentos/{id}', [MovimientoController::class, 'deleteDocumento'])->name('movimientos.documentos.delete');
Route::post('/bancos/{id}/update-field', [BancoController::class, 'updateField'])->name('bancos.update-field');

// Rutas para Property Management
use App\Http\Controllers\PropiedadController;
use App\Http\Controllers\InquilinoController;
use App\Http\Controllers\TareaController;

Route::resource('propiedades', PropiedadController::class);
Route::post('/propiedades/{id}/update-field', [PropiedadController::class, 'updateField'])->name('propiedades.update-field');

Route::resource('inquilinos', InquilinoController::class);
Route::post('/inquilinos/{id}/update-field', [InquilinoController::class, 'updateField'])->name('inquilinos.update-field');

Route::resource('tareas', TareaController::class);
Route::post('/tareas/{id}/update-field', [TareaController::class, 'updateField'])->name('tareas.update-field');
Route::post('/tareas/{id}/marcar-completada', [TareaController::class, 'marcarCompletada'])->name('tareas.marcar-completada');

// Notas iCloud
Route::get('/notas-icloud', function () {
    return view('property.notas-icloud');
})->name('notas-icloud.index');

// Rutas para Notificaciones
use App\Http\Controllers\NotificacionController;
Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
Route::post('/notificaciones/{id}/marcar-leida', [NotificacionController::class, 'marcarLeida'])->name('notificaciones.marcar-leida');
Route::post('/notificaciones/marcar-todas-leidas', [NotificacionController::class, 'marcarTodasLeidas'])->name('notificaciones.marcar-todas-leidas');

// Dashboard de Honorarios
use App\Http\Controllers\DashboardHonorariosController;
Route::get('/dashboard-honorarios', [DashboardHonorariosController::class, 'index'])->name('dashboard-honorarios.index');
Route::get('/dashboard-honorarios/estadisticas', [DashboardHonorariosController::class, 'obtenerEstadisticas'])->name('dashboard-honorarios.estadisticas');
Route::get('/dashboard-honorarios/pagos-recientes', [DashboardHonorariosController::class, 'obtenerPagosRecientes'])->name('dashboard-honorarios.pagos-recientes');

// Honorarios por Administración
Route::get('/honorarios-administracion', function () {
    return view('administracion.honorarios');
})->name('honorarios-administracion.index');
Route::get('/gestion-pagos-honorarios', function () {
    return view('administracion.gestion-pagos-honorarios');
})->name('gestion-pagos-honorarios.index');
Route::get('/honorarios-administracion/obtener', [HonorarioAdministracionController::class, 'obtener'])->name('honorarios-administracion.obtener');
Route::get('/honorarios-administracion/obtener-tracking', [HonorarioAdministracionController::class, 'obtenerConTracking'])->name('honorarios-administracion.obtener-tracking');
Route::post('/honorarios-administracion/{id}/marcar-cobrado', [HonorarioAdministracionController::class, 'marcarCobrado'])->name('honorarios-administracion.marcar-cobrado');
Route::put('/honorarios-administracion/{id}', [HonorarioAdministracionController::class, 'update'])->name('honorarios-administracion.update');
Route::post('/honorarios-administracion/{id}/registrar-pago', [HonorarioAdministracionController::class, 'registrarPago'])->name('honorarios-administracion.registrar-pago');
Route::get('/honorarios-administracion/{id}/pagos', [HonorarioAdministracionController::class, 'obtenerPagos'])->name('honorarios-administracion.obtener-pagos');
Route::post('/honorarios-administracion/generar', [HonorarioAdministracionController::class, 'generarDesdeMov'])->name('honorarios-administracion.generar');
Route::post('/honorarios-administracion/{id}/actualizar-iva', [HonorarioAdministracionController::class, 'actualizarIva'])->name('honorarios-administracion.actualizar-iva');
Route::get('/honorarios-administracion/exportar-pdf', [HonorarioAdministracionController::class, 'exportarPDF'])->name('honorarios-administracion.exportar-pdf');
Route::get('/honorarios-administracion/exportar-excel', [HonorarioAdministracionController::class, 'exportarExcel'])->name('honorarios-administracion.exportar-excel');

// Reporte de Honorarios por Administración
Route::get('/reportes/honorarios-administracion', function () {
    return view('reportes.honorarios-administracion');
})->name('reportes.honorarios-administracion');

// Reporte de Préstamos a Socios
Route::get('/reportes/prestamo-socios', function () {
    return view('reportes.prestamo-socios');
})->name('reportes.prestamo-socios');
Route::get('/reportes/prestamo-socios/obtener', [MovimientoController::class, 'obtenerPrestamosSocios'])->name('reportes.prestamo-socios.obtener');

// Reporte de Liquidaciones
Route::get('/reportes/liquidaciones', function () {
    return view('reportes.liquidaciones');
})->name('reportes.liquidaciones');
Route::get('/reportes/liquidaciones/obtener', [MovimientoController::class, 'obtenerLiquidaciones'])->name('reportes.liquidaciones.obtener');

// Control de Agua Generada y Pagada
use App\Http\Controllers\AguaController;
Route::get('/agua-generada', [AguaController::class, 'index'])->name('agua-generada.index');
Route::get('/agua-generada/obtener', [AguaController::class, 'obtener'])->name('agua-generada.obtener');

// ========================================
// SISTEMA UNIVERSAL DE EDICIÓN CON AUDITORÍA
// ========================================
use App\Http\Controllers\EdicionUniversalController;

Route::post('/api/editar-campo', [EdicionUniversalController::class, 'editarCampo'])->name('api.editar-campo');
Route::get('/api/historial', [EdicionUniversalController::class, 'obtenerHistorial'])->name('api.historial');
Route::post('/api/revertir-cambio/{id}', [EdicionUniversalController::class, 'revertirCambio'])->name('api.revertir-cambio');
Route::get('/api/detalles', [EdicionUniversalController::class, 'obtenerDetalles'])->name('api.detalles');
Route::get('/api/autocompletar-cliente', [EdicionUniversalController::class, 'autocompletarCliente'])->name('api.autocompletar-cliente');

// ========================================
// MÓDULO DE CONTABILIDAD
// ========================================
use App\Http\Controllers\ContabilidadController;

Route::prefix('contabilidad')->name('contabilidad.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ContabilidadController::class, 'dashboard'])->name('dashboard');
    
    // Catálogo de Cuentas
    Route::get('/catalogo-cuentas', function() {
        return view('contabilidad.catalogo-cuentas');
    })->name('catalogo.index');
    
    // Pólizas Contables
    Route::get('/polizas', function() {
        return view('contabilidad.polizas.index');
    })->name('polizas.index');
    
    Route::get('/polizas/create', function() {
        return view('contabilidad.polizas.create');
    })->name('polizas.create');
    
    // Reportes Contables
    Route::get('/balanza', [ContabilidadController::class, 'balanza'])->name('balanza');
    Route::post('/balanza/generar', [ContabilidadController::class, 'generarBalanza'])->name('balanza.generar');
    Route::get('/estado-resultados', [ContabilidadController::class, 'estadoResultados'])->name('estado-resultados');
    Route::get('/balance-general', [ContabilidadController::class, 'balanceGeneral'])->name('balance-general');
    Route::get('/libro-mayor', [ContabilidadController::class, 'libroMayor'])->name('libro-mayor');
    
    // Períodos Contables
    Route::get('/periodos', function() {
        return view('contabilidad.periodos');
    })->name('periodos');
});

// ========================================
// FACTURACIÓN SAT - CFDI 4.0
// ========================================
use App\Http\Controllers\SATController;

Route::prefix('sat')->name('sat.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function() {
        return view('sat.dashboard');
    })->name('dashboard');

    // Facturas
    Route::get('/facturas', [SATController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/create', function() {
        return view('sat.facturas.create');
    })->name('facturas.create');
    Route::post('/facturas/timbrar', [SATController::class, 'timbrar'])->name('facturas.timbrar');
    Route::post('/facturas/{uuid}/cancelar', [SATController::class, 'cancelar'])->name('facturas.cancelar');
    Route::get('/facturas/{uuid}/xml', [SATController::class, 'descargarXML'])->name('facturas.xml');
    Route::get('/facturas/{uuid}/pdf', [SATController::class, 'descargarPDF'])->name('facturas.pdf');
    Route::get('/facturas/{uuid}/estado', [SATController::class, 'consultarEstado'])->name('facturas.estado');
    
    // Certificados
    Route::get('/certificados', function() {
        return view('sat.certificados');
    })->name('certificados.index');
    
    // Complementos de Pago
    Route::get('/complementos-pago', function() {
        return view('sat.complementos-pago');
    })->name('complementos.index');
    
    // Validar RFC
    Route::post('/validar-rfc', [SATController::class, 'validarRFC'])->name('validar-rfc');
});

// ========================================
// MERCADO PAGO - PAGOS EN LÍNEA
// ========================================
use App\Http\Controllers\MercadoPagoController;

Route::prefix('mercadopago')->name('mercadopago.')->group(function () {
    // Dashboard de Pagos
    Route::get('/dashboard', [MercadoPagoController::class, 'index'])->name('index');
    
    // Crear Link de Pago
    Route::get('/crear-link', function() {
        return view('mercadopago.crear-link');
    })->name('crear-link');
    Route::post('/preferencia', [MercadoPagoController::class, 'crearPreferencia'])->name('preferencia');
    
    // Webhooks (sin autenticación, para Mercado Pago)
    Route::post('/webhook', [MercadoPagoController::class, 'webhook'])->name('webhook')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    
    // URLs de retorno (públicas)
    Route::get('/success', [MercadoPagoController::class, 'success'])->name('success');
    Route::get('/failure', [MercadoPagoController::class, 'failure'])->name('failure');
    Route::get('/pending', [MercadoPagoController::class, 'pending'])->name('pending');
    
    // Historial y Consultas
    Route::get('/pagos', function() {
        return view('mercadopago.pagos');
    })->name('pagos.index');
    Route::get('/pagos/{id}', [MercadoPagoController::class, 'show'])->name('pagos.show');
    
    // Reembolsos
    Route::post('/pagos/{id}/reembolsar', [MercadoPagoController::class, 'reembolsar'])->name('pagos.reembolsar');
});

// ========================================
// PORTAL DEL CLIENTE (Frontend Web)
// ========================================
Route::prefix('portal-cliente')->name('portal-cliente.')->group(function () {
    // Login/Registro
    Route::get('/login', function() {
        return view('portal-cliente.login');
    })->name('login');
    
    Route::get('/registro', function() {
        return view('portal-cliente.registro');
    })->name('registro');
    
    // Dashboard del Cliente
    Route::get('/dashboard', function() {
        return view('portal-cliente.dashboard');
    })->name('dashboard');
    
    // Estado de Cuenta
    Route::get('/estado-cuenta', function() {
        return view('portal-cliente.estado-cuenta');
    })->name('estado-cuenta');
    
    // Tickets de Soporte
    Route::get('/tickets', function() {
        return view('portal-cliente.tickets');
    })->name('tickets');
    
    // Documentos
    Route::get('/documentos', function() {
        return view('portal-cliente.documentos');
    })->name('documentos');
    
    // Pagos en Línea
    Route::get('/pagar', function() {
        return view('portal-cliente.pagar');
    })->name('pagar');
    
    // Perfil
    Route::get('/perfil', function() {
        return view('portal-cliente.perfil');
    })->name('perfil');
});

// ========================================
// GENERADOR DE DOCUMENTOS
// ========================================
Route::prefix('documentos')->name('documentos.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function() {
        return view('documentos.dashboard');
    })->name('dashboard');
    
    // Plantillas
    Route::get('/plantillas', function() {
        return view('documentos.plantillas');
    })->name('plantillas.index');
    
    // Generar Documentos
    Route::get('/generar/contrato', function() {
        return view('documentos.generar-contrato');
    })->name('generar.contrato');
    
    Route::get('/generar/recibo', function() {
        return view('documentos.generar-recibo');
    })->name('generar.recibo');
    
    Route::get('/generar/estado-cuenta', function() {
        return view('documentos.generar-estado-cuenta');
    })->name('generar.estado-cuenta');
    
    // Historial de Documentos
    Route::get('/generados', function() {
        return view('documentos.generados');
    })->name('generados.index');
    
    // Firmas Electrónicas
    Route::get('/firmas', function() {
        return view('documentos.firmas');
    })->name('firmas.index');
});

// ========================================
// ANALYTICS E INTELIGENCIA ARTIFICIAL
// ========================================
Route::prefix('analytics')->name('analytics.')->group(function () {
    // Dashboard de Analytics
    Route::get('/dashboard', function() {
        return view('analytics.dashboard');
    })->name('dashboard');
    
    // Predicciones
    Route::get('/predicciones', function() {
        return view('analytics.predicciones');
    })->name('predicciones');
    
    Route::get('/predicciones/morosidad', function() {
        return view('analytics.predicciones-morosidad');
    })->name('predicciones.morosidad');
    
    Route::get('/predicciones/ingresos', function() {
        return view('analytics.predicciones-ingresos');
    })->name('predicciones.ingresos');
    
    // Detección de Anomalías
    Route::get('/anomalias', function() {
        return view('analytics.anomalias');
    })->name('anomalias');
    
    // Alertas Inteligentes
    Route::get('/alertas', function() {
        return view('analytics.alertas');
    })->name('alertas');
    
    // Métricas del Sistema
    Route::get('/metricas', function() {
        return view('analytics.metricas');
    })->name('metricas');
    
    // Recomendaciones IA
    Route::get('/recomendaciones', function() {
        return view('analytics.recomendaciones');
    })->name('recomendaciones');
});

// ========================================
// SISTEMA DE COBRANZA AVANZADO
// ========================================
Route::prefix('cobranza')->name('cobranza.')->group(function () {
    // Dashboard de Cobranza
    Route::get('/dashboard', function() {
        return view('cobranza.dashboard');
    })->name('dashboard');
    
    // Score de Clientes
    Route::get('/scores', function() {
        return view('cobranza.scores');
    })->name('scores.index');
    
    // Estrategias de Cobranza
    Route::get('/estrategias', function() {
        return view('cobranza.estrategias');
    })->name('estrategias.index');
    
    // Acciones de Cobranza
    Route::get('/acciones', function() {
        return view('cobranza.acciones');
    })->name('acciones.index');
    
    // Planes de Pago
    Route::get('/planes-pago', function() {
        return view('cobranza.planes-pago');
    })->name('planes.index');
    
    Route::get('/planes-pago/{id}', function($id) {
        return view('cobranza.plan-detalle', ['id' => $id]);
    })->name('planes.show');
    
    // Historial de Cobranza
    Route::get('/historial', function() {
        return view('cobranza.historial');
    })->name('historial');
});

// ========================================
// REPORTES PERSONALIZADOS
// ========================================
Route::prefix('reportes-avanzados')->name('reportes-avanzados.')->group(function () {
    // Dashboard de Reportes
    Route::get('/dashboard', function() {
        return view('reportes-avanzados.dashboard');
    })->name('dashboard');
    
    // Mis Reportes
    Route::get('/mis-reportes', function() {
        return view('reportes-avanzados.mis-reportes');
    })->name('mis-reportes');
    
    // Constructor de Reportes
    Route::get('/constructor', function() {
        return view('reportes-avanzados.constructor');
    })->name('constructor');
    
    // Reportes Programados
    Route::get('/programados', function() {
        return view('reportes-avanzados.programados');
    })->name('programados');
    
    // Widgets de Dashboard
    Route::get('/widgets', function() {
        return view('reportes-avanzados.widgets');
    })->name('widgets');
});

// ========================================
// ROLES Y PERMISOS
// ========================================
Route::prefix('roles-permisos')->name('roles-permisos.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function() {
        return view('roles-permisos.dashboard');
    })->name('dashboard');
    
    // Roles
    Route::get('/roles', function() {
        return view('roles-permisos.roles');
    })->name('roles.index');
    
    // Permisos
    Route::get('/permisos', function() {
        return view('roles-permisos.permisos');
    })->name('permisos.index');
    
    // Asignar Roles
    Route::get('/asignar-roles', function() {
        return view('roles-permisos.asignar-roles');
    })->name('asignar-roles');
    
    // Actividad de Usuarios
    Route::get('/actividad', function() {
        return view('roles-permisos.actividad');
    })->name('actividad');
    
    // Auditoría
    Route::get('/auditoria', function() {
        return view('roles-permisos.auditoria');
    })->name('auditoria');
});

// ========================================
// GESTIÓN DE USUARIOS
// ========================================
use App\Http\Controllers\UsuariosController;

Route::prefix('usuarios')->name('usuarios.')->group(function () {
    // Listado y CRUD básico
    Route::get('/', [UsuariosController::class, 'index'])->name('index');
    Route::get('/obtener', [UsuariosController::class, 'obtener'])->name('obtener');
    Route::get('/create', [UsuariosController::class, 'create'])->name('create');
    Route::post('/', [UsuariosController::class, 'store'])->name('store');
    Route::get('/{id}', [UsuariosController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [UsuariosController::class, 'edit'])->name('edit');
    Route::put('/{id}', [UsuariosController::class, 'update'])->name('update');
    Route::delete('/{id}', [UsuariosController::class, 'destroy'])->name('destroy');

    // Funciones adicionales
    Route::post('/{id}/toggle-activo', [UsuariosController::class, 'toggleActivo'])->name('toggle-activo');
    Route::get('/{id}/permisos', [UsuariosController::class, 'gestionarPermisos'])->name('permisos');
    Route::post('/{id}/permisos', [UsuariosController::class, 'guardarPermisos'])->name('guardar-permisos');
    Route::post('/{id}/reset-password', [UsuariosController::class, 'resetPassword'])->name('reset-password');
});


// ========================================
// NUEVO SISTEMA DE RENTAS
// ========================================
use App\Http\Controllers\RentaConfiguracionController;
use App\Http\Controllers\RentaGestionController;

// Dashboard de Rentas
Route::get('/rentas', [RentaGestionController::class, 'index'])->name('rentas.index');
Route::get('/rentas/dashboard', [RentaGestionController::class, 'index'])->name('rentas.dashboard');

// Configuración de Rentas
Route::get('/rentas/configuracion', [RentaConfiguracionController::class, 'index'])->name('rentas.configuracion.index');
Route::post('/rentas/configuracion', [RentaConfiguracionController::class, 'store'])->name('rentas.configuracion.store');
Route::get('/rentas/configuracion/{id}', [RentaConfiguracionController::class, 'show'])->name('rentas.configuracion.show');
Route::put('/rentas/configuracion/{id}', [RentaConfiguracionController::class, 'update'])->name('rentas.configuracion.update');
Route::delete('/rentas/configuracion/{id}', [RentaConfiguracionController::class, 'destroy'])->name('rentas.configuracion.destroy');
Route::post('/rentas/calcular-iva', [RentaConfiguracionController::class, 'calcularIva'])->name('rentas.calcular-iva');

// Generación de Rentas
Route::post('/rentas/generar-manual', [RentaGestionController::class, 'generarRentasManual'])->name('rentas.generar-manual');
Route::post('/rentas/generar-individual', [RentaGestionController::class, 'generarRentaIndividual'])->name('rentas.generar-individual');

// Gestión de Rentas Generadas
Route::get('/rentas/gestion/{id}', [RentaGestionController::class, 'show'])->name('rentas.gestion.show');
Route::delete('/rentas/gestion/{id}', [RentaGestionController::class, 'destroy'])->name('rentas.gestion.destroy');
Route::post('/rentas/gestion/{id}/pagar', [RentaGestionController::class, 'marcarComoPagada'])->name('rentas.gestion.pagar');

// Adeudos y Comparación
Route::get('/rentas/adeudos', [RentaGestionController::class, 'obtenerAdeudos'])->name('rentas.adeudos');
Route::get('/rentas/comparar-pagos', [RentaGestionController::class, 'compararRentasPagos'])->name('rentas.comparar-pagos');
Route::post('/rentas/actualizar-estados', [RentaGestionController::class, 'actualizarEstadosAtrasados'])->name('rentas.actualizar-estados');


// ========================================
// SISTEMA DE DEPÓSITOS Y GASTOS POR REALIZAR
// ========================================
use App\Http\Controllers\DepositosGastosController;

// ========================================
// DEPÓSITOS Y GASTOS - NUEVO SISTEMA SIMPLIFICADO
// ========================================
Route::prefix('depositos-gastos')->name('depositos-gastos.')->group(function () {
    Route::get('/resumen', [DepositosGastosController::class, 'resumen'])->name('resumen');
    Route::get('/ingresos-por-recibir', [DepositosGastosController::class, 'ingresosPorRecibir'])->name('ingresos-por-recibir');
    Route::get('/pagos-por-realizar', [DepositosGastosController::class, 'pagosPorRealizar'])->name('pagos-por-realizar');
    Route::get('/sugerencias-ia', [DepositosGastosController::class, 'sugerenciasIA'])->name('sugerencias-ia');
});

// ========================================
// IMPORTAR AUXILIAR BANCARIO
// ========================================
use App\Http\Controllers\ImportarAuxiliarController;

Route::get('/importar-auxiliar', [ImportarAuxiliarController::class, 'index'])->name('importar-auxiliar.index');
Route::post('/importar-auxiliar/subir', [ImportarAuxiliarController::class, 'subirArchivo'])->name('importar-auxiliar.subir');
Route::post('/importar-auxiliar/procesar-mapeo', [ImportarAuxiliarController::class, 'procesarMapeo'])->name('importar-auxiliar.procesar-mapeo');
Route::get('/importar-auxiliar/revisar', [ImportarAuxiliarController::class, 'revisar'])->name('importar-auxiliar.revisar');
Route::put('/importar-auxiliar/{id}/actualizar', [ImportarAuxiliarController::class, 'actualizar'])->name('importar-auxiliar.actualizar');
Route::post('/importar-auxiliar/{id}/verificar', [ImportarAuxiliarController::class, 'verificar'])->name('importar-auxiliar.verificar');
Route::post('/importar-auxiliar/aprobar-seleccionados', [ImportarAuxiliarController::class, 'aprobarSeleccionados'])->name('importar-auxiliar.aprobar-seleccionados');
Route::delete('/importar-auxiliar/{id}/eliminar', [ImportarAuxiliarController::class, 'eliminar'])->name('importar-auxiliar.eliminar');

// ========================================
// PAGOS POR RECIBIR
// ========================================
use App\Http\Controllers\PagosPorRecibirController;

Route::prefix('pagos-por-recibir')->name('pagos-por-recibir.')->group(function () {
    Route::get('/', [PagosPorRecibirController::class, 'index'])->name('index');
    Route::get('/create', [PagosPorRecibirController::class, 'create'])->name('create');
    Route::post('/', [PagosPorRecibirController::class, 'store'])->name('store');
    Route::get('/{pagosPorRecibir}', [PagosPorRecibirController::class, 'show'])->name('show');
    Route::get('/{pagosPorRecibir}/edit', [PagosPorRecibirController::class, 'edit'])->name('edit');
    Route::put('/{pagosPorRecibir}', [PagosPorRecibirController::class, 'update'])->name('update');
    Route::delete('/{pagosPorRecibir}', [PagosPorRecibirController::class, 'destroy'])->name('destroy');
    Route::post('/{pagosPorRecibir}/marcar-recibido', [PagosPorRecibirController::class, 'marcarRecibido'])->name('marcar-recibido');
    Route::post('/verificar-vencimientos', [PagosPorRecibirController::class, 'verificarVencimientos'])->name('verificar-vencimientos');
});

// ========================================
// PAGOS POR REALIZAR
// ========================================
use App\Http\Controllers\PagosPorRealizarController;

Route::prefix('pagos-por-realizar')->name('pagos-por-realizar.')->group(function () {
    Route::get('/', [PagosPorRealizarController::class, 'index'])->name('index');
    Route::get('/create', [PagosPorRealizarController::class, 'create'])->name('create');
    Route::get('/analisis-ia', [PagosPorRealizarController::class, 'analisisIA'])->name('analisis-ia');
    Route::post('/verificar-vencimientos', [PagosPorRealizarController::class, 'verificarVencimientos'])->name('verificar-vencimientos');
    Route::post('/', [PagosPorRealizarController::class, 'store'])->name('store');
    Route::get('/{pagosPorRealizar}', [PagosPorRealizarController::class, 'show'])->name('show');
    Route::get('/{pagosPorRealizar}/edit', [PagosPorRealizarController::class, 'edit'])->name('edit');
    Route::put('/{pagosPorRealizar}', [PagosPorRealizarController::class, 'update'])->name('update');
    Route::delete('/{pagosPorRealizar}', [PagosPorRealizarController::class, 'destroy'])->name('destroy');
    Route::post('/{pagosPorRealizar}/marcar-pagado', [PagosPorRealizarController::class, 'marcarPagado'])->name('marcar-pagado');
    Route::post('/{pagosPorRealizar}/autorizar', [PagosPorRealizarController::class, 'autorizar'])->name('autorizar');
});

// ========================================
// MÓDULO ACCIONISTAS - ELIMINADO
// ========================================


// ========================================
// SISTEMA DE ADEUDOS CONSOLIDADOS
// ========================================
use App\Http\Controllers\AdeudoConsolidadoController;

Route::prefix('adeudos')->name('adeudos.')->group(function () {
    Route::get('/', [AdeudoConsolidadoController::class, 'index'])->name('index');
    Route::get('/sincronizar', [AdeudoConsolidadoController::class, 'sincronizar'])->name('sincronizar');
    Route::get('/exportar', [AdeudoConsolidadoController::class, 'exportar'])->name('exportar');
    Route::get('/estadisticas', [AdeudoConsolidadoController::class, 'estadisticas'])->name('estadisticas');
    Route::get('/cliente/{id}', [AdeudoConsolidadoController::class, 'porCliente'])->name('por-cliente');
    Route::get('/{id}/pagar', [AdeudoConsolidadoController::class, 'mostrarFormularioPago'])->name('pagar');
    Route::post('/{id}/registrar-pago', [AdeudoConsolidadoController::class, 'registrarPago'])->name('registrar-pago');
});

