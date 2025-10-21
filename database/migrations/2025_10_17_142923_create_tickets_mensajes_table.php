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
        Schema::create('tickets_mensajes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->string('remitente_tipo')->comment('cliente o admin');
            $table->unsignedBigInteger('remitente_id');
            $table->text('mensaje');
            $table->text('archivo_adjunto')->nullable();
            $table->boolean('leido')->default(false);
            $table->timestamp('leido_en')->nullable();
            $table->timestamps();

            $table->foreign('ticket_id')
                  ->references('id')->on('tickets_soporte')
                  ->onDelete('cascade');

            $table->index('ticket_id');
            $table->index('leido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets_mensajes');
    }
};
