<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
    'user_id',
    'borrower_name',
    'borrower_identity',
    'borrower_department',
    'borrower_phone',
    'loan_code',
    'loan_date',
    'expected_return_date',
    'status',
    'purpose',
    'admin_note',
];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'expected_return_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(LoanReturn::class);
    }
}
