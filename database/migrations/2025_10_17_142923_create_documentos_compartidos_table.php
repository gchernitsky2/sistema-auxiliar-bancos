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
        Schema::create('documentos_compartidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('nombre');
            $table->string('tipo')->comment('contrato, recibo, comprobante, otro');
            $table->string('archivo_url');
            $table->string('archivo_nombre_original');
            $table->bigInteger('tamano')->comment('Tamaño en bytes');
            $table->text('descripcion')->nullable();
            $table->boolean('visto')->default(false);
            $table->timestamp('visto_en')->nullable();
            $table->unsignedBigInteger('subido_por')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('tipo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos_compartidos');
    }
};
