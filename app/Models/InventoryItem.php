<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    use HasTravelPhoto;

    protected $fillable = ['destination_id', 'type', 'provider', 'title', 'origin', 'destination', 'starts_at', 'ends_at', 'price', 'image', 'meta', 'capacity', 'active'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'meta' => 'array', 'active' => 'boolean'];
    }

    public function destinationRecord(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }
}
