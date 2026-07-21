<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    //
}; ?>

<div class="flex flex-col gap-6 w-full max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center">
    <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-violet-100 text-violet-600 dark:bg-violet-500/20 dark:text-violet-400 mx-auto mb-6">
        <flux:icon name="building-storefront" class="size-10" />
    </div>
    
    <h1 class="text-4xl font-extrabold tracking-tight text-zinc-950 dark:text-white mb-4">
        Vendor Centre
    </h1>
    
    <div class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 font-bold text-sm mx-auto mb-8">
        Coming Soon
    </div>

    <p class="text-lg text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-10 leading-relaxed">
        Join our verified vendor network. List your products and services, reach thousands of energy buyers across Northern Nigeria, and grow your business.
    </p>

    <div class="flex flex-col items-center gap-4">
        <flux:button variant="primary" class="h-12 px-8 text-lg shadow-sm">
            Register your interest
        </flux:button>
        
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200 mt-4 transition-colors">
            ← Return to Dashboard
        </a>
    </div>
</div>
