<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\InventoryItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $destinations = [
            ['name' => 'India', 'slug' => 'india', 'country_code' => 'IN', 'region' => 'South Asia', 'tagline' => 'A thousand journeys, one country.', 'description' => 'Royal palaces, Himalayan trails, tropical coastlines and cities shaped by centuries of culture.', 'image' => 'india.webp', 'currency' => 'Indian rupee', 'best_season' => 'October to March', 'highlights' => ['Old Delhi heritage walk', 'Rajasthan palace trail', 'a slow afternoon by Lake Pichola', 'regional food with a local host'], 'featured' => true],
            ['name' => 'Japan', 'slug' => 'japan', 'country_code' => 'JP', 'region' => 'East Asia', 'tagline' => 'Where tradition meets tomorrow.', 'description' => 'Lantern-lit lanes, precise rail journeys, mountain landscapes and futuristic neighbourhoods.', 'image' => 'japan-hero.webp', 'currency' => 'Japanese yen', 'best_season' => 'March to May, September to November', 'highlights' => ['Tokyo neighbourhoods by rail', 'Kyoto temple gardens', 'a traditional tea ceremony', 'Mount Fuji and the lakes'], 'featured' => true],
            ['name' => 'Indonesia', 'slug' => 'indonesia', 'country_code' => 'ID', 'region' => 'Southeast Asia', 'tagline' => 'Islands of endless discovery.', 'description' => 'Volcanic peaks, rice terraces, tropical beaches and island cultures with their own distinct rhythm.', 'image' => 'bali.webp', 'currency' => 'Indonesian rupiah', 'best_season' => 'April to October', 'highlights' => ['Ubud rice terraces', 'a Balinese temple morning', 'Nusa islands by boat', 'sunset along the southern coast'], 'featured' => true],
            ['name' => 'Switzerland', 'slug' => 'switzerland', 'country_code' => 'CH', 'region' => 'Central Europe', 'tagline' => 'Above the ordinary.', 'description' => 'Clear lakes, alpine villages and scenic rail routes where the journey is the main event.', 'image' => 'swiss.webp', 'currency' => 'Swiss franc', 'best_season' => 'June to September, December to March', 'highlights' => ['Lucerne and the lake', 'the panoramic rail to Interlaken', 'a day in the high Alps', 'Zurich old town and design district'], 'featured' => true],
        ];

        foreach ($destinations as $destination) {
            Destination::updateOrCreate(['slug' => $destination['slug']], $destination);
        }

        $japan = Destination::where('slug', 'japan')->first();
        $indonesia = Destination::where('slug', 'indonesia')->first();
        $switzerland = Destination::where('slug', 'switzerland')->first();
        $india = Destination::where('slug', 'india')->first();

        $items = [
            [$japan, 'flight', 'Air India', 'Mumbai to Tokyo', 'Mumbai', 'Tokyo', 44200, 'flight-wing.webp', ['departure_time' => '23:10', 'arrival_time' => '08:25 +1', 'duration' => '8h 45m', 'stops' => 'Nonstop', 'class' => 'Economy']],
            [$japan, 'flight', 'Singapore Airlines', 'Delhi to Tokyo', 'Delhi', 'Tokyo', 56900, 'flight-wing.webp', ['departure_time' => '11:20', 'arrival_time' => '21:50', 'duration' => '9h 00m', 'stops' => '1 stop', 'class' => 'Economy']],
            [$indonesia, 'flight', 'IndiGo', 'Mumbai to Bali', 'Mumbai', 'Bali', 24900, 'flight-wing.webp', ['departure_time' => '06:10', 'arrival_time' => '16:15', 'duration' => '7h 35m', 'stops' => '1 stop', 'class' => 'Economy']],
            [$switzerland, 'flight', 'Emirates', 'Mumbai to Zurich', 'Mumbai', 'Zurich', 47900, 'flight-wing.webp', ['departure_time' => '04:25', 'arrival_time' => '13:20', 'duration' => '12h 25m', 'stops' => '1 stop', 'class' => 'Economy']],
            [$india, 'flight', 'Vistara', 'Mumbai to Delhi', 'Mumbai', 'Delhi', 4500, 'flight-wing.webp', ['departure_time' => '08:15', 'arrival_time' => '10:25', 'duration' => '2h 10m', 'stops' => 'Nonstop', 'class' => 'Economy']],
            [$indonesia, 'hotel', 'IndiYatra Select', 'Ocean View Retreat', null, 'Bali', 18500, 'resort.webp', ['rating' => '4.8', 'room' => 'Ocean view king', 'amenities' => ['Breakfast', 'Pool', 'Airport transfer']]],
            [$switzerland, 'hotel', 'IndiYatra Select', 'Alpine Boutique Stay', null, 'Lucerne', 14200, 'resort2.webp', ['rating' => '4.7', 'room' => 'Mountain balcony', 'amenities' => ['Breakfast', 'Station transfer', 'Lake view']]],
            [$japan, 'hotel', 'IndiYatra Select', 'Tokyo City View', null, 'Tokyo', 12800, 'resort3.webp', ['rating' => '4.6', 'room' => 'City view queen', 'amenities' => ['Breakfast', 'Metro nearby', 'Late check-in']]],
            [$japan, 'package', 'IndiYatra Journeys', 'Japan in bloom', 'India', 'Japan', 129999, 'japan-hero.webp', ['days' => 7, 'theme' => 'Culture · Rail · Nature']],
            [$indonesia, 'package', 'IndiYatra Journeys', 'Bali, at your own pace', 'India', 'Indonesia', 54999, 'bali.webp', ['days' => 6, 'theme' => 'Beaches · Wellness']],
            [$switzerland, 'package', 'IndiYatra Journeys', 'Swiss alpine escape', 'India', 'Switzerland', 159999, 'swiss.webp', ['days' => 8, 'theme' => 'Rail · Mountains']],
            [$india, 'package', 'IndiYatra Journeys', 'Royal Rajasthan', 'Mumbai', 'Rajasthan', 34999, 'india.webp', ['days' => 5, 'theme' => 'Heritage · Culture']],
        ];

        foreach ([['Goa', $india, 5200], ['Bali', $indonesia, 36240]] as [$city,$country,$base]) {
            foreach (['IndiGo', 'Air India', 'Singapore Airlines', 'Emirates'] as $index => $carrier) {
                $items[] = [$country, 'flight', $carrier, 'Delhi to '.$city.' · '.$carrier, 'Delhi', $city, $base + [0, 6740, 8520, 21660][$index], 'flight-wing.webp', ['departure_time' => ['03:25', '23:10', '18:50', '22:30'][$index], 'arrival_time' => ['19:15', '09:00', '08:45', '04:50'][$index], 'duration' => $city === 'Goa' ? '2h 30m' : ['11h 10m', '7h 20m', '11h 25m', '14h 30m'][$index], 'stops' => $index === 1 ? 'Nonstop' : '1 stop']];
            }
        }
        foreach (['The Kayon Resort Ubud', 'Mandapa, a Ritz-Carlton Reserve', 'Potato Head Suites & Studios', 'The Ayana Bali Resort & Spa'] as $i => $name) {
            $items[] = [$indonesia, 'hotel', 'Bali Collection', $name, null, 'Bali', [23370, 52700, 27200, 32500][$i], ['resort2.webp', 'resort3.webp', 'room.webp', 'resort.webp'][$i], ['rating' => 4.8, 'room' => 'Resort view room', 'amenities' => ['Wi-Fi', 'Breakfast', 'Spa']]];
        }
        $items[] = [$india, 'train', 'Rail journeys', 'Mumbai to Delhi Express', 'Mumbai', 'Delhi', 2450, 'swiss.webp', ['duration' => '16h']];
        $items[] = [$india, 'bus', 'Mountain routes', 'Delhi to Manali Sleeper', 'Delhi', 'Manali', 1380, 'india.webp', ['duration' => '12h']];
        foreach (['Uluwatu Temple', 'Nusa Penida', 'Rice Terraces'] as $title) {
            $items[] = [$indonesia, 'experience', 'Bali experiences', $title, null, 'Bali', 2800, 'bali.webp', []];
        }

        foreach ($items as [$destination, $type, $provider, $title, $origin, $to, $price, $image, $meta]) {
            InventoryItem::firstOrCreate(['title' => $title, 'type' => $type], [
                'destination_id' => $destination->id,
                'provider' => $provider,
                'origin' => $origin,
                'destination' => $to,
                'price' => $price,
                'image' => $image,
                'meta' => $meta,
                'capacity' => 32,
                'active' => true,
            ]);
        }
        $this->call(JourneySeeder::class);
    }
}
