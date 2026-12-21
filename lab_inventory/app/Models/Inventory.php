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
        'code',
        'name',
        'category_id',
        'location_id',
        'description',
        'total_quantity',
        'available_quantity',
        'good_quantity',
        'light_damage_quantity',
        'heavy_damage_quantity',
        'repair_quantity',
        'condition',
        'photo',
        'desc_state',
        'is_active',
    ];

    protected $casts = [
        'total_quantity' => 'integer',
        'available_quantity' => 'integer',
        'good_quantity' => 'integer',
        'light_damage_quantity' => 'integer',
        'heavy_damage_quantity' => 'integer',
        'repair_quantity' => 'integer',
        'is_active' => 'boolean',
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
}
