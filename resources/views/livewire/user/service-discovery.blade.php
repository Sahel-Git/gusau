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

// Categories for Sidebar (Keeping logic intact to prevent backend changes, even if UI is replaced)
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

?>
<div class="min-h-screen bg-[#fafaf9] dark:bg-zinc-950">
    <style>.no-scrollbar::-webkit-scrollbar { display: none; }.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }</style>

    {{-- Global Loading State --}}
    <div wire:loading class="fixed inset-0 z-[100] flex items-center justify-center bg-white/20 dark:bg-zinc-950/20 backdrop-blur-[2px]">
        <div class="w-12 h-12 border-4 border-sky-600 border-t-transparent rounded-full animate-spin"></div>
    </div>

    {{-- Hero Area --}}
    <div class="relative bg-gradient-to-b from-[#fafaf9] via-[#f0f9ff] to-white dark:from-zinc-950 dark:via-sky-950/10 dark:to-zinc-900 border-b border-zinc-200 dark:border-zinc-800 pt-10 pb-20">
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <div class="max-w-3xl mx-auto">
                <div class="text-sky-600 dark:text-sky-400 text-xs font-black uppercase tracking-[0.2em] mb-4">
                    Find Trusted Energy Professionals
                </div>
                <h1 class="text-4xl lg:text-5xl font-black text-zinc-900 dark:text-white tracking-tight mb-5 leading-tight">
                    Reliable Energy Services,<br/>
                    <span class="text-sky-600">Expert Solutions</span>
                </h1>
                <p class="text-base lg:text-lg text-zinc-600 dark:text-zinc-400 mb-0 leading-relaxed max-w-2xl mx-auto">
                    Connect with verified solar experts for installation, maintenance, repairs and energy consultations across Northern Nigeria.
                </p>
            </div>
        </div>
    </div>

    {{-- Search Section (Overlapping) --}}
    <div class="max-w-4xl mx-auto px-6 -mt-10 relative z-20">
        <div class="flex flex-col md:flex-row gap-2 p-2 bg-white dark:bg-zinc-900 rounded-[2rem] shadow-xl shadow-sky-900/5 border border-zinc-100 dark:border-zinc-800">
            <div class="flex-1 flex items-center gap-3 px-6 py-4 md:py-3">
                <svg class="w-6 h-6 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="What service do you need?" class="bg-transparent border-none focus:ring-0 w-full text-base md:text-lg text-zinc-900 dark:text-white placeholder-zinc-400">
            </div>
            <div class="w-px h-10 bg-zinc-200 dark:bg-zinc-800 hidden md:block self-center"></div>
            <div class="h-px w-full bg-zinc-100 dark:bg-zinc-800 md:hidden"></div>
            <div class="flex-1 flex items-center gap-3 px-6 py-4 md:py-3">
                <svg class="w-6 h-6 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <input wire:model.live.debounce.300ms="location" type="text" placeholder="City or Area" class="bg-transparent border-none focus:ring-0 w-full text-base md:text-lg text-zinc-900 dark:text-white placeholder-zinc-400">
            </div>
            <button class="bg-sky-600 hover:bg-amber-500 text-white px-10 py-4 md:py-0 rounded-[1.5rem] md:rounded-[1.5rem] font-black transition-colors min-h-[48px] text-base focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Search</button>
        </div>
    </div>

    {{-- Discovery Engine --}}
    @if(!$search && !$selectedCategoryId && $filter === 'all')
    <div class="max-w-7xl mx-auto px-6 pt-24 pb-12">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-zinc-900 dark:text-white mb-2">Explore by Energy Need</h2>
            <p class="text-zinc-500 dark:text-zinc-400">What are you looking for today? Quick access to trusted renewable energy services.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @php
                $discoveryCards = [
                    ['title' => 'Solar Installation', 'desc' => 'Complete home & business setups', 'icon' => 'M12 3v2m0 14v2m9-9h-2M5 12H3m14.071-7.071l-1.414 1.414M6.343 17.657l-1.414 1.414m12.728 0l-1.414-1.414M6.343 6.343L4.929 4.929M12 17a5 5 0 100-10 5 5 0 000 10z'],
                    ['title' => 'Battery Services', 'desc' => 'Storage replacement & testing', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'],
                    ['title' => 'Inverter Services', 'desc' => 'Repairs and configurations', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['title' => 'Maintenance & Repairs', 'desc' => 'Routine checkups & fixes', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['title' => 'Energy Audit', 'desc' => 'Efficiency & load analysis', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    ['title' => 'Solar Cleaning', 'desc' => 'Panel washing & clearing', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
                    ['title' => 'Electrical Upgrades', 'desc' => 'Wiring and DB modernization', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                    ['title' => 'Hybrid Power Systems', 'desc' => 'Grid-tied & off-grid solutions', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                    ['title' => 'Emergency Repairs', 'desc' => 'Rapid response fixing', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['title' => 'Commercial Solutions', 'desc' => 'Large scale installations', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ];
            @endphp
            
            @foreach($discoveryCards as $card)
                <button wire:click="$set('search', '{{ $card['title'] }}')" class="group flex flex-col p-6 bg-white dark:bg-zinc-900 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all border border-zinc-100 dark:border-zinc-800 text-left w-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <div class="w-14 h-14 rounded-full bg-[#f0f9ff] dark:bg-sky-900/20 text-sky-600 dark:text-sky-400 flex items-center justify-center mb-5 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-base font-black text-zinc-900 dark:text-white mb-1 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">{{ $card['title'] }}</h3>
                    <p class="text-xs text-zinc-500 line-clamp-1 mb-4">{{ $card['desc'] }}</p>
                    <span class="mt-auto text-xs font-bold text-sky-600 dark:text-sky-400 flex items-center gap-1 group-hover:gap-2 transition-all">
                        Find Experts <span>&rarr;</span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Trust Strip --}}
    <div class="max-w-7xl mx-auto px-6 mb-16">
        <div class="bg-[#f0f9ff] dark:bg-sky-900/10 border border-sky-100 dark:border-sky-900/20 rounded-[2rem] p-8 md:p-12 flex flex-col lg:flex-row items-center justify-between gap-10 shadow-sm">
            <div class="flex items-center gap-6 lg:max-w-md">
                <div class="w-16 h-16 rounded-full bg-white dark:bg-zinc-900 shadow-sm flex items-center justify-center shrink-0 border border-sky-100 dark:border-sky-800 text-sky-500">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-sky-900 dark:text-sky-100 leading-tight mb-2">
                        Verified.<br/>Trusted. Local.
                    </h3>
                    <p class="text-sm text-sky-700/80 dark:text-sky-300/80">Every professional on SahelEnergy is verified, reviewed and trusted.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-x-12 gap-y-8 w-full lg:w-auto">
                <div>
                    <div class="text-3xl font-black text-zinc-900 dark:text-white">200+</div>
                    <div class="text-xs font-bold text-sky-700 dark:text-sky-400 uppercase tracking-widest mt-1">Verified Pros</div>
                </div>
                <div>
                    <div class="text-3xl font-black text-zinc-900 dark:text-white">1000+</div>
                    <div class="text-xs font-bold text-sky-700 dark:text-sky-400 uppercase tracking-widest mt-1">Projects</div>
                </div>
                <div>
                    <div class="text-3xl font-black text-zinc-900 dark:text-white flex items-center gap-1">4.8<span class="text-amber-500 text-2xl">★</span></div>
                    <div class="text-xs font-bold text-sky-700 dark:text-sky-400 uppercase tracking-widest mt-1">Avg Rating</div>
                </div>
                <div>
                    <div class="text-xl font-black text-zinc-900 dark:text-white max-w-[140px] leading-tight">Northern Nigeria</div>
                    <div class="text-xs font-bold text-sky-700 dark:text-sky-400 uppercase tracking-widest mt-1">Serving</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Professionals / Results Section --}}
    <div class="max-w-7xl mx-auto px-6 pb-20">
        @if(!$search && !$selectedCategoryId && $filter === 'all')
            <section class="mb-20">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Top Rated Professionals</h2>
                        <p class="text-zinc-500 dark:text-zinc-400 mt-1">The highest reviewed experts in the region.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($this->topRated as $listing)<x-service-card :listing="$listing" wire:key="top-{{ $listing->id }}" />@endforeach
                </div>
            </section>
            
            <section class="mb-20">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Recently Active</h2>
                        <p class="text-zinc-500 dark:text-zinc-400 mt-1">Experts who are online and taking requests.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($this->recentlyActive as $listing)<x-service-card :listing="$listing" wire:key="active-{{ $listing->id }}" />@endforeach
                </div>
            </section>
            
            <section>
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-black text-zinc-900 dark:text-white">New to SahelEnergy</h2>
                        <p class="text-zinc-500 dark:text-zinc-400 mt-1">The latest certified solar professionals.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($this->newListings as $listing)<x-service-card :listing="$listing" wire:key="new-{{ $listing->id }}" />@endforeach
                </div>
            </section>
        @else
            <div class="mb-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6 border-b border-zinc-200 dark:border-zinc-800 pb-6">
                <div>
                    <h2 class="text-3xl font-black text-zinc-900 dark:text-white">Search Results</h2>
                    <p class="text-zinc-500 dark:text-zinc-400 mt-1">{{ $this->allListings->total() }} professionals found @if($search) for "<span class="text-sky-600">{{ $search }}</span>" @endif</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="$set('filter', 'all')" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $filter === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">All</button>
                    <button wire:click="$set('filter', 'top_rated')" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $filter === 'top_rated' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Top Rated</button>
                    <button wire:click="$set('filter', 'active')" class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $filter === 'active' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Active</button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse($this->allListings as $listing)
                    <x-service-card :listing="$listing" wire:key="all-{{ $listing->id }}" />
                @empty
                    <div class="col-span-full py-24 text-center">
                        <div class="w-24 h-24 bg-zinc-50 dark:bg-zinc-800/50 rounded-full flex items-center justify-center mx-auto mb-6 text-zinc-300 dark:text-zinc-600">
                            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-zinc-900 dark:text-white mb-2">No professionals found</h3>
                        <p class="text-zinc-500 max-w-sm mx-auto">We couldn't find any professionals matching your search criteria. Try adjusting your filters or location.</p>
                        <button wire:click="$set('search', ''); $set('location', ''); $set('selectedCategoryId', null); $set('filter', 'all');" class="mt-8 px-6 py-3 bg-sky-50 text-sky-600 font-bold rounded-xl hover:bg-sky-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Clear All Filters</button>
                    </div>
                @endforelse
            </div>
            <div class="mt-16">{{ $this->allListings->links() }}</div>
        @endif
    </div>
</div>
