<?php

use App\Models\User;
use App\Models\Store;
use App\Models\Listing;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Events\OrderPlaced;
use App\Services\Payment\PaymentFinalizerService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// ─────────────────────────────────────────────────────────────────────────────
// SHARED SETUP
// All tests run under RefreshDatabase (from Pest.php global config).
// verify() now delegates to PaymentFinalizerService, so tests that exercise
// the full checkout flow MUST pre-insert pending orders before calling verify().
// ─────────────────────────────────────────────────────────────────────────────

beforeEach(function () {
    config(['services.paystack.mode'     => 'simulation']);
    config(['services.paystack.currency' => 'NGN']);

    $this->user = User::factory()->create();

    $category = Category::create([
        'name'      => 'Solar Panels',
        'slug'      => 'solar-panels-' . Str::random(4),
        'is_active' => true,
    ]);

    $this->store1 = Store::create([
        'user_id' => User::factory()->create()->id,
        'name'    => 'Test Store 1',
        'slug'    => 'test-store-1-' . Str::random(4),
        'status'  => 'active',
    ]);

    $this->store2 = Store::create([
        'user_id' => User::factory()->create()->id,
        'name'    => 'Test Store 2',
        'slug'    => 'test-store-2-' . Str::random(4),
        'status'  => 'active',
    ]);

    $this->product1 = Listing::create([
        'store_id'    => $this->store1->id,
        'category_id' => $category->id,
        'type'        => 'product',
        'title'       => 'Panel A',
        'slug'        => 'panel-a-' . Str::random(4),
        'description' => 'A test description',
        'price'       => 50000,
        'stock'       => 10,
        'status'      => 'approved',
    ]);

    $this->product2 = Listing::create([
        'store_id'    => $this->store2->id,
        'category_id' => $category->id,
        'type'        => 'product',
        'title'       => 'Panel B',
        'slug'        => 'panel-b-' . Str::random(4),
        'description' => 'A test description',
        'price'       => 75000,
        'stock'       => 5,
        'status'      => 'approved',
    ]);

    // Cart: store1 × 2 = ₦100,000 | store2 × 1 = ₦75,000 | Total = ₦175,000
    $this->cart = [
        $this->store1->id => [
            'store_name' => 'Test Store 1',
            'items'      => [$this->product1->id => ['quantity' => 2]],
        ],
        $this->store2->id => [
            'store_name' => 'Test Store 2',
            'items'      => [$this->product2->id => ['quantity' => 1]],
        ],
    ];
});

// ─────────────────────────────────────────────────────────────────────────────
// HELPER: simulate what pay() does — pre-insert pending split orders
// ─────────────────────────────────────────────────────────────────────────────

