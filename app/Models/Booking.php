<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = ['user_id', 'inventory_item_id', 'trip_plan_id', 'reference', 'status', 'contact_name', 'contact_email', 'contact_phone', 'travel_date', 'return_date', 'traveller_count', 'subtotal', 'tax', 'total', 'payment_method', 'details'];

    protected function casts(): array
    {
        return ['travel_date' => 'date', 'return_date' => 'date', 'details' => 'array'];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function travellers(): HasMany
    {
        return $this->hasMany(Traveller::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
