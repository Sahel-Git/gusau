<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Commerce\CheckoutValidator;
use App\Services\Commerce\CartValidator;
use App\Services\Payment\PaymentFinalizerService;

class CheckoutController extends Controller
{
    private CheckoutValidator $checkoutValidator;
    private CartValidator $cartValidator;
    private PaymentFinalizerService $finalizer;

    public function __construct(
        CheckoutValidator $checkoutValidator,
        CartValidator $cartValidator,
        PaymentFinalizerService $finalizer
    ) {
        $this->checkoutValidator = $checkoutValidator;
        $this->cartValidator     = $cartValidator;
        $this->finalizer         = $finalizer;
    }

    /**
     * Initiate payment.
     *
     * KEY ARCHITECTURAL CHANGE (Sprint 8.5-C):
     * Orders and OrderItems are now pre-inserted with payment_status='pending'
     * BEFORE the user is redirected to Paystack. This ensures the webhook can
     * resolve the cart from the database even if the browser is closed.
     *
     * Stock is NOT decremented here — only upon successful finalization.
     */
    public function pay()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to continue');
        }

        $cart = session('cart', []);

        // ── Pre-payment validation ────────────────────────────────────────────
        $validation = $this->checkoutValidator->validatePrePayment(auth()->user(), $cart);

        if (!$validation['valid']) {
            session(['cart' => $this->cartValidator->sanitizeCart($cart)]);
            return redirect()->route('cart.index')->with('error', $validation['message']);
        }

        $total = $validation['calculated_total'];

        // ── Secure reference generation ───────────────────────────────────────
        $reference = 'sdm_' . Str::uuid()->toString();

        $email = auth()->user()->email ?? null;
        if (!$email) {
            return back()->with('error', 'User email not found');
        }

        // ── Pre-insert pending orders into the database ───────────────────────
        // This is the critical change from 8.5-B: orders are now persisted
        // before the user leaves the site, enabling webhook-driven finalization
        // even if the browser is closed. Stock is NOT touched here.
        try {
            DB::transaction(function () use ($cart, $reference) {
                foreach ($cart as $storeId => $store) {
                    $storeTotal = 0;

                    // Calculate store subtotal from DB prices (prevent client manipulation)
                    foreach ($store['items'] as $listingId => $item) {
                        $listing     = Listing::findOrFail($listingId);
                        $storeTotal += $listing->price * $item['quantity'];
                    }

                    $order = Order::create([
                        'user_id'           => auth()->id(),
                        'store_id'          => $storeId,
                        'total_amount'      => $storeTotal,
                        'payment_status'    => 'pending',
                        'status'            => 'pending',
                        'payment_reference' => $reference,
                    ]);

                    foreach ($store['items'] as $listingId => $item) {
                        $listing = Listing::findOrFail($listingId);

                        OrderItem::create([
                            'order_id'   => $order->id,
                            'store_id'   => $storeId,
                            'listing_id' => $listingId,
                            'quantity'   => $item['quantity'],
                            'price'      => $listing->price,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            Log::error('CheckoutController::pay — pre-insert failed', [
                'user_id' => auth()->id(),
                'error'   => $e->getMessage(),
            ]);
            return back()->with('error', 'Unable to initialize checkout. Please try again.');
        }

        // Store reference in session so verify() can confirm ownership (IDOR guard)
        session(['payment_reference' => $reference]);

        // ── Payment mode via config (not direct env()) ────────────────────────
        if (config('services.paystack.mode') === 'simulation') {
            Log::info('Simulation payment triggered', [
                'reference' => $reference,
                'user_id'   => auth()->id(),
            ]);

            return redirect()->route('checkout.verify', ['reference' => $reference]);
        }

        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email'        => $email,
                'amount'       => (int) round((float) $total * 100),
                'reference'    => $reference,
                'callback_url' => route('checkout.verify'),
            ]);

        if (!$response->successful() || !isset($response['data']['authorization_url'])) {
            // Clean up the pre-inserted pending orders — the user couldn't reach Paystack
            Order::where('payment_reference', $reference)->delete();
            session()->forget('payment_reference');
            return back()->with('error', 'Payment initialization failed');
        }

        return redirect($response['data']['authorization_url']);
    }

    /**
     * Handle Paystack browser callback after payment.
     *
     * This method is now a thin trigger: it validates session ownership,
     * then delegates ALL finalization logic to PaymentFinalizerService.
     * The service is idempotent — if the webhook already finalized the
     * orders, this returns success gracefully without duplicating any work.
     */
    public function verify(Request $request)
    {
        // Route is protected by 'auth' middleware — user is always authenticated here.

        $reference = $request->reference;

        if (!$reference) {
            return redirect()->route('cart.index')->with('error', 'No payment reference');
        }

        // ── Reference ownership validation (IDOR guard) ───────────────────────
        // The reference in the query string MUST match the one this user
        // generated during pay(). This prevents an attacker from supplying
        // another user's reference and claiming their payment finalization.
        $sessionReference = session('payment_reference');
        if (!$sessionReference || $reference !== $sessionReference) {
            Log::warning('Payment reference mismatch detected', [
                'user_id'     => auth()->id(),
                'request_ref' => $reference,
                'session_ref' => $sessionReference,
            ]);
            return redirect()->route('cart.index')->with('error', 'Invalid payment reference');
        }

        // ── Verify orders belong to this authenticated user ───────────────────
        $userOwns = Order::where('payment_reference', $reference)
            ->where('user_id', auth()->id())
            ->exists();

        if (!$userOwns) {
            Log::warning('Payment reference does not belong to user', [
                'user_id'   => auth()->id(),
                'reference' => $reference,
            ]);
            return redirect()->route('cart.index')->with('error', 'Invalid payment reference');
        }

        // ── Delegate to PaymentFinalizerService ───────────────────────────────
        // This is the convergence point. The service handles:
        //   - Paystack API re-verification (amount, currency, status)
        //   - Idempotency (already-paid guard)
        //   - Stock lock + decrement
        //   - Order status transition
        //   - OrderPlaced dispatch (post-commit)
        $result = $this->finalizer->finalize($reference);

        // ── Post-finalization session cleanup ─────────────────────────────────
        session()->forget('cart');
        session()->forget('payment_reference');
        session()->forget('payment_processing');

        if (!$result['finalized']) {
            if (($result['message'] ?? '') === 'stock_exhausted') {
                Log::critical('CheckoutController::verify — stock exhausted post-payment', [
                    'reference' => $reference,
                    'user_id'   => auth()->id(),
                    'order_id'  => $result['order_id'] ?? null,
                ]);
                return redirect()->route('cart.index')->with('error',
                    'Critical: Payment received but a product is out of stock. Please contact support with reference: ' . $reference
                );
            }

            return redirect()->route('cart.index')->with('error',
                'Payment processing failed. Please contact support with reference: ' . $reference
            );
        }

        return redirect()->route('home')->with('success', 'Payment successful! Your order has been placed.');
    }
}
