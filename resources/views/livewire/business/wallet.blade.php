<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\OrderItem;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    public $amount = '';
    public bool $hasStore = false;
    public $storeId = null;

    public function mount()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
        $this->storeId = $state->metadata['store_id'] ?? null;
    }

    public function getMetricsProperty()
    {
        if (!$this->hasStore || !$this->storeId) {
            return null;
        }

        $businessUserId = Auth::id();
        $user = Auth::user();

        // Pending Balance: Earnings from completed orders that haven't cleared yet
        $pendingBalance = OrderItem::where('store_id', $this->storeId)
            ->where('payout_status', 'pending')
            ->sum('earnings');

        // Total Earnings: All time cleared or paid earnings
        $totalEarnings = OrderItem::where('store_id', $this->storeId)
            ->whereIn('payout_status', ['cleared', 'paid'])
            ->sum('earnings');

        // Available Balance is the true database wallet balance
        $availableBalance = max(0, $user->wallet_balance);

        $clearedEarnings = OrderItem::with(['order', 'listing'])
            ->where('store_id', $this->storeId)
            ->whereHas('order', function ($query) {
                $query->where('orders.status', 'completed');
            })
            ->latest()
            ->get();

        return (object)[
            'totalEarnings' => $totalEarnings,
            'availableBalance' => $availableBalance,
            'pendingBalance' => $pendingBalance,
            'clearedEarnings' => $clearedEarnings,
        ];
    }
    
    public function getWithdrawalsProperty()
    {
        if (!$this->hasStore) {
            return collect();
        }
        return Withdrawal::where('vendor_id', Auth::id())->latest()->get();
    }

    public function requestWithdrawal()
    {
        if (!$this->hasStore) {
            return;
        }

        $minWithdrawal = (float) setting('min_withdrawal', 5000);

        $this->validate([
            'amount' => 'required|numeric|min:' . $minWithdrawal,
        ]);

        $user = Auth::user();

        if ($this->amount > $user->wallet_balance) {
            $this->addError('amount', 'Cannot withdraw more than your available balance.');
            return;
        }

        try {
            $reference = 'WD_' . \Illuminate\Support\Str::uuid()->toString();

            // Atomic wallet debit
            $user->debitWallet($this->amount, "Withdrawal Request", $reference);

            $withdrawal = Withdrawal::create([
                'vendor_id' => $user->id,
                'amount' => $this->amount,
                'status' => 'processing',
                'reference' => $reference,
            ]);

            \App\Jobs\ProcessWithdrawalJob::dispatch($withdrawal->id);

            $this->amount = '';
            session()->flash('success', 'Withdrawal request submitted successfully.');
        } catch (\Exception $e) {
            $this->addError('amount', 'Failed to process withdrawal: ' . $e->getMessage());
        }
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="border-b border-zinc-200 dark:border-zinc-800 pb-5">
        <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
            Wallet & Payouts
        </h1>
        <p class="text-sm text-zinc-500 mt-1">Manage your cleared earnings, view balance status, and request payouts.</p>
    </div>

    @if(!$hasStore)
        {{-- Educational Empty State: No Store Profile Yet --}}
        <div class="rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center shadow-sm max-w-2xl mx-auto mt-8">
            <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6 text-sky-600 dark:text-sky-400">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">Wallet Locked</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
                Complete your Store Profile to open your business wallet. Once open, you can receive cleared payments, review outstanding payouts, and request secure withdrawals.
            </p>

            <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Complete Store Profile &rarr;
            </a>
        </div>

    @else
        @if (session()->has('success'))
            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/30 font-medium text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Metrics Overview Cards --}}
        <div class="grid gap-6 sm:grid-cols-3">
            <div class="flex flex-col gap-2 rounded-2xl bg-white dark:bg-zinc-900 p-6 shadow-sm border border-zinc-200 dark:border-zinc-800/50">
                <h3 class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Available Balance</h3>
                <p class="text-3xl font-extrabold text-teal-600 dark:text-teal-400 mt-1">₦{{ number_format($this->metrics->availableBalance, 2) }}</p>
                <span class="text-[10px] text-zinc-400">Ready to withdraw</span>
            </div>
            
            <div class="flex flex-col gap-2 rounded-2xl bg-white dark:bg-zinc-900 p-6 shadow-sm border border-zinc-200 dark:border-zinc-800/50">
                <h3 class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Pending Balance</h3>
                <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-1">₦{{ number_format($this->metrics->pendingBalance, 2) }}</p>
                <span class="text-[10px] text-zinc-400">Waiting to clear</span>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-zinc-50 dark:bg-zinc-900/50 p-6 shadow-sm border border-zinc-200 dark:border-zinc-800/80">
                <h3 class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Earnings</h3>
                <p class="text-3xl font-extrabold text-zinc-900 dark:text-white mt-1">₦{{ number_format($this->metrics->totalEarnings, 2) }}</p>
                <span class="text-[10px] text-zinc-400">All-time completed sales</span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Withdraw Form --}}
            <div class="lg:col-span-1 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 shadow-sm overflow-hidden h-max">
                <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Request Payout</h2>
                </div>
                
                <div class="p-6">
                    <form wire:submit="requestWithdrawal" class="flex flex-col gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-zinc-700 dark:text-zinc-300 mb-2">Amount (₦)</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-zinc-500 sm:text-sm">₦</span>
                                </div>
                                <input type="number" step="0.01" wire:model="amount" class="pl-7 block w-full rounded-xl border-zinc-300 focus:border-teal-500 focus:ring-teal-500 dark:border-zinc-700 dark:bg-zinc-800 sm:text-sm text-zinc-900 dark:text-white bg-transparent" placeholder="0.00">
                            </div>
                            @error('amount')
                                <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Submit Request
                        </button>
                        
                        <p class="text-[10px] text-zinc-500 text-center leading-relaxed">
                            Withdrawals are processed securely and cleared to your registered business bank account.
                        </p>
                    </form>
                </div>
            </div>

            {{-- History list --}}
            <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Previous Payout Requests</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Date Requested</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                            @forelse($this->withdrawals as $withdrawal)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-zinc-900 dark:text-white">
                                        ₦{{ number_format($withdrawal->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                        {{ $withdrawal->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($withdrawal->status === 'approved')
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Approved</span>
                                        @elseif($withdrawal->status === 'pending')
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Pending</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-500/20 dark:text-red-400">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-xs text-zinc-500 dark:text-zinc-400">
                                        No previous payout requests recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Earnings table --}}
        <div class="rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 shadow-sm overflow-hidden mt-4">
            <div class="px-6 py-5 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Earnings History</h2>
                <p class="text-xs text-zinc-500 mt-1">Cleared sales from completed orders containing your products</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Product Details</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Date Completed</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Earnings</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Payout Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                        @forelse($this->metrics->clearedEarnings as $item)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-zinc-900 dark:text-white">
                                    {{ optional($item->listing)->title ?? 'Unknown Product' }}
                                    <span class="text-xs font-normal text-zinc-500 block">Quantity: x{{ $item->quantity }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $item->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-teal-600 dark:text-teal-400">
                                    +₦{{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($item->payout_status === 'paid')
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Cleared & Paid</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">Pending Settlement</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-xs text-zinc-500 dark:text-zinc-400">
                                    No cleared sales recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
