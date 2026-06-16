<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$store = \App\Models\Store::find(2);
echo "Cover path: " . ($store->cover_path ?? 'null') . "\n";
echo "Cover URL attribute: " . $store->cover_url . "\n";
echo "get_image_url result: " . get_image_url($store->cover_path, 'cover') . "\n";
