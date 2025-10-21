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
        Schema::create('documentos_generados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plantilla_id');
            $table->string('tipo_documento');
            $table->string('numero_documento')->nullable()->comment('Folio o número');
            $table->string('titulo');
            $table->string('archivo_url')->comment('Ruta del PDF generado');
            $table->string('archivo_nombre_original');
            $table->bigInteger('tamano')->comment('Tamaño en bytes');
            $table->json('variables_usadas')->nullable()->comment('Variables al generar');
            $table->string('referencia_tipo')->nullable()->comment('Tipo de entidad relacionada');
            $table->unsignedBigInteger('referencia_id')->nullable()->comment('ID de entidad relacionada');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->timestamp('generado_en');
            $table->timestamp('enviado_en')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('plantilla_id')->references('id')->on('plantillas_documentos')->onDelete('restrict');
            $table->index('tipo_documento');
            $table->index('numero_documento');
            $table->index(['referencia_tipo', 'referencia_id']);
            $table->index('cliente_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos_generados');
    }
};
