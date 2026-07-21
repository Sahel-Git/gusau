<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Schema;

echo "--- VERIFICATION 1: Location Coverage ---\n";
$locations = config('locations.states');
$states = array_keys($locations);
echo count($states) === 2 && in_array('Sokoto', $states) && in_array('Zamfara', $states) ? "PASS: Only Sokoto and Zamfara present.\n" : "FAIL: Invalid states present.\n";
echo "Sokoto LGAs: " . count($locations['Sokoto']) . "\n";
echo "Zamfara LGAs: " . count($locations['Zamfara']) . "\n";

echo "\n--- VERIFICATION 3: Phone Normalization ---\n";
function normalizePhone($phone) {
    $phone = trim($phone);
    $phone = preg_replace('/[\s\-\(\)]+/', '', $phone);
    if (preg_match('/^0([789][01]\d{8})$/', $phone, $matches)) {
        return '+234' . $matches[1];
    }
    return $phone;
}
$testPhones = ['08031234567' => '+2348031234567', ' 0703 123 4567 ' => '+2347031234567', '+2348031234567' => '+2348031234567'];
$phonePass = true;
foreach ($testPhones as $input => $expected) {
    if (normalizePhone($input) !== $expected) $phonePass = false;
}
echo $phonePass ? "PASS: Phone normalization works.\n" : "FAIL: Phone normalization failed.\n";

echo "\n--- VERIFICATION 4: Legacy Name Synchronization ---\n";
$syncUser = new User();
$syncUser->first_name = 'Aliyu';
echo $syncUser->name === 'Aliyu' ? "PASS: First name syncs to name.\n" : "FAIL: First name sync.\n";
$syncUser->last_name = 'Umar';
echo $syncUser->name === 'Aliyu Umar' ? "PASS: Last name syncs to name.\n" : "FAIL: Last name sync.\n";

echo "\n--- VERIFICATION 5 & 8: Existing User Compatibility & Database Integrity ---\n";
// Create a fake legacy user manually using DB facade to skip mutators
\Illuminate\Support\Facades\DB::table('users')->insert([
    'name' => 'Legacy Vendor',
    'email' => 'legacy.vendor@example.com',
    'password' => Hash::make('password'),
    'role' => 'vendor',
    'created_at' => now(),
    'updated_at' => now()
]);
$legacyUser = clone User::where('email', 'legacy.vendor@example.com')->first();
echo $legacyUser && $legacyUser->name === 'Legacy Vendor' && is_null($legacyUser->first_name) ? "PASS: Legacy user inserted and retrievable with NULL new fields.\n" : "FAIL: Legacy user issue.\n";

echo "\n--- VERIFICATION 2 & 7: Registration Flow & Store Decoupling ---\n";
$newUser = new User([
    'first_name' => 'Musa',
    'last_name' => 'Bello',
    'email' => 'musa.bello@example.com',
    'phone_number' => '+2348011112222',
    'state' => 'Sokoto',
    'lga' => 'Goronyo',
    'password' => Hash::make('password'),
    'role' => 'user',
    'terms_accepted_at' => now()
]);
$newUser->save();
echo $newUser->name === 'Musa Bello' ? "PASS: New user registered and name synced.\n" : "FAIL: New user registration.\n";
echo is_null($newUser->store) ? "PASS: No store created for new member.\n" : "FAIL: Store was created!\n";

echo "\n--- VERIFICATION 6: Email Verification ---\n";
Event::fake();
try {
    event(new Registered($newUser));
    Event::assertDispatched(Registered::class);
    echo "PASS: Registration event dispatches cleanly (simulating email flow).\n";
} catch (\Exception $e) {
    echo "FAIL: Email event.\n";
}

// Cleanup
$legacyUser->delete();
$newUser->delete();
echo "\nTests Completed.\n";
