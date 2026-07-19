<?php

namespace App\Services;

use App\Models\Listing;
use Illuminate\Support\Facades\Session;

class ComparisonService
{
    private const SESSION_KEY = 'buyer_comparison_tray';
    private const MAX_ITEMS = 4;

    /**
     * Get the current comparison tray listings.
     */
    public function getListings()
    {
        $ids = Session::get(self::SESSION_KEY, []);
        if (empty($ids)) {
            return collect();
        }

        // Return listings preserving the order of addition, eager loading dependencies
        return Listing::whereIn('id', $ids)
            ->with(['store', 'category'])
            ->get()
            ->sortBy(function ($listing) use ($ids) {
                return array_search($listing->id, $ids);
            })->values();
    }

    /**
     * Attempt to add a listing to the comparison tray.
     * Returns an array with ['success' => bool, 'message' => string]
     */
    public function add(Listing $listing): array
    {
        $ids = Session::get(self::SESSION_KEY, []);

        if (in_array($listing->id, $ids)) {
            return ['success' => false, 'message' => 'Listing is already in your comparison tray.'];
        }

        if (count($ids) >= self::MAX_ITEMS) {
            return ['success' => false, 'message' => 'You can only compare up to ' . self::MAX_ITEMS . ' items at a time.'];
        }

        // If tray is not empty, enforce strict matching rules
        if (!empty($ids)) {
            $reference = Listing::select('id', 'category_id', 'type')->find($ids[0]);
            
            if ($reference) {
                if ($listing->type !== $reference->type) {
                    return ['success' => false, 'message' => 'You can only compare items of the same type (e.g. Products with Products).'];
                }

                if ($listing->category_id !== $reference->category_id) {
                    return ['success' => false, 'message' => 'You can only compare items within the same category.'];
                }
            }
        }

        $ids[] = $listing->id;
        Session::put(self::SESSION_KEY, $ids);

        return ['success' => true, 'message' => 'Added to comparison tray.'];
    }

    /**
     * Remove a listing from the comparison tray.
     */
    public function remove(int $listingId): void
    {
        $ids = Session::get(self::SESSION_KEY, []);
        $ids = array_values(array_filter($ids, fn($id) => $id !== $listingId));
        Session::put(self::SESSION_KEY, $ids);
    }

    /**
     * Clear the entire comparison tray.
     */
    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Check if a specific listing is in the comparison tray.
     */
    public function isComparing(int $listingId): bool
    {
        $ids = Session::get(self::SESSION_KEY, []);
        return in_array($listingId, $ids);
    }
}
