<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

// 1. Test legacy user creation directly (simulating pre-migration users)
$legacyUser = new User();
$legacyUser->name = 'Legacy Admin';
$legacyUser->email = 'admin@example.com';
$legacyUser->password = bcrypt('password');
$legacyUser->role = 'admin';
$legacyUser->save();

echo "Legacy user created with name: {$legacyUser->name}, role: {$legacyUser->role}, phone: " . ($legacyUser->phone_number ?? 'NULL') . "\n";

// 2. Test new user creation (Member)
$newUser = new User();
$newUser->first_name = 'John';
$newUser->last_name = 'Doe';
$newUser->email = 'john@example.com';
$newUser->phone_number = '+2348012345678';
$newUser->state = 'Lagos';
$newUser->lga = 'Ikeja';
$newUser->password = bcrypt('password');
$newUser->terms_accepted_at = now();
$newUser->save();

echo "New user created. Auto-generated name: {$newUser->name}\n";

// 3. Test uniqueness constraint
try {
    $duplicateUser = new User();
    $duplicateUser->first_name = 'Jane';
    $duplicateUser->last_name = 'Doe';
    $duplicateUser->email = 'jane@example.com';
    $duplicateUser->phone_number = '+2348012345678'; // duplicate
    $duplicateUser->password = bcrypt('password');
    $duplicateUser->save();
    echo "ERROR: Duplicate phone number was allowed!\n";
} catch (\Exception $e) {
    echo "SUCCESS: Duplicate phone number caught by DB constraint.\n";
}

// 4. Clean up
$legacyUser->delete();
$newUser->delete();
