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
        Schema::create('predicciones_ia', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['morosidad', 'ingreso', 'gasto', 'ocupacion', 'rotacion']);
            $table->string('entidad_tipo')->comment('cliente, propiedad, general');
            $table->unsignedBigInteger('entidad_id')->nullable();
            $table->date('periodo_prediccion');
            $table->decimal('valor_predicho', 15, 2);
            $table->decimal('confianza', 5, 2)->comment('Porcentaje de confianza');
            $table->json('factores')->nullable()->comment('Factores que influyen');
            $table->json('datos_entrenamiento')->nullable();
            $table->timestamp('calculado_en');
            $table->timestamps();

            $table->index('tipo');
            $table->index('entidad_tipo');
            $table->index('periodo_prediccion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predicciones_ia');
    }
};
