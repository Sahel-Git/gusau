<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Fired whenever a Business (or any) capability is granted to a member.
Carries only data — zero business logic.
Listeners handle notifications, workspace unlocks, welcome messages, etc.
Blueprint Reference
Phase 4 — Section 21 (Event Order Contract)
Event Order
AdminApproved → CapabilityGranted → BusinessWorkspaceUnlocked
----------------------------------
*/

namespace App\Events;

use App\Models\Capability;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CapabilityGranted
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param User       $member     The member receiving the capability.
     * @param Capability $capability The capability being granted.
     */
    public function __construct(
        public readonly User $member,
        public readonly Capability $capability,
    ) {}
}