function seedPendingOrders(array $cart, string $reference, int $userId): void
{
    foreach ($cart as $storeId => $store) {
        $storeTotal = 0;
        foreach ($store['items'] as $listingId => $item) {
            $listing     = Listing::find($listingId);
            $storeTotal += $listing->price * $item['quantity'];
        }
        $order = Order::create([
            'user_id'           => $userId,
            'store_id'          => $storeId,
            'total_amount'      => $storeTotal,
            'payment_status'    => 'pending',
            'status'            => 'pending',
            'payment_reference' => $reference,
        ]);
        foreach ($store['items'] as $listingId => $item) {
            $listing = Listing::find($listingId);
            OrderItem::create([
                'order_id'   => $order->id,
                'store_id'   => $storeId,
                'listing_id' => $listingId,
                'quantity'   => $item['quantity'],
                'price'      => $listing->price,
            ]);
        }
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// TEST 1 — Split-order finalization via browser verify()
// ─────────────────────────────────────────────────────────────────────────────

test('successful cart checkout dispatches OrderPlaced for split orders', function () {
    Event::fake();
    config(['services.paystack.mode' => 'simulation']);

    $reference = 'sdm_' . Str::uuid()->toString();

    // 8.5-C: orders are pre-inserted before redirecting to Paystack
    seedPendingOrders($this->cart, $reference, $this->user->id);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart'              => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');

    // Both split orders finalized
    $this->assertDatabaseCount('orders', 2);
    $this->assertDatabaseHas('orders', ['store_id' => $this->store1->id, 'payment_reference' => $reference, 'payment_status' => 'paid']);
    $this->assertDatabaseHas('orders', ['store_id' => $this->store2->id, 'payment_reference' => $reference, 'payment_status' => 'paid']);

    // Stock decremented by PaymentFinalizerService
    $this->assertEquals(8, Listing::find($this->product1->id)->stock);
    $this->assertEquals(4, Listing::find($this->product2->id)->stock);

    // OrderPlaced dispatched once per split order
    Event::assertDispatched(OrderPlaced::class, 2);

    // Session cleared
    $this->assertNull(session('cart'));
    $this->assertNull(session('payment_reference'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 2 — Already-paid reference is idempotent
// ─────────────────────────────────────────────────────────────────────────────

test('duplicate payment reference is caught early and redirects', function () {
    Event::fake();

    $reference = 'sdm_' . Str::uuid()->toString();

    // Pre-insert an already-paid order for this reference
    Order::create([
        'user_id'           => $this->user->id,
        'store_id'          => $this->store1->id,
        'total_amount'      => 100000,
        'payment_status'    => 'paid',
        'status'            => 'pending',
        'payment_reference' => $reference,
    ]);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart'              => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    // PaymentFinalizerService detects already_paid and returns success idempotently
    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');

    // Still only 1 order (no duplicate created)
    $this->assertDatabaseCount('orders', 1);
    Event::assertNotDispatched(OrderPlaced::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 3 — Unauthenticated user is blocked
// ─────────────────────────────────────────────────────────────────────────────

test('unauthenticated checkout verification is blocked', function () {
    $reference = 'sdm_' . Str::uuid()->toString();

    $response = $this->withSession([
            'cart'              => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('login'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 4 — IDOR: reference session mismatch is blocked
// ─────────────────────────────────────────────────────────────────────────────

test('reference session mismatch is blocked', function () {
    $reference      = 'sdm_' . Str::uuid()->toString();
    $wrongReference = 'sdm_' . Str::uuid()->toString();

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart'              => $this->cart,
            'payment_reference' => $reference,  // session has $reference
        ])
        ->get(route('checkout.verify', ['reference' => $wrongReference])); // URL has $wrongReference

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error', 'Invalid payment reference');
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 5 — Amount mismatch blocks finalization
// ─────────────────────────────────────────────────────────────────────────────

test('amount verification failure blocks checkout', function () {
    config(['services.paystack.mode' => 'live']);

    $reference = 'sdm_' . Str::uuid()->toString();
    seedPendingOrders($this->cart, $reference, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 1000000, 'currency' => 'NGN'], // ₦10,000 (wrong)
        ], 200),
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['cart' => $this->cart, 'payment_reference' => $reference])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 6 — Currency mismatch blocks finalization
// ─────────────────────────────────────────────────────────────────────────────

test('currency verification failure blocks checkout', function () {
    config(['services.paystack.mode' => 'live']);

    $reference = 'sdm_' . Str::uuid()->toString();
    seedPendingOrders($this->cart, $reference, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 17500000, 'currency' => 'USD'], // wrong currency
        ], 200),
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['cart' => $this->cart, 'payment_reference' => $reference])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 7 — Stock exhaustion after payment is flagged, never silently fulfilled
// ─────────────────────────────────────────────────────────────────────────────

test('stock exhaustion caught during post payment check blocks order creation', function () {
    config(['services.paystack.mode' => 'simulation']);
    $reference = 'sdm_' . Str::uuid()->toString();

    seedPendingOrders($this->cart, $reference, $this->user->id);

    // Deplete stock AFTER pre-insert (race condition)
    $this->product1->update(['stock' => 1]); // cart requires 2

    $response = $this->actingAs($this->user)
        ->withSession(['cart' => $this->cart, 'payment_reference' => $reference])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');

    // No orders should be marked paid
    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 8 — Correct kobo normalization: ₦175,000 = 17,500,000 kobo
// ─────────────────────────────────────────────────────────────────────────────

test('amount verification correctly normalizes floats to integer minor units', function () {
    Event::fake();
    config(['services.paystack.mode' => 'live']);
    $reference = 'sdm_' . Str::uuid()->toString();

    seedPendingOrders($this->cart, $reference, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 17500000, 'currency' => 'NGN'],
        ], 200),
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['cart' => $this->cart, 'payment_reference' => $reference])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');

    $this->assertDatabaseHas('orders', ['payment_reference' => $reference, 'payment_status' => 'paid']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 9 — Compound UNIQUE(payment_reference, store_id) DB constraint enforced
// ─────────────────────────────────────────────────────────────────────────────

test('duplicate creation for the same store throws database constraint exception', function () {
    $reference = 'sdm_' . Str::uuid()->toString();

    Order::create([
        'user_id'           => $this->user->id,
        'store_id'          => $this->store1->id,
        'total_amount'      => 100,
        'payment_status'    => 'paid',
        'status'            => 'pending',
        'payment_reference' => $reference,
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);

    Order::create([
        'user_id'           => $this->user->id,
        'store_id'          => $this->store1->id,   // same store
        'total_amount'      => 100,
        'payment_status'    => 'paid',
        'status'            => 'pending',
        'payment_reference' => $reference,           // same reference
    ]);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 10 — OrderPlaced not dispatched if transaction rolls back
// ─────────────────────────────────────────────────────────────────────────────

test('order placed event is not dispatched if transaction rolls back', function () {
    Event::fake();
    config(['services.paystack.mode' => 'simulation']);
    $reference = 'sdm_' . Str::uuid()->toString();

    seedPendingOrders($this->cart, $reference, $this->user->id);

    // Force failure inside finalizer: delete product2 (its OrderItem FK will fail)
    $this->product2->delete();

    $response = $this->actingAs($this->user)
        ->withSession(['cart' => $this->cart, 'payment_reference' => $reference])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
    Event::assertNotDispatched(OrderPlaced::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 11 — Empty cart checkout is rejected
// ─────────────────────────────────────────────────────────────────────────────

test('empty cart checkout is rejected', function () {
    $response = $this->actingAs($this->user)
        ->withSession(['cart' => []])
        ->post(route('cart.pay'));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 12 — Unauthenticated checkout initiation is redirected to login
// ─────────────────────────────────────────────────────────────────────────────

test('unauthenticated checkout initiation is redirected to login', function () {
    $response = $this->withSession(['cart' => $this->cart])
        ->post(route('cart.pay'));

    $response->assertRedirect(route('login'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST 13 — Cross-user payment reference ownership database guard
// ─────────────────────────────────────────────────────────────────────────────

test('cross-user payment reference is blocked by db ownership guard', function () {
    $userA = $this->user;
    $userB = User::factory()->create();

    $reference = 'sdm_' . Str::uuid()->toString();

    // Create a valid pending order state belonging to User A
    seedPendingOrders($this->cart, $reference, $userA->id);

    // Authenticate as User B
    // Explicitly neutralize the session-based reference guard by setting the
    // session payment_reference for User B to User A's reference.
    // This bypass allows the request to reach the database ownership check:
    // `where('user_id', auth()->id())` in CheckoutController::verify().
    $response = $this->actingAs($userB)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference // bypass session guard
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    // Assert User B is rejected (invalid reference because they don't own it)
    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error', 'Invalid payment reference');

    // Assert no order belonging to User A was finalized (still pending)
    $this->assertDatabaseMissing('orders', [
        'payment_reference' => $reference,
        'payment_status' => 'paid',
    ]);

    // Confirm the orders still belong to User A and are pending
    $this->assertDatabaseHas('orders', [
        'user_id' => $userA->id,
        'payment_reference' => $reference,
        'payment_status' => 'pending',
    ]);
});
