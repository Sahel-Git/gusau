<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Store;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $listingColumns = ['id', 'store_id', 'category_id', 'type', 'title', 'slug', 'price', 'images', 'rating_avg', 'reviews_count', 'technical_specifications', 'stock', 'availability'];
        $storeColumns = ['id', 'name', 'slug', 'logo_path', 'cover_path', 'banner_path', 'status', 'is_verified', 'availability_status'];
        $categoryColumns = ['id', 'name', 'slug', 'parent_id'];

        $trendingProducts = Listing::select($listingColumns)
            ->products()
            ->publiclyVisible()
            ->with([
                'store' => fn($q) => $q->select($storeColumns),
                'category' => fn($q) => $q->select($categoryColumns)
            ])
            ->latest()
            ->take(8)
            ->get();

        $fastDeliveryProducts = Listing::select($listingColumns)
            ->products()
            ->publiclyVisible()
            ->with([
                'store' => fn($q) => $q->select($storeColumns),
                'category' => fn($q) => $q->select($categoryColumns)
            ])
            ->take(8)
            ->get();

        $recommendedProducts = Listing::select($listingColumns)
            ->products()
            ->publiclyVisible()
            ->with([
                'store' => fn($q) => $q->select($storeColumns),
                'category' => fn($q) => $q->select($categoryColumns)
            ])
            ->inRandomOrder()
            ->take(8)
            ->get();

        $vendors = Store::select($storeColumns)
            ->active()
            ->withExists([
                'listings as has_products' => fn($q) => $q->where('type', 'product')->publiclyVisible(),
                'listings as has_services' => fn($q) => $q->where('type', 'service')->publiclyVisible()
            ])
            ->latest()
            ->take(6)
            ->get();

        $serviceCategoriesColumns = ['id', 'name', 'slug', 'description', 'icon', 'image_path'];
        $serviceCategories = Category::select($serviceCategoriesColumns)
            ->services()
            ->active()
            ->withCount(['listings as providers_count' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->inRandomOrder()
            ->take(4)
            ->get();

        $recentlyViewedQuery = \App\Models\RecentlyViewedListing::query();
        if (auth()->check()) {
            $recentlyViewedQuery->where('user_id', auth()->id());
        } else {
            $recentlyViewedQuery->where('session_id', session()->getId());
        }
        
        $recentlyViewedIds = $recentlyViewedQuery->orderBy('viewed_at', 'desc')
            ->take(10)
            ->pluck('listing_id');

        $recentlyViewed = Listing::select($listingColumns)
            ->publiclyVisible()
            ->whereIn('id', $recentlyViewedIds)
            ->with([
                'store' => fn($q) => $q->select($storeColumns),
                'category' => fn($q) => $q->select($categoryColumns)
            ])
            ->get()
            ->sortBy(function($listing) use ($recentlyViewedIds) {
                return array_search($listing->id, $recentlyViewedIds->toArray());
            })
            ->values();

        return view('user.home', compact(
            'trendingProducts',
            'fastDeliveryProducts',
            'recommendedProducts',
            'vendors',
            'serviceCategories',
            'recentlyViewed'
        ));
    }
}
