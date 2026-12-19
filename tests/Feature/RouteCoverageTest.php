<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RouteCoverageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_all_search_modes_render(): void
    {
        foreach ([
            '/', '/Home', '/countries', '/flights', '/hotels', '/trains', '/buses',
            '/experiences', '/offers', '/premium', '/visa', '/tokyo', '/holidays/japan',
            '/explore', '/world', '/support', '/login', '/register', '/my-trips',
            '/search?type=transfer', '/?type=hotel', '/?type=experience', '/?type=package',
        ] as $path) {
            $response = $this->get($path);
            $this->assertTrue($response->isOk(), "GET {$path} returned {$response->status()}");
        }

        foreach (['india', 'japan', 'france', 'switzerland', 'indonesia'] as $country) {
            $this->get('/country/'.$country)->assertOk();
        }

        foreach (['india', 'japan', 'indonesia', 'switzerland'] as $destination) {
            $this->get('/destinations/'.$destination)->assertOk();
        }

        $this->get('/destinations/japan')->assertOk()
            ->assertSee('Top Destinations')
            ->assertSee('Culture & Food')
            ->assertSee('Plan Your Japan Trip')
            ->assertSee('href="#builder"', false)
            ->assertSee('id="builder"', false);
        $this->get('/destinations/japan?view=itinerary')->assertOk()
            ->assertSee('Plan Your Japan Trip')
            ->assertSee('Travelers')
            ->assertSee('id="builder"', false);
        $this->get('/country/japan')->assertOk()
            ->assertSee('Seasons in Japan')
            ->assertSee('Travel Essentials')
            ->assertDontSee('Experience Japan</button>');

        foreach ([
            'flight' => ['origin' => 'Delhi', 'destination' => 'Goa'],
            'hotel' => ['destination' => 'Bali'],
            'package' => ['destination' => 'Japan'],
            'train' => ['origin' => 'Mumbai', 'destination' => 'Delhi'],
            'bus' => ['origin' => 'Delhi', 'destination' => 'Manali'],
            'experience' => ['destination' => 'Bali'],
            'transfer' => ['destination' => 'Dubai'],
        ] as $type => $route) {
            $this->get('/search?'.http_build_query(['type' => $type] + $route))
                ->assertOk()
                ->assertSee('Search');
        }
    }

    public function test_root_and_home_alias_render_the_globe_home_and_keep_booking_mode(): void
    {
        foreach (['/', '/Home'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('class="journey"', false)
                ->assertSee('home-destinations', false)
                ->assertDontSee('class="shortcuts"', false)
                ->assertSee('class="vlogo" href="/"', false);
        }

        $this->get('/world')->assertOk()->assertSee('class="shortcuts"', false);

        $this->get('/?type=hotel')
            ->assertOk()
            ->assertSee('class="journey"', false)
            ->assertSee('name="type" value="hotel"', false);
        $this->get('/Home?type=hotel')
            ->assertOk()
            ->assertSee('class="journey"', false)
            ->assertSee('name="type" value="hotel"', false);
    }

    public function test_every_explore_navigation_destination_is_reachable(): void
    {
        // These entries mirror the Explore and Book menus in layouts/voy.blade.php.
        // Keep each path explicit so route regressions identify the broken destination.
        foreach ([
            '/Home',
            '/countries',
            '/world',
            '/explore',
            '/country/japan',
            '/tokyo',
            '/destinations/japan',
            '/destinations/japan?view=island',
            '/destinations/japan?view=heritage',
            '/destinations/japan?view=itinerary',
            '/destinations/japan?view=discover',
            '/experiences',
            '/premium',
            '/visa',
            '/offers',
            '/my-trips',
            '/planner',
            '/support',
            '/flights',
            '/hotels',
            '/trains',
            '/buses',
            '/holidays/japan',
            '/search?type=transfer',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/account')->assertRedirect('/login');
    }

    public function test_every_application_get_route_and_dynamic_page_renders_or_returns_its_expected_redirect(): void
    {
        foreach ([
            '/', '/Home', '/countries', '/flights', '/hotels', '/trains', '/buses',
            '/experiences', '/offers', '/premium', '/visa', '/tokyo', '/holidays/japan',
            '/explore', '/world', '/support', '/login', '/register', '/my-trips', '/search', '/up',
        ] as $path) {
            $response = $this->get($path);
            $this->assertTrue($response->isOk(), "GET {$path} returned {$response->status()}");
        }

        foreach (['japan', 'india', 'france', 'switzerland', 'indonesia'] as $country) {
            $response = $this->get('/country/'.$country);
            $this->assertTrue($response->isOk(), "GET /country/{$country} returned {$response->status()}");
        }

        foreach (Destination::query()->pluck('slug') as $destination) {
            $response = $this->get('/destinations/'.$destination);
            $this->assertTrue($response->isOk(), "GET /destinations/{$destination} returned {$response->status()}");
        }

        foreach (InventoryItem::query()->get() as $item) {
            foreach (["/book/{$item->id}", "/book/{$item->id}/checkout"] as $path) {
                $response = $this->get($path);
                $this->assertTrue($response->isOk(), "GET {$path} returned {$response->status()}");
            }

            $this->get("/book/{$item->id}/seats")->assertStatus($item->type === 'flight' ? 200 : 404);
            $this->get("/book/{$item->id}/tour")->assertStatus($item->type === 'hotel' ? 200 : 404);
        }
    }

    public function test_booking_detail_routes_render_for_every_inventory_type(): void
    {
        foreach (['flight', 'hotel', 'train', 'bus', 'experience', 'package', 'transfer'] as $type) {
            $item = InventoryItem::where('type', $type)->firstOrFail();
            $this->get('/book/'.$item->id)->assertOk()->assertSee($item->title);
            $this->get('/book/'.$item->id.'/checkout')->assertOk()->assertSee($item->title);

            if ($type === 'flight') {
                $this->get('/book/'.$item->id.'/seats')->assertOk()->assertSee('Select Your Seat');
            }

            if ($type === 'hotel') {
                $this->get('/book/'.$item->id.'/tour')->assertOk()->assertSee('Walkthrough');
            }
        }
    }

    public function test_booking_planner_auth_and_enquiry_actions_complete(): void
    {
        Storage::fake('local');

        $this->get('/account')->assertRedirect('/login');
        $this->get('/planner')->assertOk();
        $this->get('/planner?destination=India&customize=1')->assertOk();

        $planResponse = $this->post('/planner', [
            'destination' => 'Japan', 'days' => 3, 'budget' => 50000, 'pace' => 'balanced',
        ]);
        $planResponse->assertRedirect();
        $planPath = parse_url($planResponse->headers->get('Location'), PHP_URL_PATH);
        $this->assertMatchesRegularExpression('#^/planner/[^/]+$#', $planPath);
        $this->get($planPath)->assertOk()->assertSee('Japan');
        $this->patch($planPath, ['titles' => ['Kyoto temples', 'Osaka food tour']])
            ->assertRedirect($planPath);
        $this->get($planPath)->assertOk()->assertSee('Kyoto temples')->assertSee('Osaka food tour');

        $flight = InventoryItem::where('type', 'flight')->firstOrFail();
        $departure = today()->addDays(14)->toDateString();
        $this->post('/book/'.$flight->id, [
            'contact_name' => 'Route Test', 'contact_email' => 'route@example.test',
            'departure' => $departure, 'travellers' => 1, 'traveller_names' => ['Route Test'],
            'payment_method' => 'pay_later', 'terms' => '1',
        ])->assertRedirect();
        $booking = Booking::latest('id')->firstOrFail();
        $this->get('/confirmation/'.$booking->reference)->assertOk()->assertSee($booking->reference);
        $this->get('/my-trips')->assertOk()->assertSee($booking->reference);
        $this->patch('/bookings/'.$booking->id.'/cancel')->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->status);

        $this->post('/requests', [
            'email' => 'route@example.test', 'subject' => 'Route coverage', 'message' => 'Test request',
        ])->assertSessionHas('status', 'Request saved locally. No email was sent.');

        $this->post('/register', [
            'name' => 'Route User', 'email' => 'route-user@example.test',
            'password' => 'test-password-123', 'password_confirmation' => 'test-password-123',
        ])->assertRedirect('/');
        $this->get('/account')->assertOk();
        $this->patch('/account', [
            'name' => 'Updated Route User', 'email' => 'route-user@example.test',
            'current_password' => 'test-password-123',
        ])->assertRedirect();
        $this->post('/logout')->assertRedirect('/');
        $this->post('/login', [
            'email' => 'route-user@example.test', 'password' => 'test-password-123',
        ])->assertRedirect('/');
    }
}
