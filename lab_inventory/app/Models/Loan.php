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
  'user_id', 'code', 'borrow_date', 'return_date',
  'status', 'note', 'approved_by',
  ];

  protected $casts = [
  'borrow_date' => 'date',
  'return_date' => 'date',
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

  public function isPending(): bool
  {
  return $this->status === 'pending';
  }

  public function isBorrowed(): bool
  {
  return $this->status === 'borrowed';
  }
}