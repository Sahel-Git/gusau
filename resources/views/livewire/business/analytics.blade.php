<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    public $range = '7days';
    public bool $hasStore = false;
    public $storeId = null;

    public function mount()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
        $this->storeId = $state->metadata['store_id'] ?? null;
    }

    public function getMetricsProperty()
    {
        if (!$this->hasStore || !$this->storeId) {
            return null;
        }

        $businessItems = OrderItem::with('listing')
             ->where('store_id', $this->storeId)
             ->whereHas('order', function ($query) {
                 $query->where('orders.status', 'completed');
             })
             ->get();

        $totalRevenue = $businessItems->sum(fn($item) => $item->price * $item->quantity);

        $totalOrdersCount = Order::whereHas('items', function ($query) {
                $query->where('store_id', $this->storeId);
            })
            ->where('orders.status', 'completed')
            ->count();

        $startDate = match($this->range) {
            '30days' => Carbon::now()->subDays(30),
            '12months' => Carbon::now()->subMonths(12),
            default => Carbon::now()->subDays(7),
        };

        $recentItems = $businessItems->where('created_at', '>=', $startDate);
        
        $recentRevenue = $recentItems->sum(fn($item) => $item->price * $item->quantity);
        
        $recentOrdersCount = Order::whereHas('items', function ($query) {
                $query->where('store_id', $this->storeId);
            })
            ->where('orders.status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->count();

        $salesOverTime = collect();
        if ($this->range === '12months') {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i)->format('Y-m');
                $salesOverTime->put($date, 0); 
            }
            foreach ($recentItems as $item) {
                $date = $item->created_at->format('Y-m');
                if ($salesOverTime->has($date)) {
                    $salesOverTime[$date] += ($item->price * $item->quantity);
                }
            }
            $chartDates = $salesOverTime->keys()->map(fn($d) => Carbon::parse($d."-01")->format('M Y'))->toArray();
        } elseif ($this->range === '30days') {
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $salesOverTime->put($date, 0); 
            }
            foreach ($recentItems as $item) {
                $date = $item->created_at->format('Y-m-d');
                if ($salesOverTime->has($date)) {
                    $salesOverTime[$date] += ($item->price * $item->quantity);
                }
            }
            $chartDates = $salesOverTime->keys()->map(fn($d) => Carbon::parse($d)->format('M d'))->toArray();
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $salesOverTime->put($date, 0); 
            }
            foreach ($recentItems as $item) {
                $date = $item->created_at->format('Y-m-d');
                if ($salesOverTime->has($date)) {
                    $salesOverTime[$date] += ($item->price * $item->quantity);
                }
            }
            $chartDates = $salesOverTime->keys()->map(fn($d) => Carbon::parse($d)->format('M d'))->toArray();
        }
        
        $chartSales = $salesOverTime->values()->map(fn($v) => round($v, 2))->toArray();

        $topProducts = $recentItems->groupBy('listing_id')->map(function ($items) {
            return (object)[
                'listing' => $items->first()->listing,
                'total_sold' => $items->sum('quantity'),
                'total_revenue' => $items->sum(fn($i) => $i->price * $i->quantity)
            ];
        })->sortByDesc('total_sold')->take(5);

        return (object)[
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrdersCount,
            'recentRevenue' => $recentRevenue,
            'recentOrders' => $recentOrdersCount,
            'chartDates' => json_encode($chartDates),
            'chartSales' => json_encode($chartSales),
            'topProducts' => $topProducts,
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-800 pb-5">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
                Business Analytics
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Detailed performance metrics and revenue analysis for your products.</p>
        </div>
        
        @if($hasStore && $this->metrics)
        <div>
            <select wire:model.live="range" class="bg-white dark:bg-zinc-800 text-sm font-medium text-zinc-700 dark:text-zinc-200 shadow-sm ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 rounded-lg px-3 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 bg-transparent">
                <option value="7days">Last 7 Days (Weekly)</option>
                <option value="30days">Last 30 Days (Monthly)</option>
                <option value="12months">Last 12 Months (Annual)</option>
            </select>
        </div>
        @endif
    </div>

    @if(!$hasStore)
        {{-- Educational Empty State: No Store Profile Yet --}}
        <div class="rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center shadow-sm max-w-2xl mx-auto mt-8">
            <div class="h-20 w-20 rounded-full bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center mb-6 text-indigo-600 dark:text-indigo-400">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">Analytics Dashboard Locked</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-md">
                Create your Store Profile to begin collecting business insights. Once configured, you'll be able to monitor revenue trends, sales cycles, and top products.
            </p>

            <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all">
                Configure Store Profile &rarr;
            </a>
        </div>

    @else
        {{-- Metrics Overview Cards --}}
        <div class="grid gap-6 sm:grid-cols-4">
            <div class="flex flex-col gap-2 rounded-2xl bg-white dark:bg-zinc-900 p-6 shadow-sm border border-zinc-200 dark:border-zinc-800/50">
                <h3 class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Revenue</h3>
                <p class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">₦{{ number_format($this->metrics->totalRevenue, 2) }}</p>
                <span class="text-[10px] text-zinc-400">All-time completed sales</span>
            </div>
            
            <div class="flex flex-col gap-2 rounded-2xl bg-white dark:bg-zinc-900 p-6 shadow-sm border border-zinc-200 dark:border-zinc-800/50">
                <h3 class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Orders</h3>
                <p class="text-3xl font-extrabold text-zinc-900 dark:text-white mt-1">{{ $this->metrics->totalOrders }}</p>
                <span class="text-[10px] text-zinc-400">All-time completed count</span>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-indigo-50/50 dark:bg-indigo-950/10 p-6 shadow-sm border border-indigo-100 dark:border-indigo-900/30">
                <h3 class="text-xs font-semibold text-indigo-600/80 dark:text-indigo-400/80 uppercase tracking-wider">Range Revenue</h3>
                <p class="text-3xl font-extrabold text-indigo-700 dark:text-indigo-400 mt-1">₦{{ number_format($this->metrics->recentRevenue, 2) }}</p>
                <span class="text-[10px] text-indigo-500/85">For selected range</span>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-indigo-50/50 dark:bg-indigo-950/10 p-6 shadow-sm border border-indigo-100 dark:border-indigo-900/30">
                <h3 class="text-xs font-semibold text-indigo-600/80 dark:text-indigo-400/80 uppercase tracking-wider">Range Orders</h3>
                <p class="text-3xl font-extrabold text-indigo-700 dark:text-indigo-400 mt-1">{{ $this->metrics->recentOrders }}</p>
                <span class="text-[10px] text-indigo-500/85">Completed count in range</span>
            </div>
        </div>

        {{-- Sales Chart & Top Products --}}
        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Chart --}}
            <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800/50 overflow-hidden flex flex-col justify-between">
                <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Revenue Timeline</h2>
                </div>
                
                <div class="p-6 flex-1 flex flex-col justify-end">
                    <div class="relative h-64 w-full flex items-end justify-between gap-2 pt-10" x-data="{
                        sales: {{ $this->metrics->chartSales }},
                        dates: {{ $this->metrics->chartDates }}
                    }">
                        @php
                            $salesDecoded = json_decode($this->metrics->chartSales);
                            $maxSale = !empty($salesDecoded) ? max($salesDecoded) : 0;
                            $maxSale = $maxSale ?: 1;
                        @endphp
                        
                        @foreach(json_decode($this->metrics->chartSales) as $index => $saleAmount)
                            @php
                                $heightPercentage = ($saleAmount / $maxSale) * 100;
                                $heightPercentage = max($heightPercentage, 2); 
                            @endphp
                            
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="relative w-full rounded-t-lg bg-indigo-100 hover:bg-indigo-500 dark:bg-indigo-950 dark:hover:bg-indigo-500/80 transition-all cursor-pointer" style="height: {{ $heightPercentage }}%;">
                                    <div class="absolute -top-10 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 bg-zinc-900 text-white text-[10px] font-bold px-2 py-1.5 rounded-lg shadow-xl pointer-events-none transition-all whitespace-nowrap z-10 border border-zinc-700">
                                        ₦{{ number_format($saleAmount, 2) }}
                                    </div>
                                </div>
                                <span class="text-[10px] font-medium text-zinc-500 dark:text-zinc-400 mt-2 truncate w-full text-center">
                                    {{ json_decode($this->metrics->chartDates)[$index] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Top Products --}}
            <div class="rounded-2xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800/50 overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Top Listings</h2>
                </div>
                
                <div class="flex-1 overflow-y-auto divide-y divide-zinc-100 dark:divide-zinc-800/50 px-6">
                    @forelse($this->metrics->topProducts as $top)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold text-zinc-900 dark:text-white truncate">
                                    {{ optional($top->listing)->title ?? 'Unknown Product' }}
                                </h4>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $top->total_sold }} units sold</p>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">₦{{ number_format($top->total_revenue, 2) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center flex flex-col items-center justify-center h-full">
                            <div class="h-12 w-12 rounded-full bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center mb-3 text-zinc-400 dark:text-zinc-500">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">No product sales data in this range.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
