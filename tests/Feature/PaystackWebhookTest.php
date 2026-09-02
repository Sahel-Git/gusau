<?php

// All tests use RefreshDatabase (inherited from Pest.php Feature config).
// Every call to PaymentFinalizerService::finalize() is routed through HTTP
// (browser verify or sync-queue webhook) to avoid SQLite nested-transaction
// conflicts. This pattern is proven safe by CheckoutIntegrityTest.

use App\Events\OrderPlaced;
use App\Jobs\ProcessPaystackWebhook;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use App\Models\User;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

// ─────────────────────────────────────────────────────────────────────────────
// SHARED SETUP
// ─────────────────────────────────────────────────────────────────────────────

beforeEach(function () {
    config(['services.paystack.mode'     => 'simulation']);
    config(['services.paystack.currency' => 'NGN']);
    config(['services.paystack.secret'   => 'test_secret_key_for_hmac']);

    $this->user = User::factory()->create();

    $category = Category::create([
        'name'      => 'Solar',
        'slug'      => 'solar-' . Str::random(4),
        'is_active' => true,
    ]);

    $vendor1 = User::factory()->create();
    $vendor2 = User::factory()->create();

    $this->store1 = Store::create([
        'user_id' => $vendor1->id,
        'name'    => 'Store A',
        'slug'    => 'store-a-' . Str::random(4),
        'status'  => 'active',
    ]);

    $this->store2 = Store::create([
        'user_id' => $vendor2->id,
        'name'    => 'Store B',
        'slug'    => 'store-b-' . Str::random(4),
        'status'  => 'active',
    ]);

    $this->product1 = Listing::create([
        'store_id'    => $this->store1->id,
        'category_id' => $category->id,
        'type'        => 'product',
        'title'       => 'Panel A',
        'slug'        => 'panel-a-' . Str::random(4),
        'description' => 'desc',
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
        'description' => 'desc',
        'price'       => 75000,
        'stock'       => 5,
        'status'      => 'approved',
    ]);

    // store1 × 2 = ₦100,000 | store2 × 1 = ₦75,000 | Total = ₦175,000
    $this->cart = [
        $this->store1->id => [
            'store_name' => 'Store A',
            'items'      => [$this->product1->id => ['quantity' => 2]],
        ],
        $this->store2->id => [
            'store_name' => 'Store B',
            'items'      => [$this->product2->id => ['quantity' => 1]],
        ],
    ];

    $this->reference = 'sdm_' . Str::uuid()->toString();
});

// ─────────────────────────────────────────────────────────────────────────────
// HELPER: simulate what pay() does — pre-insert pending split orders
// ─────────────────────────────────────────────────────────────────────────────

function pendingOrders(array $cart, string $reference, int $userId): void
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

// HELPER: build a signed webhook payload and return [body, headers]
function signedWebhook(array $data, string $secret): array
{
    $json      = json_encode($data);
    $signature = hash_hmac('sha512', $json, $secret);
    return [json_decode($json, true), ['x-paystack-signature' => $signature]];
}

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 1 — WEBHOOK AUTHENTICATION
// ─────────────────────────────────────────────────────────────────────────────

test('webhook with valid HMAC signature is accepted', function () {
    Queue::fake();

    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => 99991, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);
});

test('webhook without signature header returns 401', function () {
    $this->postJson('/api/webhook/paystack', [
        'event' => 'charge.success',
        'data'  => ['id' => 99992, 'reference' => $this->reference],
    ])->assertStatus(401);
});

test('webhook with wrong HMAC signature returns 401', function () {
    $this->postJson('/api/webhook/paystack',
        ['event' => 'charge.success', 'data' => ['id' => 99993, 'reference' => $this->reference]],
        ['x-paystack-signature' => 'completely_wrong_signature']
    )->assertStatus(401);

    $this->assertDatabaseCount('webhook_events', 0);
});

