<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Store;
use App\Models\Listing;
use App\Services\BusinessTrustService;
use Illuminate\Support\Facades\Storage;

new #[Layout('components.layouts.app')] class extends Component {
    public Store $store;
    public string $adminNotes = '';
    public string $rejectionReason = '';

    public function mount(Store $store)
    {
        $this->store = $store;
        $this->adminNotes = $store->admin_notes ?? '';
    }

    public function approve($stage)
    {
        if ($stage === 'registration') {
            $this->store->business_reg_status = 'verified';
            $this->store->business_reg_rejection_reason = null;
        } elseif ($stage === 'location') {
            $this->store->location_status = 'verified';
            $this->store->location_rejection_reason = null;
        } elseif ($stage === 'identity') {
            $this->store->status = 'active';
        }

        $this->store->admin_notes = $this->adminNotes;
        $this->store->save();

        session()->flash('success', ucfirst($stage) . ' verification stage approved successfully!');
        return redirect()->route('admin.verifications.index');
    }

    public function reject($stage)
    {
        $this->validate([
            'rejectionReason' => 'required|string|min:5'
        ], [
            'rejectionReason.required' => 'A rejection reason is required to notify the business.'
        ]);

        if ($stage === 'registration') {
            $this->store->business_reg_status = 'rejected';
            $this->store->business_reg_rejection_reason = $this->rejectionReason;
        } elseif ($stage === 'location') {
            $this->store->location_status = 'rejected';
            $this->store->location_rejection_reason = $this->rejectionReason;
        } elseif ($stage === 'identity') {
            $this->store->status = 'pending';
        }

        $this->store->admin_notes = $this->adminNotes;
        $this->store->save();

        session()->flash('success', ucfirst($stage) . ' verification stage rejected.');
        return redirect()->route('admin.verifications.index');
    }

    public function requestMoreInfo($stage)
    {
        $this->validate([
            'rejectionReason' => 'required|string|min:5'
        ], [
            'rejectionReason.required' => 'Please explain what additional information is needed.'
        ]);

        if ($stage === 'registration') {
            $this->store->business_reg_status = 'more_info';
            $this->store->business_reg_rejection_reason = $this->rejectionReason;
        } elseif ($stage === 'location') {
            $this->store->location_status = 'more_info';
            $this->store->location_rejection_reason = $this->rejectionReason;
        }

        $this->store->admin_notes = $this->adminNotes;
        $this->store->save();

        session()->flash('success', 'Requested additional information for ' . ucfirst($stage) . ' verification.');
        return redirect()->route('admin.verifications.index');
    }

    public function saveAndReturn()
    {
        $this->store->admin_notes = $this->adminNotes;
        $this->store->save();

        session()->flash('success', 'Notes saved.');
        return redirect()->route('admin.verifications.index');
    }

    public function getTrustStateProperty()
    {
        return app(BusinessTrustService::class)->getTrustState($this->store);
    }
}; ?>

