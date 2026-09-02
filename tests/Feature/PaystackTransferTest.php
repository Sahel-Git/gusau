<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use App\Models\User;
use App\Models\Store;
use App\Models\Withdrawal;
use App\Services\Payment\PaystackRecipientService;
use App\Services\PaystackService;
use App\Jobs\ProcessWithdrawalJob;
use App\Services\WalletService;

class PaystackTransferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('services.paystack.secret', 'sk_test_secret');
        Config::set('services.paystack.mode', 'live'); // Force live to test HTTP paths
    }

    public function test_recipient_creation_succeeds()
    {
        Http::fake([
            'api.paystack.co/transferrecipient' => Http::response([
                'status' => true,
                'message' => 'Recipient created',
                'data' => [
                    'recipient_code' => 'RCP_t12345'
                ]
            ], 201)
        ]);

        $user = User::factory()->create();
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Test Store',
            'slug' => 'test-store',
            'status' => 'active',
            'account_name' => 'Test Vendor',
            'account_number' => '1234567890',
            'bank_code' => '058',
        ]);

        $service = new PaystackRecipientService();
        $recipientCode = $service->resolveRecipient($store);

        $this->assertEquals('RCP_t12345', $recipientCode);
        $this->assertEquals('RCP_t12345', $store->fresh()->recipient_code);
    }

    public function test_recipient_creation_fails_without_bank_details()
    {
        $user = User::factory()->create();
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Test Store 2',
            'slug' => 'test-store-2',
            'account_number' => null
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Store {$store->id} lacks complete bank details");

        $service = new PaystackRecipientService();
        $service->resolveRecipient($store);
    }

    public function test_job_fails_and_leaves_processing_for_reconciliation()
    {
        // Mock recipient endpoint to succeed
        Http::fake([
            'api.paystack.co/transferrecipient' => Http::response([
                'status' => true,
                'data' => ['recipient_code' => 'RCP_t123']
            ], 201),
            // Mock transfer endpoint to fail with 400 Bad Request
            'api.paystack.co/transfer' => Http::response([
                'status' => false,
                'message' => 'Insufficient balance'
            ], 400)
        ]);

        $user = User::factory()->create(['wallet_balance' => 0]);
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Test Store 3',
            'slug' => 'test-store-3',
            'account_name' => 'Test Vendor',
            'account_number' => '1234567890',
            'bank_code' => '058',
        ]);

        $withdrawal = Withdrawal::create([
            'vendor_id' => $user->id,
            'amount' => 500.50, // ₦500.50
            'status' => 'processing',
            'reference' => 'WD_TEST_123'
        ]);

        $job = new ProcessWithdrawalJob($withdrawal->id);
        
        try {
            $job->handle(app(PaystackService::class), app(PaystackRecipientService::class));
            $this->fail("Expected RuntimeException was not thrown");
        } catch (\RuntimeException $e) {
            // Simulated Job failure caught by worker
            $job->failed($e);
        }

        $withdrawal->refresh();
        $user->refresh();

        // Should remain processing for reconciliation
        $this->assertEquals('processing', $withdrawal->status);
        
        // Balance remains unchanged (0)
        $this->assertEquals(0, $user->wallet_balance);
        
        // No refund issued yet
        $this->assertDatabaseMissing('wallet_transactions', [
            'user_id' => $user->id,
            'type' => 'credit',
            'reference_id' => 'REFUND_WD_TEST_123'
        ]);
    }

    public function test_naira_to_kobo_integer_conversion_is_accurate()
    {
        $amount = "50000.00"; // ₦50,000.00
        $kobo = (int) round((float) $amount * 100);
        $this->assertEquals(5000000, $kobo);
        $this->assertIsInt($kobo);

        $amountEdge = "999999.99";
        $koboEdge = (int) round((float) $amountEdge * 100);
        $this->assertEquals(99999999, $koboEdge);
    }
}
