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
            $table->decimal('inpc', 10, 2)->nullable()->after('total')->comment('INPC calculado desde fecha de inicio hasta hoy');
            $table->decimal('puntos_adicionales', 10, 2)->nullable()->after('inpc')->comment('Puntos adicionales al INPC');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_rentas', function (Blueprint $table) {
            $table->dropColumn(['inpc', 'puntos_adicionales']);
        });
    }
};
