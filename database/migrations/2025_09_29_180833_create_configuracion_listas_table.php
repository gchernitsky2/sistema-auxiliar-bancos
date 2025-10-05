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
        Schema::create('configuracion_listas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo'); // clase, categoria, inmueble, cliente, oficina_local, beneficiario, metodo_pago
            $table->string('clave')->nullable();
            $table->string('valor');
            $table->string('padre')->nullable(); // Para relaciones como oficina_local -> inmueble
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            $table->index(['tipo', 'activo']);
            $table->index('padre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_listas');
    }
};