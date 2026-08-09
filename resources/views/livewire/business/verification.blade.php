<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use App\Services\BusinessContext;
use App\Services\BusinessTrustService;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')] class extends Component {
    use WithFileUploads;

    public bool $hasStore = false;
    
    // Level 3 business registration state
    public $cacFile;
    public $supportingDocFile;
    public string $regType = 'cac'; // 'cac', 'supporting'

    // Level 4 location verification state
    public string $locationMethod = '';
    public $utilityBillFile;
    public string $whatsappNumber = '';

    public function mount()
    {
        $context = new BusinessContext(Auth::user());
        $state = $context->getState();
        $this->hasStore = $state->hasStore;
        
        if ($this->hasStore) {
            $store = Store::where('user_id', Auth::id())->first();
            if ($store) {
                $this->whatsappNumber = $store->whatsapp_number ?? $store->contact ?? '';
            }
        }
    }

    public function submitBusinessRegistration()
    {
        $store = Store::where('user_id', Auth::id())->first();
        if (!$store) {
            session()->flash('error', 'Store not found.');
            return;
        }

        if ($this->regType === 'cac') {
            $this->validate(['cacFile' => 'required|file|max:5120']);
            $store->cac_document_path = $this->cacFile->store('verification-docs', 'public');
            $store->location_verification_method = 'cac'; // Save method placeholder
        } else {
            $this->validate(['supportingDocFile' => 'required|file|max:5120']);
            $store->supporting_business_document_path = $this->supportingDocFile->store('verification-docs', 'public');
            $store->location_verification_method = 'supporting';
        }

        $store->business_reg_status = 'pending';
        $store->business_reg_rejection_reason = null; // Clear old reject reasons
        $store->save();
        session()->flash('success', 'Business registration document submitted for admin review!');
    }

    public function submitLocationVerification($method)
    {
        $store = Store::where('user_id', Auth::id())->first();
        if (!$store) {
            session()->flash('error', 'Store not found.');
            return;
        }

        $store->location_verification_method = $method;
        $store->location_status = 'pending';
        $store->location_rejection_reason = null; // Clear old reject reasons

        if ($method === 'whatsapp') {
            $this->validate(['whatsappNumber' => 'required|string']);
            $store->whatsapp_number = $this->whatsappNumber;
        } elseif ($method === 'rep_visit') {
            // Representative visit request
        } elseif ($method === 'utility_bill') {
            $this->validate(['utilityBillFile' => 'required|file|max:5120']);
            $store->location_proof_path = $this->utilityBillFile->store('verification-docs', 'public');
        }

        $store->save();
        session()->flash('success', 'Location verification details submitted for admin review!');
    }

    public function getTrustStateProperty()
    {
        $store = Store::where('user_id', Auth::id())->first();
        if (!$store) {
            return null;
        }
        return app(BusinessTrustService::class)->getTrustState($store);
    }
}; ?>

