<?php

use function Livewire\Volt\{state, computed, mount, layout};
use App\Models\Category;
use App\Models\Listing;
use App\Models\Store;
use Illuminate\Support\Facades\Cache;

layout('user.layouts.app');

state([
    'selectedCategoryId' => null,
    'search' => '',
    'location' => '',
    'filter' => 'all', // all, top_rated, active, new, nearby
]);

mount(function () {
    $this->selectedCategoryId = request()->query('category');
});

// Categories for Sidebar
$categories = computed(function () {
    return Cache::remember('service_discovery_categories', 3600, function () {
        return Category::where('type', 'service')
            ->active()
            ->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();
    });
});

// Discovery Sections
$topRated = computed(function () {
    return Listing::services()
        ->publiclyVisible()
        ->with(['store', 'category'])
        ->orderByDesc('rating_avg')
        ->orderByDesc('reviews_count')
        ->take(8)
        ->get();
});

$recentlyActive = computed(function () {
    return Listing::services()
        ->publiclyVisible()
        ->with(['store', 'category'])
        ->latest('updated_at')
        ->take(8)
        ->get();
});

$newListings = computed(function () {
    return Listing::services()
        ->publiclyVisible()
        ->with(['store', 'category'])
        ->latest()
        ->take(8)
        ->get();
});

$allListings = computed(function () {
    $query = Listing::services()
        ->publiclyVisible()
        ->with(['store', 'category']);

    if ($this->search) {
        $query->where(function($q) {
            $q->where('title', 'like', '%' . $this->search . '%')
              ->orWhere('description', 'like', '%' . $this->search . '%')
              ->orWhereHas('store', fn($sq) => $sq->where('name', 'like', '%' . $this->search . '%'))
              ->orWhereHas('category', fn($cq) => $cq->where('name', 'like', '%' . $this->search . '%'));
        });
    }

    if ($this->location) {
        $query->where(function($q) {
            $q->where('city', 'like', '%' . $this->location . '%')
              ->orWhere('state', 'like', '%' . $this->location . '%')
              ->orWhere('service_area', 'like', '%' . $this->location . '%');
        });
    }

    if ($this->selectedCategoryId) {
        $query->where('category_id', $this->selectedCategoryId);
    }

    if ($this->filter === 'top_rated') {
        $query->orderByDesc('rating_avg');
    } elseif ($this->filter === 'active') {
        $query->latest('updated_at');
    } else {
        $query->latest();
    }

    return $query->paginate(12);
});

$selectCategory = function ($id) {
    $this->selectedCategoryId = $this->selectedCategoryId == $id ? null : $id;
};

