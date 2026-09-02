<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Withdrawal;
use App\Models\Store;
use App\Services\PaystackService;
use App\Services\Payment\PaystackRecipientService;
use App\Services\WalletService;
use Illuminate\Support\Facades\Log;

class ProcessWithdrawalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60];

    public function __construct(
        public int $withdrawalId
    ) {}

    public function handle(PaystackService $paystackService, PaystackRecipientService $recipientService): void
    {
        $withdrawal = Withdrawal::with('vendor')->find($this->withdrawalId);

        if (!$withdrawal || $withdrawal->status !== 'processing') {
            Log::info('ProcessWithdrawalJob: Invalid or non-processing withdrawal.', ['withdrawal_id' => $this->withdrawalId]);
            return;
        }

        $store = Store::where('user_id', $withdrawal->vendor_id)->first();
        if (!$store) {
            throw new \RuntimeException("Store not found for vendor ID: {$withdrawal->vendor_id}");
        }

        // P0 Blocker Resolution: Integer safe Kobo conversion
        // Ensure accurate rounding to prevent float precision issues (e.g., 50.00 * 100 != 5000 exactly in float memory)
        $amountKobo = (int) round((float) $withdrawal->amount * 100);

        // P0 Blocker Resolution: Resolve recipient_code deterministically
        $recipientCode = $recipientService->resolveRecipient($store);

        Log::info('ProcessWithdrawalJob: Initiating Paystack transfer.', [
            'amount_kobo' => $amountKobo,
            'reference' => $withdrawal->reference,
            'recipient' => $recipientCode,
        ]);

        // API Call (mocks if in simulation mode)
        $paystackService->transfer($amountKobo, $recipientCode, $withdrawal->reference);
    }

    /**
     * Handle permanent job failure.
     * P0 Blocker Resolution: Do NOT automatically refund on job failure.
     * The transfer might have been successful despite a network timeout.
     * Reconciliation (Phase 8B-4) will determine the actual Paystack state.
     */
    public function failed(\Throwable $exception): void
    {
        $withdrawal = Withdrawal::with('vendor')->find($this->withdrawalId);
        
        if ($withdrawal && $withdrawal->status === 'processing') {
            // We DO NOT update status to failed or refund here.
            // A network timeout could mean Paystack processed it but we didn't get the response.
            // It remains 'processing'. The Scheduled Reconciliation will verify its true state.
            
            Log::critical('ProcessWithdrawalJob: Paystack transfer job permanently failed. Leaving as processing for reconciliation.', [
                'withdrawal_id' => $this->withdrawalId,
                'reference' => $withdrawal->reference,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
