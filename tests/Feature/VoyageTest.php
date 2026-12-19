<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoyageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_navigation_and_destination_specific_plans(): void
    {
        foreach (['/explore', '/support', '/destinations/japan', '/planner', '/login', '/flights', '/my-trips'] as $path) {
            $this->get($path)->assertOk()->assertSee('class="vbar"', false)->assertSee('class="vfoot"', false)->assertDontSee('class="skybar"', false);
        }
        $this->get('/planner?destination=Japan')->assertSee('data-model="Japan"', false)->assertSee('Plan Your Japan Trip')->assertSee('Kyoto');
        $this->get('/planner?destination=Switzerland')->assertSee('data-model="Switzerland"', false)->assertSee('Plan Your Switzerland Trip')->assertSee('Jungfrau Region');
    }

    public function test_transport_and_destination_scenery(): void
    {
        $this->get('/')->assertOk()->assertSee('id="earth"', false)->assertSee('home-destinations', false);
        foreach (['/flights' => 'cumulus', '/hotels' => 'lagoon', '/country/india' => 'ladakh', '/country/france' => 'lavender-fields', '/country/switzerland' => 'matterhorn', '/country/japan' => 'fujilake', '/country/indonesia' => 'bali'] as $url => $photo) {
            $this->get($url)->assertOk()->assertSee('data-scenery="'.$photo.'"', false);
            $imagePath=str_ends_with($photo,'.png')||str_ends_with($photo,'.jpg')?$photo:$photo.'.jpg';
            $this->assertFileExists(public_path("images/travel/{$imagePath}"));
        }
        $this->get('/trains')->assertSee('data-ground="train"', false)->assertSee('data-preview-seat="U2"', false);
        $this->get('/buses')->assertSee('data-ground="bus"', false);
        $this->get('/search?type=flight&origin=Delhi&destination=Paris')->assertSee('Air France');
    }

    public function test_seat_extras_carry_to_checkout(): void
    {
        $url = '/book/'.InventoryItem::where('type', 'flight')->firstOrFail()->id.'/checkout';
        $this->get($url.'?seat=21H&options[]=Meals')->assertOk()
            ->assertSee('value="Meals" data-extra="500" checked', false);
        $this->get($url.'?options[]=Invalid')->assertSessionHasErrors('options.0');
    }

    public function test_aircraft_views_and_unavailable_seats(): void
    {
        $item = InventoryItem::where('type', 'flight')->firstOrFail();
        foreach (['', '/seats', '/checkout'] as $step) {
            $url = '/book/'.$item->id.$step;
            $response = $this->get($url.'?seat=21H');
            $this->assertSame(1, substr_count($response->getContent(), '<canvas data-plane'));
            $response->assertOk()->assertSee('data-plane', false)->assertSee('data-reserved="21H"', false)
                ->assertSee('data-view="3"', false)->assertSee('data-zone="2"', false)
                ->assertSee('data-position', false)->assertSee('data-pause', false);
            $this->get($url.'?seat=14J')->assertSessionHasErrors('seat');
        }
    }

    public function test_travel_pages_render_with_their_inventory(): void
    {
        foreach (['/', '/countries', '/flights', '/hotels', '/offers', '/experiences', '/premium', '/visa', '/world', '/tokyo', '/login', '/register', '/my-trips', '/holidays/japan', '/country/india', '/country/japan', '/country/indonesia', '/country/france', '/country/switzerland', '/search?type=hotel', '/search?type=flight'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('/images/mockups/');
        }
        $this->get('/trains')->assertOk()->assertSee('Rajdhani');
        $this->get('/buses')->assertOk()->assertSee('Himachal');
        foreach (['train', 'bus', 'flight', 'hotel', 'experience', 'package', 'transfer'] as $type) {
            $item = InventoryItem::where('type', $type)->firstOrFail();
            $this->get('/book/'.$item->id)->assertOk()->assertSee($item->title);
            $this->get('/book/'.$item->id.'/checkout')->assertOk()->assertSee($item->title);
            if ($type === 'hotel') {
                $this->get('/book/'.$item->id.'/tour')->assertOk()->assertSee('Walkthrough');
            }
            if ($type === 'flight') {
                $this->get('/book/'.$item->id.'/seats')->assertOk()->assertSee('20E');
            }
        }
        $this->get('/account')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/account')->assertOk();
    }

    public function test_preferences_promos_and_extras_are_priced_on_server(): void
    {
        $item = InventoryItem::where('title', 'like', 'Rajdhani%')->firstOrFail();
        $data = ['departure' => today()->addDays(5)->toDateString(), 'travellers' => 1, 'traveller_names' => ['Demo User'], 'contact_name' => 'Demo User', 'contact_email' => 'demo@example.test', 'payment_method' => 'pay_later', 'terms' => 1, 'coach' => 'B4', 'berth' => 'L2', 'extras' => ['Meals'], 'promo' => 'TRAIN750'];
        $this->post('/book/'.$item->id, $data)->assertSessionHasNoErrors();
        $b = Booking::firstOrFail();
        $this->assertSame(3335, $b->subtotal);
        $this->assertSame(3502, $b->total);
        $this->get('/confirmation/'.$b->reference)->assertOk()->assertSee('B4')->assertSee('L2')->assertSee('Meals');
        $this->get('/my-trips')->assertOk()->assertSee($b->reference);
        $this->post('/book/'.$item->id, ['berth' => 'U6'] + $data)->assertSessionHasErrors('berth');
    }

    public function test_package_dates_cover_the_entire_itinerary(): void
    {
        $tour = InventoryItem::where('title', 'Japan in bloom')->firstOrFail();
        $this->get('/book/'.$tour->id.'/checkout?departure=2030-05-12&travellers=2')->assertOk()->assertSee('2030-05-18');
    }
}
