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
        Schema::create('mercadopago_pagos', function (Blueprint $table) {
            $table->id();
            $table->string('mp_payment_id')->unique();
            $table->string('mp_preference_id')->nullable();
            $table->string('mp_external_reference')->nullable();
            $table->enum('estado', ['pending', 'approved', 'rejected', 'cancelled', 'refunded', 'in_process'])->default('pending');
            $table->string('estado_detalle')->nullable();
            $table->decimal('monto', 15, 2);
            $table->string('moneda', 3)->default('MXN');
            $table->string('metodo_pago')->nullable();
            $table->string('tipo_pago')->nullable();
            $table->string('cliente_email')->nullable();
            $table->string('cliente_nombre')->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamp('fecha_aprobacion')->nullable();
            $table->timestamp('fecha_creacion')->nullable();
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->unsignedBigInteger('renta_id')->nullable();
            $table->text('mp_response')->nullable()->comment('JSON response completo de MP');
            $table->timestamps();

            $table->index('mp_payment_id');
            $table->index('mp_external_reference');
            $table->index('estado');
            $table->index('movimiento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mercadopago_pagos');
    }
};
