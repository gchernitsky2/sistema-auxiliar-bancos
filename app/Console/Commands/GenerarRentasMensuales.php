<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RentaConfiguracion;
use App\Models\RentaGenerada;
use Carbon\Carbon;

class GenerarRentasMensuales extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rentas:generar-mensuales {--periodo=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar rentas mensuales automáticamente para todas las configuraciones activas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏠 Iniciando generación de rentas mensuales...');

        // Obtener periodo (primer día del mes actual o el especificado)
        $periodo = $this->option('periodo')
            ? Carbon::parse($this->option('periodo'))->startOfMonth()
            : Carbon::now()->startOfMonth();

        $this->info("📅 Periodo: {$periodo->format('Y-m-d')}");

        // Obtener todas las configuraciones activas
        $configuraciones = RentaConfiguracion::where('activo', true)->get();

        if ($configuraciones->isEmpty()) {
            $this->warn('⚠️  No hay configuraciones activas para generar rentas.');
            return 0;
        }

        $this->info("📋 Configuraciones activas encontradas: {$configuraciones->count()}");

        $generadas = 0;
        $omitidas = 0;
        $errores = 0;

        $progressBar = $this->output->createProgressBar($configuraciones->count());
        $progressBar->start();

        foreach ($configuraciones as $config) {
            try {
                // Verificar si ya existe una renta para este periodo
                $existente = RentaGenerada::where('configuracion_renta_id', $config->id)
                    ->where('periodo', $periodo->toDateString())
                    ->first();

                if ($existente) {
                    $this->newLine();
                    $this->warn("⏭️  Ya existe renta para {$config->cliente} - {$config->inmueble}");
                    $omitidas++;
                    $progressBar->advance();
                    continue;
                }

                // Crear la renta
                RentaGenerada::create([
                    'configuracion_renta_id' => $config->id,
                    'periodo' => $periodo->toDateString(),
                    'cliente' => $config->cliente,
                    'inmueble' => $config->inmueble,
                    'interior' => $config->interior,
                    'importe_neto' => $config->importe_neto,
                    'iva' => $config->iva,
                    'total' => $config->total,
                    'fecha_generacion' => Carbon::now(),
                    'estado' => 'pendiente'
                ]);

                $generadas++;
                $progressBar->advance();

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("❌ Error al generar renta para {$config->cliente}: {$e->getMessage()}");
                $errores++;
                $progressBar->advance();
            }
        }

        $progressBar->finish();
        $this->newLine(2);

        // Resumen
        $this->info('═══════════════════════════════════════════');
        $this->info('📊 RESUMEN DE GENERACIÓN');
        $this->info('═══════════════════════════════════════════');
        $this->info("✅ Rentas generadas:  {$generadas}");
        $this->info("⏭️  Rentas omitidas:   {$omitidas}");
        $this->info("❌ Errores:           {$errores}");
        $this->info('═══════════════════════════════════════════');

        if ($generadas > 0) {
            $this->info("🎉 Se generaron {$generadas} rentas exitosamente para el periodo " . $periodo->format('Y-m'));
        }

        return 0;
    }
}
