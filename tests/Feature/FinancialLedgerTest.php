<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Store;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Queue;
use App\Jobs\ProcessWithdrawalJob;
use Livewire\Livewire;

class FinancialLedgerTest extends TestCase
{
    use RefreshDatabase;

    protected $vendor;
    protected $customer;
    protected $store;
    protected $productListing;
    protected $serviceListing;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->vendor = User::factory()->create(['role' => 'vendor']);
        $this->customer = User::factory()->create(['role' => 'user']);
        
        $this->store = Store::create([
            'user_id' => $this->vendor->id,
            'name' => 'Test Store',
            'status' => 'active',
            'slug' => 'test-store-' . uniqid(),
        ]);

        \App\Models\Capability::create([
            'name' => \App\Constants\CapabilityName::BUSINESS,
            'label' => 'Business',
        ]);
        
        $this->vendor->capabilities()->attach(
            \App\Models\Capability::where('name', \App\Constants\CapabilityName::BUSINESS)->first()->id
        );

        $productCategory = \App\Models\Category::create([
            'name' => 'Test Product Category',
            'slug' => 'test-product-category-' . uniqid(),
            'type' => 'product',
            'status' => 'active'
        ]);

        $serviceCategory = \App\Models\Category::create([
            'name' => 'Test Service Category',
            'slug' => 'test-service-category-' . uniqid(),
            'type' => 'service',
            'status' => 'active'
        ]);
        
        $this->productListing = Listing::create([
            'store_id' => $this->store->id,
            'category_id' => $productCategory->id,
            'type' => 'product',
            'title' => 'Test Product',
            'slug' => 'test-product-' . uniqid(),
            'description' => 'A test product',
            'price' => 5000,
            'status' => 'active',
        ]);
        
        $this->serviceListing = Listing::create([
            'store_id' => $this->store->id,
            'category_id' => $serviceCategory->id,
            'type' => 'service',
            'title' => 'Test Service',
            'slug' => 'test-service-' . uniqid(),
            'description' => 'A test service',
            'price' => 10000,
            'status' => 'active',
        ]);

