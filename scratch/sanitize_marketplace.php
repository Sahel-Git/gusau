<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

echo "--- STARTING SANITIZATION ---\n";

DB::transaction(function() {
    // 1. Convert any 'both' categories to 'product' as a safe default
    $bothCategories = Category::where('type', 'both')->get();
    foreach($bothCategories as $cat) {
        echo "Converting Category '{$cat->name}' from 'both' to 'product'\n";
        $cat->update(['type' => 'product']);
    }

    // 2. Specialized Split: Electronics
    // We already have Electronics (ID 1) as product (or just converted it).
    // Let's ensure a service counterpart exists for repair/installation.
    $electronicsService = Category::where('name', 'Electronic Services')->first();
    if (!$electronicsService) {
        echo "Creating 'Electronic Services' category...\n";
        $electronicsService = Category::create([
            'name' => 'Electronic Services',
            'slug' => 'electronic-services',
            'type' => 'service',
            'status' => 'active',
            'description' => 'Professional repair, installation and maintenance services for your electronic devices.'
        ]);
    }

    // 3. Fix Mismatched Listings
    // Find service listings that are currently in product categories
    $serviceListingsInProductCats = Listing::where('type', 'service')
        ->whereHas('category', function($q) {
            $q->where('type', 'product');
        })->get();

    foreach($serviceListingsInProductCats as $listing) {
        echo "Fixing service listing #{$listing->id} ('{$listing->title}')...\n";
        // If it was in Electronics, move to Electronic Services
        if ($listing->category->name === 'Electronics') {
            $listing->update(['category_id' => $electronicsService->id]);
            echo "  - Moved to 'Electronic Services'\n";
        } else {
            // Find another suitable service category or keep it as is but warn
            $fallback = Category::where('type', 'service')->first();
            if ($fallback) {
                $listing->update(['category_id' => $fallback->id]);
                echo "  - Moved to fallback service category '{$fallback->name}'\n";
            }
        }
    }

    // 4. Final Sweep: Ensure NO 'both' remains in listings either (though less likely)
    Listing::where('type', 'both')->update(['type' => 'product']);
});

echo "--- SANITIZATION COMPLETE ---\n";
