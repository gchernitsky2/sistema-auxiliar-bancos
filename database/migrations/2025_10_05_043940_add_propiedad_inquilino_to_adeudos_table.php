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
        Schema::table('adeudos', function (Blueprint $table) {
            $table->foreignId('propiedad_id')->nullable()->constrained('propiedades')->onDelete('set null');
            $table->foreignId('inquilino_id')->nullable()->constrained('inquilinos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adeudos', function (Blueprint $table) {
            $table->dropForeign(['propiedad_id']);
            $table->dropForeign(['inquilino_id']);
            $table->dropColumn(['propiedad_id', 'inquilino_id']);
        });
    }
};
