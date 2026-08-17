<?php

namespace App\Listeners;

use App\Events\ServiceBooked;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendServiceBookingNotification implements ShouldQueue
{
    protected $notificationService;

    /**
     * Create the event listener.
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     */
    public function handle(ServiceBooked $event): void
    {
        $booking = $event->booking;
        $vendor = $booking->store->user;

        // Notify Vendor
        $this->notificationService->sendToVendor($vendor, [
            'title' => 'New Service Booking',
            'message' => 'You have a new service booking for "' . $booking->listing->title . '".',
            'action_text' => 'View Booking',
            'action_url' => route('vendor.bookings'),
            'type' => 'service_booked',
            'category' => 'service',
            'priority' => 'high'
        ]);
    }
}
