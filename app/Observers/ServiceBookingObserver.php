<?php

namespace App\Observers;

use App\Models\ServiceBooking;
use App\Services\NotificationService;
use App\Services\AuditLogger;

class ServiceBookingObserver
{
    /**
     * Handle the ServiceBooking "updated" event.
     */
    public function updated(ServiceBooking $booking): void
    {
        if ($booking->wasChanged('status')) {
            $notificationService = app(NotificationService::class);
            $customer = $booking->user;

            $statusMessages = [
                'confirmed' => 'Your service booking has been confirmed by the vendor.',
                'in_progress' => 'Your service booking is now in progress.',
                'completed' => 'Your service booking has been marked as completed.',
                'cancelled' => 'Your service booking has been cancelled.',
            ];

            if (isset($statusMessages[$booking->status]) && $customer) {
                $notificationService->sendToUser($customer, [
                    'title' => 'Service Booking Update',
                    'message' => $statusMessages[$booking->status],
                    'action_text' => 'View Dashboard',
                    'action_url' => url('/user/dashboard'), // Debt: user.bookings route doesn't exist
                    'type' => 'service_booking_' . $booking->status,
                    'category' => 'service',
                    'priority' => 'normal'
                ]);

                AuditLogger::log(
                    action: 'ServiceBookingStatusUpdated',
                    target: "ServiceBooking:{$booking->id}",
                    context: ['status' => $booking->status]
                );
            }
        }
    }
}
