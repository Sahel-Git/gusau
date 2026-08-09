<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    public bool $hasStore = false;
    public string $backRoute = 'business.dashboard';

    // Payout settings state
    public bool $isEditingPayout = false;
    public string $bank_name = '';
    public string $account_number = '';
    public string $account_name = '';

    // Store controls state
    public bool $isEditingControls = false;
    public bool $is_active = true;
    public bool $notifications_enabled = true;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;

        if ($this->hasStore) {
            $storeId = $state->metadata['store_id'];
            $store = Store::find($storeId);
            
            if ($store) {
                // Load payout settings
                $this->bank_name = $store->bank_name ?? '';
                $this->account_number = $store->account_number ?? '';
                $this->account_name = $store->account_name ?? '';

                // Load store controls
                $this->is_active = (bool)($store->is_active ?? true);
                $this->notifications_enabled = (bool)($store->notifications_enabled ?? true);
            }
        }
    }

    public function toggleEditPayout()
    {
        if ($this->isEditingPayout) {
            $this->loadData();
        }
        $this->isEditingPayout = !$this->isEditingPayout;
    }

    public function savePayout()
    {
        $this->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
        ]);

        if ($this->hasStore) {
            $store = Store::where('user_id', Auth::id())->first();
            if ($store) {
                $store->bank_name = $this->bank_name;
                $store->account_number = $this->account_number;
                $store->account_name = $this->account_name;
                $store->save();

                session()->flash('success_payout', 'Bank details updated successfully.');
            }
        }

        $this->isEditingPayout = false;
    }

    public function toggleEditControls()
    {
        if ($this->isEditingControls) {
            $this->loadData();
        }
        $this->isEditingControls = !$this->isEditingControls;
    }

    public function saveControls()
    {
        $this->validate([
            'is_active' => 'boolean',
            'notifications_enabled' => 'boolean',
        ]);

        if ($this->hasStore) {
            $store = Store::where('user_id', Auth::id())->first();
            if ($store) {
                $store->is_active = $this->is_active;
                $store->notifications_enabled = $this->notifications_enabled;
                $store->save();

                session()->flash('success_controls', 'Store controls updated successfully.');
            }
        }

        $this->isEditingControls = false;
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mt-4 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Store Settings</h1>
            <p class="text-sm text-zinc-500 mt-1">Manage your configuration and operational controls.</p>
        </div>
        <a wire:navigate href="{{ route($backRoute) }}" class="text-sm font-medium text-teal-600 hover:text-teal-500 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">&larr; Back to Dashboard</a>
    </div>

    @if(!$hasStore)
        {{-- Educational Empty State for Settings --}}
        <div class="mt-8 rounded-2xl bg-white dark:bg-zinc-900 shadow-sm ring-1 ring-zinc-200 dark:ring-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center max-w-3xl mx-auto">
            <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6">
                <svg class="h-10 w-10 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">Settings Locked</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-lg">
                Operational controls, payouts, and notification preferences will be available here after you create your Store Profile.
            </p>

            <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Set Up Store Profile &rarr;
            </a>
        </div>
    @else
        <div class="flex flex-col gap-6">
            {{-- Bank Details Section --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Bank Details</h2>
                        <p class="text-sm text-zinc-500 mt-1">Configure your bank details to receive payments.</p>
                    </div>
                    <button wire:click="toggleEditPayout" class="text-sm font-semibold text-teal-600 hover:text-teal-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        {{ $isEditingPayout ? 'Cancel' : 'Edit' }}
                    </button>
                </div>

                @if (session()->has('success_payout'))
                    <div class="px-6 pt-4">
                        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                            {{ session('success_payout') }}
                        </div>
                    </div>
                @endif

                <div class="p-6">
                    @if(!$isEditingPayout)
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Bank Name</span>
                                <span class="text-zinc-900 dark:text-white font-medium">{{ $bank_name ?: 'Not set' }}</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Account Number</span>
                                <span class="text-zinc-900 dark:text-white font-medium">{{ $account_number ?: 'Not set' }}</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Account Name</span>
                                <span class="text-zinc-900 dark:text-white font-medium">{{ $account_name ?: 'Not set' }}</span>
                            </div>
                        </div>
                    @else
                        <form wire:submit="savePayout" class="flex flex-col gap-5">
                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Bank Name</label>
                                <input type="text" wire:model="bank_name" class="block w-full rounded-lg border-zinc-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm bg-transparent" placeholder="e.g. Guarantee Trust Bank">
                                @error('bank_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Account Number</label>
                                <input type="text" wire:model="account_number" class="block w-full rounded-lg border-zinc-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm bg-transparent" placeholder="10 digit account number">
                                @error('account_number') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Account Name</label>
                                <input type="text" wire:model="account_name" class="block w-full rounded-lg border-zinc-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm bg-transparent" placeholder="Exact name on the account">
                                @error('account_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="mt-4 flex justify-end gap-3">
                                <button type="button" wire:click="toggleEditPayout" class="rounded-lg px-6 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Cancel
                                </button>
                                <button type="submit" class="rounded-lg bg-teal-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Save Details
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Store Controls Section --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Store Controls</h2>
                        <p class="text-sm text-zinc-500 mt-1">Manage operational status and notification preferences.</p>
                    </div>
                    <button wire:click="toggleEditControls" class="text-sm font-semibold text-teal-600 hover:text-teal-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        {{ $isEditingControls ? 'Cancel' : 'Edit' }}
                    </button>
                </div>

                @if (session()->has('success_controls'))
                    <div class="px-6 pt-4">
                        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                            {{ session('success_controls') }}
                        </div>
                    </div>
                @endif

                <div class="p-6">
                    @if(!$isEditingControls)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Store Status</span>
                                <span class="text-zinc-900 dark:text-white font-medium">
                                    @if($is_active)
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Active</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">Inactive</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Order Notifications</span>
                                <span class="text-zinc-900 dark:text-white font-medium">
                                    {{ $notifications_enabled ? 'Enabled' : 'Disabled' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <form wire:submit="saveControls" class="flex flex-col gap-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-zinc-900 dark:text-white">Store Status</h3>
                                    <p class="text-sm text-zinc-500 mt-1">Turn off if you're taking a break. Products won't be shown.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-teal-300 dark:peer-focus:ring-teal-800 rounded-full peer dark:bg-zinc-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-zinc-600 peer-checked:bg-teal-600"></div>
                                </label>
                            </div>

                            <div class="w-full h-px bg-zinc-200 dark:bg-zinc-800/50"></div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-zinc-900 dark:text-white">Order Notifications</h3>
                                    <p class="text-sm text-zinc-500 mt-1">Receive alerts when new orders are placed.</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="notifications_enabled" class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-teal-300 dark:peer-focus:ring-teal-800 rounded-full peer dark:bg-zinc-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-zinc-600 peer-checked:bg-teal-600"></div>
                                </label>
                            </div>

                            <div class="mt-4 flex justify-end gap-3">
                                <button type="button" wire:click="toggleEditControls" class="rounded-lg px-6 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Cancel
                                </button>
                                <button type="submit" class="rounded-lg bg-teal-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    Save Controls
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
