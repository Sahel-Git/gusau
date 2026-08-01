<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.3
Purpose
Synchronizes all existing legacy vendors into the SMIA capability system.
Grants the 'business' capability to every user where:
  - users.role = 'vendor'   (primary condition)
  - OR stores.user_id maps  (secondary condition — catches edge cases)

Idempotent   — safe to run multiple times.
Repeatable   — produces the same result on every run.
Logged       — every grant recorded in capability_audit_logs.
Reversible   — use --rollback flag to undo system-granted capabilities.
Dry-run safe — use --dry-run flag to preview without writing.

Blueprint Reference
Phase 4 — Section 18 (Legacy Vendor Synchronization)
Rollback
php artisan setp:sync-vendor-capabilities --rollback
----------------------------------
*/

namespace App\Console\Commands;

use App\Models\Capability;
use App\Models\User;
use App\Services\CapabilityService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncLegacyVendorCapabilities extends Command
{
    protected $signature = 'setp:sync-vendor-capabilities
                            {--dry-run : Preview candidates without writing to the database}
                            {--rollback : Remove system-granted business capabilities}';

    protected $description = 'SETP Phase 4 — Synchronizes legacy vendors into the SMIA Business capability system.';

    public function __construct(protected CapabilityService $capabilityService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if ($this->option('rollback')) {
            return $this->runRollback();
        }

        return $this->runSync();
    }

    /**
     * Forward sync — grant 'business' capability to all legacy vendors.
     */
    protected function runSync(): int
    {
        $this->info('SETP: Starting legacy vendor capability synchronization...');

        // Dual-condition candidate query (as per Section 18)
        $candidates = User::where('role', 'vendor')
            ->orWhereHas('store')
            ->get();

        if ($candidates->isEmpty()) {
            $this->info('SETP: No legacy vendor candidates found.');
            return self::SUCCESS;
        }

        $this->info("SETP: Found {$candidates->count()} candidate(s).");

        if ($this->option('dry-run')) {
            $this->warn('SETP: DRY-RUN mode. No changes will be written.');
            $this->table(
                ['ID', 'Name', 'Email', 'Role', 'Has Store'],
                $candidates->map(fn ($u) => [
                    $u->id,
                    $u->name,
                    $u->email,
                    $u->role,
                    $u->store ? 'Yes' : 'No',
                ])->toArray()
            );
            return self::SUCCESS;
        }

        $granted  = 0;
        $skipped  = 0;

        foreach ($candidates as $vendor) {
            // Grant returns false if capability already assigned (idempotent)
            $alreadyHas = $vendor->capabilities()
                ->where('name', \App\Constants\CapabilityName::BUSINESS)
                ->wherePivot('is_active', true)
                ->exists();

            if ($alreadyHas) {
                $skipped++;
                $this->line("  ↳ Skipped (already has capability): {$vendor->email}");
                continue;
            }

            $success = $this->capabilityService->grant(
                $vendor,
                \App\Constants\CapabilityName::BUSINESS,
                null,
                'System sync — SETP Phase 4 legacy vendor migration.'
            );

            if ($success) {
                $granted++;
                $this->line("  ✅ Granted: {$vendor->email}");
            } else {
                $this->warn("  ⚠️ Failed: {$vendor->email} — capability 'business' may not exist in capabilities table.");
            }
        }

        $this->newLine();
        $this->info("SETP: Sync complete. Granted: {$granted} | Skipped: {$skipped}");

        return self::SUCCESS;
    }

    /**
     * Rollback — remove business capabilities that were granted by the system sync.
     */
    protected function runRollback(): int
    {
        $this->warn('SETP: Starting ROLLBACK of system-granted business capabilities...');

        // Identify records where admin_id is null (system-granted) in the audit log
        $systemGranted = DB::table('capability_audit_logs')
            ->where('capability_name', \App\Constants\CapabilityName::BUSINESS)
            ->where('action', 'granted')
            ->whereNull('admin_id')
            ->pluck('member_id')
            ->unique();

        if ($systemGranted->isEmpty()) {
            $this->info('SETP: No system-granted capabilities found to roll back.');
            return self::SUCCESS;
        }

        $this->warn("SETP: Rolling back {$systemGranted->count()} member(s)...");

        foreach ($systemGranted as $memberId) {
            $member = User::find($memberId);
            if ($member) {
                $this->capabilityService->revoke($member, \App\Constants\CapabilityName::BUSINESS, null, 'System rollback — SETP Phase 4.');
                $this->line("  ↩️ Revoked: {$member->email}");
            }
        }

        $this->newLine();
        $this->info('SETP: Rollback complete.');

        return self::SUCCESS;
    }
}
