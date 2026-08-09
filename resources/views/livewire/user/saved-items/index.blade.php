<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('user.layouts.workspace')] class extends Component {
    //
}; ?>

<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">Saved Items</h1>
        <p class="text-sm text-zinc-500 mt-1">Keep track of products and services you want to purchase later.</p>
    </div>

    <div class="text-center py-16 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-3xl p-8 shadow-sm">
        <flux:icon name="heart" class="w-12 h-12 text-zinc-300 mx-auto mb-4" />
        <h3 class="text-lg font-bold text-zinc-900 dark:text-white">No Saved Items</h3>
        <p class="text-sm text-zinc-500 mt-2 max-w-sm mx-auto">Click the heart icon on products or services to save them to this list.</p>
        <div class="mt-6">
            <a href="{{ route('products.index') }}" class="rounded-full bg-sky-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-sky-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>
                Explore Marketplace
            </a>
        </div>
    </div>
</div>
