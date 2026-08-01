<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Activates the capability resolution engine inside the User model.
Links HasCapabilities to the member_capabilities pivot table.
Blueprint Reference
Phase 4
Rollback
Remove 'use HasCapabilities' from User model.
----------------------------------
*/
trait HasCapabilities
{
    /**
     * Determine if the member has a specific capability.
     *
     * Resolution order:
     *   1. If capability_system_enabled is false → always return false (no DB hit).
     *   2. Cache lookup (member_capabilities_{id}).
     *   3. On cache miss → DB lookup via capabilities() relationship.
     *   4. On cache failure → DB becomes source of truth. NEVER deny access due to cache failure.
     *
     * @param string $capabilityName  Lowercase snake_case capability name (e.g. 'business').
     * @return bool
     */
    public function hasCapability(string $capabilityName): bool
    {
        if (!config('features.capability_system_enabled', false)) {
            return false;
        }

        try {
            $cacheKey = "member_capabilities_{$this->id}";

            $capabilities = Cache::remember($cacheKey, now()->addMinutes(\App\Constants\CapabilityName::CACHE_TTL_MINUTES), function () {
                // Eagerly resolve from DB via the capabilities() relationship.
                return $this->capabilities()
                    ->wherePivot('is_active', true)
                    ->pluck('name')
                    ->toArray();
            });

            return in_array($capabilityName, $capabilities);
        } catch (\Throwable $e) {
            // CACHE RECOVERY POLICY:
            // If the cache layer fails entirely, fall back to a direct DB query.
            // Access is NEVER denied because of a cache failure. Enterprise rule.
            Log::warning("SETP: Cache failure for member_capabilities_{$this->id}. Falling back to DB.", [
                'user_id' => $this->id,
                'capability' => $capabilityName,
                'error' => $e->getMessage(),
            ]);

            try {
                return $this->capabilities()
                    ->wherePivot('is_active', true)
                    ->where('name', $capabilityName)
                    ->exists();
            } catch (\Throwable $dbException) {
                Log::error("SETP: DB fallback also failed for user {$this->id}. Denying capability '{$capabilityName}'.", [
                    'error' => $dbException->getMessage(),
                ]);
                return false;
            }
        }
    }

    /**
     * Retrieve all active capability names for this member.
     *
     * @return array<string>
     */
    public function getCapabilities(): array
    {
        if (!config('features.capability_system_enabled', false)) {
            return [];
        }

        $cacheKey = "member_capabilities_{$this->id}";

        return Cache::remember($cacheKey, now()->addMinutes(\App\Constants\CapabilityName::CACHE_TTL_MINUTES), function () {
            return $this->capabilities()
                ->wherePivot('is_active', true)
                ->pluck('name')
                ->toArray();
        });
    }

    /**
     * Invalidate the capability cache for this member.
     * Called immediately after CapabilityGranted or CapabilityRevoked events.
     */
    public function bustCapabilityCache(): void
    {
        Cache::forget("member_capabilities_{$this->id}");
    }
}
