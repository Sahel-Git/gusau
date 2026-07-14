<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;

$user = User::has('store')->first();
if (!$user) {
    dump("No user with a store found.");
    exit;
}

$category = Category::where('slug', 'solar-panels')->first();
if (!$category) {
    dump("Category not found.");
    exit;
}

$attributes = $category->attributes()->where('is_active', true)->orderByPivot('sort_order')->get();

$technical_specifications = [];
foreach ($attributes as $attr) {
    if ($attr->type === 'number') {
        $technical_specifications[$attr->slug] = 550; // Mock numeric value
    } elseif ($attr->type === 'text') {
        $technical_specifications[$attr->slug] = "MockText";
    }
}

// Convert numbers properly like the component does
$specsToSave = [];
foreach ($attributes as $attribute) {
    $val = $technical_specifications[$attribute->slug] ?? null;
    if ($val !== null && $val !== '') {
        $specsToSave[$attribute->slug] = $attribute->type === 'number' ? (float)$val : $val;
    }
}

$listing = Listing::create([
    'store_id' => $user->store->id,
    'category_id' => $category->id,
    'type' => 'product',
    'title' => 'Test Solar Panel 3.2B',
    'slug' => 'test-solar-panel-3-2-b-' . uniqid(),
    'description' => 'A rigorous test for Sprint 3.2B',
    'price' => 150000,
    'stock' => 10,
    'technical_specifications' => $specsToSave,
    'status' => 'pending',
    'images' => [],
]);

dump("Listing created successfully with ID: " . $listing->id);
dump($listing->technical_specifications);

$listing->delete(); // Clean up
