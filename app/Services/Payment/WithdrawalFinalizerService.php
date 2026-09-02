<?php

namespace App\Services\Payment;

use App\Models\Withdrawal;
use App\Services\WalletService;
use Illuminate\Support\Facades\Log;

class WithdrawalFinalizerService
{
    public function __construct(
        private readonly WalletService $walletService
    ) {}

    /**
     * Idempotently finalizes a withdrawal based on Paystack webhook status.
     * Allowed statuses: 'success', 'failed', 'reversed'.
     */
    public function finalize(string $reference, string $paystackStatus): void
    {
        $withdrawal = Withdrawal::with('vendor')->where('reference', $reference)->first();

        if (!$withdrawal) {
            Log::warning('WithdrawalFinalizerService: Withdrawal reference not found.', ['reference' => $reference]);
            return;
        }

        // State Machine Guard: If it's already in the target state or a terminal state other than processing
        if ($withdrawal->status === 'completed' && $paystackStatus === 'success') {
            return; // Idempotent success
        }
        
        if (in_array($withdrawal->status, ['failed', 'reversed']) && in_array($paystackStatus, ['failed', 'reversed'])) {
            return; // Idempotent failure/reversal
        }

        // Note: A 'completed' transfer CAN become 'reversed' later according to Paystack semantics.
        if ($withdrawal->status === 'completed' && $paystackStatus !== 'reversed') {
            Log::warning('WithdrawalFinalizerService: Invalid transition attempted on completed withdrawal.', [
                'reference' => $reference,
                'attempted_status' => $paystackStatus
            ]);
            return;
        }

        if ($paystackStatus === 'success') {
            $withdrawal->update(['status' => 'completed']);
            Log::info("WithdrawalFinalizerService: Marked withdrawal as completed.", ['reference' => $reference]);
            return;
        }

        if (in_array($paystackStatus, ['failed', 'reversed'])) {
            $withdrawal->update(['status' => $paystackStatus]);
            
            Log::info("WithdrawalFinalizerService: Withdrawal {$paystackStatus}. Refunding wallet.", [
                'reference' => $reference,
                'amount' => $withdrawal->amount
            ]);

            // Atomic, idempotent refund based on stable reference
            $this->walletService->credit(
                $withdrawal->vendor,
                $withdrawal->amount,
                "Refund for {$paystackStatus} withdrawal",
                'REFUND_' . $withdrawal->reference
            );
        }
    }
}
