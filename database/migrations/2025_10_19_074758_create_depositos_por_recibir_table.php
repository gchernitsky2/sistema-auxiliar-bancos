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
        Schema::create('depositos_por_recibir', function (Blueprint $table) {
            $table->id();
            $table->string('concepto');
            $table->decimal('monto', 15, 2);
            $table->decimal('monto_recibido', 15, 2)->nullable();
            $table->date('fecha_esperada');
            $table->date('fecha_recibido')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();
            $table->string('cliente')->nullable();
            $table->enum('tipo', ['deposito', 'efectivo', 'transferencia', 'cheque'])->default('deposito');
            $table->enum('estado', ['pendiente', 'recibido', 'cancelado'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->text('notas_recepcion')->nullable();
            $table->softDeletes();
            $table->timestamps();

            // Índices para mejorar consultas
            $table->index('estado');
            $table->index('fecha_esperada');
            $table->index('cliente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depositos_por_recibir');
    }
};
