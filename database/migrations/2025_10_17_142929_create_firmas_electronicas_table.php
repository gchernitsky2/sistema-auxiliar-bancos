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
        Schema::create('firmas_electronicas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('documento_id');
            $table->string('firmante_nombre');
            $table->string('firmante_email');
            $table->string('firmante_rfc')->nullable();
            $table->text('firma_imagen')->nullable()->comment('Base64 de firma');
            $table->string('firma_digital')->nullable()->comment('Hash de firma digital');
            $table->timestamp('fecha_firma')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('estado', ['pendiente', 'firmado', 'rechazado'])->default('pendiente');
            $table->timestamps();

            $table->foreign('documento_id')->references('id')->on('documentos_generados')->onDelete('cascade');
            $table->index('documento_id');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('firmas_electronicas');
    }
};
