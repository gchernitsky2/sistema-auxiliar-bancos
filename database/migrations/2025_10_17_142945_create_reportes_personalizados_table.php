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
        Schema::create('reportes_personalizados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('codigo')->unique();
            $table->enum('tipo', ['tabla', 'grafico', 'dashboard', 'exportable']);
            $table->json('configuracion')->comment('Columnas, filtros, agrupaciones');
            $table->json('filtros_disponibles')->nullable();
            $table->text('query_base')->nullable()->comment('Query SQL base');
            $table->string('modelo_principal')->nullable();
            $table->json('relaciones')->nullable();
            $table->boolean('publico')->default(false);
            $table->unsignedBigInteger('user_id');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('codigo');
            $table->index('tipo');
            $table->index('publico');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes_personalizados');
    }
};
