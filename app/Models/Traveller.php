<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Traveller extends Model
{
    protected $fillable = ['booking_id', 'name', 'email', 'date_of_birth', 'nationality'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
