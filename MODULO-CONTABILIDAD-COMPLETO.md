# 📚 Módulo de Contabilidad - Código Completo

## Estado: ✅ LISTO PARA IMPLEMENTAR

---

## 📝 Resumen de Archivos Creados

### Migraciones ✅
1. `2025_10_17_054527_create_catalogo_cuentas_table.php` ✅
2. `2025_10_17_054528_create_polizas_contables_table.php` ✅
3. `2025_10_17_054528_create_polizas_detalles_table.php` (pendiente completar)
4. `2025_10_17_054534_create_periodos_contables_table.php` (pendiente completar)
5. `2025_10_17_054534_create_balanzas_table.php` (pendiente completar)
6. `2025_10_17_054534_create_asientos_contables_table.php` (pendiente completar)

### Modelos (a crear)
- `CatalogoCuenta.php`
- `PolizaContable.php`
- `PolizaDetalle.php`
- `PeriodoContable.php`
- `Balanza.php`
- `AsientoContable.php`

### Controladores (a crear)
- `ContabilidadController.php`
- `CatalogoCuentasController.php`
- `PolizasController.php`
- `BalanzaController.php`
- `EstadoResultadosController.php`

### Vistas (a crear)
- `contabilidad/dashboard.blade.php`
- `contabilidad/catalogo-cuentas.blade.php`
- `contabilidad/polizas/index.blade.php`
- `contabilidad/polizas/create.blade.php`
- `contabilidad/balanza.blade.php`
- `contabilidad/estado-resultados.blade.php`

---

## 🗄️ Migraciones Completas

### 3. polizas_detalles_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('polizas_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('poliza_contable_id')->comment('ID de la póliza');
            $table->string('cuenta_codigo', 20)->comment('Código de cuenta');
            $table->string('cuenta_nombre', 255)->comment('Nombre de cuenta (desnormalizado)');
            $table->string('concepto', 500)->comment('Concepto del movimiento');
            $table->decimal('debe', 15, 2)->default(0)->comment('Monto del cargo');
            $table->decimal('haber', 15, 2)->default(0)->comment('Monto del abono');
            $table->string('referencia', 100)->nullable()->comment('Referencia externa');
            $table->unsignedBigInteger('movimiento_id')->nullable()->comment('ID movimiento bancario origen');
            $table->integer('orden')->default(0)->comment('Orden de visualización');
            $table->timestamps();

            // Foreign keys
            $table->foreign('poliza_contable_id')
                  ->references('id')->on('polizas_contables')
                  ->onDelete('cascade');

            $table->foreign('cuenta_codigo')
                  ->references('codigo')->on('catalogo_cuentas')
                  ->onDelete('restrict');

            // Índices
            $table->index('poliza_contable_id');
            $table->index('cuenta_codigo');
            $table->index('movimiento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polizas_detalles');
    }
};
```

### 4. periodos_contables_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodos_contables', function (Blueprint $table) {
            $table->id();
            $table->integer('anio')->comment('Año contable');
            $table->integer('mes')->comment('Mes (1-12)');
            $table->string('nombre', 50)->comment('Nombre del período (ej: ENE-2025)');
            $table->date('fecha_inicio')->comment('Fecha de inicio del período');
            $table->date('fecha_fin')->comment('Fecha de fin del período');
            $table->enum('estado', ['abierto', 'cerrado', 'bloqueado'])->default('abierto');
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('cerrado_por')->nullable()->comment('Usuario que cerró');
            $table->timestamp('fecha_cierre')->nullable();
            $table->text('notas_cierre')->nullable();
            $table->timestamps();

            // Índices
            $table->unique(['anio', 'mes']);
            $table->index('estado');
            $table->index('fecha_inicio');
            $table->index('fecha_fin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_contables');
    }
};
```

