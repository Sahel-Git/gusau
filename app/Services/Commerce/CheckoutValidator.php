<?php

namespace App\Services\Commerce;

use App\Models\Listing;
use App\Models\User;

class CheckoutValidator
{
    private CartValidator $cartValidator;

    public function __construct(CartValidator $cartValidator)
    {
        $this->cartValidator = $cartValidator;
    }

    /**
     * Full Cart Re-Validation before Payment Initialization.
     * Calculates the exact price dynamically from the DB.
     *
     * @param User $user
     * @param array $cart
     * @return array
     */
    public function validatePrePayment(User $user, array $cart): array
    {
        if (empty($cart)) {
            return $this->response(false, 'Cart is empty.', 'CART_EMPTY', 0);
        }

        $total = 0;

        foreach ($cart as $storeId => $store) {
            foreach ($store['items'] as $listingId => $item) {
                // Re-validate logic using CartValidator
                $validation = $this->cartValidator->validateAdd($user, $listingId, $item['quantity']);

                if (!$validation['valid']) {
                    return $this->response(
                        false, 
                        "Item validation failed: " . $validation['message'], 
                        $validation['code'], 
                        0
                    );
                }

                $listing = Listing::find($listingId);
                $total += $listing->price * $item['quantity'];
            }
        }

        if ($total <= 0) {
            return $this->response(false, 'Invalid cart total amount.', 'INVALID_TOTAL', 0);
        }

        return $this->response(true, 'Checkout is valid to proceed.', 'VALID', $total);
    }

    /**
     * Final Stock Re-Check After Payment Verification.
     * Prevents race conditions right before Order Fulfillment.
     *
     * @param array $cart
     * @return array
     */
    public function validatePostPaymentStock(array $cart): array
    {
        foreach ($cart as $storeId => $store) {
            foreach ($store['items'] as $listingId => $item) {
                $listing = Listing::find($listingId);
                
                if (!$listing) {
                    return $this->response(false, 'A product no longer exists.', 'LISTING_NOT_FOUND', 0);
                }

                if ($listing->stock === null || $listing->stock < $item['quantity']) {
                    return $this->response(
                        false, 
                        "Out of stock race-condition detected for " . $listing->title, 
                        'RACE_CONDITION_STOCK', 
                        0
                    );
                }
            }
        }

        return $this->response(true, 'Stock verified successfully.', 'VALID', 0);
    }

    /**
     * Format standardized response.
     *
     * @param bool $valid
     * @param string $message
     * @param string $code
     * @param float $calculatedTotal
     * @return array
     */
    private function response(bool $valid, string $message, string $code, float $calculatedTotal): array
    {
        return [
            'valid' => $valid,
            'message' => $message,
            'code' => $code,
            'calculated_total' => $calculatedTotal,
        ];
    }
}
