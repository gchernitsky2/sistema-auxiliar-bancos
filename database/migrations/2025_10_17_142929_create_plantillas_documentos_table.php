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
        Schema::create('plantillas_documentos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique()->comment('Código único de plantilla');
            $table->string('nombre');
            $table->enum('tipo', ['contrato', 'recibo', 'estado_cuenta', 'carta', 'factura', 'comprobante', 'reporte'])->comment('Tipo de documento');
            $table->text('contenido_html')->comment('Template HTML con placeholders');
            $table->text('contenido_header')->nullable()->comment('Header del documento');
            $table->text('contenido_footer')->nullable()->comment('Footer del documento');
            $table->text('estilos_css')->nullable()->comment('CSS personalizado');
            $table->json('variables')->nullable()->comment('Variables disponibles');
            $table->string('orientacion')->default('portrait')->comment('portrait o landscape');
            $table->string('tamano_pagina')->default('letter')->comment('letter, legal, A4');
            $table->json('configuracion')->nullable()->comment('Configuración adicional');
            $table->boolean('activa')->default(true);
            $table->unsignedBigInteger('user_id')->nullable()->comment('Usuario creador');
            $table->timestamps();
            $table->softDeletes();

            $table->index('codigo');
            $table->index('tipo');
            $table->index('activa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantillas_documentos');
    }
};
