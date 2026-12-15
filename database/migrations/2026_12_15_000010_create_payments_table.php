<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->restrictOnDelete();
            $table->foreignId('cash_account_id')->constrained()->restrictOnDelete();
            $table->string('receipt_number', 80)->unique();
            $table->decimal('amount', 15, 2);
            $table->dateTime('payment_date');
            $table->enum('payment_method', ['cash', 'bank', 'mpesa', 'emola', 'other']);
            $table->string('transaction_reference')->nullable();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->enum('status', ['confirmed', 'reversed'])->default('confirmed')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['loan_id', 'payment_date']);
            $table->index(['cash_account_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
