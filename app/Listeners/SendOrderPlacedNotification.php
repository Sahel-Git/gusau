<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderPlacedNotification implements ShouldQueue
{
    protected $notificationService;

    /**
     * Create the event listener.
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;
        $customer = $order->user;
        
        // Notify Customer
        $this->notificationService->sendToUser($customer, [
            'title' => 'Order Placed Successfully',
            'message' => 'Your order #' . $order->id . ' has been placed successfully.',
            'action_text' => 'View Order',
            'action_url' => url('/user/orders'), // Debt fallback if named route is tricky
            'type' => 'order_placed',
            'category' => 'order',
            'priority' => 'normal'
        ]);

        // Notify Vendors (an order can have multiple items, each from a different store)
        // Since CreateOrder actually creates a single item per order currently, we can loop
        $vendorsNotified = [];
        foreach ($order->items as $item) {
            $vendor = $item->store->user;
            if (!in_array($vendor->id, $vendorsNotified)) {
                $this->notificationService->sendToVendor($vendor, [
                    'title' => 'New Order Received',
                    'message' => 'You have received a new order (#' . $order->id . ') for your store.',
                    'action_text' => 'View Order',
                    'action_url' => url('/vendor/orders'), // Debt fallback
                    'type' => 'new_order',
                    'category' => 'order',
                    'priority' => 'high'
                ]);
                $vendorsNotified[] = $vendor->id;
            }
        }
    }
}
