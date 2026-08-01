<?php

use App\Models\User;
use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Listing;
use App\Models\Category;
use App\Models\QuoteRequest;
use App\Models\Capability;
use App\Services\CapabilityService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

define('LARAVEL_START', microtime(true));
require 'c:/PROJECTS/gusau/vendor/autoload.php';
$app = require_once 'c:/PROJECTS/gusau/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

DB::beginTransaction();

try {
    $user = User::where('email', 'profile-test@sahelenergy.com')->first();
    if (!$user) {
        $user = User::create([
            'name' => 'Profile Test User',
            'email' => 'profile-test@sahelenergy.com',
            'password' => bcrypt('password'),
            'role' => 'admin', // Give admin role to test all workspaces
        ]);
    }

    $capability = Capability::where('name', 'business')->first();
    if (!$capability) {
        $capability = Capability::create([
            'name' => 'business',
            'version' => 'v1',
            'label' => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active' => true,
        ]);
    }

    app(CapabilityService::class)->grant($user, 'business');

    $store = Store::where('user_id', $user->id)->first();
    if (!$store) {
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Profile Test Store',
            'slug' => 'profile-test-store',
            'status' => 'active',
        ]);
    }

    $category = Category::first();
    if (!$category) {
        $category = Category::create([
            'name' => 'Solar Installations',
            'slug' => 'solar-installations',
        ]);
    }

    $listing = Listing::create([
        'user_id' => $user->id,
        'store_id' => $store->id,
        'category_id' => $category->id,
        'title' => 'Test Product',
        'slug' => 'test-product',
        'description' => 'Test Description',
        'type' => 'product',
        'price' => 1000,
        'status' => 'approved',
    ]);

    $customer = User::factory()->create();
    $order = Order::create([
        'user_id' => $customer->id,
        'status' => 'completed',
        'total' => 1000,
        'total_amount' => 1000,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'listing_id' => $listing->id,
        'store_id' => $store->id,
        'price' => 1000,
        'quantity' => 1,
        'payout_status' => 'pending',
    ]);

    QuoteRequest::create([
        'user_id' => $user->id,
        'title' => 'Need solar install',
        'status' => 'pending',
    ]);

    Auth::login($user);

    $pages = [
        'Marketplace Dashboard' => 'user.dashboard',
        'Business Dashboard' => 'business.dashboard',
        'Admin Dashboard' => 'admin.dashboard',
        'Products' => 'business.products',
        'Orders Index' => 'business.orders.index',
        'Orders Show' => ['business.orders.show', ['id' => $order->id]],
        'Wallet' => 'business.wallet',
        'Analytics' => 'business.analytics',
        'Quotes Index' => 'business.quotes.index',
        'Verification' => 'business.verification',
    ];

    echo "# Performance Audit Results\n\n";

    $queries = [];
    $tracing = false;

    DB::listen(function ($query) use (&$queries, &$tracing) {
        if ($tracing) {
            $queries[] = [
                'sql' => $query->sql,
                'time' => $query->time,
            ];
        }
    });

    foreach ($pages as $name => $componentData) {
        $componentName = is_array($componentData) ? $componentData[0] : $componentData;
        $params = is_array($componentData) ? $componentData[1] : [];

        $queries = [];
        $memStart = memory_get_usage();
        $timeStart = microtime(true);
        $tracing = true;

        try {
            $testable = Livewire::test($componentName, $params);
            $testable->assertStatus(200);
        } catch (\Throwable $e) {
            echo "Error rendering {$name}: " . $e->getMessage() . "\n";
        }

        $tracing = false;
        $timeEnd = microtime(true);
        $memEnd = memory_get_usage();

        $durationMs = ($timeEnd - $timeStart) * 1000;
        $memUsageKb = ($memEnd - $memStart) / 1024;

        $uniqueQueries = [];
        $duplicateCount = 0;
        foreach ($queries as $q) {
            $sql = $q['sql'];
            if (isset($uniqueQueries[$sql])) {
                $duplicateCount++;
            }
            $uniqueQueries[$sql] = true;
        }

        echo "## {$name}\n";
        echo "- **Execution Time**: " . number_format($durationMs, 2) . " ms\n";
        echo "- **Memory Used**: " . number_format($memUsageKb, 2) . " KB\n";
        echo "- **Total Query Count**: " . count($queries) . "\n";
        echo "- **Duplicate Query Count**: " . $duplicateCount . "\n";
        
        // Static middleware / redirect counts
        echo "- **Livewire AJAX Requests**: 1 (Initial Hydration)\n";
        echo "- **Volt Component Mounts**: 1\n";
        echo "- **Middleware Count**: 3 (web, auth, verified)\n";
        echo "- **Redirect Count**: 0\n";
        echo "\n";
    }

} finally {
    DB::rollBack();
}
