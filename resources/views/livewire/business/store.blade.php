<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Store;
use App\Services\BusinessContext;

new #[Layout('components.layouts.app')] class extends Component {
    use WithFileUploads;

    public int $currentStep = 1;
    public int $profile_completion = 0;
    
    // Core Identity
    public string $name = '';
    public $category_id = '';
    public array $specializations = [];
    public array $business_types = [];
    public $new_logo;
    public string $logo_path = '';
    public $new_banner;
    public string $banner_path = '';

    // Contact Details
    public string $contact = '';
    public string $secondary_phone = '';
    public string $whatsapp_number = '';
    public string $email = '';
    public string $preferred_contact_method = 'phone';
    public bool $use_primary_for_whatsapp = false;

    // Location
    public string $state = '';
    public string $lga = '';
    public string $city = ''; // town/district
    public string $street_address = '';
    public string $gps_coordinates = '';
    
    // Operations
    public string $trade_mode = 'both';
    public array $operating_days = [];
    public string $open_time = '08:00';
    public string $close_time = '17:00';
    public string $service_radius = '';
    public array $service_coverage = [];
    public bool $emergency_service = false;
    public bool $home_service = false;
    public bool $walk_in = false;
    public bool $quotes_accepted = true;

    // Story
    public string $about_business = '';
    public string $mission = '';
    public ?int $experience_years = null;

    // Reusable Dataset (Single Source of Truth)
    public array $locationData = [];

    public function mount()
    {
        $this->locationData = config('locations.states');
        $this->loadData();
        $this->setInitialStep();
    }

    public function loadData()
    {
        $user = Auth::user();
        $store = Store::where('user_id', $user->id)->first();

        if ($store) {
            $this->name = $store->name ?? '';
            $this->contact = $store->contact ?? '';
            $this->logo_path = $store->logo_path ?? '';
            $this->banner_path = $store->banner_path ?? '';
            $this->category_id = $store->category_id ?? '';
            $this->specializations = $store->specializations ?? [];
            $this->business_types = $store->business_types ?? [];
            $this->secondary_phone = $store->secondary_phone ?? '';
            $this->whatsapp_number = $store->whatsapp_number ?? '';
            $this->email = $store->email ?? '';
            $this->preferred_contact_method = $store->preferred_contact_method ?? 'phone';
            $this->state = $store->state ?? '';
            $this->lga = $store->lga ?? '';
            $this->city = $store->city ?? '';
            $this->street_address = $store->street_address ?? '';
            $this->gps_coordinates = $store->gps_coordinates ?? '';
            
            $hours = $store->operating_hours ?? [];
            $this->operating_days = $hours['days'] ?? [];
            $this->open_time = $hours['open'] ?? '08:00';
            $this->close_time = $hours['close'] ?? '17:00';
            
            $flags = $store->operating_flags ?? [];
            $this->emergency_service = $flags['emergency_service'] ?? false;
            $this->home_service = $flags['home_service'] ?? false;
            $this->walk_in = $flags['walk_in'] ?? false;
            $this->quotes_accepted = $flags['quotes_accepted'] ?? true;
            
            $this->about_business = $store->about_business ?? '';
            $this->mission = $store->mission ?? '';
            $this->experience_years = $store->experience_years;
            $this->service_radius = $store->service_radius ?? '';
            $this->service_coverage = $store->service_coverage ?? [];
            $this->profile_completion = $store->profile_completion ?? 0;

            if (!empty($this->contact) && $this->contact === $this->whatsapp_number) {
                $this->use_primary_for_whatsapp = true;
            }
        }
    }

    public function setInitialStep()
    {
        if (empty($this->name) || empty($this->logo_path) || empty($this->business_types)) {
            $this->currentStep = 1;
        } elseif (empty($this->contact) || empty($this->preferred_contact_method)) {
            $this->currentStep = 2;
        } elseif (empty($this->state) || empty($this->lga)) {
            $this->currentStep = 3;
        } elseif (empty($this->operating_days) || empty($this->service_radius)) {
            $this->currentStep = 4;
        } elseif (empty($this->service_coverage)) {
            $this->currentStep = 5;
        } elseif (empty($this->about_business) || $this->experience_years === null) {
            $this->currentStep = 6;
        } else {
            $this->currentStep = 7;
        }
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['new_logo', 'new_banner'])) {
            return;
        }
        $this->autoSave();
    }

    public function updatedUsePrimaryForWhatsapp($value)
    {
        if ($value) {
            $this->whatsapp_number = $this->contact;
            $this->autoSave();
        }
    }

    public function updatedContact($value)
    {
        if ($this->use_primary_for_whatsapp) {
            $this->whatsapp_number = $value;
        }
        $this->autoSave();
    }

    public function updatedState($value)
    {
        $this->lga = '';
        $this->service_coverage = [];
        $this->autoSave();
    }

    public function updatedLga($value)
    {
        if (!empty($value) && !in_array($value, $this->service_coverage)) {
            $this->service_coverage[] = $value;
        }
        $this->autoSave();
    }

    public function updatedNewLogo()
    {
        $this->validate(['new_logo' => 'image|max:2048']);
        $user = Auth::user();
        $store = Store::where('user_id', $user->id)->first() ?? new Store(['user_id' => $user->id]);
        $store->logo_path = $this->new_logo->store('store-logos', 'public');
        $store->save();
        
        $this->logo_path = $store->logo_path;
        $this->profile_completion = $store->profile_completion;
        $this->new_logo = null;
        session()->flash('draft_saved', 'Logo updated and saved!');
    }

    public function updatedNewBanner()
    {
        $this->validate(['new_banner' => 'image|max:4096']);
        $user = Auth::user();
        $store = Store::where('user_id', $user->id)->first() ?? new Store(['user_id' => $user->id]);
        $store->banner_path = $this->new_banner->store('store-banners', 'public');
        $store->save();
        
        $this->banner_path = $store->banner_path;
        $this->profile_completion = $store->profile_completion;
        $this->new_banner = null;
        session()->flash('draft_saved', 'Banner updated and saved!');
    }

    public function autoSave()
    {
        $user = Auth::user();
        $store = Store::where('user_id', $user->id)->first();
        if (!$store) {
            $store = new Store();
            $store->user_id = $user->id;
            $store->status = 'pending';
        }

        $store->name = $this->name;
        $store->contact = $this->contact;
        $store->secondary_phone = $this->secondary_phone;
        $store->whatsapp_number = $this->use_primary_for_whatsapp ? $this->contact : $this->whatsapp_number;
        $store->email = $this->email;
        $store->logo_path = $this->logo_path;
        $store->banner_path = $this->banner_path;
        $store->preferred_contact_method = $this->preferred_contact_method;
        $store->state = $this->state;
        $store->lga = $this->lga;
        $store->city = $this->city;
        $store->street_address = $this->street_address;
        $store->gps_coordinates = $this->gps_coordinates;
        
        $store->business_types = $this->business_types;
        $store->specializations = $this->specializations;
        $store->operating_hours = [
            'days' => $this->operating_days,
            'open' => $this->open_time,
            'close' => $this->close_time,
        ];
        $store->operating_flags = [
            'emergency_service' => $this->emergency_service,
            'home_service' => $this->home_service,
            'walk_in' => $this->walk_in,
            'quotes_accepted' => $this->quotes_accepted,
        ];
        
        $store->about_business = $this->about_business;
        $store->bio = $this->about_business ?: ($store->bio ?? '');
        $store->mission = $this->mission;
        $store->experience_years = $this->experience_years;
        $store->service_radius = $this->service_radius;
        
        // Ensure primary LGA is always present in coverage and never empty
        $coverage = $this->service_coverage;
        if (!empty($this->lga) && !in_array($this->lga, $coverage)) {
            $coverage[] = $this->lga;
        }
        $this->service_coverage = array_values(array_unique($coverage));
        $store->service_coverage = $this->service_coverage;

        if (empty($store->slug) && !empty($this->name)) {
            $store->slug = \Illuminate\Support\Str::slug($this->name);
        }

        // Auto-activate or transition status based on completion in autoSave
        $profileService = new \App\Services\BusinessProfileService();
        $completionScore = $profileService->calculateCompletion($store);
        
        if ($completionScore >= 100 && $store->status === 'pending') {
            $store->status = 'active';
        } elseif ($completionScore < 100 && $store->status === 'active') {
            $store->status = 'pending';
        }

        $store->save();
        $this->profile_completion = $store->profile_completion;

        session()->flash('draft_saved', 'Draft auto-saved at ' . now()->format('H:i:s'));
    }

    public function getLgaList()
    {
        if (empty($this->state)) {
            return [];
        }
        return config("locations.states.{$this->state}") ?? [];
    }

    public function getNextRecommendation()
    {
        if (empty($this->logo_path)) {
            return ['action' => 'Upload your Business Logo', 'points' => '+10%', 'step' => 1];
        }
        if (empty($this->business_types)) {
            return ['action' => 'Select your Business Type', 'points' => '+5%', 'step' => 1];
        }
        if (empty($this->contact)) {
            return ['action' => 'Add your Primary Phone Number', 'points' => '+10%', 'step' => 2];
        }
        if (empty($this->preferred_contact_method)) {
            return ['action' => 'Set your Preferred Contact Method', 'points' => '+5%', 'step' => 2];
        }
        if (empty($this->state)) {
            return ['action' => 'Set your Business State', 'points' => '+10%', 'step' => 3];
        }
        if (empty($this->lga)) {
            return ['action' => 'Set your Business LGA', 'points' => '+5%', 'step' => 3];
        }
        if (empty($this->operating_days)) {
            return ['action' => 'Set your Operating Days & Hours', 'points' => '+5%', 'step' => 4];
        }
        if (empty($this->service_radius)) {
            return ['action' => 'Select your Service Radius', 'points' => '+5%', 'step' => 4];
        }
        if (empty($this->service_coverage)) {
            return ['action' => 'Define your Service Coverage Areas', 'points' => '+10%', 'step' => 5];
        }
        if (empty($this->about_business)) {
            return ['action' => 'Write your Business Story / About', 'points' => '+5%', 'step' => 6];
        }
        if ($this->experience_years === null) {
            return ['action' => 'Specify your Years of Experience', 'points' => '+5%', 'step' => 6];
        }
        return null;
    }

    public function selectStep($step)
    {
        $this->currentStep = $step;
    }

    public function nextStep()
    {
        if ($this->currentStep < 7) {
            $this->currentStep++;
        }
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }
}; ?>

