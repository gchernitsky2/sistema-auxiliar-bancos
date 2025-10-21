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
        Schema::create('sat_certificados', function (Blueprint $table) {
            $table->id();
            $table->string('rfc', 13);
            $table->string('nombre_archivo_cer');
            $table->string('nombre_archivo_key');
            $table->text('certificado');
            $table->text('llave_privada');
            $table->string('password_llave')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_vencimiento');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sat_certificados');
    }
};
