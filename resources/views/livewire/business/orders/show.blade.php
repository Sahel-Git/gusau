<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    public $order       = null;
    public $orderId;
    public $routePrefix  = 'business.orders.index';
    public $businessItems = null;
    public $businessTotal = 0;
    public bool $hasStore = false;

    public function mount($id)
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();

        if (!$state->hasStore) {
            // No store: lifecycle guard — abort all DB queries
            $this->hasStore = false;
            return;
        }

        $this->hasStore = true;
        $storeId = $state->metadata['store_id'];

        $this->order = Order::with('user')->findOrFail($id);

        $this->businessItems = OrderItem::with('listing')
            ->where('order_id', $id)
            ->where('store_id', $storeId)
            ->get();

        if ($this->businessItems->isEmpty()) {
            abort(403, 'Unauthorized. You have no items in this order.');
        }

        $this->businessTotal = $this->businessItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    public function updateOrderStatus($status)
    {
        // Guard: cannot update orders without a store
        if (!$this->hasStore || !$this->order) {
            return;
        }

        if (in_array($status, ['processing', 'completed', 'cancelled'])) {
            $this->order->update(['status' => $status]);
            session()->flash('success', 'Order status updated successfully.');
        }
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">

    @if(!$hasStore)
    {{-- Educational Empty State — Business Lifecycle: No Store Yet --}}
    <div class="mt-8 rounded-2xl bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center max-w-3xl mx-auto">
        <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6">
            <svg class="h-10 w-10 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">No Store Yet</h2>
        <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
            Orders will appear here after your Store has been created and customers begin placing orders.
            Create your Store Profile to unlock the full Order Management experience.
        </p>

        <ul class="text-left space-y-4 mb-8 w-full max-w-md">
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                View individual order details and customer information
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Update order statuses (Processing, Completed, Cancelled)
            </li>
            <li class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <div class="flex-shrink-0 h-6 w-6 rounded-full bg-teal-100 dark:bg-teal-500/20 flex items-center justify-center">
                    <svg class="h-3 w-3 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Track store-specific items and business subtotals per order
            </li>
        </ul>

        <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Set Up Store &rarr;
        </a>
    </div>

    @else
    {{-- Order Detail — Active store exists --}}
    <div class="flex items-center gap-4 mt-4">
        <a wire:navigate href="{{ route($routePrefix) }}" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>

        @if(session()->has('success'))
            <div class="ml-auto text-sm font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-200 dark:border-emerald-500/20">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left side: Order Items --}}
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Items in your store</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Product</th>
                                <th scope="col" class="px-3 py-3.5 text-right text-sm font-semibold text-zinc-900 dark:text-zinc-200">Price</th>
                                <th scope="col" class="px-3 py-3.5 text-right text-sm font-semibold text-zinc-900 dark:text-zinc-200">Qty</th>
                                <th scope="col" class="px-3 py-3.5 text-right text-sm font-semibold text-zinc-900 dark:text-zinc-200 pr-6">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                            @foreach($businessItems as $item)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                        {{ optional($item->listing)->title ?? 'Unknown Item' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-right text-zinc-500 dark:text-zinc-400">
                                        ₦{{ number_format($item->price, 2) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-right text-zinc-500 dark:text-zinc-400">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-right text-zinc-900 dark:text-zinc-200 pr-6">
                                        ₦{{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th scope="row" colspan="3" class="pl-6 pr-3 py-4 text-right text-sm font-bold text-zinc-900 dark:text-white sm:pr-6">
                                    Your Business Subtotal
                                </th>
                                <td class="pl-3 pr-6 py-4 text-right text-lg font-bold text-teal-600 dark:text-teal-400">
                                    ₦{{ number_format($businessTotal, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden p-6 text-sm text-zinc-500 dark:text-zinc-400">
                <p class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <strong>Note:</strong> You only see items and subtotals belonging to your store. The customer may have purchased items from other businesses in this global order.
                </p>
            </div>
        </div>

        {{-- Right side: Status and Customer Info --}}
        <div class="flex flex-col gap-6">

            {{-- Status Update Control --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Order Status</h2>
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
                </div>

                <div class="p-6 flex flex-col gap-3">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-2">Update order status:</p>

                    @if($order->status !== 'processing' && $order->status !== 'completed' && $order->status !== 'cancelled')
                        <button wire:click="updateOrderStatus('processing')" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                            Mark as Processing
                        </button>
                    @endif

                    @if($order->status !== 'completed' && $order->status !== 'cancelled')
                        <button wire:click="updateOrderStatus('completed')" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                            Mark as Completed
                        </button>
                    @endif

                    @if($order->status !== 'cancelled' && $order->status !== 'completed')
                        <button wire:click="updateOrderStatus('cancelled')" wire:confirm="Are you sure you want to cancel this order?" class="w-full mt-2 rounded-lg bg-white dark:bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-red-600 dark:text-red-400 shadow-sm ring-1 ring-inset ring-red-300 dark:ring-red-900/50 hover:bg-red-50 dark:hover:bg-red-900/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                            Cancel Order
                        </button>
                    @endif
                </div>
            </div>

            {{-- Customer Information --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Customer Details</h2>
                </div>
                <div class="p-6 text-sm text-zinc-700 dark:text-zinc-300">
                    <p class="font-medium text-lg mb-2 text-zinc-900 dark:text-white">{{ optional($order->user)->name ?? 'Guest User' }}</p>
                    <p class="mb-4 text-zinc-500">{{ optional($order->user)->email ?? 'No email provided' }}</p>

                    <h3 class="font-bold text-zinc-900 dark:text-white mt-6 mb-2">Delivery Information</h3>
                    <p class="text-zinc-500">Contact customer for exact shipping/delivery arrangements if outside standard system.</p>
                </div>
            </div>

        </div>
    </div>
    @endif

</div>
