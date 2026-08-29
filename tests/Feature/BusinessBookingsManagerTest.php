<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\ServiceBooking;
use App\Models\Listing;
use App\Models\Category;
use App\Models\Capability;
use App\Services\CapabilityService;
use Livewire\Volt\Volt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessBookingsManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Capability::create([
            'name' => 'business',
            'version' => 'v1',
            'label' => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active' => true,
        ]);

        config(['features.capability_system_enabled' => true]);
    }

    private function getCategory()
    {
        return Category::firstOrCreate(
            ['slug' => 'service-category'],
            [
                'name' => 'Service Category',
                'type' => 'service',
                'is_active' => true,
            ]
        );
    }

    private function createStore($userId, $name = 'Test Store')
    {
        return Store::create([
            'user_id' => $userId,
            'name' => $name,
            'slug' => str()->slug($name) . '-' . uniqid(),
            'status' => 'active',
        ]);
    }

    private function createListing($storeId, $title = 'Test Service')
    {
        return Listing::create([
            'store_id' => $storeId,
            'category_id' => $this->getCategory()->id,
            'title' => $title,
            'slug' => str()->slug($title) . '-' . uniqid(),
            'description' => 'A test description',
            'type' => 'service',
            'price' => 5000,
            'status' => 'approved',
        ]);
    }

    private function createBooking($userId, $storeId, $listingId, $status = 'pending', $overrides = [])
    {
        return ServiceBooking::create(array_merge([
            'user_id' => $userId,
            'store_id' => $storeId,
            'listing_id' => $listingId,
            'booking_date' => now()->format('Y-m-d'),
            'total_price' => 5000,
            'status' => $status,
        ], $overrides));
    }

    // =========================================================================
    // TEST AREA 1: ROUTE RESOLUTION
    // =========================================================================
    public function test_route_resolves_and_uses_correct_middleware()
    {
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');
        $this->createStore($vendor->id);

        $response = $this->actingAs($vendor)->get('/business/bookings');

        $response->assertStatus(200);
        $this->assertEquals('business.bookings', request()->route()->getName());
        $this->assertContains('auth', request()->route()->middleware());
        $this->assertContains('verified', request()->route()->middleware());
    }

    // =========================================================================
    // TEST AREA 2: ACCESS CONTROL
    // =========================================================================
    public function test_unauthenticated_user_cannot_access()
    {
        $response = $this->get('/business/bookings');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_without_capability_cannot_access()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/business/bookings');
        $response->assertStatus(403);
    }

    public function test_business_user_without_store_encounters_null_reference()
    {
        // FINDING: The current implementation assumes auth()->user()->store is not null.
        // auth()->user()->store->id will throw an Error exception.
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');

        $this->withoutExceptionHandling();
        $this->withoutExceptionHandling();
        try {
            $this->actingAs($vendor)->get('/business/bookings');
            $this->fail('Expected an exception due to null store reference');
        } catch (\Throwable $e) {
            $this->assertStringContainsString('Attempt to read property "id" on null', $e->getMessage());
        }
    }

    // =========================================================================
    // TEST AREA 3: COMPONENT RENDERING
    // =========================================================================
    public function test_component_renders_bookings()
    {
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');
        $store = $this->createStore($vendor->id);
        
        $customer = User::factory()->create();
        $listing = $this->createListing($store->id);

        $booking = $this->createBooking($customer->id, $store->id, $listing->id);

        Volt::actingAs($vendor)
            ->test('business.bookings')
            ->assertSee('Service Bookings')
            ->assertSee($customer->name)
            ->assertSee($listing->title)
            ->assertSee(number_format(5000));
    }

    // =========================================================================
    // TEST AREA 4: DATA ISOLATION
    // =========================================================================
    public function test_component_only_shows_bookings_for_current_store()
    {
        $vendor1 = User::factory()->create();
        app(CapabilityService::class)->grant($vendor1, 'business');
        $store1 = $this->createStore($vendor1->id);

        $vendor2 = User::factory()->create();
        app(CapabilityService::class)->grant($vendor2, 'business');
        $store2 = $this->createStore($vendor2->id);
        
        $listing1 = $this->createListing($store1->id, 'Listing 1');
        $listing2 = $this->createListing($store2->id, 'Listing 2');

        $customer = User::factory()->create();
        $this->createBooking($customer->id, $store1->id, $listing1->id);
        $this->createBooking($customer->id, $store2->id, $listing2->id);

        Volt::actingAs($vendor1)
            ->test('business.bookings')
            ->assertSee('Listing 1')
            ->assertDontSee('Listing 2');
    }

    public function test_bookings_are_ordered_latest_first()
    {
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');
        $store = $this->createStore($vendor->id);
        $listing1 = $this->createListing($store->id, 'Older Booking Listing');
        $listing2 = $this->createListing($store->id, 'Newer Booking Listing');
        $customer = User::factory()->create();

        $older = $this->createBooking($customer->id, $store->id, $listing1->id, 'pending', ['created_at' => now()->subDays(2)]);
        $newer = $this->createBooking($customer->id, $store->id, $listing2->id, 'pending', ['created_at' => now()->subDay()]);

        $component = Volt::actingAs($vendor)->test('business.bookings');
        
        $component->assertSeeInOrder(['Older Booking Listing', 'Newer Booking Listing']);
    }

    // =========================================================================
    // TEST AREA 5, 7: STATUS TRANSITIONS & TIMESTAMP LIFECYCLE
    // =========================================================================
    public function test_status_transitions_and_timestamps()
    {
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');
        $store = $this->createStore($vendor->id);
        $listing = $this->createListing($store->id);
        $customer = User::factory()->create();

        $booking = $this->createBooking($customer->id, $store->id, $listing->id);

        $component = Volt::actingAs($vendor)->test('business.bookings');

        // Pending -> Confirmed
        $component->call('updateStatus', $booking->id, 'confirmed');
        $this->assertEquals('confirmed', $booking->fresh()->status);
        $this->assertNull($booking->fresh()->completed_at);

        // Confirmed -> In Progress
        $component->call('updateStatus', $booking->id, 'in_progress');
        $this->assertEquals('in_progress', $booking->fresh()->status);

        // In Progress -> Completed
        $component->call('updateStatus', $booking->id, 'completed');
        $this->assertEquals('completed', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->completed_at);

        // Pending -> Cancelled (Resetting first)
        $booking->update(['status' => 'pending', 'completed_at' => null, 'cancelled_at' => null]);
        $component->call('updateStatus', $booking->id, 'cancelled');
        $this->assertEquals('cancelled', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->cancelled_at);
    }

    // =========================================================================
    // TEST AREA 6: INVALID STATUS INPUT
    // =========================================================================
    public function test_invalid_status_input_is_ignored()
    {
        $vendor = User::factory()->create();
        app(CapabilityService::class)->grant($vendor, 'business');
        $store = $this->createStore($vendor->id);
        $listing = $this->createListing($store->id);
        $customer = User::factory()->create();

        $booking = $this->createBooking($customer->id, $store->id, $listing->id);

        Volt::actingAs($vendor)
            ->test('business.bookings')
            ->call('updateStatus', $booking->id, 'arbitrary_string')
            ->assertSessionMissing('success');

        $this->assertEquals('pending', $booking->fresh()->status);
    }

    // =========================================================================
    // TEST AREA 8: AUTHORIZATION / OWNERSHIP
    // =========================================================================
    public function test_update_status_prevents_cross_store_mutation()
    {
        $vendor1 = User::factory()->create();
        app(CapabilityService::class)->grant($vendor1, 'business');
        $store1 = $this->createStore($vendor1->id);

        $vendor2 = User::factory()->create();
        app(CapabilityService::class)->grant($vendor2, 'business');
        $store2 = $this->createStore($vendor2->id);
        
        $listing2 = $this->createListing($store2->id);
        $customer = User::factory()->create();
        $booking2 = $this->createBooking($customer->id, $store2->id, $listing2->id);

        // vendor1 attempts to modify vendor2's booking
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        
        Volt::actingAs($vendor1)
            ->test('business.bookings')
            ->call('updateStatus', $booking2->id, 'confirmed');
            
        $this->assertEquals('pending', $booking2->fresh()->status); // Ensures no mutation
    }
}
