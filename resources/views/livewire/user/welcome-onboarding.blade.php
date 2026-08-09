<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component {
    public array $customer_type = [];
    public array $primary_interest = [];
    public bool $completed = false;

    public function toggleCustomerType($type)
    {
        if (in_array($type, $this->customer_type)) {
            $this->customer_type = array_values(array_diff($this->customer_type, [$type]));
        } else {
            $this->customer_type[] = $type;
        }
    }

    public function togglePrimaryInterest($interest)
    {
        if (in_array($interest, $this->primary_interest)) {
            $this->primary_interest = array_values(array_diff($this->primary_interest, [$interest]));
        } else {
            $this->primary_interest[] = $interest;
        }
    }

    public function submit()
    {
        $user = Auth::user();
        $user->update([
            'customer_type' => count($this->customer_type) > 0 ? array_values($this->customer_type) : null,
            'primary_interest' => count($this->primary_interest) > 0 ? array_values($this->primary_interest) : null,
            'onboarding_completed_at' => now(),
        ]);

        $this->completed = true;
    }

    public function skip()
    {
        $user = Auth::user();
        $user->update([
            'customer_type' => null,
            'primary_interest' => null,
            'onboarding_completed_at' => now(),
        ]);

        $this->completed = true;
    }

    public function continueToDashboard()
    {
        // Now that onboarding_completed_at is set, they will pass through the dashboard resolver naturally
        return redirect()->route('dashboard');
    }
}; ?>

