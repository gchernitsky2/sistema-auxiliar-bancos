<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CuentaBancariaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\ConciliacionController;
use App\Http\Controllers\AuxiliarController;

// Ruta raíz desactivada - usar /dashboard-gray
Route::get('/', function () {
    abort(404);
});
Route::get('/dashboard', [DashboardController::class, 'index']);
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
Route::get('/tipos-movimiento-gray', function () {
    return view('tipos-movimiento.index-gray');
})->name('tipos-movimiento.gray');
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
    return view('movimientos.create-gray');
})->name('movimientos.create');
Route::post('/movimientos', [MovimientoController::class, 'store'])->name('movimientos.store');
Route::get('/movimientos/{id}', [MovimientoController::class, 'show'])->name('movimientos.show');
Route::put('/movimientos/{id}', [MovimientoController::class, 'update'])->name('movimientos.update');
Route::delete('/movimientos/{id}', [MovimientoController::class, 'destroy'])->name('movimientos.destroy');
Route::get('/movimientos-multiple/create', [MovimientoController::class, 'createMultiple'])->name('movimientos.create-multiple');
Route::post('/movimientos-multiple', [MovimientoController::class, 'storeMultiple'])->name('movimientos.store-multiple');
Route::resource('tipos-movimiento', TipoMovimientoController::class);
Route::resource('conciliaciones', ConciliacionController::class);

// Rutas para Auxiliar Bancario
Route::get('/auxiliar', [AuxiliarController::class, 'index'])->name('auxiliar.index');
Route::post('/auxiliar/exportar', [AuxiliarController::class, 'exportar'])->name('auxiliar.exportar');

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

// Rutas para Configuración
use App\Http\Controllers\ConfiguracionController;
Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
Route::post('/configuracion/store', [ConfiguracionController::class, 'store'])->name('configuracion.store');
Route::get('/configuracion/{id}', [ConfiguracionController::class, 'show'])->name('configuracion.show');
Route::put('/configuracion/{id}', [ConfiguracionController::class, 'update'])->name('configuracion.update');
Route::delete('/configuracion/{id}', [ConfiguracionController::class, 'destroy'])->name('configuracion.destroy');
Route::get('/configuracion/lista/{tipo}', [ConfiguracionController::class, 'obtenerLista'])->name('configuracion.lista');

// Rutas para edición inline AJAX
Route::post('/cuentas/{id}/update-field', [CuentaBancariaController::class, 'updateField'])->name('cuentas.update-field');
Route::post('/cuentas/{id}/set-principal', [CuentaBancariaController::class, 'setPrincipal'])->name('cuentas.set-principal');
Route::post('/movimientos/{id}/update-field', [MovimientoController::class, 'updateField'])->name('movimientos.update-field');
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
