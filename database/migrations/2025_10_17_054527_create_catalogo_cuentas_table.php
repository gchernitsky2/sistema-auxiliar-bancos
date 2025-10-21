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
        Schema::create('catalogo_cuentas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique()->comment('Código de cuenta contable (ej: 1.1.01.001)');
            $table->string('nombre', 255)->comment('Nombre de la cuenta');
            $table->text('descripcion')->nullable()->comment('Descripción detallada');
            $table->enum('tipo', ['activo', 'pasivo', 'capital', 'ingreso', 'egreso', 'resultado'])->comment('Tipo de cuenta');
            $table->enum('naturaleza', ['deudora', 'acreedora'])->comment('Naturaleza de la cuenta');
            $table->integer('nivel')->comment('Nivel jerárquico (1=mayor, 2=sub-cuenta, etc.)');
            $table->string('cuenta_padre', 20)->nullable()->comment('Código de cuenta padre');
            $table->boolean('afectable')->default(true)->comment('Si acepta movimientos directos');
            $table->decimal('saldo_inicial', 15, 2)->default(0)->comment('Saldo inicial del período');
            $table->decimal('saldo_actual', 15, 2)->default(0)->comment('Saldo actual acumulado');
            $table->boolean('activa')->default(true)->comment('Si la cuenta está activa');
            $table->string('sat_codigo', 20)->nullable()->comment('Código SAT equivalente');
            $table->text('notas')->nullable()->comment('Notas adicionales');
            $table->timestamps();
            $table->softDeletes();

            // Índices para optimizar consultas
            $table->index('codigo');
            $table->index('tipo');
            $table->index('cuenta_padre');
            $table->index('activa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogo_cuentas');
    }
};
