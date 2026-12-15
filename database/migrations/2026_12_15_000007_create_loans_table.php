<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('loan_product_id')->constrained()->restrictOnDelete();
            $table->string('contract_number', 80)->unique();
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('monthly_interest_rate', 8, 4);
            $table->enum('interest_method', ['flat', 'reducing']);
            $table->enum('payment_frequency', ['weekly', 'fortnightly', 'monthly']);
            $table->unsignedSmallInteger('term_months');
            $table->decimal('total_interest', 15, 2)->default(0);
            $table->decimal('total_payable', 15, 2)->default(0);
            $table->decimal('outstanding_balance', 15, 2)->default(0);
            $table->date('disbursement_date')->nullable();
            $table->date('maturity_date')->nullable();
            $table->enum('status', ['pending_disbursement', 'active', 'overdue', 'settled', 'cancelled'])->default('pending_disbursement')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['client_id', 'status']);
            $table->index(['disbursement_date', 'maturity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
