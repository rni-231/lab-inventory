<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanItem extends Model
{
  use HasFactory;

  protected $fillable = ['loan_id', 'inventory_id', 'qty', 'returned_at'];

  protected $casts = [
  'returned_at' => 'datetime',
  'qty' => 'integer',
  ];

  public function loan(): BelongsTo
  {
  return $this->belongsTo(Loan::class);
  }

  public function inventory(): BelongsTo
  {
  return $this->belongsTo(Inventory::class);
  }
}