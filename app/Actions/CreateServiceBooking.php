<?php

namespace App\Actions;

use App\Models\Listing;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\Commerce\BookingValidator;

class CreateServiceBooking
{
    private BookingValidator $bookingValidator;

    public function __construct(BookingValidator $bookingValidator)
    {
        $this->bookingValidator = $bookingValidator;
    }

    /**
     * Handle the service booking creation securely.
     */
    public function execute(User $buyer, int $listingId, string $date, ?string $time = null, ?string $notes = null): ServiceBooking
    {
        // 1. Use centralized validation
        $validation = $this->bookingValidator->validateBooking($buyer, $listingId, $date);

        if (!$validation['valid']) {
            throw ValidationException::withMessages(['listing' => $validation['message']]);
        }

        $listing = Listing::findOrFail($listingId);

        // 2. Database Transaction
        return DB::transaction(function () use ($buyer, $listing, $date, $time, $notes) {
            // Create Service Booking
            $booking = ServiceBooking::create([
                'user_id' => $buyer->id,
                'listing_id' => $listing->id,
                'store_id' => $listing->store_id,
                'booking_date' => $date,
                'start_time' => $time,
                'total_price' => $listing->price,
                'status' => 'pending',
                'notes' => $notes ? strip_tags(trim($notes)) : null, // Sanitize notes
            ]);

            // Dispatch Event
            \App\Events\ServiceBooked::dispatch($booking);

            // Audit Logging
            \App\Services\AuditLogger::log(
                action: 'ServiceBookingCreated',
                target: "ServiceBooking:{$booking->id}",
                context: ['price' => $booking->total_price, 'listing_id' => $listing->id]
            );

            return $booking;
        });
    }
}
