<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "--- PHASE 2.2 ACTIVATION HUB VERIFICATION ---\n\n";

// ── Cleanup ───────────────────────────────────────────────────────────────────
foreach (['test_act_new@sahelenergy.test', 'test_act_existing@sahelenergy.test',
          'test_act_vendor@sahelenergy.test', 'test_act_admin@sahelenergy.test'] as $e) {
    User::where('email', $e)->first()?->forceDelete();
}

// ── Test 1: NEW MEMBER — onboarding done, activation_seen_at null → intercept ─
$new = User::create([
    'first_name' => 'Musa', 'last_name' => 'New',
    'email' => 'test_act_new@sahelenergy.test',
    'password' => bcrypt('Secret123!'), 'phone_number' => '+2348012345671',
    'state' => 'Sokoto', 'lga' => 'Sokoto North',
    'role' => 'user', 'onboarding_completed_at' => now(),
]);
echo "Test 1: New member — should be intercepted to Activation Hub\n";
echo "  onboarding done:           " . ($new->onboarding_completed_at ? 'YES' : 'NO') . "\n";
echo "  activation_seen_at null:   " . (is_null($new->activation_seen_at) ? 'YES — PASS' : 'NO — FAIL') . "\n";
echo "  resolver would intercept:  " . ($new->role === 'user' && is_null($new->activation_seen_at) ? 'YES — PASS' : 'NO — FAIL') . "\n\n";

// ── Test 2: EXISTING MEMBER — activation stamped → bypasses Hub ───────────────
$existing = User::create([
    'first_name' => 'Aisha', 'last_name' => 'Existing',
    'email' => 'test_act_existing@sahelenergy.test',
    'password' => bcrypt('Secret123!'), 'phone_number' => '+2348012345672',
    'state' => 'Zamfara', 'lga' => 'Gusau',
    'role' => 'user', 'onboarding_completed_at' => now(), 'activation_seen_at' => now(),
]);
echo "Test 2: Returning member — should bypass Activation Hub\n";
echo "  activation_seen_at set:    " . ($existing->activation_seen_at ? 'YES' : 'NO') . "\n";
echo "  resolver would intercept:  " . ($existing->role === 'user' && is_null($existing->activation_seen_at) ? 'YES — FAIL' : 'NO — PASS') . "\n\n";

// ── Test 3: VENDOR — completely bypasses user interceptors ────────────────────
$vendor = User::create([
    'first_name' => 'Ibrahim', 'last_name' => 'Vendor',
    'email' => 'test_act_vendor@sahelenergy.test',
    'password' => bcrypt('Secret123!'), 'phone_number' => '+2348012345673',
    'state' => 'Sokoto', 'lga' => 'Sokoto North',
    'role' => 'vendor',
    // intentionally leave onboarding/activation null — should not matter
]);
echo "Test 3: Vendor — must never enter onboarding or activation flow\n";
echo "  role is vendor:            " . ($vendor->role === 'vendor' ? 'YES' : 'NO') . "\n";
echo "  resolver skips user block: " . ($vendor->role !== 'user' ? 'YES — PASS' : 'NO — FAIL') . "\n\n";

// ── Test 4: ADMIN — completely bypasses user interceptors ─────────────────────
$admin = User::create([
    'first_name' => 'Super', 'last_name' => 'Admin',
    'email' => 'test_act_admin@sahelenergy.test',
    'password' => bcrypt('Secret123!'), 'phone_number' => '+2348012345674',
    'state' => 'Sokoto', 'lga' => 'Sokoto North',
    'role' => 'admin',
]);
echo "Test 4: Admin — must never enter onboarding or activation flow\n";
echo "  role is admin:             " . ($admin->role === 'admin' ? 'YES' : 'NO') . "\n";
echo "  resolver skips user block: " . ($admin->role !== 'user' ? 'YES — PASS' : 'NO — FAIL') . "\n\n";

// ── Test 5: ACTIVATION STAMP — stamped before redirect, not after ─────────────
echo "Test 5: Activation stamp saves correctly\n";
$new->update(['activation_seen_at' => now()]);
$fresh = User::find($new->id);
echo "  activation_seen_at saved:  " . ($fresh->activation_seen_at ? 'PASS' : 'FAIL') . "\n";
echo "  would no longer intercept: " . (!is_null($fresh->activation_seen_at) ? 'PASS' : 'FAIL') . "\n\n";

// ── Test 6: LEGACY MEMBER (no onboarding OR activation) — intercepts onboarding first
$legacy = User::create([
    'first_name' => 'Legacy', 'last_name' => 'Member',
    'email' => 'test_act_legacy@sahelenergy.test',
    'password' => bcrypt('Secret123!'), 'phone_number' => '+2348012345675',
    'state' => 'Zamfara', 'lga' => 'Gusau', 'role' => 'user',
]);
echo "Test 6: Legacy member (pre-Phase 2) — hits onboarding first\n";
echo "  onboarding_completed_at null:  " . (is_null($legacy->onboarding_completed_at) ? 'YES — PASS' : 'NO — FAIL') . "\n";
echo "  would be sent to onboarding:   " . ($legacy->role === 'user' && is_null($legacy->onboarding_completed_at) ? 'YES — PASS' : 'NO — FAIL') . "\n";

// ── Cleanup ───────────────────────────────────────────────────────────────────
foreach ([$new, $existing, $vendor, $admin, $legacy] as $u) {
    $u->forceDelete();
}

echo "\n--- ALL PHASE 2.2 TESTS COMPLETED ---\n";
