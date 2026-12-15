<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loan_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('approval_stage', ['employee_review', 'admin_decision']);
            $table->enum('decision', [
                'recommended',
                'not_recommended',
                'approved',
                'rejected',
                'returned'
            ]);
            $table->text('comments')->nullable();
            $table->timestamp('decision_date')->useCurrent();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['loan_application_id', 'approval_stage']);
            $table->index(['user_id', 'decision_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_approvals');
    }
};
