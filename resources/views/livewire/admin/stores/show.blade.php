<?php

use Livewire\Volt\Component;
use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Listing;
use App\Models\QuoteResponse;
use App\Services\BusinessTrustService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

new #[Layout('admin.layouts.app')] class extends Component {
    public Store $store;

    // Tab state
    public string $activeTab = 'overview';

    // Edit mode
    public bool $isEditing = false;

    #[Validate('required|min:3|max:255')]
    public string $editName = '';

    #[Validate('nullable|string')]
    public ?string $editBio = null;

    // Confirmation modal state
    public ?string $confirmingAction = null; // e.g. 'approve_registration', 'reject_registration', 'approve_location', etc.

    // Verification action inputs
    public string $adminNotes = '';
    public string $rejectionReason = '';
    public string $moreInfoMessage = '';

    // History decoded from JSON
    public array $verificationHistory = [];

    public function mount(Store $store)
    {
        $this->store = $store->load(['user']);
        $this->editName = $this->store->name;
        $this->editBio = $this->store->bio;

        // Parse verification history from admin_notes JSON
        $this->loadHistory();
    }

    private function loadHistory(): void
    {
        $raw = $this->store->admin_notes;
        if ($raw && is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && isset($decoded['history'])) {
                $this->verificationHistory = array_reverse($decoded['history']);
                return;
            }
        }
        $this->verificationHistory = [];
    }

    private function appendHistory(string $event, string $detail = ''): void
    {
        $raw = $this->store->fresh()->admin_notes;
        $data = [];
        if ($raw && is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        if (!isset($data['history'])) {
            $data['history'] = [];
        }

        $data['history'][] = [
            'date'   => now()->format('M d, Y H:i'),
            'event'  => $event,
            'detail' => $detail,
            'admin'  => auth()->user()->name ?? 'Admin',
        ];

        $this->store->update(['admin_notes' => json_encode($data)]);
        $this->loadHistory();
    }

    // ---------------------------------------------------------------
    // Store status actions
    // ---------------------------------------------------------------

    public function approveStore()
    {
        if ($this->store->status === 'active') return;
        $this->store->update(['status' => 'active']);
        activity_log('Store Approved', "Store {$this->store->name} (ID: {$this->store->id}) approved.");
        session()->flash('success', "Store '{$this->store->name}' successfully approved.");
    }

    public function suspendStore()
    {
        if ($this->store->status === 'suspended') return;
        $this->store->update(['status' => 'suspended']);
        activity_log('Store Suspended', "Store {$this->store->name} (ID: {$this->store->id}) suspended.");
        session()->flash('success', "Store suspended. All listings are now hidden.");
    }

    public function reinstateStore()
    {
        $this->store->update(['status' => 'active']);
        activity_log('Store Reinstated', "Store {$this->store->name} (ID: {$this->store->id}) reinstated.");
        session()->flash('success', "Store reinstated.");
    }

    // ---------------------------------------------------------------
    // Overview edit actions
    // ---------------------------------------------------------------

    public function toggleEdit()
    {
        $this->isEditing = !$this->isEditing;
        if (!$this->isEditing) {
            $this->editName = $this->store->name;
            $this->editBio  = $this->store->bio;
        }
    }

    public function saveStore()
    {
        $this->validate(['editName' => 'required|min:3|max:255', 'editBio' => 'nullable|string']);
        $this->store->update(['name' => $this->editName, 'bio' => $this->editBio]);
        $this->isEditing = false;
        activity_log('Store Edited', "Admin updated store {$this->store->name} details.");
        session()->flash('success', "Store details updated.");
    }

    // ---------------------------------------------------------------
    // Confirmation modal helpers
    // ---------------------------------------------------------------

    public function confirmAction(string $action): void
    {
        $this->confirmingAction = $action;
        $this->rejectionReason = '';
        $this->moreInfoMessage = '';
        $this->adminNotes = '';
    }

    public function cancelConfirmation(): void
    {
        $this->confirmingAction = null;
    }

    // ---------------------------------------------------------------
    // Verification actions — all go through confirmingAction guard
    // ---------------------------------------------------------------

    public function approveRegistration(): void
    {
        $this->store->update(['business_reg_status' => 'verified']);
        $this->appendHistory('Registration Approved', 'Business registration documents verified by admin.');
        activity_log('Registration Approved', "Admin verified registration for store {$this->store->name}.");
        $this->confirmingAction = null;
        session()->flash('success', 'Business registration approved. Trust level updated.');
    }

    public function rejectRegistration(): void
    {
        $this->validate(['rejectionReason' => 'required|string|min:10']);
        $this->store->update([
            'business_reg_status'           => 'rejected',
            'business_reg_rejection_reason' => $this->rejectionReason,
        ]);
        $this->appendHistory('Registration Rejected', $this->rejectionReason);
        activity_log('Registration Rejected', "Admin rejected registration for store {$this->store->name}.");
        $this->confirmingAction = null;
        $this->rejectionReason = '';
        session()->flash('success', 'Business registration rejected. Vendor has been notified.');
    }

    public function requestMoreInfoRegistration(): void
    {
        $this->validate(['moreInfoMessage' => 'required|string|min:10']);
        $this->store->update(['business_reg_status' => 'more_info']);
        $this->appendHistory('Requested More Information (Registration)', $this->moreInfoMessage);
        activity_log('Registration Info Requested', "Admin requested more info on registration for {$this->store->name}.");
        $this->confirmingAction = null;
        $this->moreInfoMessage = '';
        session()->flash('success', 'More information request sent to vendor.');
    }

    public function approveLocation(): void
    {
        $this->store->update(['location_status' => 'verified']);
        $this->appendHistory('Location Verified', 'Location proof confirmed by admin.');
        activity_log('Location Approved', "Admin verified location for store {$this->store->name}.");
        $this->confirmingAction = null;
        session()->flash('success', 'Location verified. Trust level updated.');
    }

    public function rejectLocation(): void
    {
        $this->validate(['rejectionReason' => 'required|string|min:10']);
        $this->store->update([
            'location_status'          => 'rejected',
            'location_rejection_reason' => $this->rejectionReason,
        ]);
        $this->appendHistory('Location Rejected', $this->rejectionReason);
        activity_log('Location Rejected', "Admin rejected location for store {$this->store->name}.");
        $this->confirmingAction = null;
        $this->rejectionReason = '';
        session()->flash('success', 'Location rejected. Vendor has been notified.');
    }

    public function requestMoreInfoLocation(): void
    {
        $this->validate(['moreInfoMessage' => 'required|string|min:10']);
        $this->store->update(['location_status' => 'more_info']);
        $this->appendHistory('Requested More Information (Location)', $this->moreInfoMessage);
        activity_log('Location Info Requested', "Admin requested more info on location for {$this->store->name}.");
        $this->confirmingAction = null;
        $this->moreInfoMessage = '';
        session()->flash('success', 'More information request sent to vendor.');
    }

    // ---------------------------------------------------------------
    // Data — lazy loaded per active tab
    // ---------------------------------------------------------------

    public function with()
    {
        // Trust state — always via BusinessTrustService, never calculated inline
        $trustState = app(BusinessTrustService::class)->getTrustState($this->store);

        // Metrics always available (lightweight counts for the header)
        $totalListings  = Listing::where('store_id', $this->store->id)->count();
        $totalOrders    = Order::whereHas('items', fn($q) => $q->where('store_id', $this->store->id))
                               ->where('orders.status', 'completed')->count();
        $revenue        = OrderItem::where('store_id', $this->store->id)
                               ->whereHas('order', fn($q) => $q->where('orders.status', 'completed'))
                               ->sum(\Illuminate\Support\Facades\DB::raw('price * quantity'));

        // Lazy: activity tab
        $activityData = [];
        if ($this->activeTab === 'activity') {
            $services       = Listing::where('store_id', $this->store->id)->where('type', 'service')->count();
            $products       = Listing::where('store_id', $this->store->id)->where('type', 'product')->count();
            $quoteResponses = QuoteResponse::where('vendor_id', $this->store->user_id)->count();
            $recentListings = Listing::where('store_id', $this->store->id)->latest()->take(8)->get();

            $activityData = compact('services', 'products', 'quoteResponses', 'recentListings');
        }

        // Lazy: documents tab
        $documentsData = [];
        if ($this->activeTab === 'documents') {
            $documentsData = [
                'cac_path'        => $this->store->cac_document_path,
                'supporting_path' => $this->store->supporting_business_document_path,
                'location_path'   => $this->store->location_proof_path,
            ];
        }

        return [
            'trustState'    => $trustState,
            'totalListings' => $totalListings,
            'totalOrders'   => $totalOrders,
            'revenue'       => $revenue,
            'activityData'  => $activityData,
            'documentsData' => $documentsData,
        ];
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="flex items-center justify-between mt-4">
        <div class="flex items-center gap-4">
            <div class="h-16 w-16 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center overflow-hidden border border-zinc-200 dark:border-zinc-700 shadow-sm">
                @if($store->logo_path)
                    <img src="{{ Storage::url($store->logo_path) }}" class="h-full w-full object-cover">
                @else
                    <span class="text-2xl font-bold text-zinc-400 dark:text-zinc-500 uppercase">{{ substr($store->name, 0, 1) }}</span>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white flex items-center gap-3 flex-wrap">
                    {{ $store->name }}
                    @if($store->status === 'active')
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Active</span>
                    @elseif($store->status === 'pending')
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Pending</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-500/20 dark:text-red-400">Suspended</span>
                    @endif
                    {{-- Trust badge from BusinessTrustService only --}}
                    @if($trustState['current_level'] >= 4)
                        <span class="inline-flex items-center rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-800 dark:bg-sky-500/20 dark:text-sky-400">✓ Location Verified</span>
                    @elseif($trustState['current_level'] >= 3)
                        <span class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-0.5 text-xs font-medium text-violet-800 dark:bg-violet-500/20 dark:text-violet-400">✓ Registered Business</span>
                    @elseif($trustState['current_level'] >= 2)
                        <span class="inline-flex items-center rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-800 dark:bg-sky-500/20 dark:text-sky-400">✓ Identity Verified</span>
                    @endif
                </h1>
                <p class="text-sm text-zinc-500 mt-1">
                    Owner: <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ optional($store->user)->name ?? 'Unknown' }}</span>
                    &bull; <span class="text-xs">{{ optional($store->user)->email }}</span>
                    &bull; Established {{ $store->created_at->format('M Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('store.show', $store->slug) }}" target="_blank" class="rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-700 dark:text-zinc-200 shadow-sm hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-all flex items-center gap-2">
                Public Page
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
            <a wire:navigate href="{{ route('admin.stores.index') }}" class="rounded-lg bg-zinc-100 dark:bg-zinc-800 px-4 py-2 text-sm font-semibold text-zinc-900 dark:text-zinc-200 shadow-sm hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                &larr; Back
            </a>
        </div>
    </div>

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="p-4 rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20">{{ session('error') }}</div>
    @endif

    {{-- ===== HEADER METRICS ===== --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
            <p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1">Trust Level</p>
            <p class="text-2xl font-bold text-sky-700 dark:text-sky-400">{{ $trustState['current_level'] }} / 4</p>
        </div>
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
            <p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1">Trust Score</p>
            <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $trustState['percentage'] }}%</p>
        </div>
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
            <p class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1">Listings</p>
            <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $totalListings }}</p>
        </div>
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center bg-teal-50/50 dark:bg-teal-900/10">
            <p class="text-xs font-semibold text-teal-600 dark:text-teal-400 uppercase tracking-wider mb-1">Revenue</p>
            <p class="text-lg font-bold text-teal-700 dark:text-teal-400">₦{{ number_format($revenue, 0) }}</p>
        </div>
    </div>

    {{-- ===== TABS ===== --}}
    <div class="border-b border-zinc-200 dark:border-zinc-800">
        <nav class="-mb-px flex gap-1 sm:gap-6 overflow-x-auto">
            @foreach([
                ['key' => 'overview',      'label' => 'Overview',          'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['key' => 'verification',  'label' => 'Verification',       'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['key' => 'activity',      'label' => 'Business Activity',  'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['key' => 'documents',     'label' => 'Documents',          'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                ['key' => 'history',       'label' => 'History',            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ] as $tab)
                <button
                    wire:click="$set('activeTab', '{{ $tab['key'] }}')"
                    class="flex items-center gap-2 whitespace-nowrap pb-3 pt-1 px-3 text-sm font-medium border-b-2 transition-colors {{ $activeTab === $tab['key'] ? 'border-sky-600 text-sky-600 dark:text-sky-400 dark:border-sky-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 dark:text-zinc-400 dark:hover:text-zinc-200' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                 class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}"/></svg>
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </nav>
    </div>

    {{-- ============================= TAB: OVERVIEW ============================= --}}
    @if($activeTab === 'overview')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Store Details + Actions --}}
        <div class="lg:col-span-1 space-y-6">

            {{-- Store Information --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Store Information</h2>
                    <button wire:click="toggleEdit" class="text-sm font-semibold text-sky-600 dark:text-sky-400 hover:text-sky-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        {{ $isEditing ? 'Cancel' : 'Edit' }}
                    </button>
                </div>

                @if($isEditing)
                    <form wire:submit="saveStore" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Store Name</label>
                            <input type="text" wire:model="editName" class="mt-1 block w-full rounded-md border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm">
                            @error('editName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Bio / Description</label>
                            <textarea wire:model="editBio" rows="3" class="mt-1 block w-full rounded-md border-zinc-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:bg-zinc-800 dark:border-zinc-700 dark:text-white sm:text-sm"></textarea>
                            @error('editBio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Save Changes</button>
                    </form>
                @else
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Description</p>
                            <p class="text-sm text-zinc-800 dark:text-zinc-200 mt-1 whitespace-pre-wrap">{{ $store->bio ?: 'No description provided.' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Store URL</p>
                            <p class="text-sm text-zinc-800 dark:text-zinc-200 mt-1 font-mono bg-zinc-50 dark:bg-zinc-800 p-2 rounded truncate">/store/{{ $store->slug }}</p>
                        </div>
                        @if($store->city || $store->state)
                        <div>
                            <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Location</p>
                            <p class="text-sm text-zinc-800 dark:text-zinc-200 mt-1">{{ implode(', ', array_filter([$store->city, $store->lga, $store->state])) }}</p>
                        </div>
                        @endif
                        @if($store->contact || $store->whatsapp_number)
                        <div>
                            <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Contact</p>
                            <p class="text-sm text-zinc-800 dark:text-zinc-200 mt-1">{{ $store->contact }}</p>
                            @if($store->whatsapp_number)
                            <p class="text-xs text-zinc-500">WhatsApp: {{ $store->whatsapp_number }}</p>
                            @endif
                        </div>
                        @endif
                    </div>
                @endif

                {{-- Status actions --}}
                <div class="mt-6 pt-6 border-t border-zinc-100 dark:border-zinc-800/50 flex flex-col gap-3">
                    @if($store->status === 'pending')
                        <button wire:click="approveStore" wire:confirm="Approve this store? Its listings will become public." class="w-full flex justify-center items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-emerald-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Approve Store
                        </button>
                    @endif
                    @if($store->status === 'active')
                        <button wire:click="suspendStore" wire:confirm="Suspend this store? All listings will be hidden immediately." class="w-full flex justify-center items-center gap-2 rounded-lg bg-white dark:bg-zinc-800 border border-red-200 dark:border-red-500/30 px-4 py-2 text-sm font-bold text-red-600 dark:text-red-400 shadow-sm hover:bg-red-50 dark:hover:bg-red-500/10 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Suspend Store
                        </button>
                    @endif
                    @if($store->status === 'suspended')
                        <button wire:click="reinstateStore" wire:confirm="Reinstate this store?" class="w-full flex justify-center items-center gap-2 rounded-lg bg-zinc-900 dark:bg-white px-4 py-2 text-sm font-bold text-white dark:text-zinc-900 shadow-sm hover:bg-zinc-800 dark:hover:bg-zinc-100 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Reinstate Store
                        </button>
                    @endif
                </div>
            </div>

            {{-- Business Identity --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Business Identity</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Owner</span>
                        <span class="font-medium text-zinc-900 dark:text-white">{{ optional($store->user)->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Email</span>
                        <span class="font-medium text-zinc-900 dark:text-white text-xs">{{ optional($store->user)->email ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Role</span>
                        <span class="font-medium text-zinc-900 dark:text-white capitalize">{{ optional($store->user)->role ?? 'N/A' }}</span>
                    </div>
                    @if($store->experience_years)
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Experience</span>
                        <span class="font-medium text-zinc-900 dark:text-white">{{ $store->experience_years }} years</span>
                    </div>
                    @endif
                    @if($store->business_types && count($store->business_types))
                    <div class="flex flex-col gap-1">
                        <span class="text-zinc-500">Business Types</span>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach($store->business_types as $type)
                                <span class="inline-flex rounded-full bg-sky-50 dark:bg-sky-500/10 px-2 py-0.5 text-xs font-medium text-sky-700 dark:text-sky-400">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right: Profile completion + quick actions --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Profile Completion Progress --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Trust Progress</h2>
                    <span class="text-2xl font-black text-sky-600 dark:text-sky-400">{{ $trustState['percentage'] }}%</span>
                </div>
                <div class="w-full bg-zinc-200 dark:bg-zinc-800 rounded-full h-3 overflow-hidden mb-6">
                    <div class="h-3 rounded-full bg-gradient-to-r from-sky-500 to-violet-500 transition-all duration-700" style="width: {{ $trustState['percentage'] }}%"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    @foreach($trustState['levels'] as $lvl => $level)
                        <div class="flex flex-col items-center text-center p-3 rounded-xl border
                            {{ $level['status'] === 'completed' ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-500/30 dark:bg-emerald-500/10' : ($level['status'] === 'pending_review' ? 'border-amber-200 bg-amber-50 dark:border-amber-500/30 dark:bg-amber-500/10' : ($level['status'] === 'rejected' ? 'border-red-200 bg-red-50 dark:border-red-500/30 dark:bg-red-500/10' : 'border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/50')) }}">
                            <div class="text-xs font-bold uppercase tracking-wider mb-1
                                {{ $level['status'] === 'completed' ? 'text-emerald-700 dark:text-emerald-400' : ($level['status'] === 'pending_review' ? 'text-amber-700 dark:text-amber-400' : ($level['status'] === 'rejected' ? 'text-red-700 dark:text-red-400' : 'text-zinc-500')) }}">
                                Level {{ $lvl }}
                            </div>
                            <div class="text-xs text-zinc-700 dark:text-zinc-300 font-medium">{{ $level['name'] }}</div>
                            <div class="mt-1">
                                @if($level['status'] === 'completed')
                                    <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">✓ Done</span>
                                @elseif($level['status'] === 'pending_review')
                                    <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400">⏳ Pending</span>
                                @elseif($level['status'] === 'rejected')
                                    <span class="text-[10px] font-bold text-red-600 dark:text-red-400">✕ Rejected</span>
                                @elseif($level['status'] === 'ready')
                                    <span class="text-[10px] font-bold text-sky-600 dark:text-sky-400">→ Ready</span>
                                @else
                                    <span class="text-[10px] font-bold text-zinc-400">🔒 Locked</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Listings --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-4 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 flex items-center justify-between">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Recent Listings</h2>
                    <span class="text-xs text-zinc-500">Showing latest 5</span>
                </div>
                @php
                    $recentForOverview = \App\Models\Listing::where('store_id', $store->id)->latest()->take(5)->get();
                @endphp
                @if($recentForOverview->isEmpty())
                    <div class="py-10 text-center text-zinc-500 text-sm">No listings for this store yet.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                            <thead class="bg-zinc-50/50 dark:bg-zinc-900/30">
                                <tr>
                                    <th class="py-3 pl-6 pr-3 text-left text-xs font-semibold text-zinc-500 uppercase">Item</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Price</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Type</th>
                                    <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                                @foreach($recentForOverview as $listing)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                        <td class="whitespace-nowrap py-3 pl-6 pr-3 text-sm font-medium text-zinc-900 dark:text-zinc-200">{{ $listing->title }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-sm font-semibold text-zinc-900 dark:text-white">₦{{ number_format($listing->price, 2) }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs text-zinc-500 capitalize">{{ $listing->type ?? 'product' }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs">
                                            @if($listing->status === 'approved')
                                                <span class="inline-flex items-center rounded-sm bg-emerald-100 px-1.5 py-0.5 text-[10px] font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Approved</span>
                                            @else
                                                <span class="inline-flex items-center rounded-sm bg-amber-100 px-1.5 py-0.5 text-[10px] font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">{{ ucfirst($listing->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ============================= TAB: VERIFICATION ============================= --}}
    @if($activeTab === 'verification')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Trust State Summary --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Trust State</h2>
                <p class="text-xs text-zinc-500 mb-4">All values sourced exclusively from <code class="bg-zinc-100 dark:bg-zinc-800 px-1 py-0.5 rounded text-[10px]">BusinessTrustService</code></p>

                <div class="space-y-3">
                    @foreach($trustState['levels'] as $lvl => $level)
                        <div class="flex items-center justify-between py-2 border-b border-zinc-100 dark:border-zinc-800 last:border-0">
                            <div>
                                <p class="text-xs font-bold text-zinc-600 dark:text-zinc-300">Level {{ $lvl }}: {{ $level['name'] }}</p>
                                <div class="mt-1 w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full {{ $level['status'] === 'completed' ? 'bg-emerald-500' : ($level['status'] === 'pending_review' ? 'bg-amber-400' : 'bg-zinc-300 dark:bg-zinc-700') }}" style="width: {{ $level['progress'] }}%"></div>
                                </div>
                            </div>
                            <div class="ml-3 text-right">
                                @if($level['status'] === 'completed')
                                    <span class="text-emerald-600 text-lg">✓</span>
                                @elseif($level['status'] === 'pending_review')
                                    <span class="text-amber-600 text-sm font-bold">⏳</span>
                                @elseif($level['status'] === 'rejected')
                                    <span class="text-red-600 text-lg">✕</span>
                                @else
                                    <span class="text-zinc-400 text-sm">–</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($trustState['next_step'])
                    <div class="mt-4 p-3 bg-sky-50 dark:bg-sky-500/10 rounded-xl border border-sky-100 dark:border-sky-500/20">
                        <p class="text-xs font-bold text-sky-700 dark:text-sky-400">Next Step (for vendor)</p>
                        <p class="text-xs text-sky-600 dark:text-sky-300 mt-1">{{ $trustState['next_step']['action'] }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Verification Review Panels --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Registration Verification --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-900/50 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Business Registration Review</h2>
                    <span class="text-xs font-bold px-2 py-1 rounded-full
                        {{ $store->business_reg_status === 'verified' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' :
                           ($store->business_reg_status === 'pending' ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400' :
                           ($store->business_reg_status === 'rejected' ? 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400' :
                           ($store->business_reg_status === 'more_info' ? 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400' :
                           'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400'))) }}">
                        {{ ucfirst(str_replace('_', ' ', $store->business_reg_status ?? 'unverified')) }}
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    @if($store->business_reg_status === 'pending')
                        <p class="text-sm text-zinc-600 dark:text-zinc-300">The vendor has submitted registration documents. Review the documents in the <strong>Documents</strong> tab before taking action.</p>

                        @if($confirmingAction === 'approve_registration')
                            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 space-y-3">
                                <p class="text-sm font-bold text-emerald-800 dark:text-emerald-400">Confirm: Approve Business Registration</p>
                                <p class="text-xs text-emerald-700 dark:text-emerald-300">This will mark the registration as verified and upgrade the trust level via BusinessTrustService.</p>
                                <div class="flex gap-3">
                                    <button wire:click="approveRegistration" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Yes, Approve</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @elseif($confirmingAction === 'reject_registration')
                            <div class="p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 space-y-3">
                                <p class="text-sm font-bold text-red-800 dark:text-red-400">Confirm: Reject Registration</p>
                                <textarea wire:model="rejectionReason" rows="3" placeholder="State the reason for rejection (required, minimum 10 characters)..." class="block w-full rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm focus:border-red-500 focus:ring-red-500"></textarea>
                                @error('rejectionReason') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                <div class="flex gap-3">
                                    <button wire:click="rejectRegistration" class="flex-1 rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Confirm Rejection</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @elseif($confirmingAction === 'info_registration')
                            <div class="p-4 rounded-xl bg-orange-50 dark:bg-orange-500/10 border border-orange-200 dark:border-orange-500/20 space-y-3">
                                <p class="text-sm font-bold text-orange-800 dark:text-orange-400">Request More Information</p>
                                <textarea wire:model="moreInfoMessage" rows="3" placeholder="Describe what additional information or documents are needed..." class="block w-full rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm focus:border-orange-500 focus:ring-orange-500"></textarea>
                                @error('moreInfoMessage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                <div class="flex gap-3">
                                    <button wire:click="requestMoreInfoRegistration" class="flex-1 rounded-lg bg-orange-600 px-4 py-2 text-sm font-bold text-white hover:bg-orange-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Send Request</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @else
                            <div class="flex flex-wrap gap-3">
                                <button wire:click="confirmAction('approve_registration')" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Approve Registration</button>
                                <button wire:click="confirmAction('reject_registration')" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Reject</button>
                                <button wire:click="confirmAction('info_registration')" class="rounded-lg bg-orange-100 dark:bg-orange-500/10 px-4 py-2 text-sm font-bold text-orange-700 dark:text-orange-400 hover:bg-orange-200 transition-all border border-orange-200 dark:border-orange-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Request More Info</button>
                            </div>
                        @endif

                    @elseif($store->business_reg_status === 'verified')
                        <div class="flex items-center gap-3 p-4 bg-emerald-50 dark:bg-emerald-500/10 rounded-xl border border-emerald-100 dark:border-emerald-500/20">
                            <svg class="h-6 w-6 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-400">Business registration verified.</p>
                        </div>
                    @elseif($store->business_reg_status === 'rejected')
                        <div class="p-4 bg-red-50 dark:bg-red-500/10 rounded-xl border border-red-100 dark:border-red-500/20">
                            <p class="text-sm font-bold text-red-800 dark:text-red-400 mb-1">Rejected</p>
                            <p class="text-sm text-red-700 dark:text-red-300">{{ $store->business_reg_rejection_reason ?? 'No reason recorded.' }}</p>
                        </div>
                    @else
                        <p class="text-sm text-zinc-500">No registration documents submitted yet.</p>
                    @endif
                </div>
            </div>

            {{-- Location Verification --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-900/50 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Location Verification Review</h2>
                    <span class="text-xs font-bold px-2 py-1 rounded-full
                        {{ $store->location_status === 'verified' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' :
                           ($store->location_status === 'pending' ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400' :
                           ($store->location_status === 'rejected' ? 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400' :
                           ($store->location_status === 'more_info' ? 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400' :
                           'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400'))) }}">
                        {{ ucfirst(str_replace('_', ' ', $store->location_status ?? 'unverified')) }}
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    @if($store->location_verification_method)
                        <div class="text-xs text-zinc-500">Method: <span class="font-semibold text-zinc-700 dark:text-zinc-300 capitalize">{{ str_replace('_', ' ', $store->location_verification_method) }}</span></div>
                    @endif

                    @if($store->location_status === 'pending')
                        <p class="text-sm text-zinc-600 dark:text-zinc-300">Location proof submitted. Review the document in the <strong>Documents</strong> tab before taking action.</p>

                        @if($confirmingAction === 'approve_location')
                            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 space-y-3">
                                <p class="text-sm font-bold text-emerald-800 dark:text-emerald-400">Confirm: Approve Location Verification</p>
                                <div class="flex gap-3">
                                    <button wire:click="approveLocation" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Yes, Verify Location</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @elseif($confirmingAction === 'reject_location')
                            <div class="p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 space-y-3">
                                <p class="text-sm font-bold text-red-800 dark:text-red-400">Confirm: Reject Location</p>
                                <textarea wire:model="rejectionReason" rows="3" placeholder="State reason for rejection..." class="block w-full rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm focus:border-red-500 focus:ring-red-500"></textarea>
                                @error('rejectionReason') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                <div class="flex gap-3">
                                    <button wire:click="rejectLocation" class="flex-1 rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Confirm Rejection</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @elseif($confirmingAction === 'info_location')
                            <div class="p-4 rounded-xl bg-orange-50 dark:bg-orange-500/10 border border-orange-200 dark:border-orange-500/20 space-y-3">
                                <p class="text-sm font-bold text-orange-800 dark:text-orange-400">Request More Information (Location)</p>
                                <textarea wire:model="moreInfoMessage" rows="3" placeholder="Describe what is needed..." class="block w-full rounded-md border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white sm:text-sm focus:border-orange-500 focus:ring-orange-500"></textarea>
                                @error('moreInfoMessage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                <div class="flex gap-3">
                                    <button wire:click="requestMoreInfoLocation" class="flex-1 rounded-lg bg-orange-600 px-4 py-2 text-sm font-bold text-white hover:bg-orange-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Send Request</button>
                                    <button wire:click="cancelConfirmation" class="flex-1 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 px-4 py-2 text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Cancel</button>
                                </div>
                            </div>
                        @else
                            <div class="flex flex-wrap gap-3">
                                <button wire:click="confirmAction('approve_location')" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Approve Location</button>
                                <button wire:click="confirmAction('reject_location')" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Reject</button>
                                <button wire:click="confirmAction('info_location')" class="rounded-lg bg-orange-100 dark:bg-orange-500/10 px-4 py-2 text-sm font-bold text-orange-700 dark:text-orange-400 hover:bg-orange-200 transition-all border border-orange-200 dark:border-orange-500/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Request More Info</button>
                            </div>
                        @endif

                    @elseif($store->location_status === 'verified')
                        <div class="flex items-center gap-3 p-4 bg-emerald-50 dark:bg-emerald-500/10 rounded-xl border border-emerald-100 dark:border-emerald-500/20">
                            <svg class="h-6 w-6 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-400">Location verified.</p>
                        </div>
                    @elseif($store->location_status === 'rejected')
                        <div class="p-4 bg-red-50 dark:bg-red-500/10 rounded-xl border border-red-100 dark:border-red-500/20">
                            <p class="text-sm font-bold text-red-800 dark:text-red-400 mb-1">Rejected</p>
                            <p class="text-sm text-red-700 dark:text-red-300">{{ $store->location_rejection_reason ?? 'No reason recorded.' }}</p>
                        </div>
                    @else
                        <p class="text-sm text-zinc-500">No location proof submitted yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ============================= TAB: BUSINESS ACTIVITY ============================= --}}
    @if($activeTab === 'activity')
    <div class="space-y-6">
        {{-- Read-only activity summary --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @php
                $products       = $activityData['products'] ?? 0;
                $services       = $activityData['services'] ?? 0;
                $quoteResponses = $activityData['quoteResponses'] ?? 0;
            @endphp
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
                <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Products</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $products }}</p>
            </div>
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
                <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Services</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $services }}</p>
            </div>
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
                <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Quote Responses</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $quoteResponses }}</p>
            </div>
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
                <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Completed Orders</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $totalOrders }}</p>
            </div>
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-5 text-center">
                <p class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">Profile</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $store->profile_completion }}%</p>
            </div>
        </div>

        <p class="text-xs text-zinc-400 italic">This section is read-only. To manage listings, products, or services use the dedicated admin modules.</p>

        @if(!empty($activityData['recentListings']) && $activityData['recentListings']->count() > 0)
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
            <div class="border-b border-zinc-200 px-6 py-4 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-base font-bold text-zinc-900 dark:text-white">All Listings (Latest 8)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50/50 dark:bg-zinc-900/30">
                        <tr>
                            <th class="py-3 pl-6 pr-3 text-left text-xs font-semibold text-zinc-500 uppercase">Title</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Type</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Price</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Status</th>
                            <th class="px-3 py-3 text-left text-xs font-semibold text-zinc-500 uppercase">Added</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                        @foreach($activityData['recentListings'] as $listing)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="whitespace-nowrap py-3 pl-6 pr-3 text-sm font-medium text-zinc-900 dark:text-zinc-200">{{ $listing->title }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-xs text-zinc-500 capitalize">{{ $listing->type ?? 'product' }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-sm font-semibold text-zinc-900 dark:text-white">₦{{ number_format($listing->price, 2) }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-xs">
                                    @if($listing->status === 'approved')
                                        <span class="inline-flex rounded-sm bg-emerald-100 px-1.5 py-0.5 text-[10px] font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Approved</span>
                                    @else
                                        <span class="inline-flex rounded-sm bg-amber-100 px-1.5 py-0.5 text-[10px] font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">{{ ucfirst($listing->status) }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 text-xs text-zinc-500">{{ $listing->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 py-12 text-center text-zinc-500 text-sm">
                No listings found for this store.
            </div>
        @endif
    </div>
    @endif

    {{-- ============================= TAB: DOCUMENTS ============================= --}}
    @if($activeTab === 'documents')
    <div class="space-y-6">
        @php
            $cacPath        = $documentsData['cac_path'] ?? null;
            $supportingPath = $documentsData['supporting_path'] ?? null;
            $locationPath   = $documentsData['location_path'] ?? null;
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- CAC Document --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6 flex flex-col gap-4">
                <div>
                    <h3 class="text-base font-bold text-zinc-900 dark:text-white">CAC Document</h3>
                    <p class="text-xs text-zinc-500 mt-1">Business registration certificate (CAC or equivalent)</p>
                </div>
                @if($cacPath)
                    <div class="flex-1 flex items-center justify-center p-4 bg-zinc-50 dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                        @php $ext = pathinfo($cacPath, PATHINFO_EXTENSION); @endphp
                        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ Storage::url($cacPath) }}" class="max-h-48 object-contain rounded-lg shadow" alt="CAC Document">
                        @else
                            <div class="text-center">
                                <svg class="h-12 w-12 text-sky-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-xs text-zinc-600 dark:text-zinc-300 mb-2">{{ strtoupper($ext) }} Document</p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ Storage::url($cacPath) }}" target="_blank" class="w-full flex justify-center items-center gap-2 rounded-lg border border-sky-200 dark:border-sky-500/30 bg-sky-50 dark:bg-sky-500/10 px-4 py-2 text-sm font-bold text-sky-700 dark:text-sky-400 hover:bg-sky-100 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Open Document
                    </a>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-10 text-center">
                        <svg class="h-10 w-10 text-zinc-300 dark:text-zinc-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p class="text-sm text-zinc-500">No CAC document uploaded yet.</p>
                    </div>
                @endif
            </div>

            {{-- Supporting Document --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6 flex flex-col gap-4">
                <div>
                    <h3 class="text-base font-bold text-zinc-900 dark:text-white">Supporting Document</h3>
                    <p class="text-xs text-zinc-500 mt-1">Cooperative membership, trade permit, or association document</p>
                </div>
                @if($supportingPath)
                    <div class="flex-1 flex items-center justify-center p-4 bg-zinc-50 dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                        @php $ext2 = pathinfo($supportingPath, PATHINFO_EXTENSION); @endphp
                        @if(in_array(strtolower($ext2), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ Storage::url($supportingPath) }}" class="max-h-48 object-contain rounded-lg shadow" alt="Supporting Document">
                        @else
                            <div class="text-center">
                                <svg class="h-12 w-12 text-violet-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-xs text-zinc-600 dark:text-zinc-300 mb-2">{{ strtoupper($ext2) }} Document</p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ Storage::url($supportingPath) }}" target="_blank" class="w-full flex justify-center items-center gap-2 rounded-lg border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/10 px-4 py-2 text-sm font-bold text-violet-700 dark:text-violet-400 hover:bg-violet-100 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Open Document
                    </a>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-10 text-center">
                        <p class="text-sm text-zinc-500">No supporting document uploaded yet.</p>
                    </div>
                @endif
            </div>

            {{-- Location Proof --}}
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 p-6 flex flex-col gap-4">
                <div>
                    <h3 class="text-base font-bold text-zinc-900 dark:text-white">Location Proof</h3>
                    <p class="text-xs text-zinc-500 mt-1">Utility bill, WhatsApp screenshot, or location document</p>
                </div>
                @if($locationPath)
                    <div class="flex-1 flex items-center justify-center p-4 bg-zinc-50 dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                        @php $ext3 = pathinfo($locationPath, PATHINFO_EXTENSION); @endphp
                        @if(in_array(strtolower($ext3), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ Storage::url($locationPath) }}" class="max-h-48 object-contain rounded-lg shadow" alt="Location Proof">
                        @else
                            <div class="text-center">
                                <svg class="h-12 w-12 text-teal-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-xs text-zinc-600 dark:text-zinc-300 mb-2">{{ strtoupper($ext3) }} Document</p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ Storage::url($locationPath) }}" target="_blank" class="w-full flex justify-center items-center gap-2 rounded-lg border border-teal-200 dark:border-teal-500/30 bg-teal-50 dark:bg-teal-500/10 px-4 py-2 text-sm font-bold text-teal-700 dark:text-teal-400 hover:bg-teal-100 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Open Document
                    </a>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center py-10 text-center">
                        <p class="text-sm text-zinc-500">No location proof uploaded yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ============================= TAB: HISTORY ============================= --}}
    @if($activeTab === 'history')
    <div class="space-y-4">
        <p class="text-xs text-zinc-500">Chronological audit trail of all verification actions. Entries are append-only and cannot be edited.</p>

        @if(empty($verificationHistory))
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 py-16 text-center">
                <svg class="h-10 w-10 text-zinc-300 dark:text-zinc-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-zinc-500">No verification history recorded yet.</p>
                <p class="text-xs text-zinc-400 mt-1">History entries are created when admins approve, reject, or request information on verification submissions.</p>
            </div>
        @else
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach($verificationHistory as $entry)
                        <div class="p-5 flex gap-4">
                            <div class="flex-shrink-0 mt-1">
                                <div class="h-8 w-8 rounded-full flex items-center justify-center
                                    {{ str_contains(strtolower($entry['event']), 'approved') || str_contains(strtolower($entry['event']), 'verified') ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400' :
                                       (str_contains(strtolower($entry['event']), 'rejected') ? 'bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400' :
                                       (str_contains(strtolower($entry['event']), 'requested') ? 'bg-orange-100 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400' :
                                       'bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400')) }}">
                                    @if(str_contains(strtolower($entry['event']), 'approved') || str_contains(strtolower($entry['event']), 'verified'))
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    @elseif(str_contains(strtolower($entry['event']), 'rejected'))
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    @elseif(str_contains(strtolower($entry['event']), 'requested'))
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between flex-wrap gap-1">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $entry['event'] }}</p>
                                    <span class="text-xs text-zinc-400 whitespace-nowrap">{{ $entry['date'] }}</span>
                                </div>
                                @if(!empty($entry['detail']))
                                    <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-1">{{ $entry['detail'] }}</p>
                                @endif
                                <p class="text-xs text-zinc-400 mt-1">By <span class="font-medium">{{ $entry['admin'] }}</span></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    @endif

</div>
