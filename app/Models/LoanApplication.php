<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'loan_product_id', 'requested_amount', 'requested_term_months',
        'payment_frequency', 'purpose', 'monthly_income_snapshot',
        'eligibility_status', 'application_status', 'submitted_by',
        'submitted_at', 'employee_analysis_notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'monthly_income_snapshot' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function product(): BelongsTo { return $this->belongsTo(LoanProduct::class, 'loan_product_id'); }
    public function submitter(): BelongsTo { return $this->belongsTo(User::class, 'submitted_by'); }
    public function approvals(): HasMany { return $this->hasMany(LoanApproval::class); }
    public function loan(): HasOne { return $this->hasOne(Loan::class); }
}
