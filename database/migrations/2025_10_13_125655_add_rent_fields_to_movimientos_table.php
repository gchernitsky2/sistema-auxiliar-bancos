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
            $table->boolean('es_renta')->default(false)->after('es_prestamo_socio');
            $table->boolean('es_agua')->default(false)->after('es_renta');
            $table->integer('mes_renta')->nullable()->after('es_agua');
            $table->integer('ano_renta')->nullable()->after('mes_renta');
            $table->string('tipo_pago_renta')->nullable()->after('ano_renta'); // 'a_cuenta' o 'saldo'
            $table->string('oficina_local')->nullable()->after('inmueble');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropColumn(['es_renta', 'es_agua', 'mes_renta', 'ano_renta', 'tipo_pago_renta', 'oficina_local']);
        });
    }
};
