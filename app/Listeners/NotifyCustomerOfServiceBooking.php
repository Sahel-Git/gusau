<?php

namespace App\Listeners;

use App\Events\ServiceBooked;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyCustomerOfServiceBooking implements ShouldQueue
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
        $customer = $booking->user;

        $this->notificationService->sendToUser($customer, [
            'title'       => 'Service Booking Submitted',
            'message'     => 'Your booking for "' . $booking->listing->title . '" has been submitted and is awaiting vendor confirmation.',
            'action_text' => 'View Dashboard',
            'action_url'  => route('user.dashboard'),
            'type'        => 'service_booking_submitted',
            'category'    => 'service',
            'priority'    => 'normal',
        ]);
    }

    public function failed(ServiceBooked $event, \Throwable $exception): void
    {
        Log::critical('NotifyCustomerOfServiceBooking failed permanently', [
            'booking_id'  => $event->booking->id,
            'customer_id' => $event->booking->user_id,
            'exception'   => $exception->getMessage(),
        ]);
    }
}
