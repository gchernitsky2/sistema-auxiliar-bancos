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
        Schema::create('parcialidades_pago', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plan_pago_id');
            $table->integer('numero_parcialidad');
            $table->decimal('monto', 15, 2);
            $table->date('fecha_vencimiento');
            $table->date('fecha_pago')->nullable();
            $table->decimal('monto_pagado', 15, 2)->default(0);
            $table->enum('estado', ['pendiente', 'pagado', 'vencido'])->default('pendiente');
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->timestamps();

            $table->foreign('plan_pago_id')->references('id')->on('planes_pago')->onDelete('cascade');
            $table->index('estado');
            $table->index('fecha_vencimiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcialidades_pago');
    }
};
