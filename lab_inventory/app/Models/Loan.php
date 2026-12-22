<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'borrower_type',
        'borrower_name',
        'borrower_identity',
        'borrower_contact',
        'approver_id',
        'transaction_number',
        'purpose',
        'status',
        'loan_date',
        'return_date',
        'actual_return_date',
        'notes',
        'loan_letter_path',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'return_date' => 'date',
        'actual_return_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(LoanReturn::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isBorrowed(): bool
    {
        return in_array($this->status, [
            'borrowed',
            'partially_returned',
        ], true);
    }

    public function isReturned(): bool
    {
        return $this->status === 'returned';
    }
}
