<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

define('LARAVEL_START', microtime(true));
require 'c:/PROJECTS/gusau/vendor/autoload.php';
$app = require_once 'c:/PROJECTS/gusau/bootstrap/app.php';

// Bootstrap using Console Kernel
$consoleKernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$consoleKernel->bootstrap();

// Run request using HTTP Kernel
$httpKernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Find vendor or user with business capability
$user = User::where('role', 'vendor')->first();
if (!$user) {
    // If no vendor, find someone with capability business
    $user = User::whereHas('capabilities', function($q) {
        $q->where('name', 'business');
    })->first();
}

if (!$user) {
    echo "No vendor or business user found. Let's create one.\n";
    $user = User::factory()->create(['role' => 'vendor']);
}

Auth::login($user);

// Target routes
$routes = ['/business/store', '/business/settings'];

foreach ($routes as $route) {
    echo "\n======================\n";
    echo "Requesting: $route\n";
    try {
        $request = Illuminate\Http\Request::create($route, 'GET');
        $response = $httpKernel->handle($request);
        echo "Status: " . $response->getStatusCode() . "\n";
        if ($response->getStatusCode() >= 400) {
            echo "Body Snippet:\n" . substr($response->getContent(), 0, 1000) . "\n";
        }
    } catch (\Throwable $e) {
        echo "EXCEPTION CAUGHT:\n";
        echo get_class($e) . ": " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . " (Line " . $e->getLine() . ")\n";
        echo "Trace:\n" . $e->getTraceAsString() . "\n";
    }
}
