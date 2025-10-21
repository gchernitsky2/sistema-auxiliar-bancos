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
        Schema::create('alertas_inteligentes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['anomalia', 'tendencia', 'prediccion', 'riesgo']);
            $table->enum('severidad', ['baja', 'media', 'alta', 'critica']);
            $table->string('titulo');
            $table->text('descripcion');
            $table->json('datos')->nullable();
            $table->string('accion_recomendada')->nullable();
            $table->boolean('leida')->default(false);
            $table->timestamp('leida_en')->nullable();
            $table->boolean('resuelta')->default(false);
            $table->timestamp('resuelta_en')->nullable();
            $table->timestamps();

            $table->index('tipo');
            $table->index('severidad');
            $table->index('leida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertas_inteligentes');
    }
};
