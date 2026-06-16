<?php

namespace App\Services\Commerce;

use App\Models\Listing;
use App\Models\User;

class CartValidator
{
    /**
     * Validate adding an item to the cart.
     *
     * @param User|null $user
     * @param int $listingId
     * @param int $quantity
     * @return array
     */
    public function validateAdd(?User $user, int $listingId, int $quantity): array
    {
        $listing = Listing::with('store')->find($listingId);

        if (!$listing) {
            return $this->response(false, 'Product not found.', 'LISTING_NOT_FOUND');
        }

        if (!$listing->store) {
            return $this->response(false, 'Invalid store association.', 'STORE_INVALID');
        }

        if ($listing->status !== 'approved') {
            return $this->response(false, 'Product is no longer available.', 'LISTING_UNAVAILABLE');
        }

        if (!$listing->store->isActive()) {
            return $this->response(false, 'Store is currently inactive.', 'STORE_INACTIVE');
        }

        // HARD BLOCK SERVICES FROM CART
        if ($listing->type !== 'product') {
            return $this->response(false, 'Services cannot be added to the physical cart.', 'TYPE_MISMATCH');
        }

        // SELF-PURCHASE PROTECTION
        if ($user && $user->store && $user->store->id === $listing->store_id) {
            return $this->response(false, 'You cannot purchase your own products.', 'SELF_PURCHASE');
        }

        // STOCK VALIDATION
        if ($listing->stock === null || $listing->stock < $quantity) {
            return $this->response(false, 'Insufficient stock available for this product.', 'INSUFFICIENT_STOCK');
        }

        return $this->response(true, 'Valid to add to cart.', 'VALID');
    }

    /**
     * Sanitize cart array to remove invalid entries.
     * Reusable during page loads, checkout initialization, etc.
     *
     * @param array $cart
     * @return array Sanitized cart
     */
    public function sanitizeCart(array $cart): array
    {
        $sanitizedCart = [];

        foreach ($cart as $storeId => $store) {
            if (empty($store['items'])) {
                continue;
            }

            $validItems = [];
            foreach ($store['items'] as $listingId => $item) {
                $listing = Listing::with('store')->find($listingId);

                // Validation rules for retention in cart
                if (!$listing) {
                    continue; // Removed
                }
                
                if ($listing->type !== 'product' || 
                    $listing->status !== 'approved' || 
                    !$listing->store || 
                    !$listing->store->isActive() || 
                    $listing->stock === null || 
                    $listing->stock < $item['quantity']
                ) {
                    continue; // Condition failed, item removed
                }

                // If valid, keep it
                $validItems[$listingId] = $item;
            }

            if (!empty($validItems)) {
                $sanitizedCart[$storeId] = [
                    'store_name' => $store['store_name'] ?? $listing->store->name,
                    'items' => $validItems,
                ];
            }
        }

        return $sanitizedCart;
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
