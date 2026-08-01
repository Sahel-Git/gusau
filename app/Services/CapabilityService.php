<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Centralises all capability assignment, revocation, and audit logic.
The singular authority for capability state changes.
No controller or command may write to member_capabilities directly.
Blueprint Reference
Phase 4 — Sections 6, 18, 23
Rollback
Deactivate capability_system_enabled flag.
----------------------------------
*/

namespace App\Services;

use App\Models\User;
use App\Models\Capability;
use App\Models\CapabilityAuditLog;
use App\Events\CapabilityGranted;
use App\Events\CapabilityRevoked;
use Illuminate\Support\Facades\Log;

class CapabilityService
{
    /**
     * Grant a capability to a member.
     *
     * This operation is idempotent — calling it multiple times is safe.
     * Uses firstOrCreate to prevent duplicate member_capabilities rows.
     *
     * @param User   $member
     * @param string $capabilityName  Must be lowercase snake_case (e.g. 'business').
     * @param User|null $grantedBy    Admin who approved. Null for system/sync operations.
     * @param string|null $reason
     * @return bool
     */
    public function grant(User $member, string $capabilityName, ?User $grantedBy = null, ?string $reason = null): bool
    {
        $capability = Capability::where('name', $capabilityName)
            ->where('is_active', true)
            ->first();

        if (!$capability) {
            Log::warning("SETP CapabilityService: Attempted to grant unknown capability '{$capabilityName}' to user {$member->id}.");
            return false;
        }

        $existed = $member->capabilities()->where('capability_id', $capability->id)->exists();

        $member->capabilities()->syncWithoutDetaching([
            $capability->id => [
                'is_active'  => true,
                'granted_at' => now(),
                'granted_by' => $grantedBy?->id,
            ],
        ]);

        // Audit log
        $this->log($member, $grantedBy, $capabilityName, $capability->version, 'granted', $existed ? 'active' : 'none', 'active', $reason);

        // Bust cache immediately so the member's next request reflects the new state
        $member->bustCapabilityCache();

        // Dispatch event (listeners handle notifications, workspace unlocks, etc.)
        event(new CapabilityGranted($member, $capability));

        return true;
    }

    /**
     * Revoke a capability from a member.
     *
     * @param User   $member
     * @param string $capabilityName
     * @param User|null $revokedBy
     * @param string|null $reason
     * @return bool
     */
    public function revoke(User $member, string $capabilityName, ?User $revokedBy = null, ?string $reason = null): bool
    {
        $capability = Capability::where('name', $capabilityName)->first();

        if (!$capability) {
            return false;
        }

        $member->capabilities()->updateExistingPivot($capability->id, ['is_active' => false]);

        $this->log($member, $revokedBy, $capabilityName, $capability->version, 'revoked', 'active', 'inactive', $reason);

        $member->bustCapabilityCache();

        event(new CapabilityRevoked($member, $capability));

        return true;
    }

    /**
     * Record a capability state change to the audit log.
     */
    protected function log(
        User $member,
        ?User $admin,
        string $capabilityName,
        string $version,
        string $action,
        string $oldState,
        string $newState,
        ?string $reason
    ): void {
        CapabilityAuditLog::create([
            'member_id'           => $member->id,
            'admin_id'            => $admin?->id,
            'capability_name'     => $capabilityName,
            'capability_version'  => $version,
            'action'              => $action,
            'old_state'           => $oldState,
            'new_state'           => $newState,
            'reason'              => $reason,
            'ip_address'          => request()?->ip(),
        ]);
    }
}