<div class="w-full max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col gap-6 animate-fade">
    {{-- Header --}}
    <div class="flex justify-between items-center border-b border-zinc-200 dark:border-zinc-800 pb-5">
        <div>
            <h1 class="text-2xl font-extrabold text-zinc-900 dark:text-white flex items-center gap-2">
                Review Verification Request: <span class="text-sky-650 dark:text-sky-400">{{ $store->name }}</span>
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Review documents and update status for this business workspace.</p>
        </div>
        <a href="{{ route('admin.verifications.index') }}" wire:navigate class="rounded-xl border border-zinc-200 dark:border-zinc-800 px-4 py-2 text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Back to Queue
        </a>
    </div>

    @php
        $ts = $this->trustState;
        $productCount = Listing::where('store_id', $store->id)->products()->count();
        $serviceCount = Listing::where('store_id', $store->id)->services()->count();
    @endphp

    {{-- Business Snapshot --}}
    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-sm">
        <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 border-b border-zinc-100 dark:border-zinc-800 pb-2">
            Business Snapshot
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-sm">
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Owner Contact</span>
                <span class="font-bold text-zinc-900 dark:text-white mt-1 block">{{ $store->user->name ?? 'N/A' }}</span>
                <span class="text-xs text-zinc-500 block">{{ $store->email ?? $store->user->email ?? 'No email' }}</span>
                <span class="text-xs text-zinc-500 block">{{ $store->contact ?? 'No phone' }}</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Location & Type</span>
                <span class="font-bold text-zinc-900 dark:text-white mt-1 block">{{ $store->state ?? 'N/A' }} / {{ $store->lga ?? 'N/A' }}</span>
                <span class="text-xs text-zinc-500 block">Experience: {{ $store->experience_years ?? 0 }} years</span>
                <span class="text-xs text-zinc-500 block">Radius: {{ $store->service_radius ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Inventory counts</span>
                <span class="font-bold text-zinc-900 dark:text-white mt-1 block">{{ $productCount }} Products listed</span>
                <span class="text-xs text-zinc-500 block">{{ $serviceCount }} Services listed</span>
            </div>
            <div>
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Current Trust State</span>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="rounded bg-sky-50 dark:bg-sky-500/10 px-2 py-0.5 text-xs font-bold text-sky-700 dark:text-sky-400">
                        Level {{ $ts['current_level'] }}
                    </span>
                    <span class="font-extrabold text-zinc-900 dark:text-white text-base">{{ $ts['percentage'] }}%</span>
                </div>
                <span class="text-xs text-zinc-500 block">Workspace status: <span class="font-bold capitalize">{{ $store->status }}</span></span>
            </div>
        </div>
    </div>

    {{-- Evidence Review Panel --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Section A: Identity Review --}}
        @if($store->status === 'pending' && $store->profile_completion >= 100)
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 border-b border-zinc-100 dark:border-zinc-800 pb-2">
                        Level 2: Identity & Profile Completion
                    </h3>
                    <p class="text-xs text-zinc-500 leading-relaxed mb-4">
                        The store profile has completed 100% of all progressive profile fields. A primary phone number has been provided.
                    </p>
                    <div class="space-y-2 text-xs text-zinc-700 dark:text-zinc-300">
                        <p><strong>Primary Phone:</strong> {{ $store->contact ?? 'N/A' }}</p>
                        <p><strong>Bio/Description:</strong> {{ $store->bio ?? 'No bio provided' }}</p>
                        <p><strong>Operating Hours:</strong> {{ !empty($store->operating_hours) ? 'Configured' : 'Not configured' }}</p>
                    </div>
                </div>
                <div class="flex gap-2 mt-6">
                    <button type="button" wire:click="approve('identity')" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-550 transition flex-grow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Approve Identity & Activate Store
                    </button>
                    <button type="button" wire:click="reject('identity')" class="rounded-lg border border-red-200 text-red-700 hover:bg-red-50 px-4 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Reject
                    </button>
                </div>
            </div>
        @endif

        {{-- Section B: Business Registration Review --}}
        @if($store->business_reg_status === 'pending')
            <div class="rounded-2xl border border-sky-200 dark:border-sky-900/50 bg-sky-50/5 dark:bg-sky-950/5 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 border-b border-sky-100 dark:border-zinc-800 pb-2 flex justify-between">
                        <span>Level 3: Registered Business Review</span>
                        <span class="text-xs text-sky-650 capitalize">{{ $store->location_verification_method ?? 'CAC' }}</span>
                    </h3>
                    
                    <div class="space-y-4 text-sm text-zinc-700 dark:text-zinc-300 mb-6">
                        @if(!empty($store->cac_document_path))
                            <div>
                                <span class="text-xs font-semibold text-zinc-400 block mb-1">Corporate Affairs Commission (CAC) Certificate</span>
                                <a href="{{ Storage::url($store->cac_document_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:underline">
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    View Uploaded Certificate &nearr;
                                </a>
                            </div>
                        @endif

                        @if(!empty($store->supporting_business_document_path))
                            <div>
                                <span class="text-xs font-semibold text-zinc-400 block mb-1">Supporting Business Document (Permit/Association ID)</span>
                                <a href="{{ Storage::url($store->supporting_business_document_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:underline">
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    View Uploaded Document &nearr;
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" wire:click="approve('registration')" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-550 transition flex-grow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Approve Registration
                    </button>
                    <button type="button" wire:click="reject('registration')" class="rounded-lg border border-red-200 text-red-700 hover:bg-red-50 px-3 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Reject
                    </button>
                    <button type="button" wire:click="requestMoreInfo('registration')" class="rounded-lg border border-zinc-200 text-zinc-700 hover:bg-zinc-50 px-3 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Request Info
                    </button>
                </div>
            </div>
        @endif

        {{-- Section C: Location Verification Review --}}
        @if($store->location_status === 'pending')
            <div class="rounded-2xl border border-teal-200 dark:border-teal-900/50 bg-teal-50/5 dark:bg-teal-950/5 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4 border-b border-teal-100 dark:border-zinc-800 pb-2 flex justify-between">
                        <span>Level 4: Location Verification Review</span>
                        <span class="text-xs text-teal-650 capitalize">{{ str_replace('_', ' ', $store->location_verification_method) }}</span>
                    </h3>

                    <div class="space-y-4 text-sm text-zinc-700 dark:text-zinc-300 mb-6">
                        @if($store->location_verification_method === 'whatsapp')
                            <div>
                                <span class="text-xs font-semibold text-zinc-400 block mb-1">WhatsApp Live Location Contact Number</span>
                                <span class="font-bold text-zinc-900 dark:text-white">{{ $store->whatsapp_number }}</span>
                                <p class="text-xs text-zinc-500 mt-1">Send live location request on WhatsApp to complete tracking check.</p>
                            </div>
                        @elseif($store->location_verification_method === 'rep_visit')
                            <div>
                                <span class="text-xs font-semibold text-zinc-400 block mb-1">Physical Representative Visit Scheduled</span>
                                <span class="font-bold text-zinc-900 dark:text-white">Representative Assignment Pending</span>
                                <p class="text-xs text-zinc-500 mt-1">Coordinate schedule with vendor at phone: {{ $store->contact }}</p>
                            </div>
                        @elseif($store->location_verification_method === 'utility_bill')
                            <div>
                                <span class="text-xs font-semibold text-zinc-400 block mb-1">Utility Statement Document</span>
                                @if(!empty($store->location_proof_path))
                                    <a href="{{ Storage::url($store->location_proof_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-600 hover:underline">
                                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        View Uploaded Utility Document &nearr;
                                    </a>
                                @else
                                    <span class="text-xs text-zinc-500 italic">No document file found.</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" wire:click="approve('location')" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-550 transition flex-grow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Approve Location
                    </button>
                    <button type="button" wire:click="reject('location')" class="rounded-lg border border-red-200 text-red-700 hover:bg-red-50 px-3 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Reject
                    </button>
                    <button type="button" wire:click="requestMoreInfo('location')" class="rounded-lg border border-zinc-200 text-zinc-700 hover:bg-zinc-50 px-3 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Request Info
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Notes & Rejection inputs --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Internal notes --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800 pb-2">
                Internal Administrative Notes
            </h3>
            <p class="text-xs text-zinc-500 leading-normal">These notes are visible only to platform administrators and team reviewers.</p>
            <flux:textarea wire:model="adminNotes" rows="4" placeholder="Enter internal notes, visit logs, or evaluation remarks..." class="text-sm" />
        </div>

        {{-- Business rejection note --}}
        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800 pb-2">
                Business Feedback (Visible to Business Owner)
            </h3>
            <p class="text-xs text-zinc-500 leading-normal">Required if choosing <strong>Reject</strong> or <strong>Request Info</strong>. Be friendly and explain what needs adjustment.</p>
            <flux:textarea wire:model="rejectionReason" rows="4" placeholder="e.g. Uploaded utility statement is unreadable. Please upload a clearer copy." class="text-sm" />
            @error('rejectionReason') <span class="text-xs text-red-500 block font-semibold">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Bottom Actions bar --}}
    <div class="flex justify-end gap-3 border-t border-zinc-200 dark:border-zinc-800 pt-6">
        <button type="button" wire:click="saveAndReturn" class="rounded-lg bg-zinc-700 hover:bg-zinc-650 px-6 py-2.5 text-xs font-bold text-white shadow transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Save Notes & Return
        </button>
    </div>
</div>
