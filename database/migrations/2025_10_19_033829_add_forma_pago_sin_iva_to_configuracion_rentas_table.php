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
            $table->string('forma_pago')->default('Transferencia')->after('total')->comment('Forma de pago: Efectivo o Transferencia');
            $table->boolean('sin_iva')->default(false)->after('forma_pago')->comment('Indica si el pago es sin IVA');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_rentas', function (Blueprint $table) {
            $table->dropColumn(['forma_pago', 'sin_iva']);
        });
    }
};
