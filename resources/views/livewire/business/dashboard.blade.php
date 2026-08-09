<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\BusinessContext;
use App\Services\BusinessDashboardService;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component {
    public function with()
    {
        $user    = Auth::user();
        $context = new BusinessContext($user);
        $service = new BusinessDashboardService($user, $context);

        return [
            'metrics' => $service->getMetrics(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">

    @php
        /** @var \App\DataObjects\BusinessState $state */
        $state = $metrics['state'];
    @endphp

    {{-- Lifecycle Progress Bar --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        {{-- Workspace --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Workspace</div>
            <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Active
            </div>
        </div>

        {{-- Store --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Store</div>
            @if($state->hasStore)
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Created
                </div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Not Created
                </div>
            @endif
        </div>

        {{-- Verification --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Verification</div>
            @if($state->isVerified)
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Verified
                </div>
            @else
                <div class="flex items-center gap-2 font-bold text-amber-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pending
                </div>
            @endif
        </div>

        {{-- Publishing --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Publishing</div>
            @if($state->canPublish)
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Enabled
                </div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM10 9V7a2 2 0 114 0v2M9 9h6"/></svg>
                    Locked
                </div>
            @endif
        </div>

        {{-- Orders --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Orders</div>
            @if($state->canTrade)
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Enabled
                </div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM10 9V7a2 2 0 114 0v2M9 9h6"/></svg>
                    Locked
                </div>
            @endif
        </div>

        {{-- Payments --}}
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Payments</div>
            @if($state->canTrade)
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Enabled
                </div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM10 9V7a2 2 0 114 0v2M9 9h6"/></svg>
                    Locked
                </div>
            @endif
        </div>
    </div>

    {{-- Business Identity Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 p-6 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 to-transparent pointer-events-none"></div>
        <div class="relative z-10 flex items-center gap-4">
            <div class="h-16 w-16 rounded-xl bg-sky-600 text-white flex items-center justify-center text-2xl font-bold shadow-sky-500/30 shadow-lg">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    {{ Auth::user()->name }} Business
                    @if($state->isVerified)
                        <span class="inline-flex ml-2 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border bg-teal-100 text-teal-800 dark:bg-teal-500/20 dark:text-teal-400 border-teal-200 dark:border-teal-500/30">Active</span>
                    @elseif($state->hasStore)
                        <span class="inline-flex ml-2 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 border-amber-200 dark:border-amber-500/30">{{ ucfirst($state->metadata['store_status']) }}</span>
                    @else
                        <span class="inline-flex ml-2 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 border-zinc-200 dark:border-zinc-700">Setup Required</span>
                    @endif
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                    @if(!$state->hasStore)
                        Create your Store Profile to unlock publishing, orders, and commerce.
                    @else
                        Here is what is happening across your business operations today.
                    @endif
                </p>
            </div>
        </div>
        @if(!$state->hasStore)
            <a href="{{ route('business.store') }}" wire:navigate
               class="relative z-10 flex-shrink-0 rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Create Store &rarr;
            </a>
        @endif
    </div>

    @if(!$state->hasStore)
    {{-- No-Store Onboarding State --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 shadow-sm p-8">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-6">Get Started — Business Setup</h2>
            <ol class="relative border-l border-zinc-200 dark:border-zinc-700 space-y-8 ml-3">
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-white dark:ring-zinc-900 bg-sky-600 text-white font-bold text-sm">1</span>
                    <div class="pl-3">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Create your Store Profile</h3>
                        <p class="text-sm text-zinc-500 mt-1">Add your store name, bio, logo and contact information. This is how customers will find you.</p>
                        <a href="{{ route('business.store') }}" wire:navigate class="inline-flex items-center gap-1 mt-3 text-sm font-semibold text-sky-600 hover:text-sky-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Set Up Store <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </li>
                <li class="ml-6 opacity-50">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-white dark:ring-zinc-900 bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 font-bold text-sm">2</span>
                    <div class="pl-3">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Submit for Verification</h3>
                        <p class="text-sm text-zinc-500 mt-1">Once your store is reviewed and approved, publishing will be unlocked.</p>
                    </div>
                </li>
                <li class="ml-6 opacity-50">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-white dark:ring-zinc-900 bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 font-bold text-sm">3</span>
                    <div class="pl-3">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Publish Products & Services</h3>
                        <p class="text-sm text-zinc-500 mt-1">List your offerings on the SahelEnergy Marketplace.</p>
                    </div>
                </li>
                <li class="ml-6 opacity-50">
                    <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-4 ring-4 ring-white dark:ring-zinc-900 bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 font-bold text-sm">4</span>
                    <div class="pl-3">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Start Trading</h3>
                        <p class="text-sm text-zinc-500 mt-1">Receive orders, manage quotes, track revenue and grow your business.</p>
                    </div>
                </li>
            </ol>
        </div>

        <div class="flex flex-col gap-4">
            <div class="rounded-2xl bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 p-6">
                <h3 class="text-sm font-bold text-sky-900 dark:text-sky-300 mb-2">Business on SahelEnergy</h3>
                <p class="text-sm text-sky-700 dark:text-sky-400">Your Business Workspace is ready. Once your Store is set up and verified, you will unlock the full suite of commerce and analytics tools.</p>
            </div>
        </div>
    </div>

    @else
    {{-- Trading State — Metrics Grid --}}
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <x-business.stat title="Total Revenue" value="₦{{ number_format($metrics['totalRevenue'], 2) }}" iconColor="emerald" subtitle="<span class='text-emerald-500 font-medium'>Completed orders</span>">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></x-slot>
        </x-business.stat>

        <x-business.stat title="Total Sales" value="{{ $metrics['totalSales'] }}" iconColor="orange" subtitle="Completed orders">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></x-slot>
        </x-business.stat>

        <x-business.stat title="Active Offerings" value="{{ $metrics['activeProducts'] }}<span class='text-sm text-zinc-500 ml-1 font-normal'>Prod</span> <span class='mx-2 text-zinc-300'>|</span> {{ $metrics['activeServices'] }}<span class='text-sm text-zinc-500 ml-1 font-normal'>Serv</span>" iconColor="blue">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></x-slot>
        </x-business.stat>

        <x-business.stat title="Open Quotes" value="{{ $metrics['openQuotes'] }}" iconColor="sky" subtitle="Available opportunities">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></x-slot>
        </x-business.stat>

        <x-business.stat title="Won Projects" value="{{ $metrics['wonProjects'] }}" iconColor="sky" subtitle="Accepted by customers">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></x-slot>
        </x-business.stat>

        <x-business.stat title="Store Views" value="{{ $metrics['storeViews'] }}" iconColor="pink" subtitle="Last 30 days">
            <x-slot name="icon"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></x-slot>
        </x-business.stat>
    </div>

    {{-- Recent Sales + Quote Centre --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
            <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Recent Sales</h2>
                <a href="{{ route('business.orders.index') }}" wire:navigate class="text-sm font-semibold text-sky-600 hover:text-sky-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">View all &rarr;</a>
            </div>
            @if($metrics['recentSales']->isEmpty())
                <div class="p-12 flex flex-col items-center justify-center text-center">
                    <div class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4">
                        <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">No sales completed yet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Order & Item</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Customer</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Amount</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                            @foreach($metrics['recentSales'] as $sale)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm">
                                        <div class="font-medium text-zinc-900 dark:text-zinc-200">#{{ str_pad($sale->order_id, 4, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-zinc-500">{{ $sale->listing->title ?? 'Deleted Item' }} (x{{ $sale->quantity }})</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">{{ optional($sale->order->user)->name ?? 'Guest' }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-zinc-900 dark:text-zinc-200">₦{{ number_format($sale->price * $sale->quantity, 2) }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">{{ ucfirst(optional($sale->order)->status ?? 'Unknown') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden flex flex-col">
            <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Quote Centre</h2>
            </div>
            <div class="p-6 flex-grow flex flex-col gap-4">
                <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Open Requests</span>
                    <span class="font-bold text-zinc-900 dark:text-white">{{ $metrics['openQuotes'] }}</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Pending Responses</span>
                    <span class="font-bold text-zinc-900 dark:text-white">{{ $metrics['pendingResponses'] }}</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Accepted Quotes</span>
                    <span class="font-bold text-sky-600 dark:text-sky-400">{{ $metrics['wonProjects'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Expiring Soon</span>
                    <span class="font-bold text-amber-600 dark:text-amber-400">{{ $metrics['expiringOpportunities'] }}</span>
                </div>
            </div>
            <div class="p-6 pt-0 mt-auto">
                <a wire:navigate href="{{ route('business.quotes.index') }}" class="w-full flex items-center justify-center gap-2 rounded-lg bg-zinc-900 dark:bg-zinc-100 px-4 py-2.5 text-sm font-semibold text-white dark:text-zinc-900 shadow-sm hover:bg-zinc-800 dark:hover:bg-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    View Quotes &rarr;
                </a>
            </div>
        </div>
    </div>
    @endif

</div>
