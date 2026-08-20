<?php

namespace App\Services\Payment;

use App\Events\OrderPlaced;
use App\Models\Listing;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * PaymentFinalizerService
 *
 * The single, authoritative service for transitioning orders from
 * payment_status='pending' to payment_status='paid'.
 *
 * Both CheckoutController::verify() (browser callback) and
 * ProcessPaystackWebhook (queued job) converge here. Whichever
 * arrives first performs fulfillment; the second arrival detects
 * the already-paid state and exits gracefully without duplicating
 * any work.
 *
 * Invariants enforced:
 *  - Paystack reference/amount (minor units)/currency/status re-verified
 *    against the live Paystack API before any state change.
 *  - All orders for a payment_reference are finalized atomically.
 *  - Listing stock is locked (SELECT FOR UPDATE) and verified inside
 *    the same transaction before decrement.
 *  - OrderPlaced is dispatched only via DB::afterCommit to prevent
 *    events firing on rolled-back transactions.
 *  - Already-paid references are a no-op (idempotent).
 *  - Insufficient stock after successful payment is flagged critical
 *    (never silently marked fulfilled).
 */
class PaymentFinalizerService
{
    /**
     * Finalize all split orders for the given Paystack payment reference.
     *
     * @param  string $reference  The payment reference (e.g. "sdm_uuid").
     * @return array  ['finalized' => bool, 'already_paid' => bool, 'message' => string]
     */
    public function finalize(string $reference): array
    {
        // ── Step 1: Idempotency gate ─────────────────────────────────────────
        // If any order for this reference is already paid, the entire cart
        // finalization was already completed. Return success immediately.
        $alreadyPaid = Order::where('payment_reference', $reference)
            ->where('payment_status', 'paid')
            ->exists();

        if ($alreadyPaid) {
            return [
                'finalized'   => true,
                'already_paid' => true,
                'message'     => 'Payment already finalized.',
            ];
        }

        // ── Step 2: Re-verify payment with Paystack API ───────────────────────
        // charge.success webhook events are a trusted trigger but NOT sufficient
        // financial proof. We always verify via Paystack's API before fulfillment.
        $verification = $this->verifyWithPaystack($reference);

        if (!$verification['valid']) {
            Log::error('PaymentFinalizerService: Paystack re-verification failed', [
                'reference' => $reference,
                'reason'    => $verification['message'],
            ]);
            return ['finalized' => false, 'already_paid' => false, 'message' => $verification['message']];
        }

        // ── Step 3: Locate pending orders for this reference ─────────────────
        $orders = Order::where('payment_reference', $reference)
            ->where('payment_status', 'pending')
            ->get();

        if ($orders->isEmpty()) {
            // Could be a legitimate race (webhook arrives before pay() pre-inserts),
            // or it could be an invalid reference. Log and return.
            Log::warning('PaymentFinalizerService: No pending orders found for reference', [
                'reference' => $reference,
            ]);
            return ['finalized' => false, 'already_paid' => false, 'message' => 'No pending orders found for this reference.'];
        }

        // ── Step 4: Atomic fulfillment transaction ───────────────────────────
        $stockExhausted = null;

        try {
            DB::transaction(function () use ($orders, $reference, &$stockExhausted) {
                foreach ($orders as $order) {
                    // Lock the order row to prevent concurrent finalization
                    $lockedOrder = Order::where('id', $order->id)
                        ->where('payment_status', 'pending')
                        ->lockForUpdate()
                        ->first();

                    // Another process may have finalized this order concurrently
                    if (!$lockedOrder) {
                        continue;
                    }

                    // Lock and verify stock for each item inside the transaction
                    foreach ($lockedOrder->items as $item) {
                        if ($item->listing->type === 'product') {
                            $lockedListing = Listing::where('id', $item->listing_id)
                                ->lockForUpdate()
                                ->first();

                            if (!$lockedListing || $lockedListing->stock < $item->quantity) {
                                // Stock exhausted — record details and throw to force rollback
                                $stockExhausted = [
                                    'order_id'   => $lockedOrder->id,
                                    'listing_id' => $item->listing_id,
                                    'required'   => $item->quantity,
                                    'available'  => $lockedListing->stock ?? 0,
                                ];

                                throw new \RuntimeException('stock_exhausted');
                            }

                            $lockedListing->decrement('stock', $item->quantity);
                        }
                    }

                    // Mark order paid and fulfillment begins
                    $lockedOrder->update([
                        'payment_status' => 'paid',
                        'status'         => 'pending',
                    ]);

                    // Dispatch after commit — guaranteed no event on rollback
                    DB::afterCommit(function () use ($lockedOrder) {
                        OrderPlaced::dispatch($lockedOrder);
                    });
                }
            });

        } catch (\RuntimeException $e) {
            // Stock exhaustion or explicit rollback
            if ($e->getMessage() === 'stock_exhausted' && $stockExhausted) {
                Log::critical('PaymentFinalizerService: Stock exhausted after successful payment', [
                    'reference' => $reference,
                    ...$stockExhausted,
                ]);

                return [
                    'finalized'   => false,
                    'already_paid' => false,
                    'message'     => 'stock_exhausted',
                    'order_id'    => $stockExhausted['order_id'],
                ];
            }

            Log::error('PaymentFinalizerService: Transaction failed', [
                'reference' => $reference,
                'error'     => $e->getMessage(),
            ]);
            return ['finalized' => false, 'already_paid' => false, 'message' => 'Transaction failed: ' . $e->getMessage()];

        } catch (\Throwable $e) {
            Log::error('PaymentFinalizerService: Transaction failed', [
                'reference' => $reference,
                'error'     => $e->getMessage(),
            ]);
            return ['finalized' => false, 'already_paid' => false, 'message' => 'Transaction failed: ' . $e->getMessage()];
        }

        return ['finalized' => true, 'already_paid' => false, 'message' => 'Orders finalized successfully.'];
    }

