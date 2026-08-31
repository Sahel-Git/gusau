<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Withdrawal;
use App\Services\PaystackService;
use Illuminate\Support\Facades\Log;

class ProcessWithdrawalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public function __construct(
        public int $withdrawalId
    ) {}

    public function handle(PaystackService $paystackService): void
    {
        $withdrawal = Withdrawal::find($this->withdrawalId);

        if (!$withdrawal || $withdrawal->status !== 'processing') {
            Log::info('ProcessWithdrawalJob: Invalid or non-processing withdrawal.', ['withdrawal_id' => $this->withdrawalId]);
            return;
        }

        // PHASE 8B-2B MOCK BOUNDARY — NO LIVE API
        Log::info('ProcessWithdrawalJob (MOCK MODE): Simulating Paystack transfer.', [
            'amount_kobo' => $withdrawal->amount * 100,
            'reference' => $withdrawal->reference,
        ]);

        // We leave the status as processing. In a real environment, the webhook would transition it to completed/failed.
        // For simulation, we'll pretend it is awaiting webhook.
    }
}
