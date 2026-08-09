<?php

use function Livewire\Volt\{state, computed, mount, layout};
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

layout('user.layouts.app');

state([
    'selectedParentId' => null,
    'search' => '',
    'commerceMode' => 'product',
]);

mount(function () {
    $this->commerceMode = request()->routeIs('services.*') ? 'service' : 'product';
    
    // Default to the first featured category or the first active parent
    $firstFeatured = Category::where('type', $this->commerceMode)->active()->featured()->whereNull('parent_id')->first();
    $this->selectedParentId = $firstFeatured->id ?? Category::where('type', $this->commerceMode)->active()->whereNull('parent_id')->orderBy('sort_order')->first()?->id;
});

// Optimized Category Tree Fetching
$categoriesData = computed(function () {
    $mode = $this->commerceMode;
    return Cache::remember("category_discovery_tree_{$mode}", 3600, function () use ($mode) {
        return [
            'featured' => Category::where('type', $mode)->active()->featured()->whereNull('parent_id')->orderBy('sort_order')->get(),
            'trending' => Category::where('type', $mode)->active()->trending()->whereNull('parent_id')->take(5)->get(),
            'all' => Category::where('type', $mode)->active()->whereNull('parent_id')->with(['children' => function($q) use ($mode) {
                $q->where('status', 'active')->where('type', $mode)->orderBy('sort_order');
            }])->orderBy('sort_order')->get(),
        ];
    });
});

$selectedParent = computed(function () {
    if (!$this->selectedParentId) return null;
    return Category::with(['children' => function($q) {
        $q->where('status', 'active')->orderBy('sort_order');
    }])->find($this->selectedParentId);
});

$selectCategory = function ($id) {
    $this->selectedParentId = $id;
    // On mobile, we might want to scroll to the top of the grid
    $this->dispatch('category-selected');
};

?>

