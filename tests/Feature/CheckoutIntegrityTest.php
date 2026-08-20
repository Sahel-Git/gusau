<?php

use App\Models\User;
use App\Models\Store;
use App\Models\Listing;
use App\Models\Category;
use App\Models\Order;
use App\Events\OrderPlaced;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->user = User::factory()->create();
    
    // Create dependencies manually since factories might be missing
    $category = Category::create([
        'name' => 'Solar Panels',
        'slug' => 'solar-panels',
        'is_active' => true,
    ]);

    $this->store1 = Store::create([
        'user_id' => User::factory()->create()->id,
        'name' => 'Test Store 1',
        'slug' => 'test-store-1',
        'status' => 'active',
    ]);

    $this->store2 = Store::create([
        'user_id' => User::factory()->create()->id,
        'name' => 'Test Store 2',
        'slug' => 'test-store-2',
        'status' => 'active',
    ]);

    $this->product1 = Listing::create([
        'store_id' => $this->store1->id,
        'category_id' => $category->id,
        'type' => 'product',
        'title' => 'Panel A',
        'slug' => 'panel-a',
        'description' => 'A test description',
        'price' => 50000,
        'stock' => 10,
        'status' => 'approved',
    ]);

    $this->product2 = Listing::create([
        'store_id' => $this->store2->id,
        'category_id' => $category->id,
        'type' => 'product',
        'title' => 'Panel B',
        'slug' => 'panel-b',
        'description' => 'A test description',
        'price' => 75000,
        'stock' => 5,
        'status' => 'approved',
    ]);

    $this->cart = [
        $this->store1->id => [
            'store_name' => 'Test Store 1',
            'items' => [
                $this->product1->id => ['quantity' => 2] // 100,000
            ]
        ],
        $this->store2->id => [
            'store_name' => 'Test Store 2',
            'items' => [
                $this->product2->id => ['quantity' => 1] // 75,000
            ]
        ]
    ]; // Total = 175,000
});

test('successful cart checkout dispatches OrderPlaced for split orders', function () {
    Event::fake();
    
    // Set config for simulation mode
    config(['services.paystack.mode' => 'simulation']);

    $reference = 'sdm_' . Str::uuid()->toString();

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    if ($response->status() === 302 && $response->headers->get('Location') === url('/cart')) {
        dd(session('error'));
    }

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');

    // 2 split orders should have been created
    $this->assertDatabaseCount('orders', 2);
    
    // Both orders should be paid and pending
    $this->assertDatabaseHas('orders', ['store_id' => $this->store1->id, 'payment_reference' => $reference, 'payment_status' => 'paid']);
    $this->assertDatabaseHas('orders', ['store_id' => $this->store2->id, 'payment_reference' => $reference, 'payment_status' => 'paid']);

    // Stock should be decremented
    $this->assertEquals(8, Listing::find($this->product1->id)->stock);
    $this->assertEquals(4, Listing::find($this->product2->id)->stock);

    // Event should be dispatched twice (once per split order)
    Event::assertDispatched(OrderPlaced::class, 2);
    
    // Session should be cleared
    $this->assertNull(session('cart'));
    $this->assertNull(session('payment_reference'));
});

test('duplicate payment reference is caught early and redirects', function () {
    Event::fake();
    
    $reference = 'sdm_' . Str::uuid()->toString();

    // Create an existing order with this reference
    Order::create([
        'user_id' => $this->user->id,
        'total_amount' => 100,
        'payment_status' => 'paid',
        'status' => 'pending',
        'payment_reference' => $reference,
    ]);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success', 'Order already processed');

    // Order count remains 1
    $this->assertDatabaseCount('orders', 1);
    Event::assertNotDispatched(OrderPlaced::class);
});

test('unauthenticated checkout verification is blocked', function () {
    $reference = 'sdm_' . Str::uuid()->toString();

    $response = $this->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    // Should redirect to login due to auth middleware
    $response->assertRedirect(route('login'));
});

test('reference session mismatch is blocked', function () {
    $reference = 'sdm_' . Str::uuid()->toString();
    $wrongReference = 'sdm_' . Str::uuid()->toString();

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference, // Session has $reference
        ])
        ->get(route('checkout.verify', ['reference' => $wrongReference])); // Request has $wrongReference

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error', 'Invalid payment reference');
});

test('amount verification failure blocks checkout', function () {
    config(['services.paystack.mode' => 'live']);

    $reference = 'sdm_' . Str::uuid()->toString();

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data' => [
                'status' => 'success',
                'amount' => 10000 * 100, // 10,000 instead of 175,000
                'currency' => 'NGN'
            ]
        ], 200)
    ]);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error', 'Payment amount mismatch');
});

test('currency verification failure blocks checkout', function () {
    config(['services.paystack.mode' => 'live']);

    $reference = 'sdm_' . Str::uuid()->toString();

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data' => [
                'status' => 'success',
                'amount' => 175000 * 100, // Correct amount
                'currency' => 'USD' // Wrong currency
            ]
        ], 200)
    ]);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error', 'Payment currency mismatch');
});

test('stock exhaustion caught during post payment check blocks order creation', function () {
    config(['services.paystack.mode' => 'simulation']);
    $reference = 'sdm_' . Str::uuid()->toString();

    // Deplete stock right before verification
    $this->product1->update(['stock' => 1]); // Cart requires 2

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error'); // Will contain "Critical Error: Insufficient stock..."

    $this->assertDatabaseCount('orders', 0);
});

test('amount verification correctly normalizes floats to integer minor units', function () {
    config(['services.paystack.mode' => 'live']);
    $reference = 'sdm_' . Str::uuid()->toString();

    Http::fake([
        "https://api.paystack.co/transaction/verify/{$reference}" => Http::response([
            'status' => true,
            'data' => [
                'status' => 'success',
                'amount' => 17500000, // 175,000.00 * 100
                'currency' => 'NGN'
            ]
        ], 200)
    ]);

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('home'))
             ->assertSessionHas('success');
});

test('duplicate creation for the same store throws database constraint exception', function () {
    $reference = 'sdm_' . Str::uuid()->toString();

    Order::create([
        'user_id' => $this->user->id,
        'store_id' => $this->store1->id,
        'total_amount' => 100,
        'payment_status' => 'paid',
        'status' => 'pending',
        'payment_reference' => $reference,
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);
    
    Order::create([
        'user_id' => $this->user->id,
        'store_id' => $this->store1->id, // Same store
        'total_amount' => 100,
        'payment_status' => 'paid',
        'status' => 'pending',
        'payment_reference' => $reference, // Same reference
    ]);
});

test('order placed event is not dispatched if transaction rolls back', function () {
    Event::fake();
    config(['services.paystack.mode' => 'simulation']);
    $reference = 'sdm_' . Str::uuid()->toString();

    // Force an exception by deleting product2
    $this->product2->delete();

    $response = $this->actingAs($this->user)
        ->withSession([
            'cart' => $this->cart,
            'payment_reference' => $reference,
        ])
        ->get(route('checkout.verify', ['reference' => $reference]));

    $response->assertRedirect(route('cart.index'))
             ->assertSessionHas('error');

    $this->assertDatabaseCount('orders', 0);
    Event::assertNotDispatched(OrderPlaced::class);
});
