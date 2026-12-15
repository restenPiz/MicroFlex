<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanApproval extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'loan_application_id', 'user_id', 'approval_stage',
        'decision', 'comments', 'decision_date',
    ];

    protected function casts(): array
    {
        return ['decision_date' => 'datetime', 'created_at' => 'datetime'];
    }

    public function application(): BelongsTo { return $this->belongsTo(LoanApplication::class, 'loan_application_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
