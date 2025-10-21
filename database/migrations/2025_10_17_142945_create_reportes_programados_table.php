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
        Schema::create('reportes_programados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reporte_id');
            $table->string('nombre');
            $table->enum('frecuencia', ['diario', 'semanal', 'quincenal', 'mensual', 'trimestral']);
            $table->string('dia_semana')->nullable()->comment('Para semanal');
            $table->integer('dia_mes')->nullable()->comment('Para mensual');
            $table->string('hora')->default('09:00');
            $table->json('destinatarios')->comment('Emails para enviar');
            $table->string('formato')->default('pdf')->comment('pdf, excel, csv');
            $table->json('filtros')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('ultima_ejecucion')->nullable();
            $table->timestamp('proxima_ejecucion')->nullable();
            $table->timestamps();

            $table->foreign('reporte_id')->references('id')->on('reportes_personalizados')->onDelete('cascade');
            $table->index('activo');
            $table->index('proxima_ejecucion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes_programados');
    }
};
