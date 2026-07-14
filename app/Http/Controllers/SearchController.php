<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Store;
use App\Models\Category;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (empty($query) || strlen($query) < 2) {
            return view('user.search', [
                'query' => $query,
                'products' => collect(),
                'services' => collect(),
                'stores' => collect(),
                'categories' => collect(),
                'error' => 'Search term must be at least 2 characters long.'
            ]);
        }

        $products = Listing::products()->search($query)->publiclyVisible()->with(['store', 'category'])->take(8)->get();
        $services = Listing::services()->search($query)->publiclyVisible()->with(['store', 'category'])->take(8)->get();
        $stores = Store::active()->search($query)->take(6)->get();
        $categories = Category::active()->search($query)->take(6)->get();

        return view('user.search', compact('query', 'products', 'services', 'stores', 'categories'));
    }
}
