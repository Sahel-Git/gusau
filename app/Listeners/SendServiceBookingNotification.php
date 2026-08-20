<?php

namespace App\Listeners;

use App\Events\ServiceBooked;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendServiceBookingNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Seconds to wait before retrying after a failure.
     */
    public array $backoff = [30, 60];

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
        $booking  = $event->booking;
        $vendor   = $booking->store->user;
        $customer = $booking->user;

        // Notify Vendor
        $this->notificationService->sendToVendor($vendor, [
            'title'       => 'New Service Booking',
            'message'     => 'You have a new service booking for "' . $booking->listing->title . '".',
            'action_text' => 'View Booking',
            'action_url'  => route('vendor.bookings'),
            'type'        => 'service_booked',
            'category'    => 'service',
            'priority'    => 'high',
        ]);

        // Notify Customer — initial booking confirmation
        // Previously absent: the customer received no acknowledgement when
        // they submitted a service booking.
        $this->notificationService->sendToUser($customer, [
            'title'       => 'Service Booking Submitted',
            'message'     => 'Your booking for "' . $booking->listing->title . '" has been submitted and is awaiting vendor confirmation.',
            'action_text' => 'View Dashboard',
            'action_url'  => url('/user/dashboard'),
            'type'        => 'service_booking_submitted',
            'category'    => 'service',
            'priority'    => 'normal',
        ]);
    }

    /**
     * Handle a job failure after all retries are exhausted.
     */
    public function failed(ServiceBooked $event, \Throwable $exception): void
    {
        Log::critical('SendServiceBookingNotification failed permanently', [
            'booking_id' => $event->booking->id,
            'user_id'    => $event->booking->user_id,
            'exception'  => $exception->getMessage(),
        ]);
    }
}
