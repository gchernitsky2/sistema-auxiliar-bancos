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
        Schema::create('cfdi_facturas', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 36)->unique()->comment('Folio fiscal UUID');
            $table->string('serie', 10)->nullable();
            $table->string('folio', 20);
            $table->date('fecha_emision');
            $table->date('fecha_timbrado')->nullable();
            $table->string('rfc_emisor', 13);
            $table->string('nombre_emisor', 255);
            $table->string('rfc_receptor', 13);
            $table->string('nombre_receptor', 255);
            $table->string('uso_cfdi', 10);
            $table->string('metodo_pago', 10);
            $table->string('forma_pago', 10);
            $table->string('tipo_comprobante', 10);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('iva', 15, 2)->default(0);
            $table->decimal('isr_retenido', 15, 2)->default(0);
            $table->decimal('iva_retenido', 15, 2)->default(0);
            $table->text('conceptos')->comment('JSON de conceptos');
            $table->enum('estado', ['borrador', 'timbrada', 'cancelada', 'error'])->default('borrador');
            $table->text('xml')->nullable();
            $table->text('pdf_url')->nullable();
            $table->text('error_mensaje')->nullable();
            $table->string('pac_id')->nullable()->comment('ID en el PAC');
            $table->unsignedBigInteger('movimiento_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index('rfc_receptor');
            $table->index('fecha_emision');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cfdi_facturas');
    }
};
