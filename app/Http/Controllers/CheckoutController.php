<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Events\OrderPlaced;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Commerce\CheckoutValidator;
use App\Services\Commerce\CartValidator;

class CheckoutController extends Controller
{
    private CheckoutValidator $checkoutValidator;
    private CartValidator $cartValidator;

    public function __construct(CheckoutValidator $checkoutValidator, CartValidator $cartValidator)
    {
        $this->checkoutValidator = $checkoutValidator;
        $this->cartValidator = $cartValidator;
    }

    public function pay()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to continue');
        }

        $cart = session('cart', []);

        // Pre-payment validation using centralized logic
        $validation = $this->checkoutValidator->validatePrePayment(auth()->user(), $cart);

        if (!$validation['valid']) {
            // Sanitize cart immediately on validation failure
            session(['cart' => $this->cartValidator->sanitizeCart($cart)]);
            return redirect()->route('cart.index')->with('error', $validation['message']);
        }

        $total = $validation['calculated_total'];

        // ── Secure reference generation ──────────────────────────────────────
        // Replace microsecond-based uniqid() (predictable) with a
        // cryptographically random UUID. The 'sdm_' prefix is preserved for
        // operational log filtering and Paystack dashboard identification.
        $reference = 'sdm_' . Str::uuid()->toString();

        session(['payment_reference' => $reference]);

        $email = auth()->user()->email ?? null;

        if (!$email) {
            return back()->with('error', 'User email not found');
        }

        // ── Payment mode via config (not direct env()) ───────────────────────
        // env() returns null after config:cache in production. All env reads
        // for payment mode must go through config('services.paystack.mode').
        if (config('services.paystack.mode') === 'simulation') {
            Log::info('Simulation payment triggered', [
                'reference' => $reference,
                'user_id'   => auth()->id(),
            ]);

            return redirect()->route('checkout.verify', [
                'reference' => $reference,
            ]);
        }

        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email'        => $email,
                'amount'       => $total * 100,
                'reference'    => $reference,
                'callback_url' => route('checkout.verify'),
            ]);

        if (!$response->successful() || !isset($response['data']['authorization_url'])) {
            return back()->with('error', 'Payment initialization failed');
        }

        return redirect($response['data']['authorization_url']);
    }

    public function verify(Request $request)
    {
        // Route is protected by 'auth' middleware — user is always authenticated here.

        $reference = $request->reference;

        if (!$reference) {
            return redirect()->route('cart.index')->with('error', 'No payment reference');
        }

        // ── Reference ownership validation ───────────────────────────────────
        // The reference in the query string MUST match the one this user
        // generated during pay(). This prevents IDOR: an attacker cannot
        // supply a different user's Paystack reference and claim their payment.
        $sessionReference = session('payment_reference');
        if (!$sessionReference || $reference !== $sessionReference) {
            Log::warning('Payment reference mismatch detected', [
                'user_id'          => auth()->id(),
                'request_ref'      => $reference,
                'session_ref'      => $sessionReference,
            ]);
            return redirect()->route('cart.index')->with('error', 'Invalid payment reference');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Cart session expired');
        }

        // ── Full re-validation to get exact server-side total ────────────────
        $validation = $this->checkoutValidator->validatePrePayment(auth()->user(), $cart);
        if (!$validation['valid']) {
            session(['cart' => $this->cartValidator->sanitizeCart($cart)]);
            return redirect()->route('cart.index')->with('error', 'Validation failed during verification: ' . $validation['message']);
        }

        $calculatedTotal = $validation['calculated_total'];

        // ── Payment mode via config ──────────────────────────────────────────
        if (config('services.paystack.mode') === 'simulation') {
            $paidMinor    = (int) round($calculatedTotal * 100); // Simulate exact minor units
            $paidCurrency = config('services.paystack.currency', 'NGN');
        } else {
            $response = Http::withToken(config('services.paystack.secret'))
                ->get("https://api.paystack.co/transaction/verify/{$reference}");

            if (!$response->successful() || $response['data']['status'] !== 'success') {
                Log::error('Payment verification failed', [
                    'reference' => $reference,
                    'response'  => $response->json(),
                ]);
                return redirect()->route('cart.index')->with('error', 'Payment failed');
            }

            // Paystack returns amount natively in minor units (kobo/cents).
            // Do NOT divide by 100 here to convert to floats. Keep it as integer minor units.
            $paidMinor    = (int) $response['data']['amount'];
            $paidCurrency = $response['data']['currency'] ?? null;
        }

        // ── Amount verification ──────────────────────────────────────────────
        // Normalize the local expected total (major units) to integer minor units (kobo/cents) exactly once.
        $expectedMinor = (int) round($calculatedTotal * 100);

        if ($paidMinor !== $expectedMinor) {
            Log::error('Payment amount mismatch', [
                'reference'        => $reference,
                'paid_minor'       => $paidMinor,
                'expected_minor'   => $expectedMinor,
            ]);
            return redirect()->route('cart.index')->with('error', 'Payment amount mismatch');
        }

        // ── Currency verification ────────────────────────────────────────────
        // Prevents a Paystack transaction initialized in a foreign currency
        // from being accepted as valid NGN payment.
        $expectedCurrency = config('services.paystack.currency', 'NGN');
        if ($paidCurrency !== $expectedCurrency) {
            Log::error('Payment currency mismatch', [
                'reference'         => $reference,
                'paid_currency'     => $paidCurrency,
                'expected_currency' => $expectedCurrency,
            ]);
            return redirect()->route('cart.index')->with('error', 'Payment currency mismatch');
        }

        // ── Idempotency: duplicate-order guard ───────────────────────────────
        // The UNIQUE DB constraint is the authoritative guard. This early check
        // avoids running the full order-creation path on a replay.
        if (Order::where('payment_reference', $reference)->exists()) {
            return redirect()->route('home')->with('success', 'Order already processed');
        }

        // ── Session-based in-progress guard (UX layer) ───────────────────────
        // Not a security guarantee — the DB UNIQUE constraint is the real guard.
        if (session('payment_processing')) {
            return redirect()->route('cart.index')->with('error', 'Payment already in progress');
        }
        session(['payment_processing' => true]);

        // ── Post-payment stock sanity check (outside transaction) ────────────
        $stockValidation = $this->checkoutValidator->validatePostPaymentStock($cart);
        if (!$stockValidation['valid']) {
            session()->forget('payment_processing');
            Log::critical('Stock race condition after payment', [
                'reference' => $reference,
                'error'     => $stockValidation['message'],
            ]);
            session(['cart' => $this->cartValidator->sanitizeCart($cart)]);
            return redirect()->route('cart.index')->with('error', 'Critical Error: ' . $stockValidation['message'] . '. Please contact support.');
        }

        // ── Order creation transaction ────────────────────────────────────────
        DB::beginTransaction();

        try {
            foreach ($cart as $storeId => $store) {
                $storeTotal = 0;
                $storeListings = [];

                // ── Lock each listing for update inside the transaction ───────
                // This uses a SELECT ... FOR UPDATE which prevents concurrent
                // transactions from reading stale stock values. On SQLite (dev)
                // lockForUpdate() is a no-op — production MySQL/PG enforces it.
                foreach ($store['items'] as $listingId => $item) {
                    $listing = Listing::where('id', $listingId)->lockForUpdate()->firstOrFail();

                    // Atomic stock guard inside the locked read
                    if ($listing->type === 'product' && $listing->stock < $item['quantity']) {
                        throw new \RuntimeException(
                            "Insufficient stock for \"{$listing->title}\" after payment. Please contact support."
                        );
                    }

                    $storeTotal += $listing->price * $item['quantity'];
                    $storeListings[$listingId] = ['listing' => $listing, 'quantity' => $item['quantity']];
                }

                $order = Order::create([
                    'user_id'           => auth()->id(),
                    'store_id'          => $storeId,
                    'total_amount'      => $storeTotal,
                    'payment_status'    => 'paid',
                    'status'            => 'pending',
                    'payment_reference' => $reference,
                ]);

                foreach ($storeListings as $listingId => $data) {
                    $listing  = $data['listing'];
                    $quantity = $data['quantity'];

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'store_id'   => $storeId,
                        'listing_id' => $listingId,
                        'quantity'   => $quantity,
                        'price'      => $listing->price,
                    ]);

                    // Decrement stock inside the locked transaction
                    if ($listing->type === 'product') {
                        $listing->decrement('stock', $quantity);
                    }
                }

                // Dispatch event explicitly after this specific database transaction commits.
                // This guarantees the event won't fire if the transaction rolls back.
                DB::afterCommit(function () use ($order) {
                    OrderPlaced::dispatch($order);
                });
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->forget('payment_processing');
            Log::error('Order creation failed after successful payment', [
                'reference' => $reference,
                'user_id'   => auth()->id(),
                'error'     => $e->getMessage(),
            ]);

            return redirect()->route('cart.index')->with('error', 'Order processing failed. Please contact support with reference: ' . $reference);
        }

        // ── Post-commit: clear session ────────────────────────────────────────
        session()->forget('cart');
        session()->forget('payment_processing');
        session()->forget('payment_reference');

        return redirect()->route('home')->with('success', 'Payment successful! Your order has been placed.');
    }
}
