<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\TrustScoreService;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            $notificationService = app(\App\Services\NotificationService::class);
            $customer = $order->user;

            $statusMessages = [
                'processing' => 'Your order #' . $order->id . ' is now being processed.',
                'completed' => 'Your order #' . $order->id . ' has been completed.',
                'cancelled' => 'Your order #' . $order->id . ' has been cancelled.',
                'refunded' => 'Your order #' . $order->id . ' has been refunded.',
            ];

            if (isset($statusMessages[$order->status]) && $customer) {
                $notificationService->sendToUser($customer, [
                    'title' => 'Order Status Update',
                    'message' => $statusMessages[$order->status],
                    'action_text' => 'View Order',
                    'action_url' => url('/user/orders'), // Debt fallback
                    'type' => 'order_status_updated',
                    'category' => 'order',
                    'priority' => 'normal'
                ]);

                \App\Services\AuditLogger::log(
                    action: 'OrderStatusUpdated',
                    target: "Order:{$order->id}",
                    context: ['status' => $order->status]
                );
            }
        }

        if ($order->isDirty('status') && $order->status === 'completed') {
            // Loop over items and set vendor order parameters
            foreach ($order->items as $item) {
                // Determine commission dynamically based on listing type
                if ($item->listing && $item->listing->type === 'service') {
                    $commissionPercentage = (float) setting('service_commission_percentage', 5);
                } else {
                    $commissionPercentage = (float) setting('product_commission_percentage', 10);
                }

                $totalItemPrice = $item->price * $item->quantity;
                $commissionAmount = $totalItemPrice * ($commissionPercentage / 100);
                $earnings = $totalItemPrice - $commissionAmount;

                $payoutDelayHours = (int) setting('payout_delay_hours', 48);

                $item->update([
                    'commission_percentage' => $commissionPercentage,
                    'commission_amount' => $commissionAmount,
                    'earnings' => $earnings,
                    'payout_status' => 'pending',
                    'payout_available_at' => now()->addHours($payoutDelayHours),
                ]);
            }

            // Trust Score: Reward vendors for successfully completed order
            try {
                $uniqueVendorIds = $order->items->pluck('store.user_id')->unique();
                $vendors = \App\Models\User::whereIn('id', $uniqueVendorIds)->get();
                $trustService = app(TrustScoreService::class);
                
                foreach ($vendors as $vendor) {
                    $trustService->updateScore($vendor, 1, 'Successfully completed order #' . $order->id);
                }
            } catch (\Exception $e) {
                report($e);
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