test('webhook with tampered body returns 401', function () {
    // Sign original payload, submit different body
    $original  = json_encode(['event' => 'charge.success', 'data' => ['id' => 99994, 'reference' => 'sdm_original']]);
    $signature = hash_hmac('sha512', $original, config('services.paystack.secret'));

    $this->postJson('/api/webhook/paystack',
        ['event' => 'charge.success', 'data' => ['id' => 99994, 'reference' => 'sdm_tampered']],
        ['x-paystack-signature' => $signature]
    )->assertStatus(401);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 2 — DURABLE PERSISTENCE BEFORE QUEUE DISPATCH
// ─────────────────────────────────────────────────────────────────────────────

test('valid webhook persists event to DB before dispatching job', function () {
    Queue::fake();

    $txnId = 12345678;
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => $txnId, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    $this->assertDatabaseHas('webhook_events', [
        'event_id'   => 'charge.success:' . $txnId,
        'event_type' => 'charge.success',
        'status'     => 'received',
    ]);

    Queue::assertPushed(ProcessPaystackWebhook::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 3 — DUPLICATE WEBHOOK DELIVERY
// ─────────────────────────────────────────────────────────────────────────────

test('duplicate webhook delivery is safely ignored and returns 200', function () {
    Queue::fake();

    $txnId = 55551;
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => $txnId, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);
    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200); // duplicate

    $this->assertDatabaseCount('webhook_events', 1);
    Queue::assertPushed(ProcessPaystackWebhook::class, 1);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 4 — BROWSER/WEBHOOK RACE CONDITION (IDEMPOTENCY)
// Finalize() is exercised via HTTP (browser verify). No direct service call.
// ─────────────────────────────────────────────────────────────────────────────

test('webhook finalizes first then browser verify acts idempotently', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    // Webhook fires, sync queue runs the Job → finalize() called within HTTP cycle
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => 77701, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );
    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    // Orders should now be paid (sync queue ran the Job)
    $this->assertDatabaseHas('orders', ['payment_reference' => $this->reference, 'payment_status' => 'paid']);

    // Browser verify arrives after — idempotent
    $response = $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]));

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');

    // Still exactly 2 orders, not 4
    $this->assertDatabaseCount('orders', 2);
});

test('browser verify finalizes then a second verify is idempotent', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    $sessionData = ['payment_reference' => $this->reference];

    // First verify — finalizes
    $this->actingAs($this->user)
        ->withSession($sessionData)
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    // Second verify — idempotent (already_paid path)
    $this->actingAs($this->user)
        ->withSession($sessionData)
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    // Stock only decremented once
    expect(Listing::find($this->product1->id)->stock)->toBe(8);
    expect(Listing::find($this->product2->id)->stock)->toBe(4);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 5 — PAYSTACK VERIFICATION (amount / currency / reference)
// ─────────────────────────────────────────────────────────────────────────────

test('live-mode: amount mismatch is rejected and no order is finalized', function () {
    config(['services.paystack.mode' => 'live']);
    pendingOrders($this->cart, $this->reference, $this->user->id);

    // Cart = ₦175,000 → 17,500,000 kobo. Paystack returns 1,000,000 (₦10,000).
    Http::fake([
        "https://api.paystack.co/transaction/verify/{$this->reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 1000000, 'currency' => 'NGN'],
        ], 200),
    ]);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
});

test('live-mode: currency mismatch is rejected', function () {
    config(['services.paystack.mode' => 'live']);
    pendingOrders($this->cart, $this->reference, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$this->reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 17500000, 'currency' => 'USD'],
        ], 200),
    ]);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');
});

test('live-mode: failed Paystack transaction status is rejected', function () {
    config(['services.paystack.mode' => 'live']);
    pendingOrders($this->cart, $this->reference, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$this->reference}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'failed', 'amount' => 17500000, 'currency' => 'NGN'],
        ], 200),
    ]);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
});

test('live-mode: correct kobo amount passes — ₦50000 = 5000000 kobo', function () {
    Event::fake();
    config(['services.paystack.mode' => 'live']);

    // Single-store cart: 1 × ₦50,000
    $ref  = 'sdm_' . Str::uuid()->toString();
    $cart = [
        $this->store1->id => [
            'store_name' => 'Store A',
            'items'      => [$this->product1->id => ['quantity' => 1]],
        ],
    ];
    pendingOrders($cart, $ref, $this->user->id);

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$ref}" => Http::response([
            'status' => true,
            'data'   => ['status' => 'success', 'amount' => 5000000, 'currency' => 'NGN'], // 50000 * 100
        ], 200),
    ]);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $ref])
        ->get(route('checkout.verify', ['reference' => $ref]))
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('orders', ['payment_reference' => $ref, 'payment_status' => 'paid']);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 6 — SPLIT ORDERS
// ─────────────────────────────────────────────────────────────────────────────

test('split-order: both stores finalized from one payment reference', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('home'));

    $this->assertDatabaseHas('orders', ['store_id' => $this->store1->id, 'payment_status' => 'paid']);
    $this->assertDatabaseHas('orders', ['store_id' => $this->store2->id, 'payment_status' => 'paid']);
    $this->assertDatabaseCount('orders', 2);
    Event::assertDispatched(OrderPlaced::class, 2);
});

test('split-order: stock decremented per store independently', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]));

    expect(Listing::find($this->product1->id)->stock)->toBe(8); // 10 - 2
    expect(Listing::find($this->product2->id)->stock)->toBe(4); // 5 - 1
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 7 — STOCK EXHAUSTION AFTER PAYMENT
// ─────────────────────────────────────────────────────────────────────────────

