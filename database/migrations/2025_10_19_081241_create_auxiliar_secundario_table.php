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
        Schema::create('auxiliar_secundario', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->nullable();
            $table->string('cuenta')->nullable();
            $table->string('tipo_movimiento')->nullable();
            $table->string('referencia')->nullable();
            $table->string('beneficiario')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('cliente')->nullable();
            $table->string('mes_renta')->nullable();
            $table->string('ano_renta')->nullable();
            $table->decimal('monto', 15, 2)->nullable();
            $table->decimal('iva_desglosado', 15, 2)->nullable();
            $table->string('clase')->nullable();
            $table->string('categoria')->nullable();
            $table->string('inmueble')->nullable();

            // Campos adicionales para control
            $table->string('archivo_origen')->nullable();
            $table->integer('fila_origen')->nullable();
            $table->enum('estado', ['pendiente', 'revisado', 'aprobado', 'importado'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->boolean('verificado')->default(false);
            $table->integer('veces_verificado')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('fecha');
            $table->index('estado');
            $table->index('archivo_origen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auxiliar_secundario');
    }
};
