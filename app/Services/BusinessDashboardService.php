<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\QuoteRequest;
use App\Models\QuoteResponse;
use App\Services\BusinessContext;

class BusinessDashboardService
{
    public function __construct(
        protected User $user,
        protected BusinessContext $context
    ) {}

    public function getMetrics(): array
    {
        $state = $this->context->getState();
        $storeId = $state->metadata['store_id'] ?? null;
        
        $totalRevenue = 0.00;
        $totalSales = 0;
        $recentSales = collect();
        $activeProducts = 0;
        $activeServices = 0;

        if ($state->canTrade && $storeId) {
            $orderItems = OrderItem::where('store_id', $storeId)
                ->whereHas('order', function ($query) {
                    $query->where('orders.status', 'completed');
                })
                ->get();
            
            $totalRevenue = $orderItems->sum(function($item) {
                return $item->price * $item->quantity;
            });

            $totalSales = Order::whereHas('items', function ($query) use ($storeId) {
                $query->where('store_id', $storeId);
            })->where('orders.status', 'completed')->count();

            $recentSales = OrderItem::with(['order.user', 'listing'])
                ->where('store_id', $storeId)
                ->latest()
                ->take(5)
                ->get();
        }

        if ($state->canPublish) {
            // Note: Avoids reliance on potentially unstable store relationships for now
            $activeProducts = \App\Models\Listing::where('user_id', $this->user->id)
                ->where('type', 'product')
                ->where('status', 'approved')
                ->count();
                
            $activeServices = \App\Models\Listing::where('user_id', $this->user->id)
                ->where('type', 'service')
                ->where('status', 'approved')
                ->count();
        }

        return [
            'state' => $state,
            'activeProducts' => $activeProducts,
            'activeServices' => $activeServices,
            'totalRevenue' => $totalRevenue,
            'totalSales' => $totalSales,
            'storeViews' => 0,
            'recentSales' => $recentSales,
            'openQuotes' => QuoteRequest::where('status', 'active')->count(),
            'wonProjects' => QuoteResponse::where('vendor_id', $this->user->id)->where('status', 'accepted')->count(),
            'pendingResponses' => QuoteResponse::where('vendor_id', $this->user->id)->where('status', 'pending')->count(),
            'expiringOpportunities' => 0,
        ];
    }
}