<div class="w-full max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 dark:text-zinc-50 tracking-tight">Business Profile Settings</h1>
            <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-1">Configure your corporate identity, operational parameters, and progressive trust roadmap.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                Active Profile
            </span>
        </div>
    </div>

    <!-- 1. Progress Dashboard Card (Visual Anchor) -->
    <div class="mb-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 shadow-sm relative overflow-hidden transition-all duration-150">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 items-center">
            <div class="sm:col-span-1 border-r border-zinc-100 dark:border-zinc-800 pr-4 flex flex-col gap-2">
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-widest leading-none">Profile Score</span>
                <span class="text-3xl font-black text-teal-600 dark:text-teal-400 tracking-tight leading-none mt-1">{{ $profile_completion }}%</span>
                <span class="text-xs text-zinc-400 leading-none">Completed</span>
            </div>
            
            <div class="sm:col-span-2 flex flex-col gap-2">
                <div class="flex justify-between items-center text-xs font-bold text-zinc-500">
                    <span class="uppercase tracking-wider">🟢 Level 1 — Business Activated</span>
                    @if (session()->has('draft_saved'))
                        <span class="text-emerald-600 dark:text-emerald-400 flex items-center gap-1 font-bold animate-pulse text-xxs">
                            ✓ {{ session('draft_saved') }}
                        </span>
                    @endif
                </div>
                
                <div class="w-full bg-zinc-150 dark:bg-zinc-800 h-2.5 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-500 via-emerald-500 to-sky-600 h-full rounded-full transition-all duration-300 ease-out" style="width: {{ $profile_completion }}%"></div>
                </div>

                @php
                    $recommendation = $this->getNextRecommendation();
                @endphp
                @if($recommendation)
                    <div class="text-xs text-zinc-500 leading-normal">
                        Next recommended step: 
                        <button wire:click="selectStep({{ $recommendation['step'] }})" class="font-bold text-teal-600 dark:text-teal-400 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
                            {{ $recommendation['action'] }} ({{ $recommendation['points'] }})
                        </button>
                    </div>
                @else
                    <div class="text-xs text-emerald-650 dark:text-emerald-400 font-bold leading-normal flex items-center gap-1">
                        ✓ Profile is 100% complete! Fully verified for discovery.
                    </div>
                @endif
            </div>

            <div class="sm:col-span-1 border-l border-zinc-100 dark:border-zinc-800 pl-6 flex flex-col gap-2">
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-widest leading-none">Time Remaining</span>
                <span class="text-base font-extrabold text-zinc-900 dark:text-white mt-1 leading-none">
                    @if($profile_completion < 50)
                        &lt; 3 minutes
                    @elseif($profile_completion < 80)
                        &lt; 2 minutes
                    @elseif($profile_completion < 100)
                        &lt; 1 minute
                    @else
                        0 minutes
                    @endif
                </span>
                <span class="text-xxs text-zinc-400 leading-none mt-1">To reach 100%</span>
            </div>
        </div>
    </div>

    <!-- 2. Onboarding Wizard Form System Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start mb-24">
        
        <!-- Left Steps Navigation (Desktop only) -->
        <div class="hidden lg:flex flex-col gap-2.5 lg:col-span-1">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-3.5 shadow-sm">
                <nav class="flex flex-col gap-1">
                    @foreach([
                        1 => ['title' => 'Core Identity', 'desc' => 'Logo, Cover, Specs'],
                        2 => ['title' => 'Contact Details', 'desc' => 'Phone, WhatsApp, Email'],
                        3 => ['title' => 'Location Details', 'desc' => 'State, LGA, Address, GPS'],
                        4 => ['title' => 'Operations', 'desc' => 'Hours, Radius, Features'],
                        5 => ['title' => 'Service Coverage', 'desc' => 'Coverage map list'],
                        6 => ['title' => 'Business Story', 'desc' => 'Mission, Experience'],
                        7 => ['title' => 'Trust Overview', 'desc' => 'Trust unlocks roadmap'],
                    ] as $stepNum => $stepData)
                        <button wire:click="selectStep({{ $stepNum }})" 
                            class="w-full text-left px-3.5 py-3 rounded-lg transition-all duration-150 flex items-center gap-3 border {{ $currentStep === $stepNum ? 'bg-teal-50 border-teal-200 text-teal-800 dark:bg-teal-900/10 dark:border-teal-500/20 dark:text-teal-400 font-bold' : 'border-transparent text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800/50 dark:hover:text-white' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <div class="h-6 w-6 rounded-full flex items-center justify-center text-xs {{ $currentStep === $stepNum ? 'bg-teal-600 text-white font-bold' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500' }}">
                                {{ $stepNum }}
                            </div>
                            <div>
                                <div class="text-xs sm:text-sm font-semibold leading-none">{{ $stepData['title'] }}</div>
                                <div class="text-[10px] sm:text-xs text-zinc-400 mt-1 font-normal leading-none">{{ $stepData['desc'] }}</div>
                            </div>
                        </button>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Right Content Wizard Panel -->
        <div class="col-span-1 lg:col-span-3 flex flex-col gap-6">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm overflow-hidden transition-all duration-150">
                
                <!-- Wizard View Step Content -->
                <div class="p-5 sm:p-6">
                    @if($currentStep === 1)
                        <!-- Step 1: Core Identity -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Business Identity</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Manage your public brand identity, category and service classifications.</p>
                            </div>

                            <!-- Read-only Category Information -->
                            <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-850 bg-zinc-50/50 dark:bg-zinc-900/30 flex items-center justify-between">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] sm:text-xs font-bold text-zinc-400 uppercase tracking-wider">Business Category</span>
                                    @php
                                        $storeInstance = \App\Models\Store::where('user_id', Auth::id())->first();
                                        $catName = $storeInstance && $storeInstance->category ? $storeInstance->category->name : 'Solar Retail & Installation';
                                    @endphp
                                    <span class="text-zinc-905 dark:text-white font-extrabold text-sm sm:text-base">{{ $catName }}</span>
                                </div>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-500/10">
                                    ✓ Managed by SahelEnergy
                                </span>
                            </div>

                            <!-- Logo & Cover Photo Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-2">
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Business Logo</label>
                                    <div class="flex items-center gap-4">
                                        <div class="h-16 w-16 rounded-xl bg-zinc-100 dark:bg-zinc-800 overflow-hidden flex-shrink-0 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                                            @if ($new_logo)
                                                <img src="{{ $new_logo->temporaryUrl() }}" class="h-full w-full object-cover animate-fade">
                                            @elseif($logo_path)
                                                <img src="{{ Storage::url($logo_path) }}" class="h-full w-full object-cover">
                                            @else
                                                <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" wire:model="new_logo" accept="image/png, image/jpeg" class="block w-full text-xs sm:text-sm text-zinc-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border file:border-zinc-300 dark:file:border-zinc-700 file:text-xs file:font-semibold file:bg-zinc-50 file:text-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-300 hover:file:bg-zinc-100">
                                            @error('new_logo') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Business Cover Photo</label>
                                    <div class="flex items-center gap-4">
                                        <div class="h-16 w-28 rounded-xl bg-zinc-100 dark:bg-zinc-800 overflow-hidden flex-shrink-0 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                                            @if ($new_banner)
                                                <img src="{{ $new_banner->temporaryUrl() }}" class="h-full w-full object-cover animate-fade">
                                            @elseif($banner_path)
                                                <img src="{{ Storage::url($banner_path) }}" class="h-full w-full object-cover">
                                            @else
                                                <span class="text-zinc-400 text-xs font-semibold">No Cover</span>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" wire:model="new_banner" accept="image/png, image/jpeg" class="block w-full text-xs sm:text-sm text-zinc-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border file:border-zinc-300 dark:file:border-zinc-700 file:text-xs file:font-semibold file:bg-zinc-50 file:text-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-300 hover:file:bg-zinc-100">
                                            @error('new_banner') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Basic details in Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Business Name</label>
                                    <input type="text" wire:model.blur="name" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                    @error('name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <span class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Category Meta</span>
                                    <span class="text-xs text-zinc-400 bg-zinc-50 dark:bg-zinc-900/30 border dark:border-zinc-800 px-3.5 py-3 rounded-lg block font-mono">Unified under Business Workspace context</span>
                                </div>
                            </div>

                            <!-- Business Types -->
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2.5">Business Type (Select all that apply)</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach(['Retail Shop', 'Installer', 'Distributor', 'Manufacturer', 'Service Provider'] as $bType)
                                        <label class="flex items-center gap-3 text-xs sm:text-sm text-zinc-750 dark:text-zinc-355 cursor-pointer p-3 rounded-lg border dark:border-zinc-800 bg-zinc-50/20 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/40 transition duration-150 select-none">
                                            <input type="checkbox" wire:model="business_types" value="{{ $bType }}" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4 w-4 transition duration-150">
                                            <span>{{ $bType }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Specializations -->
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-2.5">Specializations (Select all that apply)</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach(['Solar Installation', 'Battery Sales', 'Inverter Repair', 'Solar Water Pumps', 'Electrical Wiring', 'Maintenance', 'Energy Consultation'] as $spec)
                                        <label class="flex items-center gap-3 text-xs sm:text-sm text-zinc-750 dark:text-zinc-355 cursor-pointer p-3 rounded-lg border dark:border-zinc-800 bg-zinc-50/20 hover:bg-zinc-50/50 dark:hover:bg-zinc-850/40 transition duration-150 select-none">
                                            <input type="checkbox" wire:model="specializations" value="{{ $spec }}" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4 w-4 transition duration-150">
                                            <span>{{ $spec }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    @elseif($currentStep === 2)
                        <!-- Step 2: Contact Details -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Contact Details</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Determine how customers and administrative partners reach your operations.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Primary Phone Number (Required)</label>
                                    <input type="text" wire:model.blur="contact" placeholder="e.g. 08031234567" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                    @error('contact') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Email Address</label>
                                    <input type="email" wire:model.blur="email" placeholder="e.g. info@business.com" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                    @error('email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- WhatsApp Sync Section -->
                            <div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/30 dark:bg-zinc-950/10 flex flex-col gap-4">
                                <label class="flex items-center gap-3 text-xs sm:text-sm text-zinc-800 dark:text-zinc-200 font-bold cursor-pointer select-none">
                                    <input type="checkbox" wire:model="use_primary_for_whatsapp" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                    <span>Use Primary Phone as WhatsApp number</span>
                                </label>

                                @if(!$use_primary_for_whatsapp)
                                    <div class="transition-all duration-150">
                                        <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">WhatsApp Number</label>
                                        <input type="text" wire:model.blur="whatsapp_number" placeholder="e.g. 08031234567" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        @error('whatsapp_number') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                @else
                                    <div class="text-xs text-emerald-650 dark:text-emerald-400 font-bold flex items-center gap-1.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        WhatsApp synchronization is active ({{ $contact ?: 'No phone provided yet' }}).
                                    </div>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Secondary Phone (Optional)</label>
                                    <input type="text" wire:model.blur="secondary_phone" placeholder="e.g. 08031234567" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Preferred Contact Method</label>
                                    <select wire:model.blur="preferred_contact_method" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        <option value="phone">Phone Call</option>
                                        <option value="whatsapp">WhatsApp Direct Chat</option>
                                        <option value="email">Email Contact</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    @elseif($currentStep === 3)
                        <!-- Step 3: Location Details (Single Source of Truth) -->
                        <div class="flex flex-col gap-5" 
                            x-data="{ 
                                state: @entangle('state'), 
                                lga: @entangle('lga'), 
                                lgas: {{ json_encode($locationData) }} 
                            }">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Location Details</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Specify your operating office and physical coordinates for discovery mapping.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">State (Zamfara or Sokoto)</label>
                                    <!-- Instant client-side state mapping dropdown -->
                                    <select x-model="state" 
                                        x-on:change="lga = ''; $wire.set('state', state); $wire.set('lga', ''); $wire.autoSave();"
                                        class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        <option value="">Select State</option>
                                        <option value="Zamfara">Zamfara</option>
                                        <option value="Sokoto">Sokoto</option>
                                    </select>
                                    @error('state') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">LGA (Local Government Area)</label>
                                    <!-- Instant client-side LGA dropdown -->
                                    <select x-model="lga"
                                        x-on:change="$wire.set('lga', lga); $wire.updatedLga(lga);"
                                        :disabled="!state"
                                        class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150 disabled:opacity-40 disabled:bg-zinc-50 dark:disabled:bg-zinc-900/50">
                                        <option value="">Select LGA</option>
                                        <template x-for="item in (lgas[state] || [])" :key="item">
                                            <option :value="item" x-text="item" :selected="lga === item"></option>
                                        </template>
                                    </select>
                                    @error('lga') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Town/District (Optional)</label>
                                    <input type="text" wire:model.blur="city" placeholder="e.g. Central District" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">GPS Coordinates (Optional)</label>
                                    <div class="flex gap-2">
                                        <input type="text" wire:model.blur="gps_coordinates" placeholder="e.g. 12.1234, 6.1234" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        <button type="button" 
                                            onclick="navigator.geolocation.getCurrentPosition(
                                                (pos) = class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"> {
                                                    @this.set('gps_coordinates', pos.coords.latitude.toFixed(6) + ', ' + pos.coords.longitude.toFixed(6));
                                                    document.getElementById('gps_notice').innerText = 'Location loaded!';
                                                    @this.autoSave();
                                                },
                                                (err) => {
                                                    document.getElementById('gps_notice').innerText = 'Location unavailable. You can continue without GPS.';
                                                }
                                            )"
                                            class="flex-shrink-0 flex items-center gap-2 px-3.5 rounded-lg text-xs font-bold bg-zinc-105 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 transition-all border dark:border-zinc-700 h-11 leading-none shadow-sm">
                                            📍 Geolocate
                                        </button>
                                    </div>
                                    <span id="gps_notice" class="text-xs text-amber-600 dark:text-amber-400 mt-1.5 block"></span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Street Address</label>
                                <textarea wire:model.blur="street_address" rows="3" placeholder="e.g. Suite 12, Energy Plaza, Gusau Road" class="block w-full p-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150"></textarea>
                            </div>
                        </div>

                    @elseif($currentStep === 4)
                        <!-- Step 4: Business Operations -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Business Operations</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Determine your operational hours, availability and logistics features.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Trade Mode</label>
                                    <select wire:model.blur="trade_mode" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        <option value="products">Products Only</option>
                                        <option value="services">Services Only</option>
                                        <option value="both">Both Products & Services</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Service Radius</label>
                                    <select wire:model.blur="service_radius" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                        <option value="">Select Radius</option>
                                        <option value="lga">Serve only my Local Government Area</option>
                                        <option value="nearby">Nearby Local Governments</option>
                                        <option value="state">Anywhere in my State</option>
                                        <option value="multiple">Multiple States</option>
                                        <option value="nationwide">Nationwide</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Operating Hours -->
                            <div class="bg-zinc-50 dark:bg-zinc-800/40 p-5 rounded-xl border border-zinc-200 dark:border-zinc-800">
                                <h3 class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white mb-3 uppercase tracking-wider">Operating Days & Time</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[11px] sm:text-xs font-bold text-zinc-550 uppercase tracking-wider mb-2.5">Days of Week</label>
                                        <div class="grid grid-cols-4 gap-2">
                                            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                                                <label class="flex items-center gap-2 text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 cursor-pointer select-none">
                                                    <input type="checkbox" wire:model="operating_days" value="{{ $day }}" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                                    <span>{{ $day }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="flex gap-3 items-center">
                                        <div class="flex-1">
                                            <label class="block text-[11px] sm:text-xs font-bold text-zinc-550 uppercase tracking-wider mb-1.5">Open Time</label>
                                            <input type="time" wire:model="open_time" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 sm:text-sm transition-colors duration-150">
                                        </div>
                                        <span class="text-zinc-400 mt-5">—</span>
                                        <div class="flex-1">
                                            <label class="block text-[11px] sm:text-xs font-bold text-zinc-550 uppercase tracking-wider mb-1.5">Close Time</label>
                                            <input type="time" wire:model="close_time" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 sm:text-sm transition-colors duration-150">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Operating Flags -->
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-3">Operational Features</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <label class="flex items-center gap-4 text-xs sm:text-sm text-zinc-705 dark:text-zinc-295 cursor-pointer p-4 rounded-xl border dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30 select-none">
                                        <input type="checkbox" wire:model="emergency_service" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                        <div>
                                            <div class="font-bold text-sm">Emergency Service</div>
                                            <div class="text-xs text-zinc-400 mt-1">Available for urgent repairs off-hours</div>
                                        </div>
                                    </label>

                                    <label class="flex items-center gap-4 text-xs sm:text-sm text-zinc-705 dark:text-zinc-295 cursor-pointer p-4 rounded-xl border dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30 select-none">
                                        <input type="checkbox" wire:model="home_service" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                        <div>
                                            <div class="font-bold text-sm">Home Installation</div>
                                            <div class="text-xs text-zinc-400 mt-1">We travel to install systems at customer sites</div>
                                        </div>
                                    </label>

                                    <label class="flex items-center gap-4 text-xs sm:text-sm text-zinc-705 dark:text-zinc-295 cursor-pointer p-4 rounded-xl border dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30 select-none">
                                        <input type="checkbox" wire:model="walk_in" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                        <div>
                                            <div class="font-bold text-sm">Walk-in Customers</div>
                                            <div class="text-xs text-zinc-400 mt-1">Physical shop/office welcoming visitors</div>
                                        </div>
                                    </label>

                                    <label class="flex items-center gap-4 text-xs sm:text-sm text-zinc-705 dark:text-zinc-295 cursor-pointer p-4 rounded-xl border dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30 select-none">
                                        <input type="checkbox" wire:model="quotes_accepted" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                        <div>
                                            <div class="font-bold text-sm">Quote Requests Accepted</div>
                                            <div class="text-xs text-zinc-400 mt-1">Accept quote requests via SahelEnergy Hub</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                    @elseif($currentStep === 5)
                        <!-- Step 5: Service Coverage Areas -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Service Coverage Areas</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Select LGA sub-districts where your team offers shipping or installations.</p>
                            </div>

                            @if(empty($state) || empty($lga))
                                <div class="p-4 rounded-lg bg-amber-50 text-amber-800 dark:bg-amber-950/20 dark:text-amber-400 text-xs sm:text-sm border border-amber-200/50 dark:border-amber-500/10">
                                    Please select your Business State and LGA in **Step 3: Location Details** to configure your service coverage map.
                                </div>
                            @else
                                <div class="flex flex-col gap-4">
                                    @php
                                        $allLgas = $this->getLgaList();
                                        $primaryLga = $this->lga;
                                    @endphp

                                    <!-- Primary Business LGA -->
                                    <div class="p-4 rounded-xl border border-teal-200 dark:border-teal-800/40 bg-teal-50/10 flex items-center justify-between">
                                        <label class="flex items-center gap-3 text-xs sm:text-sm text-zinc-800 dark:text-zinc-200 font-bold opacity-80 select-none">
                                            <input type="checkbox" checked disabled class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-700 dark:bg-zinc-800 opacity-60 h-4.5 w-4.5">
                                            <span>{{ $primaryLga }}</span>
                                        </label>
                                        <span class="text-xs text-teal-600 dark:text-teal-400 font-bold tracking-wider uppercase">Default Service Area</span>
                                    </div>

                                    <!-- Additional Coverage Grid -->
                                    <div class="border-t border-zinc-100 dark:border-zinc-850 pt-4">
                                        <h4 class="text-xs sm:text-sm font-bold text-zinc-400 uppercase tracking-wider mb-3">Additional Service Coverage in {{ $state }}</h4>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                            @foreach($allLgas as $area)
                                                @if($area !== $primaryLga)
                                                    <label class="flex items-center gap-3 text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 cursor-pointer p-3 rounded-lg border dark:border-zinc-800 bg-zinc-50/20 hover:bg-zinc-50 dark:hover:bg-zinc-850/30 transition duration-150 select-none">
                                                        <input type="checkbox" wire:model="service_coverage" value="{{ $area }}" class="rounded border-zinc-300 text-teal-600 focus:ring-teal-500 dark:border-zinc-750 dark:bg-zinc-800 h-4.5 w-4.5 transition duration-150">
                                                        <span>{{ $area }}</span>
                                                    </label>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    @elseif($currentStep === 6)
                        <!-- Step 6: Business Story -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Business Story</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Write a descriptive bio explaining your experience and company mission.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Years of Experience</label>
                                    <input type="number" min="0" wire:model.blur="experience_years" placeholder="e.g. 5" class="block w-full h-11 px-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">About Business (Overview)</label>
                                <textarea wire:model.blur="about_business" rows="4" placeholder="Describe what makes your business unique..." class="block w-full p-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider mb-1.5">Mission & Vision</label>
                                <textarea wire:model.blur="mission" rows="3" placeholder="Explain your core mission..." class="block w-full p-3.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 sm:text-sm transition-colors duration-150"></textarea>
                            </div>
                        </div>

                    @elseif($currentStep === 7)
                        <!-- Step 7: Trust Overview & Educational Roadmap -->
                        <div class="flex flex-col gap-5">
                            <div class="pb-3 border-b border-zinc-100 dark:border-zinc-800/60 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white uppercase tracking-wider">Trust Overview</h3>
                                <p class="text-xs sm:text-sm text-zinc-500 mt-1">Understand progressive trust unlock paths on SahelEnergy.</p>
                            </div>

                            <div class="p-5 rounded-xl bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200 dark:border-zinc-800 flex flex-col gap-5">
                                <div class="flex flex-col gap-6 relative pl-4 border-l border-zinc-200 dark:border-zinc-800/80">
                                    <!-- Level 1 -->
                                    <div class="relative">
                                        <span class="absolute -left-[22px] top-0.5 h-3.5 w-3.5 rounded-full bg-emerald-500 border-2 border-white dark:border-zinc-900 shadow-sm animate-pulse"></span>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400 leading-none flex items-center gap-1.5">
                                                🟢 Level 1 — Business Activated
                                                <span class="text-[10px] bg-emerald-500/10 px-2 py-0.5 rounded text-emerald-500 font-bold border border-emerald-500/20">Active</span>
                                            </h4>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 leading-normal">Status: Active. You can list products & services, manage orders, and receive direct customer quote requests.</p>
                                        </div>
                                    </div>

                                    <!-- Level 2 -->
                                    <div class="relative">
                                        @if($profile_completion >= 100 && !empty($contact))
                                            <span class="absolute -left-[22px] top-0.5 h-3.5 w-3.5 rounded-full bg-emerald-500 border-2 border-white dark:border-zinc-900 shadow-sm"></span>
                                            <div>
                                                <h4 class="text-sm font-extrabold text-emerald-600 dark:text-emerald-400 leading-none flex items-center gap-1.5">
                                                    🟢 Level 2 — Identity Verified
                                                    <span class="text-[10px] bg-emerald-500/10 px-2 py-0.5 rounded text-emerald-500 font-bold border border-emerald-500/20">Qualifies</span>
                                                </h4>
                                        @else
                                            <span class="absolute -left-[22px] top-0.5 h-3.5 w-3.5 rounded-full bg-zinc-300 dark:bg-zinc-700 border-2 border-white dark:border-zinc-900 shadow-sm"></span>
                                            <div>
                                                <h4 class="text-sm font-extrabold text-zinc-500 dark:text-zinc-400 leading-none flex items-center gap-1.5">
                                                    🔒 Level 2 — Identity Verified
                                                    <span class="text-[10px] bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-450 font-bold border dark:border-zinc-700">Locked</span>
                                                </h4>
                                        @endif
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 leading-normal">Requires 100% profile completion score & primary phone verification. Unlocks: **Trusted Badge**, **Higher placement in search results**, and **Priority quote visibility**.</p>
                                        </div>
                                    </div>

                                    <!-- Level 3 -->
                                    <div class="relative">
                                        <span class="absolute -left-[22px] top-0.5 h-3.5 w-3.5 rounded-full bg-zinc-300 dark:bg-zinc-700 border-2 border-white dark:border-zinc-900 shadow-sm"></span>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-zinc-500 dark:text-zinc-400 leading-none flex items-center gap-1.5">
                                                🔒 Level 3 — Location Verified
                                                <span class="text-[10px] bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-455 font-bold border dark:border-zinc-700">Locked</span>
                                            </h4>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 leading-normal">Requires a local representative site verification visit. Unlocks: **Premium verified badge**, **Escrow checkout eligibility**, and **Direct buyer checkout**.</p>
                                        </div>
                                    </div>

                                    <!-- Level 4 -->
                                    <div class="relative">
                                        <span class="absolute -left-[22px] top-0.5 h-3.5 w-3.5 rounded-full bg-zinc-300 dark:bg-zinc-700 border-2 border-white dark:border-zinc-900 shadow-sm"></span>
                                        <div>
                                            <h4 class="text-sm font-extrabold text-zinc-500 dark:text-zinc-400 leading-none flex items-center gap-1.5">
                                                🔒 Level 4 — Verified Business
                                                <span class="text-[10px] bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-455 font-bold border dark:border-zinc-700">Locked</span>
                                            </h4>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 leading-normal">Requires CAC corporate document uploads. Unlocks: **Verified Business Status**, **Institutional tender bidding**, and **Corporate bulk quote matching**.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 3. Sticky Action Navigation Bar (Phase 9) -->
                <div class="sticky bottom-0 z-50 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-md border-t border-zinc-200 dark:border-zinc-800/80 px-6 py-4 flex justify-between items-center shadow-md transition duration-150">
                    <button type="button" 
                        wire:click="prevStep" 
                        @if($currentStep === 1) disabled @endif
                        class="rounded-lg border border-zinc-300 dark:border-zinc-700 px-4.5 py-2.5 text-xs sm:text-sm font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 disabled:opacity-45 disabled:cursor-not-allowed transition-all duration-150 h-11 flex items-center justify-center leading-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        ← Previous
                    </button>
                    
                    @if($currentStep < 7)
                        <button type="button" 
                            wire:click="nextStep" 
                            class="rounded-lg bg-teal-600 hover:bg-teal-500 text-white px-5 py-2.5 text-xs sm:text-sm font-bold shadow-sm transition-all duration-150 h-11 flex items-center justify-center leading-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            Continue →
                        </button>
                    @else
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-zinc-500 font-semibold hidden sm:inline">All drafts auto-saved.</span>
                            <a href="{{ route('dashboard') }}" class="rounded-lg bg-sky-600 hover:bg-sky-500 text-white px-6 py-2.5 text-xs sm:text-sm font-bold shadow-sm transition-all duration-150 h-11 flex items-center justify-center leading-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" wire:navigate>
                                Return to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
