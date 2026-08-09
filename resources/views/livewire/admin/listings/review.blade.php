<?php

use Livewire\Volt\Component;
use App\Models\Listing;
use Livewire\Attributes\Layout;

new #[Layout('admin.layouts.app')] class extends Component {
    public Listing $listing;

    public function mount(Listing $listing)
    {
        $this->listing = $listing->load(['store', 'category', 'vendor']);
    }

    public function approve()
    {
        $this->listing->update(['status' => 'approved']);
        
        \App\Services\AuditLogger::log('ListingApproved', "Listing:{$this->listing->id}");
        
        if ($this->listing->vendor) {
            $this->listing->vendor->notify(new \App\Notifications\VendorNotification([
                'title' => 'Listing Approved',
                'message' => "Your listing '{$this->listing->title}' has been approved and is now live.",
                'category' => 'marketplace',
                'priority' => 'high',
                'action_url' => route('listing.show', $this->listing->slug)
            ]));
        }

        session()->flash('success', 'Listing has been approved successfully.');
        $this->redirect(route('admin.approvals'));
    }

    public function requestChanges()
    {
        $this->listing->update(['status' => 'changes_requested']);
        
        \App\Services\AuditLogger::log('ListingChangesRequested', "Listing:{$this->listing->id}");

        if ($this->listing->vendor) {
            $this->listing->vendor->notify(new \App\Notifications\VendorNotification([
                'title' => 'Listing Needs Changes',
                'message' => "Your listing '{$this->listing->title}' requires changes before approval.",
                'category' => 'marketplace',
                'priority' => 'high'
            ]));
        }

        session()->flash('success', 'Changes requested. The vendor will be notified.');
        $this->redirect(route('admin.approvals'));
    }

    public function reject()
    {
        $this->listing->update(['status' => 'rejected']);
        
        \App\Services\AuditLogger::log('ListingRejected', "Listing:{$this->listing->id}");

        if ($this->listing->vendor) {
            $this->listing->vendor->notify(new \App\Notifications\VendorNotification([
                'title' => 'Listing Rejected',
                'message' => "Your listing '{$this->listing->title}' was rejected by moderation.",
                'category' => 'marketplace',
                'priority' => 'critical'
            ]));
        }

        session()->flash('success', 'Listing rejected.');
        $this->redirect(route('admin.approvals'));
    }
}; ?>

