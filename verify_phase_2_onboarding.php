<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "--- MULTI-SELECT ONBOARDING VERIFICATION ---\n";

// Cleanup
$existing = User::where('email', 'test_onboarding@sahelenergy.test')->first();
if ($existing) $existing->forceDelete();

// Create test user
$u = User::create([
    'first_name'   => 'Musa',
    'last_name'    => 'Onboarding',
    'email'        => 'test_onboarding@sahelenergy.test',
    'password'     => bcrypt('Secret123!'),
    'phone_number' => '+2348012345678',
    'state'        => 'Sokoto',
    'lga'          => 'Sokoto North',
]);

// Test 1: Multi-select arrays are saved and retrieved correctly
$u->update([
    'customer_type'          => ['Homeowner', 'Business'],
    'primary_interest'       => ['Buy Solar Products', 'Find Installers'],
    'onboarding_completed_at' => now(),
]);

$fresh = User::find($u->id);
$ct = $fresh->customer_type;
$pi = $fresh->primary_interest;

echo "Test 1: Multi-select arrays\n";
echo "  customer_type is array:      " . (is_array($ct)         ? 'PASS' : 'FAIL') . "\n";
echo "  customer_type[0] = Homeowner: " . (($ct[0] ?? '') === 'Homeowner'  ? 'PASS' : 'FAIL') . "\n";
echo "  customer_type[1] = Business:  " . (($ct[1] ?? '') === 'Business'   ? 'PASS' : 'FAIL') . "\n";
echo "  primary_interest is array:   " . (is_array($pi)         ? 'PASS' : 'FAIL') . "\n";
echo "  primary_interest[0] correct: " . (($pi[0] ?? '') === 'Buy Solar Products' ? 'PASS' : 'FAIL') . "\n";
echo "  onboarding_completed_at set: " . ($fresh->onboarding_completed_at ? 'PASS' : 'FAIL') . "\n";

// Test 2: Skip — arrays remain NULL, timestamp is set
$u->update([
    'customer_type'          => null,
    'primary_interest'       => null,
    'onboarding_completed_at' => now(),
]);

$fresh = User::find($u->id);
echo "\nTest 2: Skip behavior\n";
echo "  customer_type is NULL:       " . (is_null($fresh->customer_type)     ? 'PASS' : 'FAIL') . "\n";
echo "  primary_interest is NULL:    " . (is_null($fresh->primary_interest)   ? 'PASS' : 'FAIL') . "\n";
echo "  onboarding_completed_at set: " . ($fresh->onboarding_completed_at     ? 'PASS' : 'FAIL') . "\n";

// Test 3: Gatekeeper logic — completed user never intercepted again
echo "\nTest 3: Gatekeeper logic\n";
echo "  Would intercept (must be NO): " . (is_null($fresh->onboarding_completed_at) ? 'YES — FAIL' : 'NO — PASS') . "\n";

// Test 4: Existing user with no onboarding fields — still intercepted
$legacy = User::where('email', 'test_legacy_onboarding@sahelenergy.test')->first();
if ($legacy) $legacy->forceDelete();

$legacy = User::create([
    'first_name'   => 'Legacy',
    'last_name'    => 'Member',
    'email'        => 'test_legacy_onboarding@sahelenergy.test',
    'password'     => bcrypt('Secret123!'),
    'phone_number' => '+2348099988877',
    'state'        => 'Zamfara',
    'lga'          => 'Gusau',
]);

echo "\nTest 4: Legacy user intercept\n";
echo "  Would intercept (must be YES): " . (is_null($legacy->onboarding_completed_at) ? 'YES — PASS' : 'NO — FAIL') . "\n";

// Cleanup
$u->forceDelete();
$legacy->forceDelete();

echo "\n--- ALL TESTS COMPLETED ---\n";
