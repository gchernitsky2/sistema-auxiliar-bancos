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
        Schema::create('honorarios_pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movimiento_renta_id')->comment('ID del movimiento de renta cobrada');
            $table->string('cliente');
            $table->string('inmueble')->nullable();
            $table->integer('mes')->comment('Mes de la renta');
            $table->integer('anio')->comment('Año de la renta');
            $table->decimal('monto_renta_base', 10, 2)->comment('Monto de la renta sobre la cual se calcula el honorario');
            $table->decimal('porcentaje_honorario', 5, 2)->default(10.00)->comment('Porcentaje de honorario aplicado');
            $table->decimal('monto_honorario', 10, 2)->comment('Monto del honorario calculado');
            $table->decimal('monto_pagado', 10, 2)->default(0)->comment('Monto pagado del honorario');
            $table->decimal('saldo_pendiente', 10, 2)->comment('Saldo pendiente por pagar');
            $table->string('estado')->default('pendiente')->comment('pendiente, pagado_parcial, pagado_completo');
            $table->timestamp('fecha_generacion')->useCurrent()->comment('Fecha de generación del honorario');
            $table->timestamp('fecha_ultimo_pago')->nullable()->comment('Fecha del último pago registrado');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->foreign('movimiento_renta_id')->references('id')->on('movimientos')->onDelete('cascade');
            $table->index(['cliente', 'mes', 'anio']);
            $table->index('estado');
        });

        // Tabla de detalle de pagos individuales
        Schema::create('honorarios_pagos_detalle', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('honorario_pago_id')->comment('ID del honorario');
            $table->unsignedBigInteger('movimiento_pago_id')->nullable()->comment('ID del movimiento de pago (si se registró como movimiento)');
            $table->date('fecha_pago');
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago')->nullable()->comment('Efectivo, Transferencia, Cheque, etc.');
            $table->string('referencia')->nullable()->comment('Número de referencia o cheque');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->foreign('honorario_pago_id')->references('id')->on('honorarios_pagos')->onDelete('cascade');
            $table->foreign('movimiento_pago_id')->references('id')->on('movimientos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('honorarios_pagos_detalle');
        Schema::dropIfExists('honorarios_pagos');
    }
};
