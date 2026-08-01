<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;

new #[Layout('components.layouts.app')] class extends Component {
    public function with()
    {
        $user = auth()->user();
        $store = \App\Models\Store::where('user_id', $user->id)->first();
        
        $totalRevenue = 0.00;
        $totalSales = 0;
        $recentSales = collect();

        if ($store) {
            $orderItems = OrderItem::where('store_id', $store->id)
                ->whereHas('order', function ($query) {
                    $query->where('orders.status', 'completed');
                })
                ->get();
            
            $totalRevenue = $orderItems->sum(function($item) {
                return $item->price * $item->quantity;
            });

            $totalSales = Order::whereHas('items', function ($query) use ($store) {
                $query->where('store_id', $store->id);
            })->where('orders.status', 'completed')->count();

            $recentSales = OrderItem::with(['order.user', 'listing'])
                ->where('store_id', $store->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return [
            'store' => $store,
            'activeProducts' => $user->listings()->products()->where('listings.status', 'approved')->count(),
            'activeServices' => $user->listings()->services()->where('listings.status', 'approved')->count(),
            'totalRevenue' => $totalRevenue,
            'totalSales' => $totalSales,
            'storeViews' => 0, // Placeholder until views tracking exists
            'recentSales' => $recentSales,
            // Lead Engine Metrics
            'openQuotes' => \App\Models\QuoteRequest::where('status', 'active')->count(),
            'wonProjects' => \App\Models\QuoteResponse::where('vendor_id', $user->id)->where('status', 'accepted')->count(),
            'pendingResponses' => \App\Models\QuoteResponse::where('vendor_id', $user->id)->where('status', 'pending')->count(),
            'expiringOpportunities' => 0, // Placeholder
        ];
    }
}; ?>

<x-business.dashboard :metrics="(new \App\ViewModels\BusinessDashboardViewModel(auth()->user()))->getMetrics()" />
