<?php

namespace App\Services;

use App\Models\Store;

class BusinessProfileService
{
    /**
     * Calculate the profile completion percentage for a given store.
     */
    public function calculateCompletion(Store $store): int
    {
        $score = 0;

        // 1. Core Identity (Total: 25%)
        // Business Name (5%)
        if (!empty($store->name)) {
            $score += 5;
        }
        // Business Logo (10%)
        if (!empty($store->logo_path)) {
            $score += 10;
        }
        // Business Category (5%)
        if ($store->category_id || !empty($store->specializations)) {
            $score += 5;
        }
        // Business Type (5%)
        if (!empty($store->business_types) && is_array($store->business_types) && count($store->business_types) > 0) {
            $score += 5;
        }

        // 2. Contact Details (Total: 20%)
        // Primary Phone (10%)
        if (!empty($store->contact)) {
            $score += 10;
        }
        // Preferred Contact Method (5%)
        if (!empty($store->preferred_contact_method)) {
            $score += 5;
        }
        // At least one contact option: whatsapp_number, email, secondary_phone (5%)
        if (!empty($store->whatsapp_number) || !empty($store->email) || !empty($store->secondary_phone)) {
            $score += 5;
        }

        // 3. Location Details (Total: 20%)
        // State (10%)
        if (!empty($store->state)) {
            $score += 10;
        }
        // LGA (5%)
        if (!empty($store->lga)) {
            $score += 5;
        }
        // Street Address (5%)
        if (!empty($store->street_address)) {
            $score += 5;
        }

        // 4. Operations & Flags (Total: 15%)
        // Operating Hours / Days (5%)
        if (!empty($store->operating_hours) && is_array($store->operating_hours) && count($store->operating_hours) > 0) {
            $score += 5;
        }
        // Service Radius (5%)
        if (!empty($store->service_radius)) {
            $score += 5;
        }
        // Operating Flags (5%)
        if (!empty($store->operating_flags) && is_array($store->operating_flags) && count($store->operating_flags) > 0) {
            $score += 5;
        }

        // 5. Business Story (Total: 10%)
        // About Business (5%)
        if (!empty($store->about_business) || !empty($store->bio)) {
            $score += 5;
        }
        // Experience (5%)
        if ($store->experience_years !== null && $store->experience_years >= 0) {
            $score += 5;
        }

        // 6. Service Coverage (Total: 10%)
        // Service Coverage Areas (10%)
        if (!empty($store->service_coverage) && is_array($store->service_coverage) && count($store->service_coverage) > 0) {
            $score += 10;
        }

        return min(100, max(0, $score));
    }
}
