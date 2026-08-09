<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\BusinessActivationService;
use App\Constants\CapabilityName;

new #[Layout('components.layouts.app')] class extends Component {
    public function mount()
    {
        if (auth()->user()->hasCapability(CapabilityName::BUSINESS)) {
            $this->redirect(route('business.dashboard'), navigate: true);
        }
    }

    public function activateBusiness(BusinessActivationService $activationService)
    {
        $success = $activationService->activate(auth()->user());

        if ($success) {
            $this->redirect(route('business.dashboard'), navigate: true);
        }
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center">
    <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-violet-100 text-violet-600 dark:bg-violet-500/20 dark:text-violet-400 mx-auto mb-6">
        <flux:icon name="building-storefront" class="size-10" />
    </div>
    
    <h1 class="text-4xl font-extrabold tracking-tight text-zinc-950 dark:text-white mb-4">
        Business Centre
    </h1>
    
    <div class="text-lg text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-10 leading-relaxed space-y-6">
        <p>The Business Workspace gives you professional tools to grow your energy business.</p>
        
        <div class="text-left bg-zinc-50 dark:bg-zinc-900 rounded-xl p-6 border border-zinc-200 dark:border-zinc-800 shadow-sm">
            <h3 class="font-bold text-zinc-900 dark:text-white mb-4 text-center">You'll be able to:</h3>
            <ul class="space-y-3 max-w-sm mx-auto text-sm sm:text-base">
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Sell solar products</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Offer installation services</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Receive customer quote requests</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Manage orders</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Track earnings</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> View analytics</li>
                <li class="flex items-center gap-3"><flux:icon name="check-circle" class="size-5 text-emerald-500" /> Build your business profile</li>
            </ul>
        </div>
    </div>

    <div class="flex flex-col items-center gap-4">
        <flux:button wire:click="activateBusiness" variant="primary" class="h-12 px-8 text-lg shadow-sm" wire:loading.attr="disabled">
            Activate Business Workspace
        </flux:button>
        
        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200 mt-4 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
            ← Return to Dashboard
        </a>
    </div>
</div>
