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
        'approver_id',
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

    // Relasi peminjam
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi admin yang menyetujui peminjaman
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    // Daftar barang yang dipinjam
    public function items(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    // Riwayat pengembalian
    public function returns(): HasMany
    {
        return $this->hasMany(LoanReturn::class);
    }

    // Pengecekan status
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
