<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasTravelPhoto;

    protected $fillable = ['name', 'slug', 'country_code', 'region', 'tagline', 'description', 'image', 'currency', 'best_season', 'highlights', 'featured'];

    protected function casts(): array
    {
        return ['highlights' => 'array', 'featured' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }
}
