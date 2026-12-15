<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_account_id', 'loan_id', 'payment_id', 'transaction_type',
        'direction', 'amount', 'reference', 'description', 'status',
        'created_by', 'transaction_date', 'reversed_transaction_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'datetime',
        ];
    }

    public function cashAccount(): BelongsTo { return $this->belongsTo(CashAccount::class); }
    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function reversedTransaction(): BelongsTo { return $this->belongsTo(self::class, 'reversed_transaction_id'); }
}
