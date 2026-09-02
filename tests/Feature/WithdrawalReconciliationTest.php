<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;
use App\Services\Payment\WithdrawalReconciliationService;

class WithdrawalReconciliationTest extends TestCase
{
    use RefreshDatabase;

    protected $vendor;
    protected $reconciler;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->vendor = User::factory()->create(['role' => 'vendor']);
        $this->vendor->wallet_balance = 5000;
        $this->vendor->save();

        config(['services.paystack.mode' => 'test']); // Using our simulation logic
        $this->reconciler = app(WithdrawalReconciliationService::class);
    }

    public function test_reconciler_updates_success_status()
    {
        $withdrawal = Withdrawal::create([
            'vendor_id' => $this->vendor->id,
            'amount' => 1000,
            'status' => 'processing',
            'reference' => 'WD_12345' // Default simulation is success
        ]);

        $this->reconciler->reconcile($withdrawal->id);

        $withdrawal->refresh();
        $this->assertEquals('completed', $withdrawal->status);
        $this->assertNotNull($withdrawal->last_reconciled_at);
        $this->assertStringContainsString('success', $withdrawal->reconciliation_notes);
        
        // No refund on success
        $this->assertDatabaseMissing('wallet_transactions', [
            'reference_id' => 'REFUND_' . $withdrawal->reference
        ]);
    }

    public function test_reconciler_handles_failed_status_and_refunds_exactly_once()
    {
        $withdrawal = Withdrawal::create([
            'vendor_id' => $this->vendor->id,
            'amount' => 1000,
            'status' => 'processing',
            'reference' => 'SIM_FAIL_WD123'
        ]);

        $this->reconciler->reconcile($withdrawal->id);

        $withdrawal->refresh();
        $this->assertEquals('failed', $withdrawal->status);
        
        $this->vendor->refresh();
        $this->assertEquals(6000, $this->vendor->wallet_balance); // 5000 + 1000 refund

        // Duplicate reconciliation should do nothing
        $this->reconciler->reconcile($withdrawal->id);
        $this->vendor->refresh();
        $this->assertEquals(6000, $this->vendor->wallet_balance);
        
        $this->assertEquals(1, WalletTransaction::where('reference_id', 'REFUND_' . $withdrawal->reference)->count());
    }

    public function test_reconciler_handles_reversed_status_on_completed_withdrawal()
    {
        $withdrawal = Withdrawal::create([
            'vendor_id' => $this->vendor->id,
            'amount' => 2000,
            'status' => 'completed',
            'reference' => 'SIM_REVERSED_WD123'
        ]);

        $this->reconciler->reconcile($withdrawal->id);

        $withdrawal->refresh();
        $this->assertEquals('reversed', $withdrawal->status);
        
        $this->vendor->refresh();
        $this->assertEquals(7000, $this->vendor->wallet_balance);
    }

    public function test_reconciler_ignores_pending_status()
    {
        $withdrawal = Withdrawal::create([
            'vendor_id' => $this->vendor->id,
            'amount' => 1000,
            'status' => 'processing',
            'reference' => 'SIM_PENDING_WD123'
        ]);

        $this->reconciler->reconcile($withdrawal->id);

        $withdrawal->refresh();
        $this->assertEquals('processing', $withdrawal->status);
        $this->assertStringContainsString('pending', $withdrawal->reconciliation_notes);
    }

    public function test_reconciler_handles_404_unknown_reference_safely()
    {
        $withdrawal = Withdrawal::create([
            'vendor_id' => $this->vendor->id,
            'amount' => 1000,
            'status' => 'processing',
            'reference' => 'SIM_UNKNOWN_WD123'
        ]);

        $this->reconciler->reconcile($withdrawal->id);

        $withdrawal->refresh();
        // Remains processing, does not refund
        $this->assertEquals('processing', $withdrawal->status);
        $this->assertStringContainsString('404', $withdrawal->reconciliation_notes);
        
        $this->vendor->refresh();
        $this->assertEquals(5000, $this->vendor->wallet_balance); // No refund
    }
}
