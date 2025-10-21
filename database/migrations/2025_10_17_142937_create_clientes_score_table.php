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
        Schema::create('clientes_score', function (Blueprint $table) {
            $table->id();
            $table->string('cliente_nombre')->unique();
            $table->integer('score')->default(100)->comment('Score de 0-100');
            $table->enum('categoria', ['excelente', 'bueno', 'regular', 'malo', 'critico']);
            $table->integer('pagos_tiempo')->default(0);
            $table->integer('pagos_tarde')->default(0);
            $table->integer('pagos_muy_tarde')->default(0);
            $table->decimal('monto_total_pagado', 15, 2)->default(0);
            $table->decimal('monto_adeudo_actual', 15, 2)->default(0);
            $table->integer('meses_antiguedad')->default(0);
            $table->date('ultimo_pago')->nullable();
            $table->integer('dias_promedio_retraso')->default(0);
            $table->json('historial_score')->nullable();
            $table->timestamps();

            $table->index('cliente_nombre');
            $table->index('score');
            $table->index('categoria');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes_score');
    }
};