<div class="flex flex-col gap-6 w-full max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="border-b border-zinc-200 dark:border-zinc-800 pb-5">
        <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white">
            Trust & Verification Centre
        </h1>
        <p class="text-sm text-zinc-500 mt-1">Upgrade your business trust level to unlock premium marketplace features.</p>
    </div>

    @if(!$hasStore)
        {{-- State 1: No Store Profile Yet --}}
        <div class="rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-8 sm:p-12 text-center flex flex-col items-center shadow-sm max-w-2xl mx-auto mt-6">
            <div class="h-20 w-20 rounded-full bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center mb-6 text-sky-600 dark:text-sky-400">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 10h-8m-4 0h8m-4-18h.01M9 16h.01M9 12h.01M13 16h.01M13 12h.01M17 16h.01M17 12h.01" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white mb-3">Store Setup Required</h2>
            <p class="text-zinc-500 dark:text-zinc-400 mb-8 max-w-md">
                Before you can configure verification levels, you must create and set up your Store Profile.
            </p>

            <a href="{{ route('business.store') }}" wire:navigate class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                Create Store Profile &rarr;
            </a>
        </div>
    @else
        @php
            $trust = $this->trustState;
        @endphp

        {{-- Overall Progress Dashboard Widget --}}
        <div class="rounded-3xl bg-gradient-to-br from-teal-500/10 via-sky-500/5 to-transparent border border-zinc-200 dark:border-zinc-800/80 p-6 sm:p-8 shadow-sm flex flex-col md:flex-row items-center gap-8">
            <div class="relative flex-shrink-0 h-28 w-28 flex items-center justify-center">
                <svg class="absolute inset-0 transform -rotate-90 w-full h-full" viewBox="0 0 100 100">
                    <!-- Background circle -->
                    <circle class="text-zinc-200 dark:text-zinc-800" stroke-width="8" stroke="currentColor" fill="transparent" r="40" cx="50" cy="50" />
                    <!-- Progress circle -->
                    <circle class="text-teal-500 transition-all duration-500 ease-in-out" stroke-width="8" stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * ($trust['percentage'] ?? 0) / 100) }}" stroke-linecap="round" stroke="currentColor" fill="transparent" r="40" cx="50" cy="50" />
                </svg>
                <div class="text-center">
                    <span class="text-3xl font-extrabold text-zinc-900 dark:text-white">{{ $trust['percentage'] ?? 0 }}%</span>
                    <span class="block text-[10px] text-zinc-500 uppercase tracking-wider font-semibold">Trust Score</span>
                </div>
            </div>

            <div class="flex-grow text-center md:text-left">
                @php
                    $storeRecord = \App\Models\Store::where('user_id', Auth::id())->first();
                    $rawStatus = $storeRecord ? $storeRecord->status : 'none';
                @endphp
                
                @if($rawStatus === 'active')
                    <div class="hidden">Verification Complete</div>
                @endif

                <div class="flex items-center justify-center md:justify-start gap-2 flex-wrap mb-2">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 dark:bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-800 dark:text-teal-400">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Level {{ $trust['current_level'] ?? 0 }}: {{ $trust['levels'][$trust['current_level']]['badge'] ?? 'Activated Member' }}
                    </div>
                    
                    <span class="inline-flex items-center rounded-full bg-amber-50 dark:bg-amber-500/10 px-2.5 py-0.5 text-xs font-semibold text-amber-800 border border-amber-200 dark:border-amber-500/30">
                        status: {{ $rawStatus }}
                    </span>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 dark:text-white">Next Step: {{ $trust['next_step']['action'] ?? 'Done' }}</h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1 max-w-xl">{{ $trust['next_step']['description'] ?? 'Your business is fully verified for all trust parameters!' }}</p>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="p-4 rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 mb-2 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- Verification Levels Stack --}}
        <div class="flex flex-col gap-6">
            @foreach($trust['levels'] as $lvl => $info)
                @php
                    $isCompleted = $info['status'] === 'completed';
                    $isReady = $info['status'] === 'ready';
                    $isPending = $info['status'] === 'pending_review';
                    $isRejected = $info['status'] === 'rejected';
                    $isLocked = $info['status'] === 'locked';
                @endphp

                <div class="rounded-2xl border bg-white dark:bg-zinc-900 shadow-sm transition-all duration-200 {{ $isCompleted ? 'border-teal-500/50 dark:border-teal-500/30' : ($isReady || $isRejected ? 'border-sky-500 dark:border-sky-800' : 'border-zinc-200 dark:border-zinc-800 opacity-80') }}">
                    <div class="p-6 flex flex-col sm:flex-row items-start gap-4 justify-between">
                        <div class="flex items-start gap-4">
                            {{-- State Icon Circle --}}
                            <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-teal-100 text-teal-700 dark:bg-teal-500/20 dark:text-teal-400' : ($isReady ? 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-400' : ($isPending ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 animate-pulse' : ($isRejected ? 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400' : 'bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-600'))) }} font-bold text-sm">
                                @if($isCompleted)
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @elseif($isPending)
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($isRejected)
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                @elseif($isLocked)
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM10 9V7a2 2 0 114 0v2M9 9h6"/></svg>
                                @else
                                    {{ $lvl }}
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="text-base font-bold text-zinc-900 dark:text-white">Level {{ $lvl }}: {{ $info['name'] }}</h4>
                                    @if($isCompleted)
                                        <span class="rounded bg-teal-100 text-teal-805 dark:bg-teal-500/20 dark:text-teal-400 px-2 py-0.5 text-3xs uppercase tracking-wider font-extrabold">Completed</span>
                                    @elseif($isPending)
                                        <span class="rounded bg-amber-100 text-amber-805 dark:bg-amber-500/20 dark:text-amber-400 px-2 py-0.5 text-3xs uppercase tracking-wider font-extrabold">Pending Review</span>
                                    @elseif($isRejected)
                                        <span class="rounded bg-red-100 text-red-805 dark:bg-red-500/20 dark:text-red-400 px-2 py-0.5 text-3xs uppercase tracking-wider font-extrabold">Rejected</span>
                                    @elseif($isLocked)
                                        <span class="rounded bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400 px-2 py-0.5 text-3xs uppercase tracking-wider font-extrabold">Locked</span>
                                    @else
                                        <span class="rounded bg-sky-100 text-sky-805 dark:bg-sky-500/20 dark:text-sky-400 px-2 py-0.5 text-3xs uppercase tracking-wider font-extrabold">Ready</span>
                                    @endif
                                </div>
                                <p class="text-xs text-zinc-500 mt-1">Unlocks: {{ implode(', ', $info['unlocked_features'] ?? []) }}</p>
                            </div>
                        </div>

                        {{-- Right Status Summary --}}
                        <div class="text-right flex-shrink-0 mt-2 sm:mt-0">
                            <span class="text-xs font-bold text-zinc-500 uppercase tracking-wider">Progress</span>
                            <div class="text-lg font-black text-zinc-900 dark:text-white mt-0.5">{{ $info['progress'] }}%</div>
                        </div>
                    </div>

                    {{-- Form Panel for Level 3 Registered Business --}}
                    @if(($isReady || $isPending || $isRejected) && $lvl === 3)
                        <div class="px-6 pb-6 pt-2 border-t border-zinc-150 dark:border-zinc-800/80 animate-fade">
                            @if($isRejected && !empty($storeRecord->business_reg_rejection_reason))
                                <div class="mb-4 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-xs leading-relaxed">
                                    <span class="font-bold">Rejection Reason:</span> {{ $storeRecord->business_reg_rejection_reason }}
                                </div>
                            @endif

                            <h5 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4">Provide Registration Evidence</h5>
                            
                            <div class="flex gap-4 mb-4 border-b border-zinc-100 dark:border-zinc-800 pb-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" wire:model="regType" value="cac" class="rounded-full border-zinc-300 text-sky-650 h-4 w-4">
                                    <span class="text-xs font-semibold text-zinc-700">CAC Certificate</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" wire:model="regType" value="supporting" class="rounded-full border-zinc-300 text-sky-650 h-4 w-4">
                                    <span class="text-xs font-semibold text-zinc-700">Cooperative, Permit, or Trade Association ID</span>
                                </label>
                            </div>

                            @if($regType === 'cac')
                                <form wire:submit.prevent="submitBusinessRegistration" class="space-y-4">
                                    <flux:input label="Upload CAC Document" type="file" wire:model="cacFile" accept="image/png, image/jpeg, application/pdf" description="Upload your CAC certificate of incorporation or registration page." class="h-11" />
                                    @error('cacFile') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                    <flux:button type="submit" class="bg-sky-600 text-white hover:bg-sky-550 h-11 px-6 font-semibold">Submit CAC Document</flux:button>
                                </form>
                            @else
                                <form wire:submit.prevent="submitBusinessRegistration" class="space-y-4">
                                    <flux:input label="Upload Supporting Document" type="file" wire:model="supportingDocFile" accept="image/png, image/jpeg, application/pdf" description="Upload your Trade Association ID, Cooperative certificate, Local Govt permit, etc." class="h-11" />
                                    @error('supportingDocFile') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                    <flux:button type="submit" class="bg-sky-600 text-white hover:bg-sky-550 h-11 px-6 font-semibold">Submit Document</flux:button>
                                </form>
                            @endif
                        </div>
                    @endif

                    {{-- Form Panel for Level 4 Location Verified --}}
                    @if(($isReady || $isPending || $isRejected) && $lvl === 4)
                        <div class="px-6 pb-6 pt-2 border-t border-zinc-150 dark:border-zinc-800/80 animate-fade">
                            @if($isRejected && !empty($storeRecord->location_rejection_reason))
                                <div class="mb-4 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-xs leading-relaxed">
                                    <span class="font-bold">Rejection Reason:</span> {{ $storeRecord->location_rejection_reason }}
                                </div>
                            @endif

                            <h5 class="text-sm font-bold text-zinc-900 dark:text-white uppercase tracking-wider mb-4">Choose One Location Verification Method</h5>
                            
                            {{-- Methods Grid --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                                <button type="button" wire:click="$set('locationMethod', 'whatsapp')" class="flex flex-col items-center p-3 rounded-xl border text-center transition-all focus:outline-none {{ $locationMethod === 'whatsapp' ? 'border-sky-500 bg-sky-50/50 dark:bg-sky-950/20 text-sky-650' : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 text-zinc-500 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="h-6 w-6 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    <span class="text-xs font-semibold">WhatsApp Live Location</span>
                                </button>
                                <button type="button" wire:click="$set('locationMethod', 'rep_visit')" class="flex flex-col items-center p-3 rounded-xl border text-center transition-all focus:outline-none {{ $locationMethod === 'rep_visit' ? 'border-sky-500 bg-sky-50/50 dark:bg-sky-950/20 text-sky-650' : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 text-zinc-500 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="h-6 w-6 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-xs font-semibold">Agent Verification Visit</span>
                                </button>
                                <button type="button" wire:click="$set('locationMethod', 'utility_bill')" class="flex flex-col items-center p-3 rounded-xl border text-center transition-all focus:outline-none {{ $locationMethod === 'utility_bill' ? 'border-sky-500 bg-sky-50/50 dark:bg-sky-950/20 text-sky-650' : 'border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800/40 text-zinc-500 dark:text-zinc-400' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                    <svg class="h-6 w-6 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A2 2 0 013 15.483V6a2 2 0 011.022-1.743L9 1.5l5.447 2.724A2 2 0 0115 5.967V15a2 2 0 01-1.022 1.743L9 20z"/></svg>
                                    <span class="text-xs font-semibold">Utility Bill Upload</span>
                                </button>
                            </div>

                            {{-- Active Method Forms --}}
                            @if($locationMethod === 'whatsapp')
                                <form wire:submit.prevent="submitLocationVerification('whatsapp')" class="space-y-4">
                                    <flux:input label="WhatsApp Phone Number" wire:model="whatsappNumber" placeholder="e.g. 08031234567" description="We will send a live location request link to this WhatsApp contact." class="h-11" />
                                    <flux:button type="submit" class="bg-sky-600 text-white hover:bg-sky-550 h-11 px-6 font-semibold">Request Live Location Link</flux:button>
                                </form>
                            @elseif($locationMethod === 'rep_visit')
                                <form wire:submit.prevent="submitLocationVerification('rep_visit')" class="space-y-4">
                                    <div class="p-4 rounded-xl bg-zinc-50 border border-zinc-200 text-sm text-zinc-600 leading-relaxed">
                                        You are requesting a physical verification visit by our local representative in Zamfara / Sokoto. Our agent will call your primary phone contact to schedule the visit within 48 hours.
                                    </div>
                                    <flux:button type="submit" class="bg-sky-600 text-white hover:bg-sky-550 h-11 px-6 font-semibold">Request Agent Visit</flux:button>
                                </form>
                            @elseif($locationMethod === 'utility_bill')
                                <form wire:submit.prevent="submitLocationVerification('utility_bill')" class="space-y-4">
                                    <flux:input label="Upload Utility Document" type="file" wire:model="utilityBillFile" accept="image/png, image/jpeg, application/pdf" description="Upload a recent utility statement (NEPA bill, water statement, bank record) showing address." class="h-11" />
                                    @error('utilityBillFile') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                    <flux:button type="submit" class="bg-sky-600 text-white hover:bg-sky-550 h-11 px-6 font-semibold">Submit Document</flux:button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
