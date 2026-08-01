<?php

namespace App\Services;

use App\Models\User;

class TrustScoreService
{
    /**
     * Request lifecycle cache to prevent redundant database/computation during loops.
     */
    protected array $runtimeCache = [];

    /**
     * Adjust a vendor's trust score and manage their flagged status.
     *
     * @param User $vendor
     * @param int $amount Positive or negative adjustment
     * @param string $reason The reason for this adjustment for logging
     */
    public function updateScore(User $vendor, int $amount, string $reason): void
    {
        if (!$vendor->isVendor()) {
            return;
        }

        $oldScore = $vendor->trust_score ?? 100;
        
        // Ensure bounds between 0 and 100
        $newScore = max(0, min(100, $oldScore + $amount));
        $vendor->trust_score = $newScore;

        // Evaluate Flagging threshold
        $flagStatusChanged = false;
        if ($newScore < 40 && !$vendor->is_flagged) {
            $vendor->is_flagged = true;
            $flagStatusChanged = 'flagged';
        } elseif ($newScore >= 50 && $vendor->is_flagged) {
            $vendor->is_flagged = false;
            $flagStatusChanged = 'unflagged';
        }

        $vendor->save();

        if (function_exists('activity_log')) {
            if ($amount < 0) {
                activity_log('Vendor trust score reduced', "Vendor {$vendor->name} (ID: {$vendor->id}) trust score reduced by {$amount}. New Score: {$newScore}. Reason: {$reason}");
            } elseif ($amount > 0) {
                activity_log('Vendor trust score increased', "Vendor {$vendor->name} (ID: {$vendor->id}) trust score increased by {$amount}. New Score: {$newScore}. Reason: {$reason}");
            }

            if ($flagStatusChanged === 'flagged') {
                activity_log('Vendor flagged', "Vendor {$vendor->name} (ID: {$vendor->id}) flagged due to low trust score ({$newScore}).");
            } elseif ($flagStatusChanged === 'unflagged') {
                activity_log('Vendor unflagged', "Vendor {$vendor->name} (ID: {$vendor->id}) unflagged due to improved trust score ({$newScore}).");
            }
        }

        // Clear runtime cache for this vendor
        unset($this->runtimeCache[$vendor->id]);
    }

    /**
     * Get the complete Marketplace Trust Profile for a vendor.
     * This method resolves all trust information and caches it per request.
     */
    public function getTrustProfile(User $vendor): array
    {
        if (isset($this->runtimeCache[$vendor->id])) {
            return $this->runtimeCache[$vendor->id];
        }

        // Eager load store if not loaded to prevent N+1
        if (!$vendor->relationLoaded('store')) {
            $vendor->load('store');
        }

        $store = $vendor->store;
        $score = $vendor->trust_score ?? 100;

        $badges = $this->resolveBadges($vendor, $store, $score);
        $trustLevel = count($badges) > 0 ? $badges[0]['label'] : 'Pending Activation';
        $profileCompletion = $this->calculateProfileCompletion($store);
        $yearsInBusiness = $this->calculateYearsInBusiness($vendor, $store);
        $memberSince = $vendor->created_at ? $vendor->created_at->format('Y') : date('Y');

        $profile = [
            'trust_score' => $score,
            'trust_level' => $trustLevel,
            'badges' => $badges,
            'profile_completion' => $profileCompletion,
            'years_in_business' => $yearsInBusiness,
            'member_since' => $memberSince,
            'response_rate' => 'Not available yet',
            'marketplace_priority' => $this->resolveMarketplacePriority($score),
            'is_flagged' => $vendor->is_flagged,
            'available_features' => $this->getAvailableFeatures($vendor, $store, $score),
            'locked_features' => $this->getLockedFeatures($vendor, $store, $score),
        ];

        $this->runtimeCache[$vendor->id] = $profile;

        return $profile;
    }

