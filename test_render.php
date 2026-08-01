<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $store = App\Models\Store::where('slug', 'test-store')->first();
    // Simulate a request to the store route
    $request = Illuminate\Http\Request::create("/store/test-store", 'GET');
    $app->instance('request', $request);
    
    // Render via Volt
    // It's a volt component mounted on a route
    $html = Livewire\Livewire::mount('storefront', ['store' => $store]);
    echo "SUCCESS_RENDER\n";
    // Check if the HTML contains the expected text
    if (strpos($html, 'customer-confidence-panel') !== false || strpos($html, 'Contact Store') !== false) {
        echo "COMPONENT_FOUND\n";
    }
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
