@props(['metrics'])

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4">

    {{-- Onboarding / Status Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-2">
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Workspace</div>
            <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="check-circle" class="size-5" /> Active</div>
        </div>
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Store</div>
            @if($metrics['store'])
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="check-circle" class="size-5" /> Created</div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500"><flux:icon name="x-circle" class="size-5" /> Not Created</div>
            @endif
        </div>
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Verification</div>
            @if($metrics['store'] && $metrics['store']->isActive())
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="check-circle" class="size-5" /> Verified</div>
            @else
                <div class="flex items-center gap-2 font-bold text-amber-500 dark:text-amber-500"><flux:icon name="clock" class="size-5" /> Pending</div>
            @endif
        </div>
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Publishing</div>
            @if($metrics['store'] && $metrics['store']->isActive())
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="lock-open" class="size-5" /> Enabled</div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500"><flux:icon name="lock-closed" class="size-5" /> Locked</div>
            @endif
        </div>
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Orders</div>
            @if($metrics['store'] && $metrics['store']->isActive())
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="lock-open" class="size-5" /> Enabled</div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500"><flux:icon name="lock-closed" class="size-5" /> Locked</div>
            @endif
        </div>
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50 p-4 shadow-sm flex flex-col justify-between">
            <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Payments</div>
            @if($metrics['store'] && $metrics['store']->isActive())
                <div class="flex items-center gap-2 font-bold text-emerald-600 dark:text-emerald-500"><flux:icon name="lock-open" class="size-5" /> Enabled</div>
            @else
                <div class="flex items-center gap-2 font-bold text-zinc-400 dark:text-zinc-500"><flux:icon name="lock-closed" class="size-5" /> Locked</div>
            @endif
        </div>
    </div>
    
    {{-- Store Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 p-6 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 to-transparent pointer-events-none"></div>
        <div class="relative z-10 flex items-center gap-4">
            <div class="h-16 w-16 rounded-xl bg-sky-600 text-white flex items-center justify-center text-2xl font-bold shadow-sky-500/30 shadow-lg">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    {{ Auth::user()->name }} Business
                    <span class="inline-flex ml-2 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border 
                        @if($metrics['store'] && $metrics['store']->isActive()) bg-teal-100 text-teal-800 dark:bg-teal-500/20 dark:text-teal-400 border-teal-200 dark:border-teal-500/30
                        @elseif($metrics['store'] && $metrics['store']->isSuspended()) bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400 border-red-200 dark:border-red-500/30
                        @else bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 border-amber-200 dark:border-amber-500/30 @endif">
                        {{ $metrics['store'] ? ucfirst($metrics['store']->status) : 'Unknown' }}
                    </span>
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Here is what is happening across your business operations today.</p>
            </div>
        </div>
    </div>

    {{-- Expanded Metrics Grid --}}
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <x-business.stat 
            title="Total Revenue" 
            value="₦{{ number_format($metrics['totalRevenue'], 2) }}" 
            iconColor="emerald" 
            subtitle="<span class='text-emerald-500 font-medium'>+0%</span> from last month">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </x-slot>
        </x-business.stat>

        <x-business.stat 
            title="Total Sales" 
            value="{{ $metrics['totalSales'] }}" 
            iconColor="orange" 
            subtitle="<span class='text-zinc-400 font-medium'>0</span> orders this week">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </x-slot>
        </x-business.stat>

        <x-business.stat 
            title="Active Offerings" 
            value="{{ $metrics['activeProducts'] }}<span class='text-sm text-zinc-500 ml-1 font-normal'>Prod</span> <span class='mx-2 text-zinc-300'>|</span> {{ $metrics['activeServices'] }}<span class='text-sm text-zinc-500 ml-1 font-normal'>Serv</span>" 
            iconColor="blue">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </x-slot>
        </x-business.stat>

        <x-business.stat 
            title="Store Views" 
            value="{{ $metrics['storeViews'] }}" 
            iconColor="pink" 
            subtitle="Last 30 days">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </x-slot>
        </x-business.stat>

        <x-business.stat 
            title="Open Quotes" 
            value="{{ $metrics['openQuotes'] }}" 
            iconColor="sky" 
            subtitle="Available opportunities">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </x-slot>
        </x-business.stat>

        <x-business.stat 
            title="Won Projects" 
            value="{{ $metrics['wonProjects'] }}" 
            iconColor="sky" 
            subtitle="Accepted by customers">
            <x-slot name="icon">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </x-slot>
        </x-business.stat>
    </div>

    {{-- Main Sections --}}
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Recent Sales Table --}}
        <div class="lg:col-span-2 rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
            <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Recent Sales</h2>
                <a href="#" class="text-sm font-semibold text-sky-600 hover:text-sky-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">View all &rarr;</a>
            </div>
            
            @if($metrics['recentSales']->isEmpty())
            <div class="p-12 flex flex-col items-center justify-center text-center">
                <div class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4 shadow-inner">
                    <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">No sales completed yet.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Order & Item</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Customer</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Amount</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Order Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                        @foreach($metrics['recentSales'] as $sale)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors duration-150">
                                <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm">
                                    <div class="font-medium text-zinc-900 dark:text-zinc-200">#{{ str_pad($sale->order_id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <div class="text-zinc-500">{{ $sale->listing->title ?? 'Deleted Item' }} (x{{ $sale->quantity }})</div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ optional($sale->order->user)->name ?? 'Guest' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-zinc-900 dark:text-zinc-200">
                                    ₦{{ number_format($sale->price * $sale->quantity, 2) }}
                                </td>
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

        {{-- Right-side Widget: Quote Centre Summary --}}
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden flex flex-col">
            <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Quote Centre</h2>
            </div>
            
            <div class="p-6 flex-grow flex flex-col gap-4">
                <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Open Quote Requests</span>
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
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Expiring Opportunities</span>
                    <span class="font-bold text-amber-600 dark:text-amber-400">{{ $metrics['expiringOpportunities'] }}</span>
                </div>
            </div>

            <div class="p-6 pt-0 mt-auto">
                <a wire:navigate href="#" class="w-full flex items-center justify-center gap-2 rounded-lg bg-zinc-900 dark:bg-zinc-100 px-4 py-2.5 text-sm font-semibold text-white dark:text-zinc-900 shadow-sm hover:bg-zinc-800 dark:hover:bg-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    View Quotes &rarr;
                </a>
            </div>
        </div>
    </div>

</div>
