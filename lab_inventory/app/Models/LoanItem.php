<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'inventory_id',
        'quantity',
        'returned_quantity',
        'condition_before',
        'condition_after',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'returned_quantity' => 'integer',
    ];


    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }
    public function returnDetails(): HasMany
    {
        return $this->hasMany(LoanReturnDetail::class);
    }
}