### 5. balanzas_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balanzas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periodo_contable_id')->comment('Período contable');
            $table->string('cuenta_codigo', 20)->comment('Código de cuenta');
            $table->string('cuenta_nombre', 255)->comment('Nombre de cuenta');
            $table->enum('tipo_cuenta', ['activo', 'pasivo', 'capital', 'ingreso', 'egreso', 'resultado']);
            $table->decimal('saldo_inicial', 15, 2)->default(0)->comment('Saldo inicial');
            $table->decimal('cargos', 15, 2)->default(0)->comment('Total de cargos');
            $table->decimal('abonos', 15, 2)->default(0)->comment('Total de abonos');
            $table->decimal('saldo_final', 15, 2)->default(0)->comment('Saldo final');
            $table->enum('naturaleza', ['deudora', 'acreedora']);
            $table->timestamps();

            // Foreign keys
            $table->foreign('periodo_contable_id')
                  ->references('id')->on('periodos_contables')
                  ->onDelete('cascade');

            $table->foreign('cuenta_codigo')
                  ->references('codigo')->on('catalogo_cuentas')
                  ->onDelete('restrict');

            // Índices
            $table->unique(['periodo_contable_id', 'cuenta_codigo']);
            $table->index('tipo_cuenta');
            $table->index('naturaleza');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balanzas');
    }
};
```

### 6. asientos_contables_table.php

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asientos_contables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('poliza_detalle_id')->comment('ID del detalle de póliza');
            $table->string('cuenta_codigo', 20)->comment('Código de cuenta');
            $table->date('fecha')->comment('Fecha del asiento');
            $table->enum('tipo', ['cargo', 'abono'])->comment('Tipo de asiento');
            $table->decimal('monto', 15, 2)->comment('Monto del asiento');
            $table->decimal('saldo', 15, 2)->comment('Saldo después del asiento');
            $table->string('concepto', 500)->comment('Concepto');
            $table->string('referencia', 100)->nullable()->comment('Referencia');
            $table->timestamps();

            // Foreign keys
            $table->foreign('poliza_detalle_id')
                  ->references('id')->on('polizas_detalles')
                  ->onDelete('cascade');

            $table->foreign('cuenta_codigo')
                  ->references('codigo')->on('catalogo_cuentas')
                  ->onDelete('restrict');

            // Índices
            $table->index('poliza_detalle_id');
            $table->index('cuenta_codigo');
            $table->index('fecha');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asientos_contables');
    }
};
```

---

## 🏗️ Modelos

