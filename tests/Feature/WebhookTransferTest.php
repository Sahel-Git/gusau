<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WebhookEvent;
use App\Jobs\ProcessPaystackWebhook;

class WebhookTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_success_webhook_completes_withdrawal()
    {
        $user = User::factory()->create();
        $withdrawal = Withdrawal::create([
            'vendor_id' => $user->id,
            'amount' => 1000,
            'status' => 'processing',
            'reference' => 'WD_TEST_SUCCESS'
        ]);

        $webhook = WebhookEvent::create([
            'event_type' => 'transfer.success',
            'event_id' => 'transfer.success:12345',
            'payload' => [
                'event' => 'transfer.success',
                'data' => [
                    'reference' => 'WD_TEST_SUCCESS'
                ]
            ],
            'status' => 'received'
        ]);

        $job = new ProcessPaystackWebhook($webhook->id);
        $job->handle(app(\App\Services\Payment\PaymentFinalizerService::class));

        $withdrawal->refresh();
        $webhook->refresh();

        $this->assertEquals('completed', $withdrawal->status);
        $this->assertEquals('processed', $webhook->status);
    }

    public function test_transfer_failed_webhook_refunds_wallet()
    {
        $user = User::factory()->create(['wallet_balance' => 0]);
        $withdrawal = Withdrawal::create([
            'vendor_id' => $user->id,
            'amount' => 2500,
            'status' => 'processing',
            'reference' => 'WD_TEST_FAILED'
        ]);

        $webhook = WebhookEvent::create([
            'event_type' => 'transfer.failed',
            'event_id' => 'transfer.failed:12346',
            'payload' => [
                'event' => 'transfer.failed',
                'data' => [
                    'reference' => 'WD_TEST_FAILED'
                ]
            ],
            'status' => 'received'
        ]);

        $job = new ProcessPaystackWebhook($webhook->id);
        $job->handle(app(\App\Services\Payment\PaymentFinalizerService::class));

        $withdrawal->refresh();
        $user->refresh();

        $this->assertEquals('failed', $withdrawal->status);
        $this->assertEquals(2500, $user->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'reference_id' => 'REFUND_WD_TEST_FAILED',
            'amount' => 2500,
            'type' => 'credit'
        ]);
    }

    public function test_transfer_reversed_webhook_refunds_wallet()
    {
        $user = User::factory()->create(['wallet_balance' => 0]);
        $withdrawal = Withdrawal::create([
            'vendor_id' => $user->id,
            'amount' => 3000,
            // A reversal typically happens after completion
            'status' => 'completed', 
            'reference' => 'WD_TEST_REVERSED'
        ]);

        $webhook = WebhookEvent::create([
            'event_type' => 'transfer.reversed',
            'event_id' => 'transfer.reversed:12347',
            'payload' => [
                'event' => 'transfer.reversed',
                'data' => [
                    'reference' => 'WD_TEST_REVERSED'
                ]
            ],
            'status' => 'received'
        ]);

        $job = new ProcessPaystackWebhook($webhook->id);
        $job->handle(app(\App\Services\Payment\PaymentFinalizerService::class));

        $withdrawal->refresh();
        $user->refresh();

        $this->assertEquals('reversed', $withdrawal->status);
        $this->assertEquals(3000, $user->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'reference_id' => 'REFUND_WD_TEST_REVERSED',
            'amount' => 3000,
            'type' => 'credit'
        ]);
    }

    public function test_duplicate_failure_webhook_does_not_double_refund()
    {
        $user = User::factory()->create(['wallet_balance' => 0]);
        $withdrawal = Withdrawal::create([
            'vendor_id' => $user->id,
            'amount' => 500,
            'status' => 'failed', // Already marked failed by a previous run
            'reference' => 'WD_DUP_TEST'
        ]);

        // Pre-insert the refund transaction to simulate it having happened
        app(\App\Services\WalletService::class)->credit(
            $user, 500, 'Initial Refund', 'REFUND_WD_DUP_TEST'
        );

        $this->assertEquals(500, $user->fresh()->wallet_balance);

        $webhook = WebhookEvent::create([
            'event_type' => 'transfer.failed',
            'event_id' => 'transfer.failed:99999',
            'payload' => [
                'event' => 'transfer.failed',
                'data' => ['reference' => 'WD_DUP_TEST']
            ],
            'status' => 'received'
        ]);

        $job = new ProcessPaystackWebhook($webhook->id);
        $job->handle(app(\App\Services\Payment\PaymentFinalizerService::class));

        // Assert balance did not increase
        $this->assertEquals(500, $user->fresh()->wallet_balance);
    }
}
