<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_bancaria_id')->constrained('cuentas_bancarias');
            $table->foreignId('tipo_movimiento_id')->constrained('tipos_movimiento');
            $table->date('fecha_movimiento');
            $table->date('fecha_registro')->default(DB::raw('CURRENT_DATE'));
            $table->string('numero_documento', 50)->nullable();
            $table->text('concepto');
            $table->string('referencia', 100)->nullable();
            $table->string('beneficiario')->nullable();
            $table->decimal('monto', 15, 2);
            $table->enum('tipo', ['cargo', 'abono']);
            $table->decimal('saldo_despues', 15, 2)->nullable();
            $table->enum('estado', ['pendiente', 'conciliado', 'cancelado'])->default('pendiente');
            $table->foreignId('conciliacion_id')->nullable()->constrained('conciliaciones');
            $table->foreignId('user_id')->constrained('users');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            
            $table->index(['fecha_movimiento', 'estado']);
            $table->index('numero_documento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
