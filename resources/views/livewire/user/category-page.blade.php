<?php

use function Livewire\Volt\state;
use function Livewire\Volt\mount;
use function Livewire\Volt\layout;
use function Livewire\Volt\computed;
use function Livewire\Volt\usesPagination;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Support\Str;

layout('layouts.app');

state(['category', 'filter' => 'all', 'sort' => 'latest']);
usesPagination();

mount(function (Category $category) {
    $this->category = $category->load(['parent', 'children:id,name,slug,parent_id']);
    
    // Track views safely with session throttling
    $sessionKey = 'category_viewed_' . $this->category->id;
    if (!session()->has($sessionKey)) {
        $this->category->incrementViews();
        session()->put($sessionKey, true);
    }
    
    // Maintain recently viewed categories
    $recentCategories = session()->get('recent_categories', []);
    if (!in_array($this->category->id, $recentCategories)) {
        array_unshift($recentCategories, $this->category->id);
        $recentCategories = array_slice($recentCategories, 0, 10);
        session()->put('recent_categories', $recentCategories);
    }
});

$listings = computed(function () {
    $categoryIds = [$this->category->id];

    if ($this->category->children->count()) {
        $categoryIds = array_merge(
            $categoryIds,
            $this->category->children->pluck('id')->toArray()
        );
    }

    $query = Listing::with(['store', 'category'])
        ->whereIn('listings.category_id', $categoryIds)
        ->publiclyVisible();

    if ($this->filter === 'product') {
        $query->where('listings.type', 'product');
    } elseif ($this->filter === 'service') {
        $query->where('listings.type', 'service');
    } elseif ($this->filter === 'featured') {
        $query->whereHas('category', function ($q) {
            $q->where('categories.is_featured', true);
        });
    }

    if ($this->sort === 'price_low_high') {
        $query->orderBy('listings.price', 'asc');
    } elseif ($this->sort === 'price_high_low') {
        $query->orderBy('listings.price', 'desc');
    } elseif ($this->sort === 'popular') {
        if (\Illuminate\Support\Facades\Schema::hasColumn('listings', 'views_count')) {
            $query->orderByDesc('listings.views_count');
        } else {
            $query->latest('listings.created_at');
        }
    } else {
        $query->latest('listings.created_at');
    }

    return $query->paginate(16);
});

$totalListings = computed(function () {
    return $this->listings->total();
});

$productsCount = computed(function () {
    $categoryIds = [$this->category->id];
    if ($this->category->children->count()) {
        $categoryIds = array_merge($categoryIds, $this->category->children->pluck('id')->toArray());
    }
    return Listing::whereIn('listings.category_id', $categoryIds)->publiclyVisible()->where('listings.type', 'product')->count();
});

$servicesCount = computed(function () {
    $categoryIds = [$this->category->id];
    if ($this->category->children->count()) {
        $categoryIds = array_merge($categoryIds, $this->category->children->pluck('id')->toArray());
    }
    return Listing::whereIn('listings.category_id', $categoryIds)->publiclyVisible()->where('listings.type', 'service')->count();
});

$relatedCategories = computed(function () {
    return Category::query()
        ->where('categories.status', 'active')
        ->where('categories.type', $this->category->type)
        ->where('categories.id', '!=', $this->category->id)
        ->when($this->category->parent_id, function ($q) {
            $q->where('categories.parent_id', $this->category->parent_id);
        }, function ($q) {
            $q->whereNull('categories.parent_id');
        })
        ->orderByDesc('categories.popularity_score')
        ->take(8)
        ->get();
});

$recentlyViewedCategories = computed(function () {
    $recentIds = session()->get('recent_categories', []);
    $recentIds = array_filter($recentIds, fn($id) => $id != $this->category->id);
    
    if (empty($recentIds)) {
        return collect();
    }
    
    return Category::query()
        ->whereIn('categories.id', $recentIds)
        ->where('categories.status', 'active')
        ->get()
        ->sortBy(function($model) use ($recentIds) {
            return array_search($model->id, $recentIds);
        });
});

