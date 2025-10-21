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
        Schema::create('notificaciones_configuracion', function (Blueprint $table) {
            $table->id();
            $table->string('evento')->unique();
            $table->string('nombre');
            $table->boolean('email_activo')->default(false);
            $table->boolean('whatsapp_activo')->default(false);
            $table->boolean('sms_activo')->default(false);
            $table->integer('dias_anticipacion')->default(0);
            $table->string('hora_envio')->default('09:00');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones_configuracion');
    }
};
