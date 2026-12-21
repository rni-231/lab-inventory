<?php

namespace App\Models;
use App\Models\InventoryRepair;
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
<<<<<<< HEAD
        'good_quantity',
        'light_damage_quantity',
        'heavy_damage_quantity',
        'repair_quantity',
=======
        'damaged_quantity',
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
        'condition',
        'photo',
        'desc_state',
        'is_active',
    ];

    protected $casts = [
        'total_quantity' => 'integer',
        'available_quantity' => 'integer',
<<<<<<< HEAD
        'good_quantity' => 'integer',
        'light_damage_quantity' => 'integer',
        'heavy_damage_quantity' => 'integer',
        'repair_quantity' => 'integer',
=======
        'damaged_quantity' => 'integer',
>>>>>>> 8a61f5da60e2fb9398311cdafefa80fe67820a36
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
    public function repairs(): HasMany
    {
        return $this->hasMany(InventoryRepair::class);
    }
}
