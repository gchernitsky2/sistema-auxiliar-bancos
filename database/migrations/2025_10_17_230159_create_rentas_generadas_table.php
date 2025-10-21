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
        Schema::create('rentas_generadas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('configuracion_renta_id')->constrained('configuracion_rentas')->onDelete('cascade');
            $table->date('periodo'); // Primer día del mes para el que se genera la renta
            $table->string('cliente');
            $table->string('inmueble');
            $table->string('interior')->nullable();
            $table->decimal('importe_neto', 10, 2);
            $table->decimal('iva', 10, 2);
            $table->decimal('total', 10, 2);
            $table->dateTime('fecha_generacion');
            $table->enum('estado', ['pendiente', 'pagada', 'atrasada'])->default('pendiente');
            $table->dateTime('fecha_pago')->nullable();
            $table->decimal('monto_pagado', 10, 2)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices para búsquedas rápidas
            $table->index(['periodo', 'estado']);
            $table->index(['cliente']);
            $table->unique(['configuracion_renta_id', 'periodo']); // Evitar duplicados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentas_generadas');
    }
};
