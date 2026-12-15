<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_application_id', 'client_id', 'loan_product_id', 'contract_number',
        'principal_amount', 'monthly_interest_rate', 'interest_method',
        'payment_frequency', 'term_months', 'total_interest', 'total_payable',
        'outstanding_balance', 'disbursement_date', 'maturity_date',
        'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'principal_amount' => 'decimal:2',
            'monthly_interest_rate' => 'decimal:4',
            'total_interest' => 'decimal:2',
            'total_payable' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'disbursement_date' => 'date',
            'maturity_date' => 'date',
        ];
    }

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function product(): BelongsTo { return $this->belongsTo(LoanProduct::class, 'loan_product_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function installments(): HasMany { return $this->hasMany(LoanInstallment::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function financialTransactions(): HasMany { return $this->hasMany(FinancialTransaction::class); }
    public function notificationLogs(): HasMany { return $this->hasMany(NotificationLog::class); }
}
