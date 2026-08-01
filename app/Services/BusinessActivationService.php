<?php

namespace App\Services;

use App\Models\User;
use App\Constants\CapabilityName;
use Illuminate\Support\Facades\Log;
use Exception;

class BusinessActivationService
{
    protected CapabilityService $capabilityService;
    protected WorkspaceTransitionService $transitionService;

    public function __construct(CapabilityService $capabilityService, WorkspaceTransitionService $transitionService)
    {
        $this->capabilityService = $capabilityService;
        $this->transitionService = $transitionService;
    }

    /**
     * Activate the Business Workspace for a user.
     * This is the single public entry point for business activation orchestration.
     * 
     * Note: Returning a formal ActivationResult value object is deferred to a future 
     * sprint to avoid out-of-scope modifications to calling UI components.
     *
     * @param User $user
     * @return bool
     */
    public function activate(User $user): bool
    {
        try {
            $this->validate($user);
            $this->grantBusinessCapability($user);
            $this->initializeBusiness($user);
            $this->transitionWorkspace();
            $this->audit($user);

            return true;
        } catch (Exception $e) {
            Log::error("Exception during business activation for user {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate activation preconditions.
     */
    private function validate(User $user): void
    {
        // Currently no complex pre-validation exists for self-service activation.
        // Future vetting rules (e.g. profile completeness) belong here.
        if (!$user) {
            throw new Exception("Invalid user provided for business activation.");
        }
    }

    /**
     * Safely and idempotently grant the business capability.
     */
    private function grantBusinessCapability(User $user): void
    {
        if ($user->hasCapability(CapabilityName::BUSINESS)) {
            return;
        }

        $granted = $this->capabilityService->grant(
            $user, 
            CapabilityName::BUSINESS, 
            null, 
            'Self-service business activation'
        );

        if (!$granted) {
            throw new Exception("Failed to grant business capability for user {$user->id}.");
        }
    }

    /**
     * Extension point for future business entity initialization.
     */
    private function initializeBusiness(User $user): void
    {
        // Sprint 6.8.1: Do NOT automatically create Store, Vendor Profile, or Business Profile.
        // The business workspace remains an empty state for the user to onboard organically.
    }

    /**
     * Transition the active session to the business workspace.
     */
    private function transitionWorkspace(): void
    {
        $this->transitionService->transition(CapabilityName::BUSINESS);
    }

    /**
     * Perform any post-activation orchestration auditing.
     */
    private function audit(User $user): void
    {
        // Capability Service already logs the grant to capability_audit_logs.
        // Future orchestration-level auditing (e.g. tracking activation funnels) belongs here.
        Log::info("Business Workspace activated successfully for user {$user->id}");
    }
}
