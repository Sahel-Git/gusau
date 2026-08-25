<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseIndexOptimizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify that all six targeted performance indexes exist.
     */
    public function test_six_performance_indexes_exist()
    {
        $storesIndexes = collect(Schema::getIndexes('stores'))->pluck('name')->toArray();
        $this->assertContains('stores_user_id_index', $storesIndexes);

        $ordersIndexes = collect(Schema::getIndexes('orders'))->pluck('name')->toArray();
        $this->assertContains('orders_user_id_index', $ordersIndexes);

        $quoteRequestsIndexes = collect(Schema::getIndexes('quote_requests'))->pluck('name')->toArray();
        $this->assertContains('quote_requests_user_id_index', $quoteRequestsIndexes);

        $serviceBookingsIndexes = collect(Schema::getIndexes('service_bookings'))->pluck('name')->toArray();
        $this->assertContains('service_bookings_user_id_index', $serviceBookingsIndexes);
        $this->assertContains('service_bookings_store_id_index', $serviceBookingsIndexes);

        $listingsIndexes = collect(Schema::getIndexes('listings'))->pluck('name')->toArray();
        $this->assertContains('listings_store_id_index', $listingsIndexes);
    }

    /**
     * Verify that listings.slug remains uniquely constrained.
     */
    public function test_listings_slug_remains_uniquely_constrained()
    {
        $indexes = collect(Schema::getIndexes('listings'));
        
        // Find the index for slug
        $slugIndex = $indexes->first(function ($index) {
            return count($index['columns']) === 1 && $index['columns'][0] === 'slug';
        });

        $this->assertNotNull($slugIndex, 'Slug index is missing');
        $this->assertTrue($slugIndex['unique'], 'Slug index is not unique');
    }
    
    /**
     * Verify that payment_reference logic and uniqueness remains untouched.
     */
    public function test_payment_reference_logic_is_untouched()
    {
        $indexes = collect(Schema::getIndexes('orders'));
        
        // Expect orders_payment_reference_unique or equivalent composite unique index
        $paymentRefIndex = $indexes->first(function ($index) {
            return $index['name'] === 'orders_payment_reference_unique' 
                || (count($index['columns']) === 2 && in_array('payment_reference', $index['columns']) && in_array('store_id', $index['columns']));
        });

        $this->assertNotNull($paymentRefIndex, 'Payment reference composite index is missing');
        $this->assertTrue($paymentRefIndex['unique'], 'Payment reference index must be unique');
    }
}
