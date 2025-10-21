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
        Schema::create('mercadopago_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('mp_id')->nullable();
            $table->string('tipo')->nullable();
            $table->string('accion')->nullable();
            $table->text('payload');
            $table->boolean('procesado')->default(false);
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mercadopago_webhooks');
    }
};
