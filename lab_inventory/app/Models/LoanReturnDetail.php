<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanReturnDetail extends Model
{
    use HasFactory;

    public const CONDITIONS = [
        'baik',
        'rusak_ringan',
        'rusak_berat',
        'dalam_perbaikan',
    ];

    protected $fillable = [
        'loan_return_id',
        'loan_item_id',
        'quantity',
        'condition',
        'damage_notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function loanReturn(): BelongsTo
    {
        return $this->belongsTo(LoanReturn::class);
    }

    public function loanItem(): BelongsTo
    {
        return $this->belongsTo(LoanItem::class);
    }
}
