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

            // Índices
            $table->index('poliza_contable_id');
            $table->index('cuenta_codigo');
            $table->index('movimiento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('polizas_detalles');
    }
};
