<?php

namespace App\Services;

use App\Models\Store;

class BusinessTrustService
{
    /**
     * Calculate and return the trust state of a store.
     */
    public function getTrustState(Store $store): array
    {
        $levels = [];
        $completedRequirements = [];
        $missingRequirements = [];
        $availableFeatures = [];
        $lockedFeatures = [];

        // Level 1: Business Activated
        $level1Completed = !empty($store->id);
        if ($level1Completed) {
            $completedRequirements[] = 'Store workspace created';
            $availableFeatures[] = 'Basic Business Dashboard access';
            $availableFeatures[] = 'Draft listings creation';
        } else {
            $missingRequirements[] = 'Create Store Profile';
            $lockedFeatures[] = 'Basic Business Dashboard access';
            $lockedFeatures[] = 'Draft listings creation';
        }
        
        $levels[1] = [
            'name' => 'Business Activated',
            'status' => $level1Completed ? 'completed' : 'pending',
            'badge' => 'Business Activated',
            'progress' => $level1Completed ? 100 : 0,
        ];

        // Level 2: Identity Verified
        // Automatic based on profile completion = 100% and phone contact
        $profileScore = $store->profile_completion ?? 0;
        $hasPhone = !empty($store->contact);
        $level2Completed = $profileScore >= 100 && $hasPhone;
        
        if ($level2Completed) {
            $completedRequirements[] = 'Store profile 100% completed';
            $completedRequirements[] = 'Primary phone contact verified';
            $availableFeatures[] = 'Publish Products and Services';
            $availableFeatures[] = 'Receive & respond to Quote requests';
            $availableFeatures[] = 'Trusted Seller badge in search results';
            $availableFeatures[] = 'Priority listing search placement';
        } else {
            if ($profileScore < 100) {
                $missingRequirements[] = "Complete Store Profile (Current: {$profileScore}%)";
            } else {
                $completedRequirements[] = 'Store profile 100% completed';
            }
            if (!$hasPhone) {
                $missingRequirements[] = 'Provide primary phone contact';
            } else {
                $completedRequirements[] = 'Primary phone contact verified';
            }
            $lockedFeatures[] = 'Publish Products and Services';
            $lockedFeatures[] = 'Receive & respond to Quote requests';
            $lockedFeatures[] = 'Trusted Seller badge in search results';
            $lockedFeatures[] = 'Priority listing search placement';
        }

        // Sub-progress for Level 2: combination of profile completion and phone
        $level2Progress = (int)(($profileScore * 0.8) + ($hasPhone ? 20 : 0));
        $levels[2] = [
            'name' => 'Identity Verified',
            'status' => $level2Completed ? 'completed' : ($level1Completed ? 'ready' : 'locked'),
            'badge' => 'Identity Verified',
            'progress' => $level2Completed ? 100 : $level2Progress,
        ];

        // Level 3: Registered Business
        $regStatus = $store->business_reg_status ?? 'unverified'; // unverified, pending, verified, rejected
        $level3Completed = $regStatus === 'verified';
        
        if ($level3Completed) {
            $completedRequirements[] = 'Business registration documents verified';
            $availableFeatures[] = 'Maximum Trust score and organic search boost';
            $availableFeatures[] = 'Corporate Trust badge';
        } else {
            if ($regStatus === 'pending') {
                $completedRequirements[] = 'Registration documents submitted (Pending Admin Review)';
                $missingRequirements[] = 'Await administrator approval for registration';
            } else {
                $missingRequirements[] = 'Upload optional business registration document (CAC/Cooperative/Association/Permit)';
            }
            $lockedFeatures[] = 'Maximum Trust score and organic search boost';
            $lockedFeatures[] = 'Corporate Trust badge';
        }

        $level3Progress = 0;
        if ($regStatus === 'verified') {
            $level3Progress = 100;
        } elseif ($regStatus === 'pending') {
            $level3Progress = 50;
        }

        $levels[3] = [
            'name' => 'Registered Business',
            'status' => $level3Completed ? 'completed' : ($level2Completed ? ($regStatus === 'pending' ? 'pending_review' : ($regStatus === 'rejected' ? 'rejected' : 'ready')) : 'locked'),
            'badge' => 'Registered Business',
            'progress' => $level3Progress,
        ];

        // Level 4: Location Verified
        $locationStatus = $store->location_status ?? 'unverified'; // unverified, pending, verified, rejected
        $level4Completed = $locationStatus === 'verified';
        
        if ($level4Completed) {
            $completedRequirements[] = "Location verified via " . ucfirst($store->location_verification_method);
            $availableFeatures[] = 'Escrow checkout eligibility';
            $availableFeatures[] = 'Direct Buyer checkout';
            $availableFeatures[] = 'Premium Verified Seller badge';
        } else {
            if ($locationStatus === 'pending') {
                $completedRequirements[] = "Location proof submitted via " . ucfirst($store->location_verification_method) . " (Pending Admin Review)";
                $missingRequirements[] = 'Await administrator approval for location';
            } else {
                $missingRequirements[] = 'Verify physical store location (WhatsApp live location or utility bill)';
            }
            $lockedFeatures[] = 'Escrow checkout eligibility';
            $lockedFeatures[] = 'Direct Buyer checkout';
            $lockedFeatures[] = 'Premium Verified Seller badge';
        }

        $level4Progress = 0;
        if ($locationStatus === 'verified') {
            $level4Progress = 100;
        } elseif ($locationStatus === 'pending') {
            $level4Progress = 50;
        }

        $levels[4] = [
            'name' => 'Location Verified',
            'status' => $level4Completed ? 'completed' : ($level3Completed ? ($locationStatus === 'pending' ? 'pending_review' : ($locationStatus === 'rejected' ? 'rejected' : 'ready')) : 'locked'),
            'badge' => 'Location Verified',
            'progress' => $level4Progress,
        ];

        // Calculate weighted overall progress percentage
        // Level 1 = 25%, Level 2 = 25%, Level 3 = 25%, Level 4 = 25%
        $overallPercentage = 0.0;
        $overallPercentage += ($levels[1]['progress'] / 100) * 25;
        $overallPercentage += ($levels[2]['progress'] / 100) * 25;
        $overallPercentage += ($levels[3]['progress'] / 100) * 25;
        $overallPercentage += ($levels[4]['progress'] / 100) * 25;
        $overallPercentage = (int)round($overallPercentage);

        // Determine current trust level achieved (1, 2, 3, 4)
        $currentLevel = 0;
        for ($i = 4; $i >= 1; $i--) {
            if ($levels[$i]['status'] === 'completed') {
                $currentLevel = $i;
                break;
            }
        }

        // Determine next recommended step
        $nextStep = null;
        if ($currentLevel === 0) {
            $nextStep = [
                'level' => 1,
                'action' => 'Set up your Store Profile',
                'description' => 'Complete your basic business information to activate your store workspace.',
                'route' => 'business.store',
            ];
        } elseif ($currentLevel === 1) {
            $nextStep = [
                'level' => 2,
                'action' => 'Complete profile details to 100%',
                'description' => 'Ensure all contact, location, and operating hours fields are completed in the wizard.',
                'route' => 'business.store',
            ];
        } elseif ($currentLevel === 2) {
            $nextStep = [
                'level' => 3,
                'action' => 'Submit registration certificate',
                'description' => 'Provide an optional CAC or trade registration document to upgrade to a Registered Business.',
                'route' => 'business.verification',
            ];
        } elseif ($currentLevel === 3) {
            $nextStep = [
                'level' => 4,
                'action' => 'Submit location verification',
                'description' => 'Submit WhatsApp live location or an address document to verify your location.',
                'route' => 'business.verification',
            ];
        }

        // Collect completed badges (highest first)
        $activeBadges = [];
        for ($i = 4; $i >= 1; $i--) {
            if ($levels[$i]['status'] === 'completed') {
                $activeBadges[] = [
                    'level' => $i,
                    'badge' => $levels[$i]['badge']
                ];
            }
        }
        // Limit to at most two highest badges to avoid clutter
        $activeBadges = array_slice($activeBadges, 0, 2);

        return [
            'levels' => $levels,
            'current_level' => $currentLevel,
            'percentage' => $overallPercentage,
            'completed_requirements' => $completedRequirements,
            'missing_requirements' => $missingRequirements,
            'available_features' => $availableFeatures,
            'locked_features' => $lockedFeatures,
            'next_step' => $nextStep,
            'active_badges' => $activeBadges,
        ];
    }
}
