<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('polizas_contables', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 50)->unique()->comment('Folio único de la póliza');
            $table->enum('tipo', ['ingreso', 'egreso', 'diario'])->comment('Tipo de póliza');
            $table->date('fecha')->comment('Fecha de la póliza');
            $table->unsignedBigInteger('periodo_contable_id')->comment('Período al que pertenece');
            $table->string('concepto', 500)->comment('Concepto general de la póliza');
            $table->text('descripcion')->nullable()->comment('Descripción detallada');
            $table->decimal('total_debe', 15, 2)->default(0)->comment('Total de cargos');
            $table->decimal('total_haber', 15, 2)->default(0)->comment('Total de abonos');
            $table->boolean('cuadrada')->default(false)->comment('Si debe = haber');
            $table->enum('estado', ['borrador', 'aprobada', 'cerrada', 'cancelada'])->default('borrador');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Usuario que creó');
            $table->unsignedBigInteger('aprobada_por')->nullable()->comment('Usuario que aprobó');
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->string('origen', 50)->nullable()->comment('Origen (manual, movimiento, automatica)');
            $table->unsignedBigInteger('movimiento_id')->nullable()->comment('ID movimiento origen si aplica');
            $table->text('notas')->nullable()->comment('Notas adicionales');
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('folio');
            $table->index('tipo');
            $table->index('fecha');
            $table->index('periodo_contable_id');
            $table->index('estado');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('polizas_contables');
    }
};