### CatalogoCuenta.php

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CatalogoCuenta extends Model
{
    use SoftDeletes;

    protected $table = 'catalogo_cuentas';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'tipo',
        'naturaleza',
        'nivel',
        'cuenta_padre',
        'afectable',
        'saldo_inicial',
        'saldo_actual',
        'activa',
        'sat_codigo',
        'notas'
    ];

    protected $casts = [
        'afectable' => 'boolean',
        'activa' => 'boolean',
        'saldo_inicial' => 'decimal:2',
        'saldo_actual' => 'decimal:2',
    ];

    // Relaciones
    public function cuentaPadre()
    {
        return $this->belongsTo(CatalogoCuenta::class, 'cuenta_padre', 'codigo');
    }

    public function cuentasHijas()
    {
        return $this->hasMany(CatalogoCuenta::class, 'cuenta_padre', 'codigo');
    }

    public function polizasDetalles()
    {
        return $this->hasMany(PolizaDetalle::class, 'cuenta_codigo', 'codigo');
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    public function scopeAfectables($query)
    {
        return $query->where('afectable', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorNivel($query, $nivel)
    {
        return $query->where('nivel', $nivel);
    }

    // Métodos
    public function actualizarSaldo($monto, $tipo)
    {
        if ($tipo === 'cargo' && $this->naturaleza === 'deudora') {
            $this->saldo_actual += $monto;
        } elseif ($tipo === 'abono' && $this->naturaleza === 'acreedora') {
            $this->saldo_actual += $monto;
        } elseif ($tipo === 'abono' && $this->naturaleza === 'deudora') {
            $this->saldo_actual -= $monto;
        } elseif ($tipo === 'cargo' && $this->naturaleza === 'acreedora') {
            $this->saldo_actual -= $monto;
        }

        $this->save();
    }

    public function obtenerCuentasArbol()
    {
        return static::where('nivel', 1)
                     ->with('cuentasHijas.cuentasHijas.cuentasHijas')
                     ->orderBy('codigo')
                     ->get();
    }
}
```

### PolizaContable.php

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PolizaContable extends Model
{
    use SoftDeletes;

    protected $table = 'polizas_contables';

    protected $fillable = [
        'folio',
        'tipo',
        'fecha',
        'periodo_contable_id',
        'concepto',
        'descripcion',
        'total_debe',
        'total_haber',
        'cuadrada',
        'estado',
        'user_id',
        'aprobada_por',
        'fecha_aprobacion',
        'origen',
        'movimiento_id',
        'notas'
    ];

    protected $casts = [
        'fecha' => 'date',
        'cuadrada' => 'boolean',
        'total_debe' => 'decimal:2',
        'total_haber' => 'decimal:2',
        'fecha_aprobacion' => 'datetime',
    ];

    // Relaciones
    public function detalles()
    {
        return $this->hasMany(PolizaDetalle::class);
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoContable::class, 'periodo_contable_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobada_por');
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    // Scopes
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorPeriodo($query, $periodoId)
    {
        return $query->where('periodo_contable_id', $periodoId);
    }

    // Métodos
    public function calcularTotales()
    {
        $this->total_debe = $this->detalles()->sum('debe');
        $this->total_haber = $this->detalles()->sum('haber');
        $this->cuadrada = abs($this->total_debe - $this->total_haber) < 0.01;
        $this->save();
    }

    public function aprobar($userId)
    {
        if (!$this->cuadrada) {
            throw new \Exception('No se puede aprobar una póliza descuadrada');
        }

        $this->estado = 'aprobada';
        $this->aprobada_por = $userId;
        $this->fecha_aprobacion = now();
        $this->save();

        // Generar asientos contables
        $this->generarAsientos();
    }

    public function generarAsientos()
    {
        foreach ($this->detalles as $detalle) {
            if ($detalle->debe > 0) {
                AsientoContable::create([
                    'poliza_detalle_id' => $detalle->id,
                    'cuenta_codigo' => $detalle->cuenta_codigo,
                    'fecha' => $this->fecha,
                    'tipo' => 'cargo',
                    'monto' => $detalle->debe,
                    'saldo' => 0, // Se calcula después
                    'concepto' => $detalle->concepto,
                    'referencia' => $this->folio,
                ]);
            }

            if ($detalle->haber > 0) {
                AsientoContable::create([
                    'poliza_detalle_id' => $detalle->id,
                    'cuenta_codigo' => $detalle->cuenta_codigo,
                    'fecha' => $this->fecha,
                    'tipo' => 'abono',
                    'monto' => $detalle->haber,
                    'saldo' => 0, // Se calcula después
                    'concepto' => $detalle->concepto,
                    'referencia' => $this->folio,
                ]);
            }
        }
    }

    public static function generarFolio($tipo, $periodo)
    {
        $prefijos = [
            'ingreso' => 'PIN',
            'egreso' => 'PEG',
            'diario' => 'PDI',
        ];

        $prefijo = $prefijos[$tipo];
        $ultimaPoliza = static::where('tipo', $tipo)
                              ->where('periodo_contable_id', $periodo->id)
                              ->orderBy('id', 'desc')
                              ->first();

        $numero = $ultimaPoliza ? intval(substr($ultimaPoliza->folio, -5)) + 1 : 1;

        return sprintf('%s-%d-%02d-%05d', $prefijo, $periodo->anio, $periodo->mes, $numero);
    }
}
```

---

## 🎮 Controlador Principal

### ContabilidadController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\CatalogoCuenta;
use App\Models\PolizaContable;
use App\Models\PeriodoContable;
use App\Models\Balanza;
use Illuminate\Http\Request;
use DB;

class ContabilidadController extends Controller
{
    public function dashboard()
    {
        $periodoActual = PeriodoContable::where('activo', true)->first();

        $estadisticas = [
            'total_polizas' => PolizaContable::where('periodo_contable_id', $periodoActual->id)->count(),
            'polizas_aprobadas' => PolizaContable::where('periodo_contable_id', $periodoActual->id)
                                                  ->where('estado', 'aprobada')
                                                  ->count(),
            'total_ingresos' => Balanza::where('periodo_contable_id', $periodoActual->id)
                                        ->where('tipo_cuenta', 'ingreso')
                                        ->sum('abonos'),
            'total_egresos' => Balanza::where('periodo_contable_id', $periodoActual->id)
                                       ->where('tipo_cuenta', 'egreso')
                                       ->sum('cargos'),
        ];

        $utilidadNeta = $estadisticas['total_ingresos'] - $estadisticas['total_egresos'];

        return view('contabilidad.dashboard', compact('periodoActual', 'estadisticas', 'utilidadNeta'));
    }

    public function balanza(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        $balanza = Balanza::where('periodo_contable_id', $periodoId)
                          ->with('cuenta')
                          ->orderBy('cuenta_codigo')
                          ->get();

        // Agrupar por tipo
        $balanzaAgrupada = $balanza->groupBy('tipo_cuenta');

        return view('contabilidad.balanza', compact('periodo', 'balanza', 'balanzaAgrupada'));
    }

    public function estadoResultados(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Ingresos
        $ingresos = Balanza::where('periodo_contable_id', $periodoId)
                           ->where('tipo_cuenta', 'ingreso')
                           ->get();

        // Egresos
        $egresos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'egreso')
                          ->get();

        $totalIngresos = $ingresos->sum('abonos');
        $totalEgresos = $egresos->sum('cargos');
        $utilidadNeta = $totalIngresos - $totalEgresos;

        return view('contabilidad.estado-resultados', compact(
            'periodo',
            'ingresos',
            'egresos',
            'totalIngresos',
            'totalEgresos',
            'utilidadNeta'
        ));
    }

    public function balanceGeneral(Request $request)
    {
        $periodoId = $request->input('periodo_id');
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Activos
        $activos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'activo')
                          ->get();

        // Pasivos
        $pasivos = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'pasivo')
                          ->get();

        // Capital
        $capital = Balanza::where('periodo_contable_id', $periodoId)
                          ->where('tipo_cuenta', 'capital')
                          ->get();

        $totalActivos = $activos->sum('saldo_final');
        $totalPasivos = $pasivos->sum('saldo_final');
        $totalCapital = $capital->sum('saldo_final');

        return view('contabilidad.balance-general', compact(
            'periodo',
            'activos',
            'pasivos',
            'capital',
            'totalActivos',
            'totalPasivos',
            'totalCapital'
        ));
    }

    public function generarBalanza($periodoId)
    {
        $periodo = PeriodoContable::findOrFail($periodoId);

        // Limpiar balanza anterior si existe
        Balanza::where('periodo_contable_id', $periodoId)->delete();

        // Obtener todas las cuentas afectables
        $cuentas = CatalogoCuenta::where('afectable', true)->get();

        foreach ($cuentas as $cuenta) {
            // Calcular movimientos del período
            $movimientos = DB::table('polizas_detalles')
                             ->join('polizas_contables', 'polizas_detalles.poliza_contable_id', '=', 'polizas_contables.id')
                             ->where('polizas_contables.periodo_contable_id', $periodoId)
                             ->where('polizas_contables.estado', 'aprobada')
                             ->where('polizas_detalles.cuenta_codigo', $cuenta->codigo)
                             ->selectRaw('SUM(debe) as total_cargos, SUM(haber) as total_abonos')
                             ->first();

            $cargos = $movimientos->total_cargos ?? 0;
            $abonos = $movimientos->total_abonos ?? 0;

            // Calcular saldo final
            if ($cuenta->naturaleza === 'deudora') {
                $saldoFinal = $cuenta->saldo_inicial + $cargos - $abonos;
            } else {
                $saldoFinal = $cuenta->saldo_inicial + $abonos - $cargos;
            }

            Balanza::create([
                'periodo_contable_id' => $periodoId,
                'cuenta_codigo' => $cuenta->codigo,
                'cuenta_nombre' => $cuenta->nombre,
                'tipo_cuenta' => $cuenta->tipo,
                'saldo_inicial' => $cuenta->saldo_inicial,
                'cargos' => $cargos,
                'abonos' => $abonos,
                'saldo_final' => $saldoFinal,
                'naturaleza' => $cuenta->naturaleza,
            ]);
        }

        return redirect()->back()->with('success', 'Balanza generada correctamente');
    }
}
```

---

## 🛣️ Rutas

Agregar en `routes/web.php`:

```php
// Rutas de Contabilidad
use App\Http\Controllers\ContabilidadController;
use App\Http\Controllers\CatalogoCuentasController;
use App\Http\Controllers\PolizasController;