<div class="space-y-8 max-w-6xl mx-auto pb-12">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Admin Review Workspace</h1>
            <p class="text-sm text-zinc-500 mt-1">Moderation panel for listings pending approval.</p>
        </div>
        <a href="{{ route('admin.approvals') }}" class="text-sm font-medium text-zinc-600 hover:text-zinc-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            &larr; Back to Queue
        </a>
    </div>

    @if (session()->has('success'))
        <div class="p-4 bg-emerald-50 text-emerald-800 rounded-xl font-medium border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- SECTION A: Listing Overview --}}
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION A: Listing Overview</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing Title</div>
                <div class="font-semibold text-zinc-900">{{ $listing->title }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Vendor</div>
                <div class="font-semibold text-zinc-900">{{ $listing->vendor->name ?? 'Unknown' }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Store</div>
                <div class="font-semibold text-zinc-900">{{ $listing->store->name ?? 'Unknown' }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Category</div>
                <div class="font-semibold text-zinc-900">{{ $listing->category->name ?? 'None' }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing Type</div>
                <div class="font-semibold text-zinc-900 capitalize">{{ $listing->type }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Current Status</div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize
                    {{ $listing->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $listing->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $listing->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                    {{ $listing->status === 'changes_requested' ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $listing->status === 'draft' ? 'bg-zinc-100 text-zinc-800' : '' }}">
                    {{ str_replace('_', ' ', $listing->status) }}
                </span>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Submission Date</div>
                <div class="font-semibold text-zinc-900">{{ $listing->created_at->format('M d, Y H:i') }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing ID</div>
                <div class="font-mono text-sm text-zinc-700">#{{ $listing->id }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Images Count</div>
                <div class="font-semibold text-zinc-900">{{ is_array($listing->images) ? count($listing->images) : 0 }} Images</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Video Availability</div>
                <div class="font-semibold text-zinc-900">{{ $listing->video_url ? 'Available' : 'None' }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Specification Completion</div>
                <div class="font-semibold text-zinc-900">
                    {{ is_array($listing->technical_specifications) && count($listing->technical_specifications) > 0 ? count($listing->technical_specifications) . ' Traits' : 'None' }}
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION B: Commercial Information --}}
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION B: Commercial Information</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            @if ($listing->isProduct())
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Price</div>
                    <div class="font-bold text-emerald-600 text-lg">₦{{ number_format($listing->price, 2) }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Condition</div>
                    <div class="font-semibold text-zinc-900 capitalize">{{ str_replace('_', ' ', $listing->condition ?? 'N/A') }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Warranty</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->warranty ?? 'None' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Stock</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->stock ?? 0 }} Units</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Brand</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->brand ?? 'Unbranded' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Model</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->model ?? 'N/A' }}</div>
                </div>
            @else
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Pricing Model</div>
                    <div class="font-bold text-emerald-600 text-lg">₦{{ number_format($listing->price, 2) }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Project Duration</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->duration ?? 'Variable' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Response Time</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->response_time ?? 'Standard' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Coverage Area</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->coverage_area ?? 'Local' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Experience Level</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->experience_level ?? 'Professional' }}</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Workmanship Warranty</div>
                    <div class="font-semibold text-zinc-900">{{ $listing->workmanship_warranty ?? 'None' }}</div>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION C: Technical Specifications --}}
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION C: Technical Specifications</h2>
        </div>
        <div class="p-6">
            @if(is_array($listing->technical_specifications) && count($listing->technical_specifications) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-8">
                    @foreach($listing->technical_specifications as $key => $value)
                        <div class="flex flex-col border-b border-zinc-100 pb-2">
                            <span class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                            <span class="text-sm font-medium text-zinc-900">
                                @if(is_array($value))
                                    {{ implode(', ', $value) }}
                                @else
                                    {{ $value }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-4 bg-zinc-50 border border-dashed border-zinc-200 rounded-xl text-center">
                    <p class="text-sm text-zinc-500">No technical specifications provided.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION D: Service Scope (Only for Services) --}}
    @if ($listing->isService())
        <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
                <h2 class="text-lg font-bold text-zinc-900">SECTION D: Service Scope & Details</h2>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-zinc-700 text-sm">
                    {{-- Assuming description covers scope right now, but structuring it for future expansion per blueprint --}}
                    <div>
                        <h4 class="font-bold text-zinc-900 mb-2">Detailed Scope</h4>
                        {!! nl2br(e($listing->description)) !!}
                    </div>
                </div>
            </div>
        </section>
    @else
        {{-- SECTION D: Description (For Products) --}}
        <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
                <h2 class="text-lg font-bold text-zinc-900">SECTION D: Description</h2>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-zinc-700 text-sm">
                    {!! nl2br(e($listing->description)) !!}
                </div>
            </div>
        </section>
    @endif

    {{-- SECTION E: Gallery --}}
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION E: Gallery</h2>
        </div>
        <div class="p-6">
            @if(!empty($listing->images) && count($listing->images) > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                    @foreach($listing->images as $index => $img)
                        <div class="aspect-square bg-zinc-100 rounded-xl border border-zinc-200 overflow-hidden relative group">
                            <img src="{{ Storage::url($img) }}" class="w-full h-full object-cover">
                            @if($index === 0)
                                <div class="absolute top-2 left-2 bg-sky-600 text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-sm">Main</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-4 bg-zinc-50 border border-dashed border-zinc-200 rounded-xl text-center mb-6">
                    <p class="text-sm text-zinc-500">No images provided.</p>
                </div>
            @endif

            @if($listing->video_url)
                <div class="mt-4">
                    <h4 class="text-sm font-bold text-zinc-900 mb-2">Video Link</h4>
                    <a href="{{ $listing->video_url }}" target="_blank" class="text-sm text-sky-600 hover:underline flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>
                        {{ $listing->video_url }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION F: Vendor Information --}}
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION F: Vendor Information</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <div>
                <div class="text-xs text-zinc-500 mb-1">Store Name</div>
                <div class="font-semibold text-zinc-900">{{ $listing->store->name ?? 'Unknown' }}</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Verification Status</div>
                <div class="font-semibold {{ ($listing->store && $listing->store->is_verified) ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ ($listing->store && $listing->store->is_verified) ? 'Verified Vendor' : 'Unverified' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Marketplace Join Date</div>
                <div class="font-semibold text-zinc-900">
                    {{ $listing->vendor ? $listing->vendor->created_at->format('M Y') : 'Unknown' }}
                </div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Vendor Status</div>
                <div class="font-semibold text-zinc-900 capitalize">
                    {{ $listing->vendor ? $listing->vendor->status ?? 'Active' : 'Unknown' }}
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION G: Moderation Decision --}}
    <section class="bg-zinc-900 rounded-2xl shadow-sm overflow-hidden sticky bottom-6 z-10">
        <div class="p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-white">SECTION G: Moderation Decision</h2>
                <p class="text-sm text-zinc-400">Your actions will immediately affect marketplace visibility.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button wire:click="approve" wire:confirm="Are you sure you want to approve this listing? It will become visible to the public." class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-sm transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Approve
                </button>
                <button wire:click="requestChanges" class="px-5 py-2.5 bg-zinc-800 border border-amber-500/50 hover:bg-zinc-700 text-amber-400 font-bold rounded-xl text-sm transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Request Changes
                </button>
                <button wire:click="reject" wire:confirm="Are you sure you want to reject this listing?" class="px-5 py-2.5 bg-zinc-800 border border-red-500/50 hover:bg-zinc-700 text-red-400 font-bold rounded-xl text-sm transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Reject
                </button>
                <div class="w-px h-8 bg-zinc-700 mx-2 hidden sm:block"></div>
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-white text-zinc-900 hover:bg-zinc-100 font-bold rounded-xl text-sm transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Edit Listing
                </a>
                <a href="{{ route('admin.approvals') }}" class="px-5 py-2.5 bg-zinc-800 text-zinc-300 hover:bg-zinc-700 font-bold rounded-xl text-sm transition-colors shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Back to Queue
                </a>
            </div>
        </div>
    </section>
</div>
