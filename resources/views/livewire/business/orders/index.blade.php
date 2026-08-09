<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    public $filter = 'all';
    public $routePrefix = 'business.orders';
    
    public bool $hasStore = false;
    public ?int $storeId = null;

    public function mount()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
        $this->storeId = $state->metadata['store_id'];
    }

    public function getOrdersProperty()
    {
        if (!$this->hasStore || !$this->storeId) {
            return null;
        }

        $query = OrderItem::with(['order.user', 'listing'])
            ->where('store_id', $this->storeId);

        if ($this->filter !== 'all') {
            $query->whereHas('order', function ($q) {
                $q->where('orders.status', $this->filter);
            });
        }

        // Fetching items, grouped by order
        $items = $query->latest()->get();

        $grouped = $items->groupBy('order_id')->map(function ($orderItems, $orderId) {
            $firstItem = $orderItems->first();
            $order = $firstItem->order;
            
            return (object) [
                'id'         => $order->id,
                'customer_name' => optional($order->user)->name ?? 'Guest',
                'status'     => $order->status,
                'created_at' => $order->created_at,
                'vendor_total' => $orderItems->sum(function($item) {
                    return $item->price * $item->quantity;
                }),
                'items_count' => $orderItems->sum('quantity'),
            ];
        });

        return $grouped;
    }
    
    public function setFilter($status)
    {
        $this->filter = $status;
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mt-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Order Management
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Manage orders containing your products.</p>
        </div>
        
        @if($hasStore && $this->orders !== null)
        <div class="flex gap-2">
            <button wire:click="setFilter('all')" class="px-3 py-1.5 text-sm font-medium rounded-lg {{ $filter === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-white text-zinc-700 shadow-sm ring-1 ring-inset ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700 dark:hover:bg-zinc-700' }} transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                All
            </button>
            <button wire:click="setFilter('pending')" class="px-3 py-1.5 text-sm font-medium rounded-lg {{ $filter === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-zinc-700 shadow-sm ring-1 ring-inset ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700 dark:hover:bg-zinc-700' }} transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Pending
            </button>
            <button wire:click="setFilter('processing')" class="px-3 py-1.5 text-sm font-medium rounded-lg {{ $filter === 'processing' ? 'bg-sky-600 text-white' : 'bg-white text-zinc-700 shadow-sm ring-1 ring-inset ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700 dark:hover:bg-zinc-700' }} transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Processing
            </button>
            <button wire:click="setFilter('completed')" class="px-3 py-1.5 text-sm font-medium rounded-lg {{ $filter === 'completed' ? 'bg-emerald-600 text-white' : 'bg-white text-zinc-700 shadow-sm ring-1 ring-inset ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700 dark:hover:bg-zinc-700' }} transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Completed
            </button>
        </div>
        @endif
    </div>

    @if($hasStore && $this->orders !== null)
    {{-- Orders Table --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden relative">
        <div wire:loading wire:target="setFilter" class="absolute inset-0 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-sm z-10 flex items-center justify-center">
            <div class="h-6 w-6 border-2 border-sky-600 border-t-transparent rounded-full animate-spin"></div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200 sm:pl-6">Order ID</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Customer</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Items</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Your Total</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Date</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                    @forelse($this->orders as $order)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors duration-150">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-zinc-900 dark:text-zinc-200 sm:pl-6">
                                #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $order->customer_name }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $order->items_count }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-zinc-900 dark:text-zinc-200">
                                ₦{{ number_format($order->vendor_total, 2) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                @if($order->status === 'completed')
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Completed</span>
                                @elseif($order->status === 'processing')
                                    <span class="inline-flex items-center rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-800 dark:bg-sky-500/20 dark:text-sky-400">Processing</span>
                                @elseif($order->status === 'pending')
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Pending</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-500/20 dark:text-red-400">Cancelled</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <a wire:navigate href="{{ route($routePrefix . '.show', $order->id) }}" class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300">
                                    View Details<span class="sr-only">, #{{ $order->id }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%" class="py-12 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4 shadow-inner">
                                        <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <p>No orders found {{ $filter !== 'all' ? "with status '$filter'" : 'yet' }}.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    {{-- Educational Empty State --}}
    <div class="rounded-2xl bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center max-w-3xl mx-auto mt-8">
        <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6">
            <svg class="h-10 w-10 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">No Store Yet</h2>
        <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
            Create your Store Profile to begin receiving customer orders. After creating your Store, you'll unlock:
        </p>
        
        <ul class="text-left space-y-4 mb-8 w-full max-w-md">
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Accept and fulfill customer orders
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Track delivery and processing statuses
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Manage customer payouts and refunds
            </li>
        </ul>
        
        <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Set Up Store &rarr;
        </a>
    </div>
    @endif
</div>
