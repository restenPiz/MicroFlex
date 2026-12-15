<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_account_id')->constrained()->restrictOnDelete();
            $table->foreignId('loan_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('transaction_type', [
                'opening_balance',
                'capital_injection',
                'disbursement',
                'repayment',
                'expense',
                'transfer_in',
                'transfer_out',
                'reversal'
            ])->index();
            $table->enum('direction', ['in', 'out']);
            $table->decimal('amount', 15, 2);
            $table->string('reference')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'reversed'])->default('confirmed')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('transaction_date')->index();
            $table->foreignId('reversed_transaction_id')->nullable()
                ->constrained('financial_transactions')->restrictOnDelete();
            $table->timestamps();

            // $table->index(['cash_account_id', 'status', 'transaction_date']);
            // $table->index(['loan_id', 'transaction_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
