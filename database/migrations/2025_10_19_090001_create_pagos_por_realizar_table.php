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
        Schema::create('pagos_por_realizar', function (Blueprint $table) {
            $table->id();

            // Información del pago
            $table->string('concepto');
            $table->text('descripcion')->nullable();
            $table->decimal('monto', 15, 2);
            $table->date('fecha_vencimiento');
            $table->date('fecha_pago')->nullable();

            // Destinatario del pago
            $table->string('beneficiario');
            $table->string('referencia')->nullable();
            $table->string('cuenta_destino')->nullable(); // Cuenta bancaria del beneficiario

            // Origen del pago (de dónde se hará)
            $table->foreignId('cuenta_bancaria_id')->nullable()->constrained('cuentas_bancarias')->nullOnDelete();
            $table->string('cuenta_origen')->nullable(); // Nombre descriptivo

            // Estado y control
            $table->enum('estado', ['pendiente', 'programado', 'pagado', 'vencido', 'cancelado'])->default('pendiente');
            $table->decimal('monto_pagado', 15, 2)->default(0);
            $table->decimal('monto_pendiente', 15, 2);

            // Relación con movimiento bancario (cuando se realiza)
            $table->foreignId('movimiento_id')->nullable()->constrained('movimientos')->nullOnDelete();

            // Categorización y prioridad
            $table->string('categoria')->nullable();
            $table->string('clase')->nullable();
            $table->string('tipo_gasto')->nullable(); // Operativo, Administrativo, etc.
            $table->integer('prioridad')->default(3); // 1=Urgente, 2=Alta, 3=Media, 4=Baja

            // Recurrencia
            $table->boolean('es_recurrente')->default(false);
            $table->string('frecuencia')->nullable(); // mensual, quincenal, anual, etc.
            $table->date('proxima_fecha')->nullable();

            // Métodos de pago y autorizaciones
            $table->string('metodo_pago')->nullable(); // Transferencia, Cheque, etc.
            $table->boolean('requiere_autorizacion')->default(false);
            $table->boolean('autorizado')->default(false);
            $table->string('autorizado_por')->nullable();
            $table->timestamp('fecha_autorizacion')->nullable();

            // Notas y documentación
            $table->text('notas')->nullable();
            $table->text('instrucciones_pago')->nullable();
            $table->string('documento_url')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('fecha_vencimiento');
            $table->index('estado');
            $table->index('beneficiario');
            $table->index('prioridad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_por_realizar');
    }
};
