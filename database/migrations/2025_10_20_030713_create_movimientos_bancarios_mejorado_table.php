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
        Schema::create('movimientos_bancarios_mejorado', function (Blueprint $table) {
            $table->id();

            // Información básica del movimiento
            $table->date('fecha');
            $table->string('concepto');
            $table->text('notas')->nullable();

            // Cuenta bancaria
            $table->foreignId('cuenta_bancaria_id')->constrained('cuentas_bancarias')->onDelete('restrict');

            // Clasificación desde configuración_listas
            $table->string('clase')->nullable(); // De tipo 'clase'
            $table->string('categoria')->nullable(); // De tipo 'categoria'
            $table->string('beneficiario')->nullable(); // De tipo 'beneficiario' o texto libre
            $table->string('metodo_pago')->nullable(); // De tipo 'metodo_pago'

            // Clasificación desde configuracion_rentas (opcional, solo si aplica)
            $table->string('cliente')->nullable(); // De configuracion_rentas
            $table->string('inmueble')->nullable(); // De configuracion_rentas
            $table->string('interior')->nullable(); // De configuracion_rentas (oficina/local)
            $table->foreignId('configuracion_renta_id')->nullable()->constrained('configuracion_rentas')->onDelete('set null');

            // Montos - separados por tipo
            $table->enum('tipo_movimiento', ['ingreso', 'egreso', 'traspaso'])->default('egreso');
            $table->decimal('ingreso', 15, 2)->default(0); // Si es ingreso
            $table->decimal('egreso', 15, 2)->default(0); // Si es egreso
            $table->decimal('monto', 15, 2); // Monto total del movimiento

            // Traspaso entre cuentas propias
            $table->boolean('es_traspaso')->default(false);
            $table->foreignId('cuenta_destino_id')->nullable()->constrained('cuentas_bancarias')->onDelete('set null');
            $table->foreignId('movimiento_relacionado_id')->nullable()->constrained('movimientos_bancarios_mejorado')->onDelete('set null');

            // Estado y control
            $table->enum('estado', ['activo', 'cancelado', 'conciliado'])->default('activo');
            $table->string('referencia')->nullable();
            $table->string('folio')->nullable();

            // Auditoría
            $table->foreignId('creado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Índices para mejorar rendimiento
            $table->index('fecha');
            $table->index('tipo_movimiento');
            $table->index('estado');
            $table->index('es_traspaso');
            $table->index(['cuenta_bancaria_id', 'fecha']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_bancarios_mejorado');
    }
};
