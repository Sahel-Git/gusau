<?php

/*
----------------------------------
SETP Phase 4 — Enterprise Refinement
Purpose
Validates the entire SETP ecosystem state.
Checks feature flags, capabilities, audit logs, and cache configuration.
Blueprint Reference
Phase 4
----------------------------------
*/

namespace App\Console\Commands;

use App\Models\Capability;
use App\Models\CapabilityAuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SetpHealthCheck extends Command
{
    protected $signature = 'setp:health';

    protected $description = 'SETP Enterprise Health Check — Validates ecosystem state.';

    public function handle(): int
    {
        $this->info("=== SETP Enterprise Health Report ===\n");

        $this->checkFeatureFlags();
        $this->checkCapabilities();
        $this->checkAuditLogs();
        $this->checkCache();

        $this->info("\n✅ Ecosystem Health Check Complete.");
        return self::SUCCESS;
    }

    protected function checkFeatureFlags(): void
    {
        $this->info('--- Feature Flags ---');
        $flags = [
            'smia_enabled',
            'capability_system_enabled',
            'legacy_role_fallback_enabled',
            'business_workspace_enabled',
            'workspace_switcher_enabled'
        ];

        foreach ($flags as $flag) {
            $value = config("features.{$flag}") ? 'ON' : 'OFF';
            $this->line(str_pad($flag, 35) . ": {$value}");
        }
        $this->newLine();
    }

    protected function checkCapabilities(): void
    {
        $this->info('--- Capabilities Database ---');
        
        try {
            $count = Capability::count();
            $this->line("Total Capabilities Defined: {$count}");
            
            $memberCount = DB::table('member_capabilities')->count();
            $this->line("Total Active Capability Grants: {$memberCount}");
        } catch (\Exception $e) {
            $this->error("Failed to query capabilities: " . $e->getMessage());
        }
        $this->newLine();
    }

    protected function checkAuditLogs(): void
    {
        $this->info('--- Audit Logs ---');
        try {
            $count = CapabilityAuditLog::count();
            $this->line("Total Capability Audit Records: {$count}");
        } catch (\Exception $e) {
            $this->error("Failed to query audit logs: " . $e->getMessage());
        }
        $this->newLine();
    }

    protected function checkCache(): void
    {
        $this->info('--- Cache Layer ---');
        $driver = config('cache.default');
        $this->line("Cache Driver: {$driver}");
        
        if ($driver === 'database' || $driver === 'file') {
            $this->warn('Notice: Using ' . $driver . ' cache. Consider Redis for production performance.');
        } else {
            $this->line('Cache ready for production.');
        }
        
        try {
            Cache::set('setp_health_test', 'ok', 10);
            $read = Cache::get('setp_health_test');
            if ($read === 'ok') {
                $this->line("Cache Write/Read Test: PASS");
            } else {
                $this->error("Cache Write/Read Test: FAIL");
            }
        } catch (\Exception $e) {
            $this->error("Cache system failure: " . $e->getMessage());
        }
    }
}
