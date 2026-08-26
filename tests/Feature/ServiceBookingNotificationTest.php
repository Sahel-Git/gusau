<?php

use App\Events\ServiceBooked;
use App\Listeners\NotifyVendorOfServiceBooking;
use App\Listeners\NotifyCustomerOfServiceBooking;
use App\Models\Listing;
use App\Models\ServiceBooking;
use App\Models\Store;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;

beforeEach(function () {
    $this->customer = User::factory()->create();
    $this->vendor = User::factory()->create();

    $category = \App\Models\Category::create([
        'name' => 'Service Category',
        'slug' => 'service-category',
        'type' => 'service',
        'is_active' => true,
    ]);

    $this->store = Store::create([
        'user_id' => $this->vendor->id,
        'name' => 'Service Store',
        'slug' => 'service-store',
        'status' => 'approved',
    ]);

    $this->service = Listing::create([
        'store_id' => $this->store->id,
        'category_id' => $category->id,
        'type' => 'service',
        'title' => 'Installation',
        'slug' => 'installation',
        'description' => 'A test description',
        'price' => 15000,
        'status' => 'approved',
    ]);

    $this->booking = ServiceBooking::create([
        'user_id' => $this->customer->id,
        'listing_id' => $this->service->id,
        'store_id' => $this->store->id,
        'booking_date' => '2026-10-10',
        'start_time' => '10:00:00',
        'total_price' => 15000,
        'status' => 'pending',
    ]);
});

test('A. independent booking dispatch and B. named routes', function () {
    $notificationService = $this->mock(NotificationService::class, function (MockInterface $mock) {
        $mock->shouldReceive('sendToVendor')
             ->once()
             ->withArgs(function ($u, $data) {
                 return $u->id === $this->vendor->id 
                     && $data['type'] === 'service_booked'
                     && $data['action_url'] === route('business.bookings');
             });

        $mock->shouldReceive('sendToUser')
             ->once()
             ->withArgs(function ($u, $data) {
                 return $u->id === $this->customer->id 
                     && $data['type'] === 'service_booking_submitted'
                     && $data['action_url'] === route('user.dashboard');
             });
    });

    $event = new ServiceBooked($this->booking);

    $vendorListener = new NotifyVendorOfServiceBooking($notificationService);
    $vendorListener->handle($event);

    $customerListener = new NotifyCustomerOfServiceBooking($notificationService);
    $customerListener->handle($event);
});

test('C. retry contract is preserved', function () {
    $notificationService = app(NotificationService::class);
    
    $vendorListener = new NotifyVendorOfServiceBooking($notificationService);
    expect($vendorListener->tries)->toBe(3);
    expect($vendorListener->backoff)->toBe([30, 60]);

    $customerListener = new NotifyCustomerOfServiceBooking($notificationService);
    expect($customerListener->tries)->toBe(3);
    expect($customerListener->backoff)->toBe([30, 60]);
});

test('D. observer semantics natively prevent duplicate notifications without caching', function () {
    $notificationService = $this->mock(NotificationService::class, function (MockInterface $mock) {
        // A. Actual status transition sends exactly one notification
        $mock->shouldReceive('sendToUser')
             ->once()
             ->withArgs(function ($u, $data) {
                 return $data['type'] === 'service_booking_confirmed';
             });
    });

    $this->app->instance(NotificationService::class, $notificationService);

    // Initial transition to confirmed (this fires the notification)
    $this->booking->status = 'confirmed';
    $this->booking->save();

    // B. Saving repeatedly without changing status DOES NOT produce another notification
    $this->booking->notes = 'Some updated notes';
    $this->booking->save();

    // Even if someone explicitly updates status with the same value,
    // Laravel Eloquent detects it is not dirty, so wasChanged('status') is false.
    $this->booking->update(['status' => 'confirmed']);
    
    // If it fired again, the mock would throw an exception for exceeding ->once()
});

test('E. distinct transitions and cyclical transitions are legitimate', function () {
    $notificationService = $this->mock(NotificationService::class, function (MockInterface $mock) {
        // Should receive 1x confirmed, 1x in_progress, and another 1x confirmed
        $mock->shouldReceive('sendToUser')->times(3);
    });

    $this->app->instance(NotificationService::class, $notificationService);

    // Transition 1: pending -> confirmed
    $this->booking->status = 'confirmed';
    $this->booking->save();

    // Transition 2: confirmed -> in_progress (C. distinct transition)
    $this->booking->status = 'in_progress';
    $this->booking->save();

    // Transition 3: in_progress -> confirmed (D. legitimate later transition to previous status)
    // If a time-based cache lock existed, this valid transition would be incorrectly suppressed!
    $this->booking->status = 'confirmed';
    $this->booking->save();
});

test('F. partial failure isolation', function () {
    $event = new ServiceBooked($this->booking);

    $notificationService = $this->mock(NotificationService::class, function (MockInterface $mock) {
        $mock->shouldReceive('sendToVendor')->once()->andReturnNull();
        $mock->shouldReceive('sendToUser')->once()->andThrow(new \Exception('Customer delivery failed'));
    });

    // Vendor delivery succeeds
    $vendorListener = new NotifyVendorOfServiceBooking($notificationService);
    $vendorListener->handle($event);

    // Customer delivery fails
    $customerListener = new NotifyCustomerOfServiceBooking($notificationService);
    
    try {
        $customerListener->handle($event);
    } catch (\Exception $e) {
        expect($e->getMessage())->toBe('Customer delivery failed');
    }

    // By having two independent objects, the queue retrying `NotifyCustomerOfServiceBooking`
    // inherently does not invoke `NotifyVendorOfServiceBooking`, proving isolation.
});

test('G. permanent failure logging', function () {
    Log::shouldReceive('critical')
        ->twice()
        ->withArgs(function ($message, $context) {
            return str_contains($message, 'failed permanently') 
                && isset($context['booking_id'])
                && isset($context['exception']);
        });

    $notificationService = app(NotificationService::class);
    $event = new ServiceBooked($this->booking);
    $exception = new \Exception('Test failure');

    $vendorListener = new NotifyVendorOfServiceBooking($notificationService);
    $vendorListener->failed($event, $exception);

    $customerListener = new NotifyCustomerOfServiceBooking($notificationService);
    $customerListener->failed($event, $exception);
});
