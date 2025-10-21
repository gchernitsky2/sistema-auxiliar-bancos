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
        Schema::create('movimiento_documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movimiento_id')->constrained('movimientos')->onDelete('cascade');
            $table->enum('tipo', ['archivo', 'link'])->default('archivo');
            $table->string('nombre');
            $table->text('ruta')->nullable(); // Para archivos
            $table->text('url')->nullable(); // Para links externos
            $table->string('tipo_archivo', 50)->nullable(); // extension del archivo
            $table->integer('tamano')->nullable(); // tamaño en bytes
            $table->text('descripcion')->nullable();
            $table->timestamps();

            $table->index('movimiento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimiento_documentos');
    }
};
