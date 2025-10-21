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
        Schema::create('pagos_por_recibir', function (Blueprint $table) {
            $table->id();

            // Información del pago
            $table->string('concepto');
            $table->text('descripcion')->nullable();
            $table->decimal('monto', 15, 2);
            $table->date('fecha_esperada');
            $table->date('fecha_recibida')->nullable();

            // Origen del pago
            $table->string('cliente')->nullable();
            $table->string('propiedad')->nullable();
            $table->string('referencia')->nullable();

            // Destino del depósito
            $table->foreignId('cuenta_bancaria_id')->nullable()->constrained('cuentas_bancarias')->nullOnDelete();
            $table->string('cuenta_destino')->nullable(); // Nombre descriptivo de la cuenta

            // Estado y control
            $table->enum('estado', ['pendiente', 'parcial', 'recibido', 'vencido'])->default('pendiente');
            $table->decimal('monto_recibido', 15, 2)->default(0);
            $table->decimal('monto_pendiente', 15, 2);

            // Relación con movimiento bancario (cuando se recibe)
            $table->foreignId('movimiento_id')->nullable()->constrained('movimientos')->nullOnDelete();

            // Categorización
            $table->string('categoria')->nullable();
            $table->string('clase')->nullable();
            $table->integer('prioridad')->default(3); // 1=Alta, 2=Media, 3=Baja

            // Notas y seguimiento
            $table->text('notas')->nullable();
            $table->text('instrucciones_deposito')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('fecha_esperada');
            $table->index('estado');
            $table->index('cliente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_por_recibir');
    }
};
