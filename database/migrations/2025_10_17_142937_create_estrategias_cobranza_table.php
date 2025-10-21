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
        Schema::create('estrategias_cobranza', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('dias_vencido_min')->comment('Días mínimos de vencimiento');
            $table->integer('dias_vencido_max')->nullable()->comment('Días máximos de vencimiento');
            $table->enum('tipo_accion', ['notificacion', 'llamada', 'visita', 'legal', 'suspension']);
            $table->string('canal')->nullable()->comment('email, whatsapp, sms, telefono');
            $table->text('mensaje_template')->nullable();
            $table->boolean('automatica')->default(true);
            $table->integer('frecuencia_dias')->default(7)->comment('Cada cuántos días repetir');
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estrategias_cobranza');
    }
};
