<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\QuoteRequest;
use App\Models\Order;

new #[Layout('user.layouts.workspace')] class extends Component {
    public function getQuoteRequestsCountProperty(): int
    {
        return QuoteRequest::where('user_id', auth()->id())->count();
    }

    public function getRecentQuotesProperty()
    {
        return QuoteRequest::where('user_id', auth()->id())
            ->withCount('responses')
            ->latest()
            ->take(4)
            ->get();
    }

    public function getActiveOrdersCountProperty(): int
    {
        return Order::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'processing', 'shipping'])
            ->count();
    }

    public function getCompletedOrdersCountProperty(): int
    {
        return Order::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->count();
    }

    public function getRecentOrdersProperty()
    {
        return Order::where('user_id', auth()->id())
            ->latest()
            ->take(4)
            ->get();
    }
}; ?>

<div class="flex flex-col gap-4 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    {{-- Customer Welcome Banner --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-sky-600 to-sky-800 p-5 text-white shadow-sm">
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">
                    Welcome back, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <div class="mt-1.5 inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-semibold backdrop-blur-md">
                    <span>Marketplace Workspace</span>
                    <span class="text-white/40">•</span>
                    <span>Signed in as: 
                        @php
                            $identity = 'Marketplace Member';
                            if (auth()->user()->role === 'admin') {
                                $identity = 'Administrator';
                            } elseif (auth()->user()->hasCapability('business') || auth()->user()->role === 'vendor') {
                                $identity = 'Business Member';
                            }
                            echo $identity;
                        @endphp
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('home') }}" class="rounded-xl bg-white px-4 py-2 text-xs font-bold text-sky-600 shadow-sm transition-all hover:bg-sky-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                    Back to Homepage
                </a>
            </div>
        </div>
        <div class="absolute -right-20 -top-24 h-96 w-96 rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
    </div>

    {{-- Primary Actions --}}
    <div>
        <h2 class="text-xs font-semibold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-2">Primary Goals</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Action 1: Request Quote -->
            <a href="{{ route('quote.request') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-sky-300 dark:hover:border-sky-500/30 transition-all min-h-[140px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-9 w-9 rounded-lg bg-sky-50 dark:bg-sky-950/40 text-sky-600 dark:text-sky-400 flex items-center justify-center mb-3">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-sky-600">Request Quote</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Get custom quotes for energy projects.</p>
                </div>
            </a>

            <!-- Action 2: Browse Products -->
            <a href="{{ route('products.index') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-amber-300 dark:hover:border-amber-500/30 transition-all min-h-[140px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-9 w-9 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-3">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-amber-600">Browse Products</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Explore solar panels, inverters, and accessories.</p>
                </div>
            </a>

            <!-- Action 3: Browse Services -->
            <a href="{{ route('services.index') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-all min-h-[140px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-9 w-9 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-3">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-emerald-600">Browse Services</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Hire certified solar installers and engineers.</p>
                </div>
            </a>

            <!-- Action 4: Business Centre (Strategic Conversion Point) -->
            @if(auth()->user()->hasCapability('business') || auth()->user()->role === 'vendor')
                <a href="{{ route('business.dashboard') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-sky-50/50 dark:bg-sky-950/20 border-2 border-sky-200 dark:border-sky-900/50 shadow-sm hover:border-sky-355 transition-all min-h-[140px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                    <div>
                        <div class="h-9 w-9 rounded-lg bg-sky-600 text-white flex items-center justify-center mb-3 shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h3 class="text-sm font-extrabold text-sky-900 dark:text-sky-300">Business Workspace</h3>
                        <p class="text-xs text-sky-700/80 dark:text-sky-400 mt-1">Manage your business operations.</p>
                    </div>
                </a>
            @else
                <a href="{{ route('user.activate') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-sky-50/50 dark:bg-sky-950/20 border-2 border-sky-200 dark:border-sky-900/50 shadow-sm hover:border-sky-355 transition-all min-h-[140px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                    <div>
                        <div class="h-9 w-9 rounded-lg bg-sky-600 text-white flex items-center justify-center mb-3 shadow-sm">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-sm font-extrabold text-sky-900 dark:text-sky-300">Become a Business</h3>
                        <p class="text-xs text-sky-700/80 dark:text-sky-400 mt-1">Grow your business with SahelEnergy.</p>
                    </div>
                </a>
            @endif
        </div>
    </div>

    {{-- My Activity --}}
    <div>
        <h2 class="text-xs font-semibold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-2">My Activity</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('user.quotes.index') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition-all min-h-[120px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 flex items-center justify-center mb-2">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-zinc-900 dark:text-white">My Quotes</h3>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">Track quote proposals.</p>
                </div>
            </a>

            <a href="{{ route('user.orders') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition-all min-h-[120px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 flex items-center justify-center mb-2">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-zinc-900 dark:text-white">My Orders</h3>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">View your purchase history.</p>
                </div>
            </a>

            <a href="{{ route('cart.index') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition-all min-h-[120px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 flex items-center justify-center mb-2">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-zinc-900 dark:text-white">My Cart</h3>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">Manage cart items.</p>
                </div>
            </a>

            <a href="{{ route('user.saved-items') }}" class="group flex flex-col justify-between p-4 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition-all min-h-[120px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                <div>
                    <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 flex items-center justify-center mb-2">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-xs font-bold text-zinc-900 dark:text-white">Saved Items</h3>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">Products you saved for later.</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Statistics --}}
    <div>
        <h2 class="text-xs font-semibold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-2">Customer Progress</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm border border-zinc-200 dark:bg-zinc-900 dark:border-zinc-800">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/30 dark:text-blue-400 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Active Quote Requests</h3>
                    <p class="text-lg font-extrabold text-zinc-900 dark:text-white leading-tight mt-0.5">{{ $this->quoteRequestsCount }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm border border-zinc-200 dark:bg-zinc-900 dark:border-zinc-800">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-orange-600 dark:bg-orange-950/30 dark:text-orange-400 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Active Orders</h3>
                    <p class="text-lg font-extrabold text-zinc-900 dark:text-white leading-tight mt-0.5">{{ $this->activeOrdersCount }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm border border-zinc-200 dark:bg-zinc-900 dark:border-zinc-800">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600 dark:bg-green-950/30 dark:text-green-400 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Completed Orders</h3>
                    <p class="text-lg font-extrabold text-zinc-900 dark:text-white leading-tight mt-0.5">{{ $this->completedOrdersCount }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Details Sections --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-2">
        {{-- Section 5: Recent Quote Requests (2/3 width) --}}
        <div class="lg:col-span-2">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-base font-bold text-zinc-900 dark:text-white">Recent Quote Requests</h2>
                <a href="{{ route('user.quotes.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>View All &rarr;</a>
            </div>
            
            @if(count($this->recentQuotes) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($this->recentQuotes as $quote)
                    <div class="bg-white dark:bg-zinc-900 rounded-xl p-4 border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-xs text-zinc-900 dark:text-white line-clamp-1 flex-1 pr-2">{{ $quote->title }}</h3>
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                                        'active' => 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-400',
                                        'closed' => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                                        'cancelled' => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/20 dark:text-zinc-400',
                                        'expired' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                                    ];
                                    $colorClass = $statusColors[$quote->status] ?? 'bg-zinc-100 text-zinc-800';
                                @endphp
                                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $colorClass }} font-semibold uppercase shrink-0">
                                    {{ $quote->status }}
                                </span>
                            </div>
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 mb-3">{{ $quote->created_at->format('M d, Y') }} &bull; {{ $quote->location ?? 'Anywhere' }}</div>
                        </div>
                        <div class="flex justify-between items-center border-t border-zinc-100 dark:border-zinc-800 pt-2.5">
                            <span class="text-[11px] text-zinc-500 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800 px-2 py-0.5 rounded-md">
                                {{ $quote->responses_count }} Response{{ $quote->responses_count !== 1 ? 's' : '' }}
                            </span>
                            <a href="{{ route('user.quotes.show', $quote) }}" class="text-[11px] font-bold text-sky-600 dark:text-sky-400 hover:text-sky-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>View Details</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-900/30 rounded-xl border border-zinc-200 dark:border-zinc-850 border-dashed">
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white">No active quote requests yet.</h3>
                    <p class="text-xs text-zinc-500 mt-1 mb-3">Get multiple bids for your next energy project.</p>
                    <a href="{{ route('quote.request') }}" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-white bg-sky-600 hover:bg-sky-500 rounded-lg shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>Request a Quote</a>
                </div>
            @endif
        </div>

        {{-- Section 6: Recent Orders (1/3 width) --}}
        <div class="lg:col-span-1">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-base font-bold text-zinc-900 dark:text-white">Recent Orders</h2>
            </div>
            
            @if(count($this->recentOrders) > 0)
                <div class="flex flex-col gap-3">
                    @foreach($this->recentOrders as $order)
                    <div class="bg-white dark:bg-zinc-900 rounded-xl p-3 border border-zinc-200 dark:border-zinc-800 shadow-sm flex justify-between items-center">
                        <div>
                            <div class="font-bold text-xs text-zinc-900 dark:text-white">Order #{{ $order->id }}</div>
                            <div class="text-[10px] text-zinc-500 dark:text-zinc-400">{{ $order->created_at->format('M d, Y') }}</div>
                        </div>
                        <span class="text-[9px] px-2 py-0.5 rounded-full @if($order->status == 'completed') bg-green-50 text-green-700 @elseif($order->status == 'pending') bg-yellow-50 text-yellow-700 @else bg-zinc-50 text-zinc-700 @endif font-semibold uppercase">
                            {{ $order->status }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 px-4 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-900/30 rounded-xl border border-zinc-200 dark:border-zinc-850 border-dashed">
                    <p class="text-xs font-bold text-zinc-900 dark:text-white">No recent orders.</p>
                    <p class="text-[11px] text-zinc-500 mt-1 mb-3">You haven't placed an order yet. Browse trusted energy products.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-sky-600 hover:text-sky-500 border border-sky-200 hover:border-sky-300 rounded-lg bg-white dark:bg-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>Browse Products</a>
                </div>
            @endif
        </div>
    </div>
</div>