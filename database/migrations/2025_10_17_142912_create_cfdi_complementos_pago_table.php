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
        Schema::create('cfdi_complementos_pago', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cfdi_id');
            $table->string('uuid_relacionado', 36);
            $table->decimal('importe_pagado', 15, 2);
            $table->integer('num_parcialidad');
            $table->decimal('importe_saldo_anterior', 15, 2);
            $table->decimal('importe_saldo_insoluto', 15, 2);
            $table->timestamps();

            $table->foreign('cfdi_id')->references('id')->on('cfdi_facturas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cfdi_complementos_pago');
    }
};
