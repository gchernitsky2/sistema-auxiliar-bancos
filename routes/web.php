<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CuentaBancariaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\ConciliacionController;
use App\Http\Controllers\AuxiliarController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::resource('bancos', BancoController::class);
Route::resource('cuentas', CuentaBancariaController::class);
Route::resource('movimientos', MovimientoController::class);
Route::get('/movimientos-multiple/create', [MovimientoController::class, 'createMultiple'])->name('movimientos.create-multiple');
Route::post('/movimientos-multiple', [MovimientoController::class, 'storeMultiple'])->name('movimientos.store-multiple');
Route::resource('tipos-movimiento', TipoMovimientoController::class);
Route::resource('conciliaciones', ConciliacionController::class);

// Rutas para Auxiliar Bancario
Route::get('/auxiliar', [AuxiliarController::class, 'index'])->name('auxiliar.index');
Route::post('/auxiliar/exportar', [AuxiliarController::class, 'exportar'])->name('auxiliar.exportar');

// Rutas para edición inline AJAX
Route::post('/cuentas/{id}/update-field', [CuentaBancariaController::class, 'updateField'])->name('cuentas.update-field');
Route::post('/cuentas/{id}/set-principal', [CuentaBancariaController::class, 'setPrincipal'])->name('cuentas.set-principal');
Route::post('/movimientos/{id}/update-field', [MovimientoController::class, 'updateField'])->name('movimientos.update-field');
Route::post('/bancos/{id}/update-field', [BancoController::class, 'updateField'])->name('bancos.update-field');
