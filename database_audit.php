<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- CATEGORY AUDIT ---\n";
$totalCategories = Category::count();
$productCategories = Category::where('type', 'product')->count();
$serviceCategories = Category::where('type', 'service')->count();
$nullTypeCategories = Category::whereNull('type')->orWhere('type', '')->count();

echo "Total Categories: $totalCategories\n";
echo "Product Categories: $productCategories\n";
echo "Service Categories: $serviceCategories\n";
echo "Null/Empty Type Categories: $nullTypeCategories\n";

if ($nullTypeCategories > 0) {
    echo "WARNING: Found $nullTypeCategories categories without a type.\n";
    Category::whereNull('type')->orWhere('type', '')->get()->each(function($c) {
        echo "  - ID: {$c->id}, Name: {$c->name}\n";
    });
}

echo "\n--- LISTING AUDIT ---\n";
$totalListings = Listing::count();
$productListings = Listing::where('type', 'product')->count();
$serviceListings = Listing::where('type', 'service')->count();

echo "Total Listings: $totalListings\n";
echo "Product Listings: $productListings\n";
echo "Service Listings: $serviceListings\n";

echo "\n--- CROSS-TYPE CONTAMINATION CHECK ---\n";
$mismatchedListings = Listing::join('categories', 'listings.category_id', '=', 'categories.id')
    ->whereColumn('listings.type', '!=', 'categories.type')
    ->select('listings.id', 'listings.title', 'listings.type as listing_type', 'categories.name as cat_name', 'categories.type as cat_type')
    ->get();

echo "Mismatched Listings (Listing type != Category type): " . $mismatchedListings->count() . "\n";
foreach ($mismatchedListings as $m) {
    echo "  - Listing #{$m->id} '{$m->title}' ({$m->listing_type}) is in Category '{$m->cat_name}' ({$m->cat_type})\n";
}

echo "\n--- HIERARCHY INTEGRITY CHECK ---\n";
$mismatchedHierarchy = Category::whereNotNull('categories.parent_id')
    ->join('categories as parents', 'categories.parent_id', '=', 'parents.id')
    ->whereColumn('categories.type', '!=', 'parents.type')
    ->select('categories.id', 'categories.name', 'categories.type', 'parents.name as parent_name', 'parents.type as parent_type')
    ->get();

echo "Mismatched Hierarchy (Child type != Parent type): " . $mismatchedHierarchy->count() . "\n";
foreach ($mismatchedHierarchy as $h) {
    echo "  - Category #{$h->id} '{$h->name}' ({$h->type}) has Parent '{$h->parent_name}' ({$h->parent_type})\n";
}
