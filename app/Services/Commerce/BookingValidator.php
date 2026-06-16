<?php

namespace App\Services\Commerce;

use App\Models\Listing;
use App\Models\User;
use App\Models\ServiceBooking;
use Carbon\Carbon;

class BookingValidator
{
    /**
     * Validate a service booking request.
     *
     * @param User $user
     * @param int $listingId
     * @param string $date
     * @return array
     */
    public function validateBooking(User $user, int $listingId, string $date): array
    {
        $listing = Listing::with('store')->find($listingId);

        if (!$listing) {
            return $this->response(false, 'Service not found.', 'LISTING_NOT_FOUND');
        }

        if (!$listing->store) {
            return $this->response(false, 'Invalid service provider.', 'STORE_INVALID');
        }

        // ENSURE ONLY SERVICES CAN BE BOOKED
        if ($listing->type !== 'service') {
            return $this->response(false, 'Products cannot be booked through the service scheduling system.', 'TYPE_MISMATCH');
        }

        if ($listing->status !== 'approved') {
            return $this->response(false, 'This service is currently unavailable.', 'LISTING_UNAVAILABLE');
        }

        if (!$listing->store->isActive()) {
            return $this->response(false, 'The service provider is currently inactive.', 'STORE_INACTIVE');
        }

        // PREVENT VENDOR SELF-BOOKING
        if ($user->store && $user->store->id === $listing->store_id) {
            return $this->response(false, 'You cannot book your own services.', 'SELF_BOOKING');
        }

        // VALIDATE DATE
        try {
            $bookingDate = Carbon::parse($date)->startOfDay();
            if ($bookingDate->isPast()) {
                return $this->response(false, 'Booking date cannot be in the past.', 'INVALID_DATE');
            }
        } catch (\Exception $e) {
            return $this->response(false, 'Invalid date format provided.', 'INVALID_DATE_FORMAT');
        }

        // DUPLICATE PENDING BOOKING PREVENTION
        $existingBooking = ServiceBooking::where('user_id', $user->id)
            ->where('listing_id', $listing->id)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingBooking) {
            return $this->response(false, 'You already have an active booking for this service on the selected date.', 'DUPLICATE_BOOKING');
        }

        return $this->response(true, 'Booking is valid.', 'VALID');
    }

    /**
     * Format standardized response.
     *
     * @param bool $valid
     * @param string $message
     * @param string $code
     * @return array
     */
    private function response(bool $valid, string $message, string $code): array
    {
        return [
            'valid' => $valid,
            'message' => $message,
            'code' => $code,
        ];
    }
}
