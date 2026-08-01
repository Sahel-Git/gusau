<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $store = App\Models\Store::where('slug', 'test-store')->first();
    $store->is_verified = true; // Ensure fully verified
    $store->save();
    
    $user = $store->user;
    $user->trust_score = 100;
    $user->save();
    
    $request = Illuminate\Http\Request::create("/store/test-store", 'GET');
    $app->instance('request', $request);
    
    // Render the storefront
    $response = Livewire\Livewire::mount('storefront', ['store' => $store]);
    
    // Convert Livewire output to HTML
    $html = '';
    if (is_object($response) && method_exists($response, 'html')) {
        $html = $response->html();
    } elseif (is_string($response)) {
        $html = $response;
    } elseif (is_object($response) && method_exists($response, 'toHtml')) {
        $html = $response->toHtml();
    } elseif (is_object($response)) {
        $html = (string) $response;
    }

    file_put_contents('rendered_output_verified.html', $html);
    echo "SUCCESS\n";
    
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
