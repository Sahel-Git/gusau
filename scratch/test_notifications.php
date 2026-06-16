<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Order;
use App\Services\NotificationService;
use App\Notifications\UserNotification;
use Illuminate\Support\Facades\DB;

echo "--- SAHEL DIGIMART NOTIFICATION VALIDATION ---\n\n";

DB::beginTransaction();

try {
    // Setup test users
    $buyer = User::where('role', 'user')->first() ?? User::factory()->create(['role' => 'user']);
    $vendor = User::where('role', 'vendor')->first() ?? User::factory()->create(['role' => 'vendor']);
    $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

    $notificationService = app(NotificationService::class);

    echo "1. End-to-End Order Notification Test\n";
    // Clear existing notifications for tests
    $buyer->notifications()->delete();
    $vendor->notifications()->delete();
    
    // Simulate Order Placed
    $notificationService->sendToUser($buyer, [
        'title' => 'Test Order',
        'message' => 'Order placed successfully.',
        'action_text' => 'View',
        'action_url' => '/orders/1',
        'type' => 'order_placed'
    ]);
    
    $notificationService->sendToVendor($vendor, [
        'title' => 'Test Order Vendor',
        'message' => 'New order received.',
        'action_text' => 'Manage',
        'action_url' => '/vendor/orders/1',
        'type' => 'new_order'
    ]);

    $buyerUnread = $buyer->unreadNotifications()->count();
    $vendorUnread = $vendor->unreadNotifications()->count();
    
    echo "Buyer Unread Count: $buyerUnread (Expected: > 0)\n";
    echo "Vendor Unread Count: $vendorUnread (Expected: > 0)\n";
    echo ($buyerUnread > 0 && $vendorUnread > 0) ? "[PASS]\n" : "[FAIL]\n";
    echo "\n";


    echo "2. Read State Test\n";
    $notification = $buyer->unreadNotifications()->first();
    $notification->markAsRead();
    $buyerUnreadAfter = $buyer->unreadNotifications()->count();
    echo "Buyer Unread Count After Read: $buyerUnreadAfter (Expected: " . ($buyerUnread - 1) . ")\n";
    echo ($buyerUnreadAfter == $buyerUnread - 1) ? "[PASS]\n" : "[FAIL]\n";
    echo "\n";


    echo "3. Mark All Read Test\n";
    $notificationService->sendToVendor($vendor, ['title' => 'T1', 'message' => 'M1']);
    $notificationService->sendToVendor($vendor, ['title' => 'T2', 'message' => 'M2']);
    
    $vendorUnreadBefore = $vendor->unreadNotifications()->count();
    echo "Vendor Unread Count Before: $vendorUnreadBefore\n";
    
    $vendor->unreadNotifications->markAsRead();
    $vendorUnreadAfter = $vendor->unreadNotifications()->count();
    
    echo "Vendor Unread Count After 'Mark All': $vendorUnreadAfter (Expected: 0)\n";
    echo ($vendorUnreadAfter == 0) ? "[PASS]\n" : "[FAIL]\n";
    echo "\n";


    echo "4. Empty State Test\n";
    $admin->notifications()->delete();
    $adminUnread = $admin->unreadNotifications()->count();
    $adminAll = $admin->notifications()->count();
    echo "Admin Unread: $adminUnread, Total: $adminAll (Expected: 0, 0)\n";
    echo ($adminUnread == 0 && $adminAll == 0) ? "[PASS]\n" : "[FAIL]\n";
    echo "\n";


    echo "5. Broken Payload Test\n";
    // Simulate broken payload directly into DB
    $admin->notify(new UserNotification([])); // Empty payload
    $brokenNotification = $admin->notifications()->latest()->first();
    
    // Simulate UI Fallback parsing
    $title = $brokenNotification->data['title'] ?? $brokenNotification->data['message'] ?? 'Notification';
    $message = $brokenNotification->data['message'] ?? $brokenNotification->data['body'] ?? '';
    $actionUrl = $brokenNotification->data['action_url'] ?? $brokenNotification->data['url'] ?? null;
    
    echo "Parsed Title: '$title' (Expected: 'Notification')\n";
    echo "Parsed Message: '$message' (Expected: '')\n";
    echo "Parsed URL: " . ($actionUrl ?? 'NULL') . " (Expected: NULL)\n";
    echo ($title === 'Notification' && $message === '' && $actionUrl === null) ? "[PASS]\n" : "[FAIL]\n";
    echo "\n";

    echo "6. Route Validation\n";
    $routes = collect(\Route::getRoutes())->map->getName()->toArray();
    echo in_array('notifications.index', $routes) ? "Route 'notifications.index' exists [PASS]\n" : "Route missing [FAIL]\n";

} catch (\Exception $e) {
    echo "Test failed with Exception: " . $e->getMessage() . "\n";
}

DB::rollBack();

echo "\n--- VALIDATION COMPLETE ---\n";
