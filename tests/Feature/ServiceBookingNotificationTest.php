<?php

use App\Events\ServiceBooked;
use App\Listeners\SendServiceBookingNotification;
use App\Models\Listing;
use App\Models\ServiceBooking;
use App\Models\Store;
use App\Models\User;
use App\Services\NotificationService;
use Mockery\MockInterface;

test('service booked event sends notifications to both customer and vendor', function () {
    $customer = User::factory()->create();
    $vendor = User::factory()->create();

    $category = \App\Models\Category::create([
        'name' => 'Service Category',
        'slug' => 'service-category',
        'type' => 'service',
        'is_active' => true,
    ]);

    $store = Store::create([
        'user_id' => $vendor->id,
        'name' => 'Service Store',
        'slug' => 'service-store',
        'status' => 'approved',
    ]);

    $service = Listing::create([
        'store_id' => $store->id,
        'category_id' => $category->id,
        'type' => 'service',
        'title' => 'Installation',
        'slug' => 'installation',
        'description' => 'A test description',
        'price' => 15000,
        'status' => 'approved',
    ]);

    $booking = ServiceBooking::create([
        'user_id' => $customer->id,
        'listing_id' => $service->id,
        'store_id' => $store->id,
        'booking_date' => '2026-10-10',
        'start_time' => '10:00:00',
        'total_price' => 15000,
        'status' => 'pending',
    ]);

    // Mock NotificationService
    $notificationService = $this->mock(NotificationService::class, function (MockInterface $mock) use ($customer, $vendor) {
        $mock->shouldReceive('sendToVendor')
             ->once()
             ->withArgs(function ($u, $data) use ($vendor) {
                 return $u->id === $vendor->id && $data['type'] === 'service_booked';
             });

        $mock->shouldReceive('sendToUser')
             ->once()
             ->withArgs(function ($u, $data) use ($customer) {
                 return $u->id === $customer->id && $data['type'] === 'service_booking_submitted';
             });
    });

    $listener = new SendServiceBookingNotification($notificationService);
    
    // Simulate event
    $event = new ServiceBooked($booking);
    
    // Trigger listener
    $listener->handle($event);
});

test('service booking notification listener defines backoff and tries', function () {
    $notificationService = app(NotificationService::class);
    $listener = new SendServiceBookingNotification($notificationService);

    expect($listener->tries)->toBe(3);
    expect($listener->backoff)->toBe([30, 60]);
});
