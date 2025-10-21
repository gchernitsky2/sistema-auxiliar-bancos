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
        Schema::table('configuracion_rentas', function (Blueprint $table) {
            $table->date('vigencia_contrato')->nullable()->after('fecha_contrato');
            $table->date('vencimiento_contrato')->nullable()->after('vigencia_contrato');
            $table->date('fecha_aumento_renta')->nullable()->after('porcentaje_aumento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_rentas', function (Blueprint $table) {
            $table->dropColumn(['vigencia_contrato', 'vencimiento_contrato', 'fecha_aumento_renta']);
        });
    }
};
