<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class JourneySeeder extends Seeder
{
    public function run(): void
    {
        $add = function ($type, $origin, $destination, $rows) {
            foreach ($rows as $i => [$title,$price,$photo]) {
                $provider = explode(' · ', $title)[0];
                $meta = match ($type) {
                    'train','bus' => ['departure_time' => ($type === 'train' ? ['16:25', '17:30', '19:45', '21:10'] : ['20:00', '21:30', '22:15', '23:00'])[$i], 'duration' => $type === 'train' ? '16h' : '10h 30m', 'amenities' => ['AC', 'Sleeper', 'Charging', $i % 2 ? 'Reading lights' : 'Wi-Fi']],
                    'hotel' => ['rating' => 4.6, 'room' => 'King room', 'amenities' => ['Pool', 'Wi-Fi', 'Spa']],
                    'experience' => ['duration' => ['2h 30m', '1h 30m', '2h', '2h 30m', '3h', '2h'][$i]],
                    'package' => ['days' => 7],
                    default => ['departure_time' => ['01:50', '02:20', '04:10', '23:30'][$i], 'arrival_time' => ['10:35', '17:10', '20:20', '08:50'][$i], 'duration' => ['7h 15m', '11h 20m', '12h 40m', '7h 20m'][$i], 'stops' => $i % 3 ? '1 stop' : 'Nonstop', 'class' => 'Economy', 'amenities' => ['Meals', 'Cabin baggage']]
                };
                InventoryItem::firstOrCreate(compact('title', 'type'), compact('origin', 'destination', 'price', 'provider', 'meta') + ['image' => 'travel/'.$photo.'.jpg', 'capacity' => 60]);
            }
        };
        $add('flight', 'Delhi', 'Tokyo', [['Air India · AI 315', 38900, 'airhero'], ['IndiGo · 6E 2103', 28900, 'airhero'], ['Emirates · EK 513', 45900, 'airhero'], ['Japan Airlines · JL 30', 42900, 'airhero']]);
        foreach ([['Mumbai', 'Singapore'], ['Bengaluru', 'Dubai'], ['Delhi', 'London'], ['Hyderabad', 'Bangkok']] as [$from,$to]) {
            $add('flight', $from, $to, [['IndiGo · '.$to, 29900, 'airhero']]);
        }
        $add('train', 'Delhi', 'Mumbai', [['Rajdhani Express (12951)', 3150, 'trainhero'], ['August Kranti Express', 2890, 'train'], ['Duronto Express', 4250, 'trainhero'], ['Mumbai Mail', 1350, 'swiss']]);
        $add('bus', 'Delhi', 'Manali', [['Himachal Roadways', 1249, 'bushero'], ['ZingBus', 1399, 'bushero'], ['Laxmi Holidays', 1349, 'bushero'], ['CityLand Travels', 1299, 'bushero']]);
        $add('hotel', null, 'Bali', [['The Amala Seminyak', 12500, 'villa'], ['Padma Resort Legian', 14200, 'pool'], ['The Haven Canggu', 6800, 'resort']]);
        $add('experience', null, 'Japan', [['Kiyomizu Temple Guided Tour', 2450, 'kimono'], ['Traditional Japanese Tea Ceremony', 3250, 'tea'], ['Scenic Rail Journey', 4800, 'trainhero'], ['Onsen Experience', 3950, 'onsen'], ['Tokyo Street Food Tour', 2950, 'sushi'], ['Cherry Blossom Walk', 2750, 'sakura']]);
        $add('experience', null, 'Bali', [['Ubud Rice Terrace Walk', 2800, 'bali'], ['Sunset Coast Cruise', 3600, 'sea']]);
        $add('experience', null, 'France', [['Paris Evening River Cruise', 4200, 'paris'], ['Provence Market & Village Tour', 5100, 'provence']]);
        $add('experience', null, 'India', [['Old Delhi Heritage Walk', 1800, 'delhi'], ['Jaipur Palace & Food Tour', 3200, 'jaipur']]);
        $add('experience', null, 'Switzerland', [['Swiss Alpine Rail Journey', 8900, 'swissrail']]);
        $add('experience', null, 'Dubai', [['Dubai Desert Safari', 6200, 'dubai']]);
        $add('package', null, 'Japan', [['Mount Fuji & Hakone Escape', 149000, 'fujilake'], ['Classic Japan Experience', 209000, 'gate']]);
        $add('package', null, 'Switzerland', [['Highlights of Switzerland', 209000, 'swiss'], ['Grand Swiss Rail Journey', 249000, 'swissrail']]);
        $add('package', null, 'Indonesia', [['Java & Bali Explorer', 159000, 'bali'], ['Island Escape', 179000, 'balipool']]);
        $add('package', null, 'India', [['Delhi, Agra & Jaipur', 59000, 'taj'], ['Backwater Escape', 39000, 'sea']]);
        $add('package', null, 'France', [['Paris City Break', 120000, 'paris'], ['French Alps Escape', 179900, 'snow']]);
        $add('transfer', null, 'Tokyo', [['Airport transfer to Tokyo', 2800, 'tokyo']]);
        $add('transfer', null, 'Dubai', [['Airport transfer to Dubai', 2400, 'dubai']]);
        foreach (['France' => 'paris', 'Greece' => 'greece', 'Maldives' => 'sea', 'Italy' => 'italy', 'United States' => 'america'] as $place => $photo) {
            $add('package', null, $place, [[$place.' Escape', 139000, $photo]]);
        }
        foreach (['Maldives' => 'sea', 'Dubai' => 'dubai', 'Singapore' => 'suite', 'Phuket' => 'pool', 'India' => 'taj', 'France' => 'paris', 'Switzerland' => 'alps'] as $place => $photo) {
            $add('hotel', null, $place, [[$place.' Boutique Hotel', 12000, $photo]]);
        }
        $add('flight', 'Delhi', 'Paris', [['Air France · Paris', 45900, 'cumulus']]);
    }
}
