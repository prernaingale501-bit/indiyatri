<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPlan extends Model
{
    protected $fillable = ['user_id', 'title', 'destination', 'days', 'budget', 'prompt', 'itinerary', 'share_token'];

    protected function casts(): array
    {
        return ['itinerary' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