?>

<div>
    @section('title', $category->meta_title ?? $category->name)
    @section('meta_description', $category->meta_description ?? Str::limit($category->description, 150))
    @section('canonical_url', url()->current())

    {{-- Breadcrumbs --}}
    <div class="bg-white dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center text-sm font-medium text-zinc-500 dark:text-zinc-400">
            <a href="{{ route('home') }}" class="hover:text-sky-600 dark:hover:text-sky-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Home</a>
            <svg class="h-4 w-4 mx-2 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @if($category->type === 'product')
                <a href="{{ route('products.index') }}" class="hover:text-sky-600 dark:hover:text-sky-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Products</a>
            @else
                <a href="{{ route('services.index') }}" class="hover:text-sky-600 dark:hover:text-sky-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Services</a>
            @endif
            <svg class="h-4 w-4 mx-2 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @if($category->parent)
                <a href="{{ route('category.show', $category->parent->slug) }}" class="hover:text-sky-600 dark:hover:text-sky-400 transition-colors truncate max-w-[120px]">{{ $category->parent->name }}</a>
                <svg class="h-4 w-4 mx-2 text-zinc-300 dark:text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @endif
            <span class="text-zinc-900 dark:text-zinc-100 truncate max-w-[120px] sm:max-w-xs">{{ $category->name }}</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">
        {{-- Category Header --}}
        <div class="mb-10">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <h1 class="text-4xl font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-5xl">{{ $category->name }}</h1>
                
                {{-- Badges --}}
                @if($category->popularity_score >= 100)
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400 ring-1 ring-inset ring-orange-500/20">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path></svg>
                        Trending
                    </span>
                @elseif($category->popularity_score >= 50)
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 ring-1 ring-inset ring-blue-500/20">
                        Popular
                    </span>
                @endif
                
                @if($category->is_featured)
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400 ring-1 ring-inset ring-sky-500/20">
                        Featured
                    </span>
                @endif
            </div>

            @if($category->description)
                <p class="text-lg text-zinc-600 dark:text-zinc-400 max-w-3xl">{{ $category->description }}</p>
            @endif
        </div>

        {{-- Child Categories Pills --}}
        @if($category->children->count() > 0)
            <div class="mb-10 flex overflow-x-auto pb-4 gap-3 snap-x -mx-6 px-6 sm:mx-0 sm:px-0">
                <a href="{{ route('category.show', $category->slug) }}" class="flex-none snap-center px-4 py-2 rounded-full bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-bold text-sm shadow-sm ring-1 ring-inset ring-zinc-900 dark:ring-white">
                    All in {{ $category->name }}
                </a>
                @foreach($category->children as $child)
                    <a href="{{ route('category.show', $child->slug) }}" class="flex-none snap-center px-4 py-2 rounded-full bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 font-medium text-sm shadow-sm ring-1 ring-inset ring-zinc-200 dark:ring-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Filters and Sorting --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 mb-8 pb-6 border-b border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0 -mx-6 px-6 sm:mx-0 sm:px-0">
                <button wire:click="$set('filter', 'all')" class="flex-none px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $filter === 'all' ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    All
                </button>
                <button wire:click="$set('filter', 'product')" class="flex-none px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $filter === 'product' ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Products
                </button>
                <button wire:click="$set('filter', 'service')" class="flex-none px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $filter === 'service' ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Services
                </button>
                <button wire:click="$set('filter', 'featured')" class="flex-none px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $filter === 'featured' ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Featured
                </button>
            </div>

            <div class="flex items-center gap-4 w-full sm:w-auto">
                <span class="text-sm text-zinc-500 dark:text-zinc-400 whitespace-nowrap">{{ $this->totalListings }} results</span>
                <select wire:model.live="sort" class="w-full sm:w-auto bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 text-sm rounded-lg focus:ring-sky-500 focus:border-sky-500 block px-3 py-2">
                    <option value="latest">Latest</option>
                    <option value="price_low_high">Price Low &rarr; High</option>
                    <option value="price_high_low">Price High &rarr; Low</option>
                    <option value="popular">Most Popular</option>
                </select>
            </div>
        </div>

        {{-- Listings Grid --}}
        @if($this->listings->count() > 0)
            @if($category->type === 'service')
                {{-- Service Layout: Trust and Provider Focused --}}
                <div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($this->listings as $listing)
                        <x-service-card :listing="$listing" />
                    @endforeach
                </div>
            @else
                {{-- Product Layout: Dense and Shopping Focused --}}
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($this->listings as $listing)
                        @if($listing->type === 'service')
                            <x-service-card :listing="$listing" />
                        @else
                            @include('user.partials.product-card', ['product' => $listing])
                        @endif
                    @endforeach
                </div>
            @endif
            
            <div class="mt-12">
                {{ $this->listings->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="py-20 flex flex-col items-center justify-center text-center px-4 bg-zinc-50 dark:bg-zinc-950/50 rounded-3xl border border-dashed border-zinc-200 dark:border-zinc-800">
                <div class="h-20 w-20 rounded-full bg-zinc-100 dark:bg-zinc-900 flex items-center justify-center text-zinc-400 dark:text-zinc-600 mb-6">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-2">No listings found in this category yet.</h3>
                <p class="text-zinc-500 dark:text-zinc-400 max-w-sm mx-auto mb-8">Browse other marketplace categories or check back later for new offerings.</p>
                <a href="{{ route('home') }}#categories" class="rounded-full bg-sky-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Explore Other Categories
                </a>
            </div>
        @endif

        {{-- Related Categories --}}
        @if($this->relatedCategories->count() > 0)
        <div class="mt-20 pt-10 border-t border-zinc-200 dark:border-zinc-800/50">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white mb-6">Related Categories</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($this->relatedCategories as $related)
                    <a href="{{ route('category.show', $related->slug) }}" class="group flex items-center gap-4 p-4 rounded-2xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800 hover:border-sky-500 dark:hover:border-sky-500 hover:shadow-md transition-all duration-300">
                        <div class="h-10 w-10 rounded-full bg-zinc-50 dark:bg-zinc-800 border border-zinc-100 dark:border-zinc-700 flex items-center justify-center text-zinc-500 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                            @if($related->icon)
                                <i class="{{ $related->icon }} text-lg"></i>
                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-zinc-900 dark:text-zinc-100 text-sm truncate group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">{{ $related->name }}</h3>
                            @if($related->popularity_score >= 100)
                                <p class="text-xs text-orange-600 dark:text-orange-400 font-medium">Trending</p>
                            @else
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $related->type === 'product' ? 'Products' : 'Services' }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recently Viewed Categories --}}
        @if($this->recentlyViewedCategories->count() > 0)
        <div class="mt-12 pt-10 border-t border-zinc-200 dark:border-zinc-800/50">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white mb-6">Recently Viewed</h2>
            <div class="flex overflow-x-auto pb-4 gap-4 snap-x -mx-6 px-6 sm:mx-0 sm:px-0">
                @foreach($this->recentlyViewedCategories as $recent)
                    <a href="{{ route('category.show', $recent->slug) }}" class="flex-none snap-start group flex flex-col p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-950/50 border border-zinc-200 dark:border-zinc-800 hover:border-sky-500 dark:hover:border-sky-500 transition-colors w-48">
                        <div class="h-8 w-8 rounded-full bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800 flex items-center justify-center text-zinc-500 mb-3 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                            @if($recent->icon)
                                <i class="{{ $recent->icon }} text-sm"></i>
                            @else
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <h3 class="font-bold text-zinc-900 dark:text-zinc-100 text-sm line-clamp-1 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">{{ $recent->name }}</h3>
                        <p class="text-xs text-zinc-500 mt-1 line-clamp-2">Continue browsing</p>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
