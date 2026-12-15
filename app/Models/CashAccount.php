<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'account_type', 'provider_or_bank', 'account_number',
        'opening_balance', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['opening_balance' => 'decimal:2'];
    }

    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function transactions(): HasMany { return $this->hasMany(FinancialTransaction::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
}