    protected function resolveBadges(User $vendor, $store, int $score): array
    {
        $badges = [];

        // Base badge for active vendors
        if ($vendor->status === 'active') {
            $badges[] = [
                'label' => 'Business Activated',
                'icon' => 'flux:icon.building-storefront',
                'colour' => 'blue',
                'priority' => 4,
                'tooltip' => 'Business account is active and verified',
                'unlocked_capability' => 'Marketplace Listing'
            ];
            $badges[] = [
                'label' => 'Identity Verified',
                'icon' => 'flux:icon.user',
                'colour' => 'indigo',
                'priority' => 3,
                'tooltip' => 'Vendor identity has been confirmed',
                'unlocked_capability' => 'Receive Payments'
            ];
        }

        if ($store && $store->is_verified) {
            $badges[] = [
                'label' => 'Registered Business',
                'icon' => 'flux:icon.briefcase',
                'colour' => 'emerald',
                'priority' => 2,
                'tooltip' => 'Corporate registration documents verified',
                'unlocked_capability' => 'Corporate Orders'
            ];
            
            // Location verification is indicated by trust score and store verification
            if ($score >= 80) {
                $badges[] = [
                    'label' => 'Location Verified',
                    'icon' => 'flux:icon.map-pin',
                    'colour' => 'teal',
                    'priority' => 1,
                    'tooltip' => 'Physical operating address verified',
                    'unlocked_capability' => 'Premium Ranking'
                ];
            }
        }

        // Sort by priority (1 is highest)
        usort($badges, fn($a, $b) => $a['priority'] <=> $b['priority']);

        return $badges;
    }

    protected function calculateProfileCompletion($store): int
    {
        if (!$store) {
            return 0;
        }

        $fields = ['name', 'bio', 'logo_path', 'cover_path', 'city', 'state'];
        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($store->$field)) {
                $filled++;
            }
        }

        return (int)(($filled / count($fields)) * 100);
    }

    protected function calculateYearsInBusiness(User $vendor, $store): int
    {
        $baseDate = $store && $store->created_at ? $store->created_at : ($vendor->created_at ?? now());
        $years = (int) $baseDate->diffInYears(now());
        
        return max(1, $years);
    }

    protected function resolveMarketplacePriority(int $score): string
    {
        if ($score >= 90) return 'Premium';
        if ($score >= 70) return 'High';
        if ($score >= 50) return 'Standard';
        return 'Low';
    }

    protected function getAvailableFeatures(User $vendor, $store, int $score): array
    {
        $features = ['Standard Listings', 'Basic Analytics'];
        if ($vendor->status === 'active') {
            $features[] = 'Receive Payments';
        }
        if ($store && $store->is_verified) {
            $features[] = 'Corporate Orders';
            if ($score >= 80) {
                $features[] = 'Premium Ranking';
                $features[] = 'Escrow Eligibility';
            }
        }
        return $features;
    }

    protected function getLockedFeatures(User $vendor, $store, int $score): array
    {
        $locked = [];
        if (!$store || !$store->is_verified) {
            $locked[] = 'Corporate Orders';
        }
        if ($score < 80) {
            $locked[] = 'Premium Ranking';
            $locked[] = 'Escrow Eligibility';
            $locked[] = 'Featured Placement';
        }
        if ($score < 90) {
            $locked[] = 'Government Contracts';
            $locked[] = 'Institutional Procurement';
        }
        return $locked;
    }

    // --- Helper Methods to access specific profile data easily in views ---

    public function getTrustScore(User $vendor): int
    {
        return $this->getTrustProfile($vendor)['trust_score'];
    }

    public function getTrustLevel(User $vendor): string
    {
        return $this->getTrustProfile($vendor)['trust_level'];
    }

    public function getBadges(User $vendor): array
    {
        return $this->getTrustProfile($vendor)['badges'];
    }

    public function getProfileCompletion(User $vendor): int
    {
        return $this->getTrustProfile($vendor)['profile_completion'];
    }

    public function getYearsInBusiness(User $vendor): int
    {
        return $this->getTrustProfile($vendor)['years_in_business'];
    }

    public function getMemberSince(User $vendor): string
    {
        return $this->getTrustProfile($vendor)['member_since'];
    }

    public function getResponseRate(User $vendor): string
    {
        return $this->getTrustProfile($vendor)['response_rate'];
    }
}
