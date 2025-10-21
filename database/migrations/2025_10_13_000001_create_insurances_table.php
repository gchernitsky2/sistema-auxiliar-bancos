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
        Schema::create('insurances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propiedad_id')->constrained('propiedades')->onDelete('cascade');
            $table->string('policy_number', 100)->unique();
            $table->string('insurance_company');
            $table->enum('policy_type', ['property', 'liability', 'fire', 'flood', 'earthquake', 'comprehensive', 'other']);
            $table->decimal('coverage_amount', 15, 2);
            $table->decimal('premium_amount', 10, 2);
            $table->enum('payment_frequency', ['monthly', 'quarterly', 'semi-annual', 'annual']);
            $table->date('start_date');
            $table->date('expiry_date');
            $table->date('renewal_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'cancelled', 'expired'])->default('active');
            $table->decimal('deductible', 10, 2)->nullable();
            $table->text('coverage_details')->nullable();
            $table->string('agent_name')->nullable();
            $table->string('agent_contact')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->integer('notification_days')->default(30);
            $table->timestamps();
            $table->softDeletes();

            $table->index('policy_number');
            $table->index('expiry_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurances');
    }
};
