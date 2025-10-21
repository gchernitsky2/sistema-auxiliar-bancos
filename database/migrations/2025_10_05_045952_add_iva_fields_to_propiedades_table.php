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
        Schema::table('propiedades', function (Blueprint $table) {
            $table->decimal('renta_neto', 10, 2)->nullable()->after('precio_renta');
            $table->decimal('iva_porcentaje', 5, 2)->default(16)->after('renta_neto');
            $table->decimal('renta_total', 10, 2)->nullable()->after('iva_porcentaje');
            $table->integer('dia_pago')->default(10)->after('renta_total');
            $table->date('proxima_fecha_pago')->nullable()->after('dia_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('propiedades', function (Blueprint $table) {
            $table->dropColumn(['renta_neto', 'iva_porcentaje', 'renta_total', 'dia_pago', 'proxima_fecha_pago']);
        });
    }
};