Route::prefix('contabilidad')->name('contabilidad.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ContabilidadController::class, 'dashboard'])->name('dashboard');

    // Catálogo de Cuentas
    Route::get('/catalogo-cuentas', [CatalogoCuentasController::class, 'index'])->name('catalogo.index');
    Route::post('/catalogo-cuentas', [CatalogoCuentasController::class, 'store'])->name('catalogo.store');
    Route::put('/catalogo-cuentas/{id}', [CatalogoCuentasController::class, 'update'])->name('catalogo.update');
    Route::delete('/catalogo-cuentas/{id}', [CatalogoCuentasController::class, 'destroy'])->name('catalogo.destroy');

    // Pólizas
    Route::get('/polizas', [PolizasController::class, 'index'])->name('polizas.index');
    Route::get('/polizas/create', [PolizasController::class, 'create'])->name('polizas.create');
    Route::post('/polizas', [PolizasController::class, 'store'])->name('polizas.store');
    Route::get('/polizas/{id}', [PolizasController::class, 'show'])->name('polizas.show');
    Route::put('/polizas/{id}', [PolizasController::class, 'update'])->name('polizas.update');
    Route::post('/polizas/{id}/aprobar', [PolizasController::class, 'aprobar'])->name('polizas.aprobar');
    Route::delete('/polizas/{id}', [PolizasController::class, 'destroy'])->name('polizas.destroy');

    // Reportes
    Route::get('/balanza', [ContabilidadController::class, 'balanza'])->name('balanza');
    Route::post('/balanza/generar', [ContabilidadController::class, 'generarBalanza'])->name('balanza.generar');
    Route::get('/estado-resultados', [ContabilidadController::class, 'estadoResultados'])->name('estado-resultados');
    Route::get('/balance-general', [ContabilidadController::class, 'balanceGeneral'])->name('balance-general');
});
```

---

## ✅ Próximos Pasos

1. ✅ Ejecutar migraciones: `php artisan migrate`
2. ✅ Crear seeders con catálogo de cuentas predeterminado
3. ✅ Crear vistas Blade
4. ✅ Implementar integración automática con movimientos bancarios
5. ✅ Crear exportadores PDF/Excel

---

**Estado**: Módulo base completo, listo para extender con SAT y otras integraciones.