test('stock exhausted after payment is flagged — order not marked paid', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    // Race condition: stock drops between payment and finalization
    $this->product1->update(['stock' => 1]); // cart requires 2

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
    Event::assertNotDispatched(OrderPlaced::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 8 — TRANSACTION ROLLBACK
// ─────────────────────────────────────────────────────────────────────────────

test('OrderPlaced is not dispatched if transaction rolls back', function () {
    Event::fake([OrderPlaced::class]);
    pendingOrders($this->cart, $this->reference, $this->user->id);

    // Force failure inside the transaction: throw an exception when the order is updated
    Order::updating(function () {
        throw new \Exception('Forced database failure');
    });

    $this->actingAs($this->user)
        ->withSession(['payment_reference' => $this->reference])
        ->get(route('checkout.verify', ['reference' => $this->reference]))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseMissing('orders', ['payment_status' => 'paid']);
    Event::assertNotDispatched(OrderPlaced::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 9 — BROWSER-CLOSE RECOVERY (PAY() PRE-INSERT)
// ─────────────────────────────────────────────────────────────────────────────

test('pay() pre-inserts pending orders before Paystack redirect', function () {
    config(['services.paystack.mode' => 'simulation']);

    $this->actingAs($this->user)
         ->withSession(['cart' => $this->cart])
         ->post(route('cart.pay'));

    $orders = Order::where('user_id', $this->user->id)
        ->where('payment_status', 'pending')
        ->get();

    expect($orders)->toHaveCount(2);
    expect($orders->pluck('store_id')->sort()->values()->toArray())
        ->toBe(collect([$this->store1->id, $this->store2->id])->sort()->values()->toArray());
});

test('pay() does not decrement stock before finalization', function () {
    config(['services.paystack.mode' => 'simulation']);

    $this->actingAs($this->user)
         ->withSession(['cart' => $this->cart])
         ->post(route('cart.pay'));

    expect(Listing::find($this->product1->id)->stock)->toBe(10);
    expect(Listing::find($this->product2->id)->stock)->toBe(5);
});

test('browser-close recovery: webhook finalizes orders without browser returning', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    // User closes browser. Paystack fires webhook.
    // Sync queue runs the Job within the HTTP request cycle.
    $txnId = 77771;
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => $txnId, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    // Webhook event persisted
    $this->assertDatabaseHas('webhook_events', [
        'event_id' => 'charge.success:' . $txnId,
        'status'   => 'processed',  // sync queue ran the Job
    ]);

    // Both split orders finalized
    $this->assertDatabaseHas('orders', ['payment_reference' => $this->reference, 'payment_status' => 'paid', 'store_id' => $this->store1->id]);
    $this->assertDatabaseHas('orders', ['payment_reference' => $this->reference, 'payment_status' => 'paid', 'store_id' => $this->store2->id]);
    Event::assertDispatched(OrderPlaced::class, 2);
});

// ─────────────────────────────────────────────────────────────────────────────
// WORKSTREAM 10 — WEBHOOK JOB STATUS TRACKING
// ─────────────────────────────────────────────────────────────────────────────

test('ProcessPaystackWebhook marks event processed on success (via sync queue)', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    $txnId = 88881;
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => $txnId, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    $event = WebhookEvent::where('event_id', 'charge.success:' . $txnId)->firstOrFail();
    expect($event->status)->toBe('processed');
    expect($event->processed_at)->not->toBeNull();
});

test('ProcessPaystackWebhook ignores unrelated events like subscription.create', function () {
    // subscription.create is not handled by our system yet, so it should be safely ignored
    $txnId = 99991;
    [$body, $headers] = signedWebhook(
        ['event' => 'subscription.create', 'data' => ['id' => $txnId, 'amount' => 5000000]],
        config('services.paystack.secret')
    );

    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    $event = WebhookEvent::where('event_id', 'subscription.create:' . $txnId)->firstOrFail();
    expect($event->status)->toBe('ignored');
});

test('ProcessPaystackWebhook skips already-processed events (idempotent job)', function () {
    Event::fake();
    pendingOrders($this->cart, $this->reference, $this->user->id);

    $txnId = 77772;
    [$body, $headers] = signedWebhook(
        ['event' => 'charge.success', 'data' => ['id' => $txnId, 'reference' => $this->reference]],
        config('services.paystack.secret')
    );

    // First delivery — Job runs, finalizes, marks processed
    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    // Second delivery — DB UNIQUE constraint catches duplicate → 200, no second Job dispatch
    $this->postJson('/api/webhook/paystack', $body, $headers)->assertStatus(200);

    // Only one webhook_event record
    $this->assertDatabaseCount('webhook_events', 1);

    // And it's processed
    $event = WebhookEvent::where('event_id', 'charge.success:' . $txnId)->firstOrFail();
    expect($event->status)->toBe('processed');
});
