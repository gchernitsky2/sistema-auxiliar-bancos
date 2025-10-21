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
        Schema::create('auditoria_cambios', function (Blueprint $table) {
            $table->id();
            $table->string('modelo'); // Nombre del modelo (RentaMes, Movimiento, etc.)
            $table->unsignedBigInteger('modelo_id'); // ID del registro modificado
            $table->string('campo'); // Campo que se modificó
            $table->text('valor_anterior')->nullable(); // Valor antes del cambio
            $table->text('valor_nuevo')->nullable(); // Valor después del cambio
            $table->unsignedBigInteger('user_id')->nullable(); // Usuario que hizo el cambio
            $table->string('ip_address')->nullable(); // IP del usuario
            $table->string('accion'); // create, update, delete
            $table->text('descripcion')->nullable(); // Descripción del cambio
            $table->timestamps();

            // Índices para búsqueda rápida
            $table->index(['modelo', 'modelo_id']);
            $table->index('created_at');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria_cambios');
    }
};
