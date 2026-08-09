<?php

use function Livewire\Volt\{state, computed, on};
use App\Services\ComparisonService;
use App\Models\Listing;

state(['isOpen' => false]);

$comparisonService = computed(fn () => app(ComparisonService::class));
$listings = computed(fn () => $this->comparisonService->getListings());

$toggle = function () {
    $this->isOpen = !$this->isOpen;
};

$remove = function (int $id) {
    app(ComparisonService::class)->remove($id);
    // If tray becomes empty after removal, close it
    if (app(ComparisonService::class)->getListings()->isEmpty()) {
        $this->isOpen = false;
    }
};

$clear = function () {
    app(ComparisonService::class)->clear();
    $this->isOpen = false;
};

// Listen for global events when an item is added from elsewhere
on(['add-to-compare' => function ($id) {
    $listing = Listing::find(is_array($id) ? $id['id'] : $id);
    if ($listing) {
        $result = app(ComparisonService::class)->add($listing);
        // Force state update
        if ($result['success']) {
            $this->isOpen = true;
        } else {
            // Flash error or handle error, for now dispatch browser event for toast
            $this->dispatch('notify', message: $result['message'], type: 'error');
        }
    }
}]);

?>

<div x-data="{ isOpen: @entangle('isOpen') }">
    @if($this->listings->isNotEmpty())
        {{-- Floating Action Button (when closed) --}}
        <div x-show="!isOpen" x-transition.opacity
             class="fixed bottom-6 right-6 z-50">
            <button wire:click="toggle" class="relative bg-sky-600 text-white p-4 rounded-full shadow-lg shadow-sky-600/30 hover:bg-sky-700 hover:scale-105 transition-all flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span class="absolute -top-2 -right-2 bg-emerald-500 text-white text-[10px] font-black w-6 h-6 rounded-full flex items-center justify-center border-2 border-white dark:border-zinc-900 shadow-sm">
                    {{ $this->listings->count() }}
                </span>
            </button>
        </div>

        {{-- Expanded Tray (when open) --}}
        <div x-show="isOpen" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-full opacity-0"
             class="fixed bottom-0 left-0 right-0 z-50 bg-white dark:bg-zinc-900 border-t border-zinc-200 dark:border-zinc-800 shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)] pb-safe-bottom"
             style="display: none;">
            
            <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <h3 class="text-sm font-black text-zinc-900 dark:text-white uppercase tracking-widest">Compare</h3>
                        <span class="text-xs font-bold text-zinc-500 bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded-full">{{ $this->listings->count() }} / 4</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <button wire:click="clear" class="text-sm font-bold text-zinc-500 hover:text-red-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Clear All</button>
                        <button wire:click="toggle" class="p-1 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex gap-4 overflow-x-auto pb-4 no-scrollbar">
                    @foreach($this->listings as $listing)
                        <div class="shrink-0 w-64 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-zinc-200 dark:border-zinc-700/50 p-3 flex gap-3 relative group">
                            <button wire:click="remove({{ $listing->id }})" class="absolute -top-2 -right-2 w-6 h-6 bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 rounded-full flex items-center justify-center border border-red-200 dark:border-red-800 opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-red-200 dark:hover:bg-red-900">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-zinc-200 dark:bg-zinc-700 shrink-0">
                                @if(!empty($listing->images))
                                    <img src="{{ Storage::url($listing->images[0]) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                <div class="text-xs font-bold text-zinc-900 dark:text-white truncate">{{ $listing->title }}</div>
                                <div class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-1">₦{{ number_format((float)$listing->price, 0) }}</div>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($this->listings->count() < 4)
                        <div class="shrink-0 w-64 border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-2xl flex flex-col items-center justify-center gap-2 text-zinc-400 dark:text-zinc-500">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="text-xs font-bold">Add item to compare</span>
                        </div>
                    @endif
                </div>

                @if($this->listings->count() >= 2)
                <div class="mt-4 flex justify-end">
                    <button class="bg-sky-600 hover:bg-sky-700 text-white px-6 py-2 rounded-xl text-sm font-bold shadow-lg shadow-sky-600/20 transition-all flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span>Compare {{ $this->listings->count() }} Items</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
                @else
                <div class="mt-4 flex justify-end">
                    <div class="px-6 py-2 rounded-xl text-sm font-bold text-zinc-400 dark:text-zinc-500 bg-zinc-100 dark:bg-zinc-800 cursor-not-allowed">
                        Select at least 2 items to compare
                    </div>
                </div>
                @endif
            </div>
        </div>
    @endif
</div>
