<?php

/*
----------------------------------
SETP Phase 4 — Sprint 4.1
Purpose
Seeds the initial set of system capabilities into the capabilities table.
Idempotent — safe to run multiple times.
Blueprint Reference
Phase 4 — Sections 19, 20
Naming Convention
All capabilities use lowercase snake_case.
Never rename. Never delete. Only deprecate (is_active = false).
----------------------------------
*/

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CapabilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Uses updateOrInsert to guarantee idempotency.
     */
    public function run(): void
    {
        $capabilities = [
            [
                'name'        => \App\Constants\CapabilityName::BUSINESS,
                'version'     => 'v1',
                'label'       => 'Business Workspace',
                'description' => 'Grants access to the Business Workspace. Allows listing products and services, managing orders, and accessing business analytics.',
                'is_active'   => true,
            ],
        ];

        foreach ($capabilities as $capability) {
            DB::table('capabilities')->updateOrInsert(
                ['name' => $capability['name'], 'version' => $capability['version']],
                array_merge($capability, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('SETP: Capabilities seeded successfully.');
    }
}
