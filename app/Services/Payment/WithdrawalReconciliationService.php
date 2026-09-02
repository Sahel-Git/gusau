<?php

namespace App\Services\Payment;

use App\Models\Withdrawal;
use App\Services\PaystackService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\RequestException;
use Throwable;

class WithdrawalReconciliationService
{
    public function __construct(
        private readonly PaystackService $paystackService,
        private readonly WithdrawalFinalizerService $finalizerService
    ) {}

    /**
     * Safely reconciles a single withdrawal by checking Paystack's state.
     * Prevents duplicate transfers, terminal regression, and duplicate refunds.
     */
    public function reconcile(int $withdrawalId): void
    {
        try {
            DB::transaction(function () use ($withdrawalId) {
                // Pessimistic locking prevents races with webhooks or other sync processes
                $withdrawal = Withdrawal::where('id', $withdrawalId)->lockForUpdate()->first();

                if (!$withdrawal) {
                    Log::warning('WithdrawalReconciliationService: Withdrawal not found.', ['id' => $withdrawalId]);
                    return;
                }

                // If already completed/failed/reversed, it generally shouldn't be reconciled unless looking for a missed reversal.
                // We'll proceed with the lookup, but finalizer handles safety.

                try {
                    $response = $this->paystackService->verifyTransfer($withdrawal->reference);
                    
                    if (!isset($response['status']) || !$response['status'] || !isset($response['data']['status'])) {
                        $this->logNote($withdrawal, 'Invalid response format from Paystack');
                        return;
                    }

                    $paystackStatus = $response['data']['status']; // 'success', 'failed', 'reversed', 'pending', etc.
                    $this->logNote($withdrawal, "Paystack status: {$paystackStatus}");

                    // Determine required action based on the definitive safe mapping
                    switch ($paystackStatus) {
                        case 'success':
                            $this->finalizerService->finalize($withdrawal->reference, 'success');
                            break;
                        case 'failed':
                            $this->finalizerService->finalize($withdrawal->reference, 'failed');
                            break;
                        case 'reversed':
                            $this->finalizerService->finalize($withdrawal->reference, 'reversed');
                            break;
                        case 'pending':
                        case 'processing':
                        case 'otp':
                            // Do nothing. Wait for completion.
                            Log::info("WithdrawalReconciliationService: Transfer still pending.", ['reference' => $withdrawal->reference]);
                            break;
                        default:
                            Log::warning("WithdrawalReconciliationService: Unknown Paystack status.", [
                                'reference' => $withdrawal->reference,
                                'paystack_status' => $paystackStatus
                            ]);
                            $this->logNote($withdrawal, "Unknown Paystack status: {$paystackStatus}");
                            break;
                    }
                } catch (RequestException $e) {
                    $statusCode = $e->response->status();
                    if ($statusCode === 404) {
                        Log::warning('WithdrawalReconciliationService: Unknown reference on Paystack.', [
                            'reference' => $withdrawal->reference
                        ]);
                        $this->logNote($withdrawal, '404 Unknown reference on Paystack.');
                    } else {
                        Log::error('WithdrawalReconciliationService: HTTP error during verification.', [
                            'reference' => $withdrawal->reference,
                            'status' => $statusCode,
                        ]);
                        $this->logNote($withdrawal, "HTTP Error: {$statusCode}");
                    }
                }
            });
        } catch (Throwable $e) {
            Log::error('WithdrawalReconciliationService: Exception during reconciliation.', [
                'id' => $withdrawalId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function logNote(Withdrawal $withdrawal, string $note): void
    {
        $withdrawal->update([
            'last_reconciled_at' => now(),
            'reconciliation_notes' => $note
        ]);
    }
}
