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
        Schema::table('movimientos_bancarios_mejorado', function (Blueprint $table) {
            // Campos específicos para rentas
            $table->boolean('es_renta')->default(false)->after('es_traspaso');
            $table->string('mes_renta')->nullable()->after('es_renta');
            $table->integer('anio_renta')->nullable()->after('mes_renta');
            $table->boolean('iva_desglosado')->default(false)->after('anio_renta');
            $table->decimal('importe_neto', 15, 2)->default(0)->after('iva_desglosado');
            $table->decimal('iva', 15, 2)->default(0)->after('importe_neto');

            // Índices
            $table->index('es_renta');
            $table->index(['mes_renta', 'anio_renta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos_bancarios_mejorado', function (Blueprint $table) {
            $table->dropIndex(['movimientos_bancarios_mejorado_es_renta_index']);
            $table->dropIndex(['movimientos_bancarios_mejorado_mes_renta_anio_renta_index']);

            $table->dropColumn([
                'es_renta',
                'mes_renta',
                'anio_renta',
                'iva_desglosado',
                'importe_neto',
                'iva'
            ]);
        });
    }
};
