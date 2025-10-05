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
        Schema::create('propiedades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('direccion');
            $table->string('ciudad')->nullable();
            $table->string('estado')->nullable();
            $table->string('codigo_postal')->nullable();
            $table->enum('tipo', ['casa', 'departamento', 'oficina', 'local_comercial', 'terreno', 'otro'])->default('departamento');
            $table->enum('estado_ocupacion', ['disponible', 'ocupada', 'mantenimiento', 'reservada'])->default('disponible');
            $table->integer('habitaciones')->nullable();
            $table->integer('banos')->nullable();
            $table->decimal('metros_cuadrados', 10, 2)->nullable();
            $table->decimal('precio_renta', 10, 2)->nullable();
            $table->decimal('precio_venta', 10, 2)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('imagen_url')->nullable();
            $table->date('fecha_adquisicion')->nullable();
            $table->decimal('valor_catastral', 12, 2)->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propiedades');
    }
};
