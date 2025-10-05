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
        Schema::create('inquilinos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propiedad_id')->constrained('propiedades')->onDelete('cascade');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('email')->nullable();
            $table->string('telefono')->nullable();
            $table->string('telefono_emergencia')->nullable();
            $table->enum('estado', ['activo', 'pendiente', 'inactivo'])->default('activo');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->decimal('renta_mensual', 10, 2);
            $table->decimal('deposito', 10, 2)->nullable();
            $table->enum('estado_pago', ['al_corriente', 'atrasado', 'pendiente'])->default('al_corriente');
            $table->integer('dia_pago')->default(1);
            $table->text('notas')->nullable();
            $table->string('referencia_1')->nullable();
            $table->string('referencia_2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquilinos');
    }
};
