<?php

use App\Models\Order;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('user.layouts.app')] class extends Component {

    public int $ordersCount = 0;
    public int $savedItemsCount = 0;
    public $totalSpent = 0;
    public $recentOrders = [];

    public function mount()
    {
        $this->ordersCount = 0;
        $this->savedItemsCount = 0;
        // In a real app we'd fetch this from the authenticated user's relationships
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    {{-- Buyer Welcome Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 via-orange-500 to-amber-700 p-8 text-white shadow-lg border border-amber-400/30">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    Welcome back, {{ auth()->user()->first_name ?? 'Member' }}!
                </h1>
                <p class="mt-3 max-w-2xl text-amber-50 text-lg">
                    Manage your settings, track recent orders, and continue your energy journey with SahelEnergy securely.
                </p>
                <div class="mt-6 flex items-center gap-4">
                    <a href="{{ route('home') }}" class="rounded-full bg-white px-6 py-2.5 text-sm font-bold text-amber-600 shadow-sm transition-all hover:bg-amber-50 hover:scale-105">
                        Explore Marketplace
                    </a>
                </div>
            </div>
        </div>
        
        <div class="absolute -right-20 -top-24 h-96 w-96 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-20 h-72 w-72 rounded-full bg-orange-400/20 blur-3xl pointer-events-none"></div>
    </div>

    @if(($ordersCount ?? 0) === 0 && ($savedItemsCount ?? 0) === 0 && count($recentOrders ?? []) === 0)
        {{-- New Member Activation Section --}}
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-8 md:p-12 border border-zinc-200 dark:border-zinc-800 shadow-sm text-center mt-2">
            <h2 class="text-3xl font-extrabold text-zinc-900 dark:text-white mb-4">Welcome to SahelEnergy!</h2>
            <p class="text-lg text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-10">
                Everything you need to discover trusted energy products, professional installers, and reliable energy solutions starts here.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <a href="{{ route('home') }}" class="group flex flex-col items-center p-6 bg-amber-50 dark:bg-amber-500/5 rounded-2xl border border-amber-100 dark:border-amber-500/10 hover:border-amber-300 dark:hover:border-amber-500/30 transition-colors">
                    <div class="h-16 w-16 bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-zinc-900 dark:text-white mb-2">Browse Energy Products</h3>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">Shop reliable solar kits, batteries, and accessories.</p>
                </a>
                
                <a href="{{ route('home') }}" class="group flex flex-col items-center p-6 bg-blue-50 dark:bg-blue-500/5 rounded-2xl border border-blue-100 dark:border-blue-500/10 hover:border-blue-300 dark:hover:border-blue-500/30 transition-colors">
                    <div class="h-16 w-16 bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-zinc-900 dark:text-white mb-2">Find an Installer</h3>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">Connect with verified local energy professionals.</p>
                </a>
                
                <a href="{{ route('home') }}" class="group flex flex-col items-center p-6 bg-emerald-50 dark:bg-emerald-500/5 rounded-2xl border border-emerald-100 dark:border-emerald-500/10 hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-colors">
                    <div class="h-16 w-16 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-bold text-lg text-zinc-900 dark:text-white mb-2">Request a Quote</h3>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">Get custom pricing for your specific power needs.</p>
                </a>
            </div>
        </div>
    @else
        {{-- Stats Grid --}}
        <div class="grid gap-6 sm:grid-cols-3 mt-2">
            <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Orders</h3>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $ordersCount ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Saved Items</h3>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $savedItemsCount ?? 0 }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0-2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Spent</h3>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white">₦{{ number_format($totalSpent ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Recent Orders Grid --}}
        <div class="mt-8 mb-4">
            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-6">Recent Orders</h2>
            @if(count($recentOrders ?? []) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($recentOrders ?? [] as $order)
                    <div class="bg-white dark:bg-zinc-900 rounded-xl p-5 border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-bold text-zinc-900 dark:text-white">Order #{{ $order->id }}</span>
                                <span class="text-xs px-2.5 py-1 rounded-full @if($order->status == 'completed') bg-green-100 text-green-700 @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700 @else bg-zinc-100 text-zinc-700 @endif font-semibold uppercase">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">{{ $order->created_at->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="flex justify-between items-end border-t border-zinc-100 dark:border-zinc-800 pt-3">
                            <span class="text-sm text-zinc-500">Total Amount</span>
                            <span class="font-bold text-lg text-amber-600 dark:text-amber-400">₦{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-500 dark:bg-amber-500/10 mb-4">
                        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Ready for your first order?</h3>
                    <p class="text-zinc-500 dark:text-zinc-400 mb-6 max-w-md mx-auto">Explore the marketplace to find verified energy products and professionals for your next project.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 font-semibold hover:bg-zinc-800 dark:hover:bg-zinc-100 transition-colors">
                        Browse Marketplace
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>