<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Withdrawal;
use App\Models\Setting;
use App\Services\Payment\WithdrawalReconciliationService;

class ReconcileWithdrawalsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paystack:reconcile-withdrawals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reconcile stuck processing Paystack withdrawals';

    /**
     * Execute the console command.
     */
    public function handle(WithdrawalReconciliationService $reconciler)
    {
        $thresholdMinutes = (int) Setting::get('withdrawal_reconciliation_threshold_minutes', 60);

        $thresholdTime = now()->subMinutes($thresholdMinutes);

        $withdrawals = Withdrawal::where('status', 'processing')
            ->where('created_at', '<', $thresholdTime)
            ->get();

        $this->info("Found {$withdrawals->count()} stuck processing withdrawals.");

        foreach ($withdrawals as $withdrawal) {
            $this->info("Reconciling withdrawal ID: {$withdrawal->id} ({$withdrawal->reference})");
            $reconciler->reconcile($withdrawal->id);
        }

        $this->info('Reconciliation complete.');
    }
}
