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
        Schema::create('tickets_soporte', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ticket')->unique();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('asunto');
            $table->text('descripcion');
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media');
            $table->enum('estado', ['abierto', 'en_proceso', 'resuelto', 'cerrado'])->default('abierto');
            $table->enum('categoria', ['facturacion', 'mantenimiento', 'pago', 'otro'])->default('otro');
            $table->unsignedBigInteger('asignado_a')->nullable()->comment('Usuario admin asignado');
            $table->timestamp('fecha_cierre')->nullable();
            $table->timestamps();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('estado');
            $table->index('numero_ticket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets_soporte');
    }
};
