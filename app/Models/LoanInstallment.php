<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'installment_number', 'due_date', 'principal_amount',
        'interest_amount', 'fees_amount', 'total_amount', 'amount_paid',
        'outstanding_amount', 'status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'principal_amount' => 'decimal:2',
            'interest_amount' => 'decimal:2',
            'fees_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'outstanding_amount' => 'decimal:2',
        ];
    }

    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function paymentAllocations(): HasMany { return $this->hasMany(PaymentAllocation::class, 'installment_id'); }
    public function notificationLogs(): HasMany { return $this->hasMany(NotificationLog::class, 'installment_id'); }
}
