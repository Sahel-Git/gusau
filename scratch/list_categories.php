<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Category;

echo "ID | Name | Type | Parent ID | Parent Name\n";
echo str_repeat("-", 60) . "\n";
foreach(Category::with('parent')->get() as $c) {
    echo "{$c->id} | {$c->name} | {$c->type} | " . ($c->parent_id ?: 'NULL') . " | " . ($c->parent->name ?? 'N/A') . "\n";
}
