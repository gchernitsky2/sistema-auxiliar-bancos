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
            $table->string('website')->nullable()->after('valor');
            $table->string('telefono')->nullable()->after('website');
            $table->string('atencion')->nullable()->after('telefono'); // Persona de contacto
            $table->string('email')->nullable()->after('atencion');
            $table->string('direccion')->nullable()->after('email');
            $table->string('rfc')->nullable()->after('direccion');
            $table->text('notas')->nullable()->after('rfc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('configuracion_listas', function (Blueprint $table) {
            $table->dropColumn(['website', 'telefono', 'atencion', 'email', 'direccion', 'rfc', 'notas']);
        });
    }
};