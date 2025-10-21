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
        Schema::create('honorarios_administracion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('renta_mes_id')->nullable()->comment('ID de la renta generada');
            $table->string('cliente');
            $table->string('inmueble_nombre')->nullable();
            $table->integer('mes')->comment('Mes (1-12)');
            $table->integer('anio')->comment('Año');
            $table->decimal('renta_base', 10, 2)->default(0)->comment('Renta base para calcular');
            $table->decimal('porcentaje_honorarios', 5, 2)->default(10.00)->comment('Porcentaje de honorarios');
            $table->decimal('monto_honorarios', 10, 2)->default(0)->comment('Monto calculado de honorarios');
            $table->string('estado')->default('pendiente')->comment('pendiente, cobrado');
            $table->timestamp('fecha_cobro')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->foreign('renta_mes_id')->references('id')->on('rentas_mes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('honorarios_administracion');
    }
};
