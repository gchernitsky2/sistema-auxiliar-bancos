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
        Schema::table('configuracion_listas', function (Blueprint $table) {
            $table->decimal('porcentaje_honorario', 5, 2)->nullable()->after('activo')
                ->comment('Porcentaje de honorario específico para este cliente (si aplica)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_listas', function (Blueprint $table) {
            $table->dropColumn('porcentaje_honorario');
        });
    }
};