?><div class="min-h-screen bg-zinc-50 dark:bg-zinc-950">
    <style>.no-scrollbar::-webkit-scrollbar { display: none; }.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }</style>

    {{-- Global Loading State --}}
    <div wire:loading class="fixed inset-0 z-[100] flex items-center justify-center bg-white/20 dark:bg-zinc-950/20 backdrop-blur-[2px]">
        <div class="w-12 h-12 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
    </div>

    {{-- Hero Area --}}
    <div class="relative bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 pt-32 pb-20 overflow-hidden">
        {{-- Background Decorations --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-500 rounded-full blur-[120px]"></div>
            <div class="absolute top-1/2 -right-24 w-64 h-64 bg-emerald-500 rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="max-w-3xl">
                <h1 class="text-4xl lg:text-6xl font-black text-zinc-900 dark:text-white tracking-tight mb-6 leading-[1.1]">
                    Hire Reliable <span class="text-indigo-600">Local Experts</span> For Your Needs.
                </h1>
                <p class="text-lg lg:text-xl text-zinc-500 dark:text-zinc-400 mb-10 leading-relaxed">
                    Find trusted professionals for cleaning, repairs, installations, and more. Trust-verified and ready to help today.
                </p>

                {{-- Intent-Based Search --}}
                <div class="flex flex-col sm:flex-row gap-3 p-2 bg-zinc-100 dark:bg-zinc-800 rounded-[2.5rem] shadow-inner">
                    <div class="flex-1 flex items-center gap-3 px-6 py-3">
                        <svg class="w-6 h-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="What service do you need today?" class="bg-transparent border-none focus:ring-0 w-full text-lg text-zinc-900 dark:text-white placeholder-zinc-400">
                    </div>
                    <div class="w-px h-10 bg-zinc-200 dark:bg-zinc-700 hidden sm:block self-center"></div>
                    <div class="flex-1 flex items-center gap-3 px-6 py-3">
                        <svg class="w-6 h-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input wire:model.live.debounce.300ms="location" type="text" placeholder="City or Area" class="bg-transparent border-none focus:ring-0 w-full text-lg text-zinc-900 dark:text-white placeholder-zinc-400">
                    </div>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-[2rem] font-black transition-all shadow-xl shadow-indigo-600/20 active:scale-95">Search</button>
                </div>

                {{-- Quick Suggestions --}}
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <span class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Popular:</span>
                    @foreach(['Cleaning', 'Repairs', 'Tailoring', 'Plumbing', 'Delivery'] as $suggest)
                        <button wire:click="$set('search', '{{ $suggest }}')" class="px-4 py-2 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-sm font-bold text-zinc-600 dark:text-zinc-400 hover:border-indigo-500 hover:text-indigo-600 transition-all">
                            {{ $suggest }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Category Scroll --}}
    <div class="lg:hidden sticky top-[150px] z-30 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="flex overflow-x-auto py-4 px-6 gap-3 no-scrollbar snap-x">
            <button wire:click="$set('selectedCategoryId', null)" class="flex-none snap-center px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all {{ !$selectedCategoryId ? 'bg-indigo-600 text-white shadow-lg' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500' }}">All</button>
            @foreach($this->categories as $category)
                <button wire:click="selectCategory({{ $category->id }})" class="flex-none snap-center px-6 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all {{ $selectedCategoryId == $category->id ? 'bg-indigo-600 text-white shadow-lg' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500' }}">{{ $category->name }}</button>
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row gap-12">
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="sticky top-40 space-y-10">
                <div>
                    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-6">Service Categories</h3>
                    <div class="space-y-1">
                        @foreach($this->categories as $category)
                            <button wire:click="selectCategory({{ $category->id }})" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ $selectedCategoryId == $category->id ? 'bg-indigo-600 text-white shadow-lg' : 'text-zinc-600 dark:text-zinc-400 hover:bg-white dark:hover:bg-zinc-900 hover:shadow-md' }}">
                                <span class="text-sm font-bold">{{ $category->name }}</span>
                                <svg class="w-4 h-4 transition-transform {{ $selectedCategoryId == $category->id ? 'rotate-90' : 'group-hover:translate-x-1' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                            @if($selectedCategoryId == $category->id && $category->children->count() > 0)
                                <div class="mt-2 ml-4 space-y-1 border-l-2 border-zinc-200 dark:border-zinc-800 pl-4 mb-4">
                                    @foreach($category->children as $child)
                                        <button wire:click="selectCategory({{ $child->id }})" class="w-full text-left px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $selectedCategoryId == $child->id ? 'text-indigo-600 dark:text-indigo-400' : 'text-zinc-500 hover:text-indigo-600' }}">{{ $child->name }}</button>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-6">Trust Filter</h3>
                    <div class="space-y-3">
                        @foreach([['id' => 'all', 'label' => 'All Services'], ['id' => 'top_rated', 'label' => 'Top Rated Experts'], ['id' => 'active', 'label' => 'Recently Active']] as $f)
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="radio" wire:model.live="filter" value="{{ $f['id'] }}" class="hidden">
                                <div class="w-5 h-5 rounded-full border-2 transition-all flex items-center justify-center {{ $filter === $f['id'] ? 'border-indigo-600 bg-indigo-600' : 'border-zinc-300 dark:border-zinc-700 group-hover:border-indigo-400' }}">
                                    @if($filter === $f['id'])<div class="w-1.5 h-1.5 bg-white rounded-full"></div>@endif
                                </div>
                                <span class="text-sm font-bold {{ $filter === $f['id'] ? 'text-zinc-900 dark:text-white' : 'text-zinc-500' }}">{{ $f['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            @if(!$search && !$selectedCategoryId && $filter === 'all')
                <section class="mb-16">
                    <h2 class="text-2xl font-black text-zinc-900 dark:text-white mb-8">Top Rated Pros</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($this->topRated as $listing)<x-service-card :listing="$listing" wire:key="top-{{ $listing->id }}" />@endforeach
                    </div>
                </section>
                <section class="mb-16">
                    <h2 class="text-2xl font-black text-zinc-900 dark:text-white mb-8">Recently Active</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($this->recentlyActive as $listing)<x-service-card :listing="$listing" wire:key="active-{{ $listing->id }}" />@endforeach
                    </div>
                </section>
                <section>
                    <h2 class="text-2xl font-black text-zinc-900 dark:text-white mb-8">New on Sahel DigiMart</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($this->newListings as $listing)<x-service-card :listing="$listing" wire:key="new-{{ $listing->id }}" />@endforeach
                    </div>
                </section>
            @else
                <div class="mb-8">
                    <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Results Found</h2>
                    <p class="text-zinc-500 mt-1">{{ $this->allListings->total() }} services found</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @forelse($this->allListings as $listing)
                        <x-service-card :listing="$listing" wire:key="all-{{ $listing->id }}" />
                    @empty
                        <div class="col-span-full py-20 text-center">
                            <div class="w-20 h-20 bg-zinc-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-6 text-zinc-400">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <h3 class="text-xl font-black text-zinc-900 dark:text-white mb-2">No experts found</h3>
                            <p class="text-zinc-500">Try adjusting your filters or search keywords.</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-12">{{ $this->allListings->links() }}</div>
            @endif
        </main>
    </div>
</div>
