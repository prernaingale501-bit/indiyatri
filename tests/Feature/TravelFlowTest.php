<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_guest_can_search_and_book_a_trip(): void
    {
        $item = InventoryItem::where('type', 'flight')->firstOrFail();
        $departure = now()->addMonth()->toDateString();

        $this->get(route('search', [
            'type' => 'flight', 'origin' => $item->origin, 'destination' => $item->destination,
            'departure' => $departure, 'travellers' => 2,
        ]))->assertOk()->assertSee($item->title);

        $response = $this->post(route('bookings.store', $item), [
            'contact_name' => 'Aarav Shah', 'contact_email' => 'aarav@example.test',
            'departure' => $departure, 'travellers' => 2,
            'traveller_names' => ['Aarav Shah', 'Mira Shah'],
            'payment_method' => 'upi', 'terms' => '1',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('bookings.confirmation', $booking->reference));
        $this->assertCount(2, $booking->travellers);
        $this->assertSame($item->price * 2, $booking->subtotal);
        $this->get(route('bookings.confirmation', $booking->reference))->assertOk()->assertSee($booking->reference);
    }

    public function test_a_guest_can_create_a_personal_itinerary(): void
    {
        $response = $this->post(route('planner.store'), [
            'destination' => 'Japan', 'days' => 7, 'budget' => 150000,
            'pace' => 'balanced', 'prompt' => 'Culture, gardens and quiet mornings.',
        ]);

        $response->assertRedirect();
        $response = $this->get($response->headers->get('Location'));
        $response->assertOk()->assertSee('Japan · 7 days')->assertSee('Day 7');
    }

    public function test_booking_validation_rejects_an_invalid_traveller_count(): void
    {
        $item = InventoryItem::firstOrFail();
        $this->post(route('bookings.store', $item), [
            'contact_name' => 'Aarav Shah', 'contact_email' => 'aarav@example.test',
            'departure' => now()->addMonth()->toDateString(), 'travellers' => 2,
            'traveller_names' => ['Aarav Shah'], 'payment_method' => 'upi', 'terms' => '1',
        ])->assertStatus(422);
    }

    public function test_planner_displays_the_route_preview(): void
    {
        $this->get('/planner')->assertOk()->assertSee('Incredible India')->assertSee('Plan Your India Trip')
            ->assertSee('Suggested 7-Day Itinerary')->assertSee('Top Destinations in India');
    }

    public function test_flight_selection_carries_seat_and_fare_to_checkout(): void
    {
        $flight = InventoryItem::where('title', 'Delhi to Goa · IndiGo')->firstOrFail();
        $this->get(route('selection', $flight))->assertOk()->assertSee('Select Your Seat');
        $this->get(route('bookings.checkout', ['item' => $flight, 'seat' => '10A', 'fare' => 1, 'travellers' => 2]))
            ->assertOk()->assertSee('10A')->assertSee('Premium Economy')->assertSee('₹16,380');
    }

    public function test_hotel_checkout_uses_nights_and_rooms(): void
    {
        $hotel = InventoryItem::where('title', 'Ocean View Retreat')->firstOrFail();
        $this->get(route('selection', $hotel))->assertOk()->assertSee('Book Your Stay');
        $this->get(route('bookings.checkout', ['item' => $hotel, 'departure' => '2030-03-10', 'return' => '2030-03-13', 'travellers' => 3]))
            ->assertOk()->assertSee('₹111,000');
    }

    public function test_guest_plan_is_editable_only_in_its_own_session(): void
    {
        $url = $this->post('/planner', ['destination' => 'Japan', 'days' => 3, 'budget' => 50000, 'pace' => 'active'])->headers->get('Location');
        $this->patch($url, ['titles' => ['Osaka', 'Kyoto']])->assertRedirect();
        $this->get($url)->assertSee('Japan · 2 days')->assertSee('Kyoto');
        $this->flushSession();
        $this->get($url)->assertForbidden();
        $this->patch($url, ['titles' => ['Tokyo', 'Osaka']])->assertForbidden();
    }

    public function test_suite_cost_includes_nights_and_rooms(): void
    {
        $item = InventoryItem::where('type', 'hotel')->firstOrFail();
        $this->post(route('bookings.store', $item), [
            'contact_name' => 'Test Guest', 'contact_email' => 'guest@example.test',
            'departure' => today()->addDays(4)->toDateString(), 'return' => today()->addDays(6)->toDateString(),
            'travellers' => 3, 'traveller_names' => ['Test Guest', 'Guest Two', 'Guest Three'],
            'room' => 3, 'payment_method' => 'upi', 'terms' => '1',
        ])->assertSessionHasNoErrors();
        $booking = Booking::firstOrFail();
        $this->assertSame(($item->price + 92500) * 4, $booking->subtotal);
        $this->get(route('bookings.confirmation', $booking->reference))->assertOk()->assertSee($booking->details['room']);
    }

    public function test_all_interactive_explorer_views_are_available(): void
    {
        $this->get('/explore')->assertOk()->assertSee('id="earth"', false)->assertSee('Trending Countries')->assertDontSee('/images/mockups/')->assertSee('data-country', false);
        foreach (['overview' => 'Quick Facts', 'island' => 'Icons of Japan', 'heritage' => 'Samurai Armor', 'itinerary' => 'Plan Your Japan Trip', 'discover' => 'Explore Countries'] as $mode => $label) {
            $this->get('/destinations/japan?view='.$mode)->assertOk()->assertSee($label)->assertSee('id="cities"', false)->assertDontSee('/images/mockups/')->assertSee('data-relief', false);
        }
    }

    public function test_root_and_home_globe_routes_render_the_same_home_experience(): void
    {
        $this->get('/Home')->assertOk()
            ->assertSee('body data-screen="Home" class="vy home-globe"', false)
            ->assertSee('id="earth"', false)
            ->assertSee('Search Flights')
            ->assertSee('Travel Offers for Your Next Trip')
            ->assertSee('Curated Holidays for Every Traveller');

        $this->get('/')->assertOk()
            ->assertSee('body data-screen="home" class="vy home-globe"', false)
            ->assertSee('id="earth"', false)
            ->assertSee('href="/"', false)
            ->assertSee('Search Flights')
            ->assertSee('Travel Offers for Your Next Trip')
            ->assertSee('Curated Holidays for Every Traveller');
    }
}
