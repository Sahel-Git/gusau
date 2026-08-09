<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;

new #[Layout('user.layouts.workspace')] class extends Component {
    public function with()
    {
        return [
            'orders' => Order::where('user_id', auth()->id())->latest()->get(),
        ];
    }
}; ?>

<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white">My Orders</h1>
        <p class="text-sm text-zinc-500 mt-1">Track and manage your purchasing transactions.</p>
    </div>

    @if(count($orders) === 0)
        <div class="text-center py-16 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-3xl p-8 shadow-sm">
            <flux:icon name="shopping-bag" class="w-12 h-12 text-zinc-300 mx-auto mb-4" />
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">No Orders Yet</h3>
            <p class="text-sm text-zinc-500 mt-2 max-w-sm mx-auto">You haven't placed any orders yet. Browse our products and services to get started!</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="rounded-full bg-sky-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-sky-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300" wire:navigate>
                    Browse Products
                </a>
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs text-zinc-400">Order #{{ $order->id }}</span>
                            <h4 class="font-bold text-zinc-900 dark:text-white mt-1">₦{{ number_format($order->total_amount, 2) }}</h4>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-800 font-semibold uppercase">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
