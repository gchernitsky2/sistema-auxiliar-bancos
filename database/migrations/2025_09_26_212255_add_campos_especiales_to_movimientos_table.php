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
        Schema::table('movimientos', function (Blueprint $table) {
            $table->boolean('es_www')->default(false)->after('observaciones');
            $table->boolean('es_prestamo_socio')->default(false)->after('es_www');
            $table->boolean('tiene_iva')->default(false)->after('es_prestamo_socio');
            $table->decimal('monto_neto', 15, 2)->nullable()->after('tiene_iva');
            $table->decimal('monto_iva', 15, 2)->nullable()->after('monto_neto');
            $table->decimal('porcentaje_iva', 5, 2)->default(16.00)->after('monto_iva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropColumn(['es_www', 'es_prestamo_socio', 'tiene_iva', 'monto_neto', 'monto_iva', 'porcentaje_iva']);
        });
    }
};