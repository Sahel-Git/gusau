<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;

class WelcomeController extends Controller
{
    public function index()
    {
        $featuredCategories = Category::query()
            ->withCount([
                'listings as approved_listings_count' => function ($query) {
                    $query->where('listings.status', 'approved');
                }
            ])
            ->withCount('children')
            ->whereNull('categories.parent_id')
            ->where('categories.status', 'active')
            ->where('categories.is_featured', true)
            ->orderBy('categories.sort_order')
            ->take(12)
            ->get();
            
        $trendingCategories = \Illuminate\Support\Facades\Cache::remember('trending_categories_home', 3600, function () {
            return Category::query()
                ->withCount([
                    'listings as approved_listings_count' => function ($query) {
                        $query->where('listings.status', 'approved');
                    }
                ])
                ->trending()
                ->whereNull('categories.parent_id')
                ->take(8)
                ->get();
        });
            
        $latestListings = Listing::publiclyVisible()->with(['store', 'category'])->latest()->take(6)->get();

        return view('welcome', compact('featuredCategories', 'trendingCategories', 'latestListings'));
    }
}
