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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->comment('email, whatsapp, sms, push');
            $table->string('destinatario');
            $table->string('asunto')->nullable();
            $table->text('mensaje');
            $table->enum('estado', ['pendiente', 'enviado', 'fallido', 'leido'])->default('pendiente');
            $table->timestamp('fecha_envio')->nullable();
            $table->timestamp('fecha_lectura')->nullable();
            $table->text('error')->nullable();
            $table->string('prioridad')->default('normal');
            $table->string('categoria')->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('referencia_tipo')->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->text('metadata')->nullable()->comment('JSON con datos adicionales');
            $table->timestamps();

            $table->index('tipo');
            $table->index('estado');
            $table->index('destinatario');
            $table->index('fecha_envio');
            $table->index(['referencia_tipo', 'referencia_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
