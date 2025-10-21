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
        Schema::create('widgets_dashboard', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['metrica', 'grafico_linea', 'grafico_barra', 'grafico_pie', 'tabla', 'lista']);
            $table->text('descripcion')->nullable();
            $table->json('configuracion');
            $table->string('fuente_datos')->comment('query, modelo, api');
            $table->text('query')->nullable();
            $table->integer('orden')->default(0);
            $table->integer('ancho')->default(6)->comment('Columnas de 1-12');
            $table->string('color')->nullable();
            $table->string('icono')->nullable();
            $table->boolean('activo')->default(true);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->index('activo');
            $table->index('orden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('widgets_dashboard');
    }
};
