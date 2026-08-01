<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Fired whenever a capability is revoked from a member.
Carries only data — zero business logic.
Listeners handle access removal, notifications, etc.
Blueprint Reference
Phase 4 — Section 21 (Event Order Contract)
----------------------------------
*/

namespace App\Events;

use App\Models\Capability;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CapabilityRevoked
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param User       $member     The member losing the capability.
     * @param Capability $capability The capability being revoked.
     */
    public function __construct(
        public readonly User $member,
        public readonly Capability $capability,
    ) {}
}
