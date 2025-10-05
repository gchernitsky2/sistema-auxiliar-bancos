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
        Schema::create('adeudos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo'); // renta, agua, luz, predial, seguro, etc.
            $table->string('descripcion');
            $table->decimal('monto', 15, 2);
            $table->date('fecha_vencimiento');
            $table->date('fecha_pago')->nullable();
            $table->enum('estado', ['pendiente', 'vencido', 'pagado', 'parcial'])->default('pendiente');
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media');
            $table->string('proveedor')->nullable(); // CFE, SIAPA, etc.
            $table->string('numero_cuenta')->nullable();
            $table->string('referencia')->nullable();
            $table->text('notas')->nullable();
            $table->boolean('recurrente')->default(false);
            $table->string('frecuencia')->nullable(); // mensual, bimestral, anual
            $table->integer('dias_alerta')->default(5); // Días antes de vencimiento para alertar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adeudos');
    }
};