    /**
     * Verify the payment reference against the Paystack API.
     *
     * Re-applies all 8.5-B protections:
     *  - Transaction status must be 'success'
     *  - Amount (Paystack native minor units) must match expected (calculated total × 100)
     *  - Currency must match configured currency
     *
     * In simulation/test mode, returns a synthetic valid response.
     *
     * @param  string $reference
     * @return array ['valid' => bool, 'message' => string]
     */
    public function verifyWithPaystack(string $reference): array
    {
        // ── Simulation mode ──────────────────────────────────────────────────
        if (config('services.paystack.mode') === 'simulation') {
            return ['valid' => true, 'message' => 'Simulation mode — assumed valid.'];
        }

        $response = Http::withToken(config('services.paystack.secret'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->successful()) {
            return ['valid' => false, 'message' => 'Paystack API request failed.'];
        }

        $data = $response['data'] ?? [];

        // Status must be 'success'
        if (($data['status'] ?? null) !== 'success') {
            return ['valid' => false, 'message' => 'Paystack transaction status is not success.'];
        }

        // Currency verification
        $expectedCurrency = config('services.paystack.currency', 'NGN');
        if (($data['currency'] ?? null) !== $expectedCurrency) {
            return ['valid' => false, 'message' => 'Currency mismatch.'];
        }

        // Amount verification — calculate server-side expected total in minor units
        $paidMinor     = (int) ($data['amount'] ?? 0);
        $expectedMinor = $this->calculateExpectedMinorUnits($reference);

        if ($expectedMinor === null) {
            return ['valid' => false, 'message' => 'Could not calculate expected amount for reference.'];
        }

        if ($paidMinor !== $expectedMinor) {
            Log::error('PaymentFinalizerService: Amount mismatch', [
                'reference'      => $reference,
                'paid_minor'     => $paidMinor,
                'expected_minor' => $expectedMinor,
            ]);
            return ['valid' => false, 'message' => 'Amount mismatch.'];
        }

        return ['valid' => true, 'message' => 'Verified.'];
    }

    /**
     * Calculate the expected payment amount in integer minor units (kobo)
     * from the pre-inserted pending orders for this reference.
     *
     * @param  string $reference
     * @return int|null  Returns null if no orders found.
     */
    private function calculateExpectedMinorUnits(string $reference): ?int
    {
        $orders = Order::where('payment_reference', $reference)->get();

        if ($orders->isEmpty()) {
            return null;
        }

        $totalMajor = $orders->sum('total_amount');

        return (int) round($totalMajor * 100);
    }
}
