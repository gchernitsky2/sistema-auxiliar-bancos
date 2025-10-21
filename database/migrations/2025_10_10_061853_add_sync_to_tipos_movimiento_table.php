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
            $table->unsignedBigInteger('synced_id')->nullable()->after('activo');
            $table->index('synced_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_listas', function (Blueprint $table) {
            $table->dropColumn('synced_id');
        });
    }
};
