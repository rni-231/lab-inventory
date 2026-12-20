<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
  use HasFactory;

  protected $fillable = [
  'category_id', 'location_id', 'code', 'name', 'description',
  'stock', 'stock_total', 'condition', 'status', 'image',
  ];

  protected $casts = [
  'stock'  => 'integer',
  'stock_total' => 'integer',
  ];

  public function category(): BelongsTo
  {
  return $this->belongsTo(Category::class);
  }

  public function location(): BelongsTo
  {
  return $this->belongsTo(Location::class);
  }

  public function loanItems(): HasMany
  {
  return $this->hasMany(LoanItem::class);
  }

  public function getImageUrlAttribute(): ?string
  {
  return $this->image ? asset('storage/' . $this->image) : null;
  }
}