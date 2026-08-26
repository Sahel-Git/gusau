<?php

namespace App\Listeners;

use App\Events\ServiceBooked;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyVendorOfServiceBooking implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;
    public array $backoff = [30, 60];

    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function handle(ServiceBooked $event): void
    {
        $booking = $event->booking;

        // OPT-4 (Sprint 8.5-G): Batch-load all relationships the listener needs
        // into one round-trip instead of 3 separate lazy-load queries.
        // SerializesModels re-hydrates $booking fresh from DB when the job runs,
        // so relationships must be loaded here inside handle() — not pre-loaded
        // before dispatch (they would not survive serialization).
        // loadMissing() is used defensively: safe if relationships were already
        // loaded, and won't issue duplicate queries in tests that pre-populate them.
        $booking->loadMissing(['store.user', 'listing']);

        $vendor = $booking->store->user;

        $this->notificationService->sendToVendor($vendor, [
            'title'       => 'New Service Booking',
            'message'     => 'You have a new service booking for "' . $booking->listing->title . '".',
            'action_text' => 'View Booking',
            'action_url'  => route('business.bookings'),
            'type'        => 'service_booked',
            'category'    => 'service',
            'priority'    => 'high',
        ]);
    }

    public function failed(ServiceBooked $event, \Throwable $exception): void
    {
        Log::critical('NotifyVendorOfServiceBooking failed permanently', [
            'booking_id' => $event->booking->id,
            'vendor_id'  => $event->booking->store->user_id,
            'exception'  => $exception->getMessage(),
        ]);
    }
}
