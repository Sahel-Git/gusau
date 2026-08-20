<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderPlacedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Number of times the job may be attempted.
     * Three attempts covers transient DB/network failures without infinite loops.
     */
    public int $tries = 3;

    /**
     * Seconds to wait before retrying after a failure.
     * Exponential-style stagger: 30s, then 60s.
     */
    public array $backoff = [30, 60];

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
        $order    = $event->order;
        $customer = $order->user;

        // Notify Customer
        $this->notificationService->sendToUser($customer, [
            'title'       => 'Order Placed Successfully',
            'message'     => 'Your order #' . $order->id . ' has been placed successfully.',
            'action_text' => 'View Order',
            'action_url'  => route('user.orders'),
            'type'        => 'order_placed',
            'category'    => 'order',
            'priority'    => 'normal',
        ]);

        // Notify Vendors (one notification per unique vendor store)
        $vendorsNotified = [];
        foreach ($order->items as $item) {
            $vendor = $item->store->user;
            if (!in_array($vendor->id, $vendorsNotified)) {
                $this->notificationService->sendToVendor($vendor, [
                    'title'       => 'New Order Received',
                    'message'     => 'You have received a new order (#' . $order->id . ') for your store.',
                    'action_text' => 'View Order',
                    'action_url'  => route('vendor.orders'),
                    'type'        => 'new_order',
                    'category'    => 'order',
                    'priority'    => 'high',
                ]);
                $vendorsNotified[] = $vendor->id;
            }
        }
    }

    /**
     * Handle a job failure.
     * Logs a critical alert so operations can investigate manually.
     * This fires only after all $tries are exhausted.
     */
    public function failed(OrderPlaced $event, \Throwable $exception): void
    {
        Log::critical('SendOrderPlacedNotification failed permanently', [
            'order_id'  => $event->order->id,
            'user_id'   => $event->order->user_id,
            'exception' => $exception->getMessage(),
        ]);
    }
}