        Setting::updateOrCreate(['key' => 'product_commission_percentage'], ['value' => 10]);
        Setting::updateOrCreate(['key' => 'service_commission_percentage'], ['value' => 5]);
        Setting::updateOrCreate(['key' => 'payout_delay_hours'], ['value' => 48]);
        Setting::updateOrCreate(['key' => 'min_withdrawal'], ['value' => 1000]);
    }

    public function test_mixed_order_commission_calculation_and_snapshotting()
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'status' => 'pending',
            'order_number' => 'ORD-' . time(),
            'total_amount' => 20000,
        ]);

        $productItem = OrderItem::create([
            'order_id' => $order->id,
            'listing_id' => $this->productListing->id,
            'store_id' => $this->store->id,
            'price' => 5000,
            'quantity' => 2,
        ]);

        $serviceItem = OrderItem::create([
            'order_id' => $order->id,
            'listing_id' => $this->serviceListing->id,
            'store_id' => $this->store->id,
            'price' => 10000,
            'quantity' => 1,
        ]);

        // Complete the order
        $order->update(['status' => 'completed']);

        $productItem->refresh();
        $serviceItem->refresh();

        // Product commission: 10% of 10000 = 1000. Earnings = 9000.
        $this->assertEquals(10, $productItem->commission_percentage);
        $this->assertEquals(1000, $productItem->commission_amount);
        $this->assertEquals(9000, $productItem->earnings);
        $this->assertEquals('pending', $productItem->payout_status);

        // Service commission: 5% of 10000 = 500. Earnings = 9500.
        $this->assertEquals(5, $serviceItem->commission_percentage);
        $this->assertEquals(500, $serviceItem->commission_amount);
        $this->assertEquals(9500, $serviceItem->earnings);
    }

    public function test_payout_delay_and_earnings_maturation()
    {
        $order = Order::create([
            'user_id' => $this->customer->id, 
            'status' => 'completed',
            'order_number' => 'ORD-' . time(),
            'total_amount' => 5000,
        ]);
        
        OrderItem::create([
            'order_id' => $order->id,
            'listing_id' => $this->productListing->id,
            'store_id' => $this->store->id,
            'price' => 5000,
            'quantity' => 1,
            'commission_percentage' => 10,
            'commission_amount' => 500,
            'earnings' => 4500,
            'payout_status' => 'pending',
            'payout_available_at' => now()->addHours(48),
        ]);

        $item = OrderItem::where('order_id', $order->id)->first();
        
        $this->assertNotNull($item->payout_available_at);
        $this->assertTrue($item->payout_available_at->isFuture());

        // Fast forward 49 hours
        $this->travel(49)->hours();

        $this->artisan('payouts:process')->assertSuccessful();

        $item->refresh();
        $this->assertEquals('cleared', $item->payout_status);
        
        $this->vendor->refresh();
        $this->assertEquals($item->earnings, $this->vendor->wallet_balance);
        
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $this->vendor->id,
            'amount' => $item->earnings,
            'type' => 'credit',
            'reference_id' => 'EARNINGS_' . $item->id
        ]);
    }

    public function test_withdrawal_rules_and_concurrency_protection()
    {
        Queue::fake();
        
        // Give the vendor 5000 in wallet
        $this->vendor->wallet_balance = 5000;
        $this->vendor->save();
        
        // Test min withdrawal
        Livewire::actingAs($this->vendor)
            ->test('business.wallet')
            ->set('amount', 500)
            ->call('requestWithdrawal')
            ->assertHasErrors(['amount']);
            
        // Test insufficient balance
        Livewire::actingAs($this->vendor)
            ->test('business.wallet')
            ->set('amount', 6000)
            ->call('requestWithdrawal')
            ->assertHasErrors(['amount']);
            
        // Test successful withdrawal
        Livewire::actingAs($this->vendor)
            ->test('business.wallet')
            ->set('amount', 3000)
            ->call('requestWithdrawal')
            ->assertHasNoErrors();
            
        $this->vendor->refresh();
        $this->assertEquals(2000, $this->vendor->wallet_balance);
        
        $withdrawal = Withdrawal::where('vendor_id', $this->vendor->id)->first();
        $this->assertNotNull($withdrawal);
        $this->assertEquals(3000, $withdrawal->amount);
        $this->assertEquals('processing', $withdrawal->status);
        $this->assertStringStartsWith('WD_', $withdrawal->reference);
        
        Queue::assertPushed(ProcessWithdrawalJob::class, function ($job) use ($withdrawal) {
            return $job->withdrawalId === $withdrawal->id;
        });
        
        // Ensure another withdrawal respects the new balance
        Livewire::actingAs($this->vendor)
            ->test('business.wallet')
            ->set('amount', 3000) // now insufficient (only 2000 left)
            ->call('requestWithdrawal')
            ->assertHasErrors(['amount']);
    }

    public function test_available_pending_total_earnings_calculations()
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'status' => 'completed',
            'order_number' => 'ORD-' . time(),
            'total_amount' => 15000,
        ]);

        // 1 pending item (10,000 earnings)
        OrderItem::create([
            'order_id' => $order->id,
            'listing_id' => $this->productListing->id,
            'store_id' => $this->store->id,
            'price' => 10000,
            'quantity' => 1,
            'earnings' => 10000,
            'payout_status' => 'pending'
        ]);

        // 1 cleared item (5,000 earnings)
        OrderItem::create([
            'order_id' => $order->id,
            'listing_id' => $this->productListing->id,
            'store_id' => $this->store->id,
            'price' => 5000,
            'quantity' => 1,
            'earnings' => 5000,
            'payout_status' => 'cleared'
        ]);

        $this->vendor->wallet_balance = 3000; // E.g. they withdrew 2000
        $this->vendor->save();

        Livewire::actingAs($this->vendor)
            ->test('business.wallet')
            ->assertSee('₦5,000.00') // Total Earnings
            ->assertSee('₦10,000.00') // Pending
            ->assertSee('₦3,000.00'); // Available
    }
}
