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
        Schema::create('adeudos_consolidados', function (Blueprint $table) {
            $table->id();

            // Relación con cliente/inquilino
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->unsignedBigInteger('inquilino_id')->nullable();
            $table->string('cliente_nombre'); // Nombre del cliente/inquilino

            // Categoría del adeudo
            $table->enum('categoria', ['renta', 'agua', 'servicio', 'mantenimiento', 'otro']);
            $table->string('descripcion')->nullable();

            // Relación con el origen del adeudo
            $table->unsignedBigInteger('renta_id')->nullable(); // ID de la renta generada
            $table->unsignedBigInteger('agua_id')->nullable(); // ID del cargo de agua
            $table->unsignedBigInteger('servicio_id')->nullable(); // ID del servicio
            $table->unsignedBigInteger('pago_id')->nullable(); // ID del pago/adeudo original

            // Montos
            $table->decimal('monto_original', 15, 2);
            $table->decimal('monto_pagado', 15, 2)->default(0);
            $table->decimal('monto_pendiente', 15, 2);

            // Fechas
            $table->date('fecha_generacion'); // Cuando se generó el adeudo
            $table->date('fecha_vencimiento')->nullable();
            $table->date('fecha_ultimo_pago')->nullable();

            // Estado
            $table->enum('estado', ['pendiente', 'parcial', 'pagado', 'vencido', 'cancelado'])->default('pendiente');

            // Días de atraso
            $table->integer('dias_atraso')->default(0);

            // Propiedad (si aplica)
            $table->unsignedBigInteger('propiedad_id')->nullable();
            $table->string('propiedad_nombre')->nullable();

            // Notas y observaciones
            $table->text('notas')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('cliente_id');
            $table->index('inquilino_id');
            $table->index('categoria');
            $table->index('estado');
            $table->index('fecha_vencimiento');
        });

        // Tabla para registro de pagos aplicados
        Schema::create('adeudos_pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adeudo_consolidado_id');
            $table->unsignedBigInteger('movimiento_id')->nullable(); // Relación con movimientos bancarios

            $table->decimal('monto', 15, 2);
            $table->date('fecha_pago');
            $table->string('metodo_pago')->nullable();
            $table->string('referencia')->nullable();
            $table->text('notas')->nullable();

            $table->timestamps();

            $table->foreign('adeudo_consolidado_id')->references('id')->on('adeudos_consolidados')->onDelete('cascade');
            $table->index('movimiento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adeudos_pagos');
        Schema::dropIfExists('adeudos_consolidados');
    }
};
