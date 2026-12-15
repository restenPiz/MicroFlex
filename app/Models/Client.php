<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'document_type', 'document_number', 'birth_date',
        'gender', 'marital_status', 'phone', 'email', 'address',
        'occupation', 'employer', 'monthly_income', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'monthly_income' => 'decimal:2'];
    }

    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function documents(): HasMany { return $this->hasMany(ClientDocument::class); }
    public function loanApplications(): HasMany { return $this->hasMany(LoanApplication::class); }
    public function loans(): HasMany { return $this->hasMany(Loan::class); }
    public function notificationLogs(): HasMany { return $this->hasMany(NotificationLog::class); }
}
