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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propiedad_id')->constrained('propiedades')->onDelete('cascade');
            $table->enum('service_type', ['water', 'electricity', 'gas', 'internet', 'phone', 'cable_tv', 'security', 'waste', 'other']);
            $table->string('provider_name');
            $table->string('account_number', 100);
            $table->string('contract_number', 100)->nullable();
            $table->decimal('monthly_base_cost', 10, 2)->nullable();
            $table->enum('billing_cycle', ['monthly', 'bi-monthly', 'quarterly']);
            $table->enum('payment_method', ['cash', 'check', 'transfer', 'debit', 'credit', 'other'])->nullable();
            $table->boolean('auto_pay')->default(false);
            $table->text('service_address')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('contact_email')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('service_type');
            $table->index('account_number');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