<div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50 to-blue-50 dark:from-neutral-900 dark:via-neutral-900 dark:to-slate-900 overflow-y-auto">
    <!-- Abstract Background Elements (Energy Horizon) -->
    <div class="fixed top-0 left-1/4 w-[800px] h-[800px] bg-amber-400/20 dark:bg-amber-500/10 rounded-full blur-[120px] mix-blend-multiply dark:mix-blend-screen pointer-events-none -translate-y-1/2"></div>
    <div class="fixed bottom-0 right-1/4 w-[600px] h-[600px] bg-sky-300/20 dark:bg-blue-500/10 rounded-full blur-[100px] mix-blend-multiply dark:mix-blend-screen pointer-events-none translate-y-1/3"></div>
    <div class="fixed top-1/3 left-0 w-full h-px bg-gradient-to-r from-transparent via-amber-400/30 to-transparent transform -skew-y-3 pointer-events-none"></div>
    
    <!-- Onboarding Card -->
    <div class="relative z-10 w-full max-w-4xl bg-white/70 dark:bg-neutral-900/70 backdrop-blur-2xl rounded-[2.5rem] shadow-2xl border border-white/40 dark:border-white/5 p-6 sm:p-12 overflow-hidden my-auto">
        
        @if($completed)
            <!-- Completion State -->
            <div class="flex flex-col items-center justify-center text-center py-16 animate-in fade-in zoom-in duration-500">
                <div class="flex h-24 w-24 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 mb-8 shadow-sm">
                    <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h1 class="text-4xl font-extrabold text-zinc-900 dark:text-white tracking-tight mb-4">You're all set!</h1>
                <p class="text-lg text-zinc-600 dark:text-zinc-400 max-w-md mx-auto mb-10">
                    Let's start exploring trusted energy products and services built for Northern Nigeria.
                </p>
                <flux:button wire:click="continueToDashboard" variant="primary" class="h-12 px-8 text-lg shadow-md hover:scale-105 transition-transform" wire:loading.attr="disabled">
                    Enter SahelEnergy
                </flux:button>
            </div>
        @else
            <!-- Questionnaire State -->
            <div class="flex flex-col items-center text-center mb-8">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 mb-6">
                    <x-auth.logo class="!gap-0 [&>span:nth-child(2)]:hidden" />
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight text-zinc-950 dark:text-white mb-3">Welcome to SahelEnergy!</h1>
                <p class="text-lg text-zinc-500 dark:text-zinc-400 max-w-xl mb-2">
                    Help us understand what brought you here so we can guide you to the right energy solutions.
                </p>
                <p class="text-sm text-zinc-400 dark:text-zinc-500 font-medium">
                    This step is optional. You may select multiple options. You can also skip this without affecting your account.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Customer Type -->
                <div>
                    <h2 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 text-xs">1</span>
                        Which best describes you?
                    </h2>
                    <div class="grid gap-3">
                        @php
                            $types = [
                                'Homeowner' => ['icon' => 'home', 'desc' => 'Power your home with reliable solar solutions.'],
                                'Tenant' => ['icon' => 'key', 'desc' => 'Find portable power options for your apartment.'],
                                'Business' => ['icon' => 'building-storefront', 'desc' => 'Reduce operating costs with dependable energy.'],
                                'Institution' => ['icon' => 'building-library', 'desc' => 'Support schools, clinics, and organizations.'],
                                'Installer' => ['icon' => 'wrench-screwdriver', 'desc' => 'Connect with customers and grow your business.'],
                            ];
                        @endphp
                        @foreach($types as $type => $data)
                            <button wire:click="toggleCustomerType('{{ $type }}')" type="button" class="group flex items-start gap-4 p-4 rounded-2xl border-2 transition-all text-left {{ in_array($type, $customer_type) ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-500/10 shadow-sm' : 'border-zinc-200 dark:border-zinc-800/60 bg-white/50 dark:bg-zinc-900/50 hover:border-amber-300 dark:hover:border-amber-700' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                <div class="flex-shrink-0 flex h-10 w-10 items-center justify-center rounded-full transition-colors {{ in_array($type, $customer_type) ? 'bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400 group-hover:bg-amber-50 group-hover:text-amber-500 dark:group-hover:bg-amber-500/10 dark:group-hover:text-amber-400' }}">
                                    <flux:icon name="{{ $data['icon'] }}" class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold text-zinc-900 dark:text-white">{{ $type }}</h3>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $data['desc'] }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Primary Interest -->
                <div>
                    <h2 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400 text-xs">2</span>
                        What is your primary goal?
                    </h2>
                    <div class="grid gap-3">
                        @php
                            $interests = [
                                'Buy Solar Products' => ['icon' => 'shopping-bag', 'desc' => 'Shop inverters, batteries, and solar panels.'],
                                'Find Installers' => ['icon' => 'magnifying-glass', 'desc' => 'Hire verified local energy professionals.'],
                                'Request Quotes' => ['icon' => 'document-text', 'desc' => 'Get a custom system designed for your needs.'],
                                'Sell Products' => ['icon' => 'presentation-chart-line', 'desc' => 'List your inventory to buyers across the North.'],
                                'Offer Installation Services' => ['icon' => 'bolt', 'desc' => 'Provide expert installation services.'],
                            ];
                        @endphp
                        @foreach($interests as $interest => $data)
                            <button wire:click="togglePrimaryInterest('{{ $interest }}')" type="button" class="group flex items-start gap-4 p-4 rounded-2xl border-2 transition-all text-left {{ in_array($interest, $primary_interest) ? 'border-blue-500 bg-blue-50/50 dark:bg-blue-500/10 shadow-sm' : 'border-zinc-200 dark:border-zinc-800/60 bg-white/50 dark:bg-zinc-900/50 hover:border-blue-300 dark:hover:border-blue-700' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                <div class="flex-shrink-0 flex h-10 w-10 items-center justify-center rounded-full transition-colors {{ in_array($interest, $primary_interest) ? 'bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400' : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400 group-hover:bg-blue-50 group-hover:text-blue-500 dark:group-hover:bg-blue-500/10 dark:group-hover:text-blue-400' }}">
                                    <flux:icon name="{{ $data['icon'] }}" class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="font-bold text-zinc-900 dark:text-white">{{ $interest }}</h3>
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $data['desc'] }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center mt-10 gap-4">
                <flux:button wire:click="submit" variant="primary" class="w-full sm:w-auto min-w-[280px] h-14 text-lg font-bold shadow-lg" wire:loading.attr="disabled">
                    Start Exploring SahelEnergy
                </flux:button>
                <button wire:click="skip" type="button" class="text-sm text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200 font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:loading.attr="disabled">
                    Skip for now
                </button>
            </div>
        @endif
    </div>
</div>
