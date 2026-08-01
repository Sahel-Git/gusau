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

$user = User::first();
if (!$user) {
    echo "No user found in database.\n";
    exit(1);
}

Auth::login($user);

// Create request for /user/dashboard
$request = Illuminate\Http\Request::create('/user/dashboard', 'GET');
$response = $httpKernel->handle($request);

echo "HTTP Status: " . $response->getStatusCode() . "\n";
echo "Headers:\n";
print_r($response->headers->all());

echo "\n--- BODY CONTENT ---\n";
echo substr($response->getContent(), 0, 10000);
echo "\n--- END BODY CONTENT ---\n";