<div class="min-h-screen bg-zinc-50 dark:bg-zinc-950" x-data="{ selectedId: @entangle('selectedParentId') }">
    @section('title', 'Discover Categories - SahelEnergy')

    {{-- Mobile: Horizontal Scroll Bar --}}
    <div class="lg:hidden sticky top-[120px] z-30 bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        <div class="flex overflow-x-auto py-3 px-4 gap-3 no-scrollbar snap-x">
            @foreach($this->categoriesData['all'] as $parent)
                <button 
                    wire:click="selectCategory({{ $parent->id }})"
                    @click="selectedId = {{ $parent->id }}; $el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' })"
                    class="flex-none snap-center px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 {{ $selectedParentId == $parent->id ? 'bg-sky-600 text-white shadow-md scale-105' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                >
                    {{ $parent->name }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="max-w-[1600px] mx-auto flex flex-col lg:flex-row">
        
        {{-- Desktop: Sticky Sidebar --}}
        <aside class="hidden lg:block w-72 h-[calc(100vh-120px)] sticky top-[120px] overflow-y-auto border-r border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-4 py-6 custom-scrollbar">
            
            {{-- Featured Section --}}
            @if($this->categoriesData['featured']->count() > 0)
                <div class="mb-8">
                    <h3 class="px-4 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-4">Featured</h3>
                    <div class="space-y-1">
                        @foreach($this->categoriesData['featured'] as $featured)
                            <button 
                                wire:click="selectCategory({{ $featured->id }})"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 group {{ $selectedParentId == $featured->id ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800/50' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                            >
                                <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-800 shadow-sm border border-zinc-100 dark:border-zinc-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    @if($featured->icon)
                                        <i class="{{ $featured->icon }} text-sm"></i>
                                    @else
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"/></svg>
                                    @endif
                                </div>
                                <span class="truncate">{{ $featured->name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Browse All Section --}}
            <div>
                <h3 class="px-4 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-4">Browse All</h3>
                <div class="space-y-1">
                    @foreach($this->categoriesData['all'] as $parent)
                        <button 
                            wire:click="selectCategory({{ $parent->id }})"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ $selectedParentId == $parent->id ? 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800/50' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                        >
                            <span class="truncate">{{ $parent->name }}</span>
                            @if($selectedParentId == $parent->id)
                                <svg class="ml-auto w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Trending Section (Bottom) --}}
            @if($this->categoriesData['trending']->count() > 0)
                <div class="mt-8 pt-8 border-t border-zinc-100 dark:border-zinc-800/50">
                    <h3 class="px-4 text-[10px] font-bold uppercase tracking-widest text-orange-500 mb-4">🔥 Trending</h3>
                    <div class="space-y-1">
                        @foreach($this->categoriesData['trending'] as $trend)
                            <button 
                                wire:click="selectCategory({{ $trend->id }})"
                                class="w-full flex items-center gap-3 px-4 py-2 text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                            >
                                <span>{{ $trend->name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>

        {{-- Discovery Grid --}}
        <main class="flex-1 p-6 lg:p-10" x-init="$watch('selectedId', value => window.scrollTo({ top: 0, behavior: 'smooth' }))">
            
            @if($this->selectedParent)
                <div class="mb-8 flex items-end justify-between">
                    <div>
                        <h2 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">{{ $this->selectedParent->name }}</h2>
                        <p class="text-zinc-500 dark:text-zinc-400 mt-1">Discover {{ $this->selectedParent->children->count() }} sub-categories</p>
                    </div>
                    <a href="{{ route('category.show', $this->selectedParent->slug) }}" class="text-sm font-bold text-sky-600 dark:text-sky-400 hover:underline">
                        View All Listings &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-3 md:grid-cols-5 xl:grid-cols-6 2xl:grid-cols-8 gap-4 lg:gap-6" wire:loading.class="opacity-50 transition-opacity duration-200">
                    @forelse($this->selectedParent->children as $child)
                        <a 
                            href="{{ route('category.show', $child->slug) }}" 
                            class="group flex flex-col items-center text-center gap-3 animate-in fade-in slide-in-from-bottom-4 duration-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                            style="animation-delay: {{ $loop->index * 30 }}ms"
                        >
                            <div class="relative w-full aspect-square rounded-[2rem] bg-white dark:bg-zinc-900 shadow-sm border border-zinc-100 dark:border-zinc-800 overflow-hidden group-hover:shadow-xl group-hover:-translate-y-2 group-hover:border-sky-500/50 transition-all duration-300">
                                @if($child->image_path)
                                    <img src="{{ Storage::url($child->image_path) }}" alt="{{ $child->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-zinc-50 dark:bg-zinc-800/50 text-zinc-300 dark:text-zinc-700">
                                        @if($child->icon)
                                            <i class="{{ $child->icon }} text-3xl"></i>
                                        @else
                                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @endif
                                    </div>
                                @endif
                                
                                {{-- Subtle overlay on hover --}}
                                <div class="absolute inset-0 bg-sky-600/0 group-hover:bg-sky-600/5 transition-colors"></div>
                            </div>
                            <span class="text-xs lg:text-sm font-bold text-zinc-700 dark:text-zinc-300 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors line-clamp-1 px-1">
                                {{ $child->name }}
                            </span>
                        </a>
                    @empty
                        <div class="col-span-full py-20 flex flex-col items-center justify-center text-center">
                            <div class="w-20 h-20 rounded-full bg-zinc-100 dark:bg-zinc-900 flex items-center justify-center text-zinc-400 mb-4">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">No sub-categories found</h3>
                            <p class="text-zinc-500 max-w-xs mt-2">This category doesn't have any sub-categories yet. Check back later!</p>
                        </div>
                    @endforelse
                </div>
            @endif
        </main>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #3f3f46; }

        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slide-in-from-bottom-4 { from { transform: translateY(1rem); } to { transform: translateY(0); } }
        .animate-in { animation-duration: 500ms; animation-fill-mode: both; }
        .fade-in { animation-name: fade-in; }
        .slide-in-from-bottom-4 { animation-name: slide-in-from-bottom-4; }
    </style>
</div>
