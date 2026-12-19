<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasTravelPhoto
{
    protected function photo(): Attribute
    {
        return Attribute::make(get: fn () => match ($this->image) {
            'bali.webp' => 'travel/bali.jpg',
            'room.webp' => 'travel/suite.jpg',
            'resort.webp' => 'travel/hotel.jpg',
            'resort2.webp' => 'travel/villa.jpg',
            'resort3.webp' => 'travel/resort.jpg',
            'india.webp' => 'travel/india.jpg',
            'swiss.webp' => 'travel/swiss.jpg',
            'japan-hero.webp','fuji.webp' => 'travel/fuji.jpg',
            'hokkaido.webp' => 'travel/snow.jpg',
            'cabin.webp' => 'travel/seats.jpg',
            'earth.webp' => 'travel/earth.jpg',
            default => $this->image,
        });
    }
}
