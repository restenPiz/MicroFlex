<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAllocation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'payment_id', 'installment_id', 'principal_paid',
        'interest_paid', 'fees_paid', 'allocated_amount',
    ];

    protected function casts(): array
    {
        return [
            'principal_paid' => 'decimal:2',
            'interest_paid' => 'decimal:2',
            'fees_paid' => 'decimal:2',
            'allocated_amount' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }
    public function installment(): BelongsTo { return $this->belongsTo(LoanInstallment::class, 'installment_id'); }
}
