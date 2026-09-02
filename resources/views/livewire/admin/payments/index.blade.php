<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\VendorOrder;
use App\Models\Withdrawal;
use App\Models\WalletTransaction;

new #[Layout('admin.layouts.app')] class extends Component {
    public function with(): array
    {
        return [
            'totalRevenue' => Order::whereIn('status', ['paid', 'completed'])->sum('total_amount'),
            'totalCommission' => VendorOrder::sum('commission_amount'),
            'pendingPayouts' => Withdrawal::where('status', 'processing')->sum('amount'),
            'completedPayouts' => Withdrawal::where('status', 'completed')->sum('amount'),
            'failedPayouts' => Withdrawal::whereIn('status', ['failed', 'reversed'])->sum('amount'),
            'recentTransactions' => WalletTransaction::with('user')->latest()->limit(10)->get(),
            'recentWithdrawals' => Withdrawal::with('vendor')->latest()->limit(10)->get()
        ];
    }
    public function reconcile(int $withdrawalId)
    {
        try {
            $reconciler = app(\App\Services\Payment\WithdrawalReconciliationService::class);
            $reconciler->reconcile($withdrawalId);
            $this->dispatch('notify', ['message' => 'Withdrawal reconciliation triggered.', 'type' => 'success']);
        } catch (\Exception $e) {
            $this->dispatch('notify', ['message' => 'Reconciliation failed: ' . $e->getMessage(), 'type' => 'error']);
        }
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    <div>
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Payments Dashboard</h1>
        <p class="text-sm text-zinc-500 mt-1">Platform financial overview and transaction logs.</p>
    </div>

    {{-- Top Metrics Grid --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Revenue -->
        <div class="rounded-2xl shadow-sm p-6 bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-800">
            <p class="text-sm font-medium text-zinc-500 truncate dark:text-zinc-400">Total Revenue</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">₦{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <!-- Commission -->
        <div class="rounded-2xl shadow-sm p-6 bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-800">
            <p class="text-sm font-medium text-zinc-500 truncate dark:text-zinc-400">Total Commission</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">₦{{ number_format($totalCommission, 2) }}</p>
        </div>
        <!-- Pending Payouts -->
        <div class="rounded-2xl shadow-sm p-6 bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-800">
            <p class="text-sm font-medium text-zinc-500 truncate dark:text-zinc-400">Pending Payouts</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">₦{{ number_format($pendingPayouts, 2) }}</p>
        </div>
        <!-- Completed Payouts -->
        <div class="rounded-2xl shadow-sm p-6 bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-800">
            <p class="text-sm font-medium text-zinc-500 truncate dark:text-zinc-400">Completed Payouts</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">₦{{ number_format($completedPayouts, 2) }}</p>
        </div>
    </div>

    @if($failedPayouts > 0)
        <!-- Failed Payout Alert -->
        <div class="rounded-2xl bg-red-50 p-4 ring-1 ring-red-200 dark:bg-red-500/10 dark:ring-red-500/20">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-400">Failed Withdrawals Detected</h3>
                    <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                        <p>There are ₦{{ number_format($failedPayouts, 2) }} in failed withdrawals that were refunded to vendor wallets.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Second Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Transactions -->
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Recent Transactions</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead>
                        <tr>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">User</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Type</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Amount</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse($recentTransactions as $tx)
                            <tr>
                                <td class="py-3 whitespace-nowrap text-sm text-zinc-900 dark:text-zinc-200">{{ optional($tx->user)->name ?? 'System' }}</td>
                                <td class="py-3 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $tx->type === 'credit' ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400' }}">
                                        {{ ucfirst($tx->type) }}
                                    </span>
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm font-medium {{ $tx->type === 'credit' ? 'text-green-600 dark:text-green-400' : 'text-zinc-900 dark:text-zinc-200' }}">
                                    {{ $tx->type === 'credit' ? '+' : '-' }}₦{{ number_format($tx->amount, 2) }}
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm text-zinc-500">{{ $tx->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-sm text-zinc-500">No transactions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Withdrawals -->
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Recent Withdrawals</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead>
                        <tr>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Vendor</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Amount</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Ref</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                            <th class="py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Date</th>
                            <th class="py-3 text-right text-xs font-medium text-zinc-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse($recentWithdrawals as $withdrawal)
                            <tr>
                                <td class="py-3 whitespace-nowrap text-sm text-zinc-900 dark:text-zinc-200">{{ optional($withdrawal->vendor)->name ?? 'Unknown Vendor' }}</td>
                                <td class="py-3 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                    ₦{{ number_format($withdrawal->amount, 2) }}
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm text-zinc-500" title="{{ $withdrawal->reference }}">
                                    {{ \Illuminate\Support\Str::limit($withdrawal->reference, 12) }}
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm">
                                    @php
                                        $statusClass = match($withdrawal->status) {
                                            'completed' => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                                            'processing' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                                            'failed', 'reversed' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                                            default => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($withdrawal->status) }}
                                    </span>
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm text-zinc-500">
                                    {{ $withdrawal->created_at->format('M d, H:i') }}
                                    @if($withdrawal->last_reconciled_at)
                                        <div class="text-[10px] text-zinc-400 mt-1" title="{{ $withdrawal->reconciliation_notes }}">
                                            Synced: {{ $withdrawal->last_reconciled_at->shortAbsoluteDiffForHumans() }} ago
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 whitespace-nowrap text-sm text-right">
                                    @if(in_array($withdrawal->status, ['processing', 'completed']))
                                        <button wire:click="reconcile({{ $withdrawal->id }})" wire:loading.attr="disabled" class="inline-flex items-center text-xs font-medium text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span wire:loading.remove wire:target="reconcile({{ $withdrawal->id }})">Sync</span>
                                            <span wire:loading wire:target="reconcile({{ $withdrawal->id }})">...</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-sm text-zinc-500">No withdrawals logged yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
