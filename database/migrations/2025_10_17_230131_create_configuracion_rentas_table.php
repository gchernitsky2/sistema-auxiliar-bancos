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
        Schema::create('configuracion_rentas', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->date('fecha_contrato');
            $table->string('inmueble');
            $table->string('interior')->nullable();
            $table->decimal('importe_neto', 10, 2);
            $table->decimal('iva', 10, 2);
            $table->decimal('total', 10, 2);
            $table->decimal('importe_aumento', 10, 2)->nullable()->default(0);
            $table->decimal('porcentaje_aumento', 5, 2)->nullable()->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_rentas');
    }
};
