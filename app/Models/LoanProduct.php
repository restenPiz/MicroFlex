<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'interest_rate_monthly', 'interest_method',
        'min_amount', 'max_amount', 'min_term_months', 'max_term_months',
        'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'interest_rate_monthly' => 'decimal:4',
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function applications(): HasMany { return $this->hasMany(LoanApplication::class); }
    public function loans(): HasMany { return $this->hasMany(Loan::class); }
}
