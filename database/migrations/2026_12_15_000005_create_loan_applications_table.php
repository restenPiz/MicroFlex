<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('loan_product_id')->constrained()->restrictOnDelete();
            $table->decimal('requested_amount', 15, 2);
            $table->unsignedSmallInteger('requested_term_months');
            $table->enum('payment_frequency', ['weekly', 'fortnightly', 'monthly']);
            $table->text('purpose')->nullable();
            $table->decimal('monthly_income_snapshot', 15, 2)->default(0);
            $table->string('eligibility_status', 40)->default('pending')->index();
            $table->string('application_status', 40)->default('draft')->index();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->text('employee_analysis_notes')->nullable();
            $table->timestamps();

            $table->index(['client_id', 'application_status']);
            $table->index(['submitted_by', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};
