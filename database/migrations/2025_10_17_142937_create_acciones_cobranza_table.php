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
        Schema::create('acciones_cobranza', function (Blueprint $table) {
            $table->id();
            $table->string('cliente_nombre');
            $table->unsignedBigInteger('renta_id')->nullable();
            $table->unsignedBigInteger('estrategia_id');
            $table->enum('tipo', ['notificacion', 'llamada', 'visita', 'legal', 'suspension']);
            $table->enum('estado', ['pendiente', 'ejecutada', 'exitosa', 'fallida']);
            $table->text('detalle')->nullable();
            $table->decimal('monto_adeudo', 15, 2);
            $table->integer('dias_vencido');
            $table->timestamp('programada_para')->nullable();
            $table->timestamp('ejecutada_en')->nullable();
            $table->unsignedBigInteger('ejecutada_por')->nullable();
            $table->text('resultado')->nullable();
            $table->timestamps();

            $table->foreign('estrategia_id')->references('id')->on('estrategias_cobranza');
            $table->index('cliente_nombre');
            $table->index('estado');
            $table->index('programada_para');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acciones_cobranza');
    }
};
