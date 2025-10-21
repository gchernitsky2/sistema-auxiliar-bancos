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
        Schema::create('usuarios_clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('telefono', 15)->nullable();
            $table->string('password');
            $table->string('rfc', 13)->nullable();
            $table->text('direccion')->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('email_verificado')->default(false);
            $table->timestamp('email_verificado_en')->nullable();
            $table->string('token_verificacion')->nullable();
            $table->string('token_recuperacion')->nullable();
            $table->timestamp('ultima_sesion')->nullable();
            $table->string('avatar_url')->nullable();
            $table->text('preferencias')->nullable()->comment('JSON con preferencias');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index('email');
            $table->index('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios_clientes');
    }
};
