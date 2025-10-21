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
        Schema::create('metricas_sistema', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('total_ingresos', 15, 2)->default(0);
            $table->decimal('total_egresos', 15, 2)->default(0);
            $table->decimal('utilidad_neta', 15, 2)->default(0);
            $table->decimal('tasa_ocupacion', 5, 2)->default(0);
            $table->decimal('tasa_morosidad', 5, 2)->default(0);
            $table->integer('clientes_activos')->default(0);
            $table->integer('propiedades_rentadas')->default(0);
            $table->decimal('renta_promedio', 15, 2)->default(0);
            $table->decimal('dias_cobro_promedio', 5, 2)->default(0);
            $table->json('metricas_adicionales')->nullable();
            $table->timestamps();

            $table->unique('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metricas_sistema');
    }
};
