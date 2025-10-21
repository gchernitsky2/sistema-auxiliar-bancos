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
        Schema::create('sesiones_clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('token', 500)->unique();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('expira_en');
            $table->boolean('activa')->default(true);
            $table->timestamps();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('token');
            $table->index('activa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesiones_clientes');
    }
};
