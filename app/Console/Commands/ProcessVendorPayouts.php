<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ProcessVendorPayouts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payouts:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Call the command.
     */
    public function handle()
    {
        $this->info('Starting vendor payout processing...');

        // Fetch eligible vendor orders
        $items = OrderItem::where('payout_status', 'pending')
            ->where('payout_available_at', '<=', now())
            ->get();

        if ($items->isEmpty()) {
            $this->info('No pending payouts eligible at this time.');
            return;
        }

        $paystack = new \App\Services\PaystackService();

        foreach ($items as $item) {
            try {
                DB::transaction(function () use ($item, $paystack) {
                    $lockedItem = OrderItem::where('id', $item->id)->lockForUpdate()->first();

                    if ($lockedItem->payout_status !== 'pending') {
                        return;
                    }

                    if ($lockedItem->order && $lockedItem->order->status === 'cancelled') {
                        $lockedItem->update(['payout_status' => 'cancelled']);
                        return;
                    }

                    if (!$lockedItem->store || !$lockedItem->store->isActive()) {
                        $this->warn("Skipping item {$lockedItem->id} - store is not active.");
                        return;
                    }

                    $vendor = $lockedItem->store->user;
                    
                    if (!$vendor || $lockedItem->earnings <= 0) {
                        return;
                    }

                    if ($vendor->is_flagged) {
                        $lockedItem->update(['payout_status' => 'on_hold']);
                        if (function_exists('activity_log')) {
                            activity_log('Earnings On Hold', "Vendor {$vendor->id} ({$vendor->name}) earnings set to on_hold for item {$lockedItem->id} due to low trust score flag.");
                        }
                        $this->warn("Holding item {$lockedItem->id} - vendor {$vendor->id} is flagged.");
                        return;
                    }

                    $reference = 'EARNINGS_' . $lockedItem->id;

                    $vendor->creditWallet(
                        $lockedItem->earnings, 
                        "Order earnings cleared (Order Item #{$lockedItem->id})", 
                        $reference
                    );

                    $lockedItem->update(['payout_status' => 'cleared']);
                    $this->info("Earnings cleared for item {$lockedItem->id}");
                });
            } catch (\Exception $e) {
                if (function_exists('activity_log')) {
                    activity_log('Payout Failed', "Critical failure processing payout for item {$item->id}: " . $e->getMessage());
                }
                $this->error("Exception for item {$item->id}: " . $e->getMessage());
                continue;
            }
        }
    }
}
