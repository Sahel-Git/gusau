<?php

use App\Models\Listing;
use App\Actions\CreateOrder;
use Illuminate\Validation\ValidationException;
use function Livewire\Volt\{state, mount, layout};

layout('user.layouts.app');

// OPT-3 (Sprint 8.5-G): ratingAvg and reviewCount are pre-computed in mount()
// using the same aggregate queries that the dynamic_rating_avg /
// dynamic_reviews_count accessors would fire on every blade access.
// Pre-computing here reduces 2 redundant re-queries per page load to 0.
// IMPORTANT: these aggregate over ALL visible reviews (not the loaded 10-review
// preview collection) so business semantics are preserved exactly.
state([
    'listing', 
    'vendorListings',
    'relatedListings', 
    'reviews',
    'ratingAvg'   => null,
    'reviewCount'  => 0,
    'quantity' => 1, 
    'processing' => false,
    'showBookingModal' => false,
    'bookingDate' => '',
    'bookingTime' => '',
    'bookingNotes' => '',
]);

mount(function (Listing $listing) {
    // Only approved listings from active stores should be viewable publicly
    if ($listing->status !== 'approved' || !$listing->store->isActive()) {
        $canView = auth()->check() && (auth()->user()->store && auth()->user()->store->id === $listing->store_id);
        if (!$canView) {
            abort(404);
        }
    }

    // Track recently viewed
    if (auth()->check()) {
        \App\Models\RecentlyViewedListing::updateOrCreate(
            ['user_id' => auth()->id(), 'listing_id' => $listing->id],
            ['viewed_at' => now(), 'session_id' => session()->getId()]
        );
    } else {
        \App\Models\RecentlyViewedListing::updateOrCreate(
            ['session_id' => session()->getId(), 'listing_id' => $listing->id, 'user_id' => null],
            ['viewed_at' => now()]
        );
    }

    $this->listing = $listing->load(['store', 'category']);
    
    // OPT-3: Pre-compute rating aggregates across ALL visible reviews once.
    // Stored as state so the blade @php block can use them without re-querying.
    // The aggregate queries run here replace the two dynamic accessor queries
    // that previously fired lazily during blade rendering.
    $this->ratingAvg  = $listing->reviews()->where('is_visible', true)->avg('rating') ?: $listing->rating_avg ?: null;
    $this->reviewCount = $listing->reviews()->where('is_visible', true)->count() ?: $listing->reviews_count ?: 0;

    // Prepare reviews (latest 10 for display only — NOT used for aggregate calculation)
    $this->reviews = $listing->reviews()
        ->where('is_visible', true)
        ->with('user')
        ->latest()
        ->take(10)
        ->get();

    $this->vendorListings = \App\Models\Listing::publiclyVisible()
        ->where('store_id', $listing->store_id)
        ->where('id', '!=', $listing->id)
        ->with(['store', 'category'])
        ->latest()
        ->take(4)
        ->get();

    $this->relatedListings = \App\Models\Listing::publiclyVisible()
        ->where('category_id', $listing->category_id)
        ->where('id', '!=', $listing->id)
        ->whereNotIn('id', $this->vendorListings->pluck('id'))
        ->where('type', $listing->type)
        ->with(['store', 'category'])
        ->take(4)
        ->get();
});

$checkout = function (CreateOrder $createOrder) {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Prevent vendors from buying their own items
    if (auth()->user()->store && auth()->user()->store->id === $this->listing->store_id) {
        session()->flash('error', 'You cannot purchase your own items.');
        return;
    }

    $this->validate([
        'quantity' => 'required|integer|min:1' . ($this->listing->type === 'product' ? '|max:' . $this->listing->stock : ''),
    ]);

    $this->processing = true;

    try {
        $order = $createOrder->execute(auth()->user(), $this->listing->id, $this->quantity);
        session()->flash('success', 'Order #' . $order->id . ' placed successfully!');
        
        $this->redirect(route('dashboard'));
    } catch (ValidationException $e) {
        $this->setErrorBag($e->validator->getMessageBag());
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }

    $this->processing = false;
};

$bookService = function (\App\Actions\CreateServiceBooking $createBooking) {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->store && auth()->user()->store->id === $this->listing->store_id) {
        session()->flash('error', 'You cannot book your own service.');
        return;
    }

    $this->validate([
        'bookingDate' => 'required|date|after_or_equal:today',
        'bookingTime' => 'nullable',
        'bookingNotes' => 'nullable|max:500',
    ]);

    $this->processing = true;

    try {
        $booking = $createBooking->execute(
            auth()->user(), 
            $this->listing->id, 
            $this->bookingDate, 
            $this->bookingTime, 
            $this->bookingNotes
        );

        session()->flash('success', 'Booking request sent for ' . $this->bookingDate . '!');
        $this->showBookingModal = false;
        $this->redirect(route('dashboard'));
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }

    $this->processing = false;
};

?>

@php
    /* ─── Shared Computed Variables ─── */
    $storeLogoUrl = get_image_url($listing->store->logo_path ?? null, 'store');
    $tsState      = app(\App\Services\BusinessTrustService::class)->getTrustState($listing->store);
    $activeBadges = $tsState['active_badges'] ?? [];
    // OPT-3: Use pre-computed state values instead of calling lazy accessors.
    // dynamic_rating_avg / dynamic_reviews_count each fired a fresh DB query;
    // these state values were computed once in mount() with identical semantics.
    $ratingAvg   = $this->ratingAvg;
    $reviewCount = $this->reviewCount;
    
    $isProduct    = $listing->isProduct();

    /* ─── Video Thumbnail Helper ─── */
    $videoUrl   = $listing->video_url ?? null;
    $videoThumb = null;
    if ($videoUrl) {
        // YouTube: extract real thumbnail
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $m)) {
            $videoThumb = "https://img.youtube.com/vi/{$m[1]}/maxresdefault.jpg";
        }
        // Vimeo: use oEmbed-style thumbnail placeholder (avoids API call)
        elseif (preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $m)) {
            $videoThumb = "https://vumbnail.com/{$m[1]}.jpg";
        }
        // Facebook / Instagram / TikTok / any other URL:
        // Use first listing image as the thumbnail so the Hero Video block still renders
        else {
            $firstImage = $listing->images[0] ?? null;
            $videoThumb = $firstImage
                ? \Illuminate\Support\Facades\Storage::url($firstImage)
                : null;
            // Last resort: use a branded SVG data-URI so the hero never goes blank
            if (!$videoThumb) {
                $videoThumb = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1280" height="720" viewBox="0 0 1280 720"><rect width="1280" height="720" fill="%230284c7"/><text x="640" y="360" text-anchor="middle" fill="white" font-size="48" font-family="sans-serif">Watch Video</text></svg>';
            }
        }
    }


    /* ─── CTA Text ─── */
    $pricingModel   = $listing->technical_specifications['pricing_model'] ?? 'Fixed Price';
    $primaryCtaText = $isProduct ? 'Secure this Product' : 'Request Quote';
    if (!$isProduct && $pricingModel === 'Inspection Required') {
        $primaryCtaText = 'Schedule Inspection';
    }

    /* ─── Specifications ─── */
    $resolvedSpecs = $listing->resolvedSpecifications();
    $groupedSpecs  = $resolvedSpecs->groupBy('group');

    /* ─── RIGHT SIDEBAR (Shared Desktop & Mobile) ─── */
    ob_start();
@endphp

<div class="flex flex-col gap-6 w-full">
    {{-- Card 1: Business Identity --}}
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6">
        <div class="flex items-center gap-4 mb-5">
            @if($storeLogoUrl)
                <img src="{{ $storeLogoUrl }}" class="w-14 h-14 rounded-full object-cover border border-zinc-100 dark:border-zinc-800 shadow-sm" alt="{{ $listing->store->name }}">
            @else
                <div class="w-14 h-14 rounded-full bg-sky-600 flex items-center justify-center font-black text-white text-xl shadow-sm">
                    {{ substr($listing->store->name, 0, 1) }}
                </div>
            @endif
            <div>
                <h3 class="font-black text-zinc-900 dark:text-white text-lg flex items-center gap-1.5">
                    {{ $listing->store->name }}
                    <svg class="w-4 h-4 text-sky-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                </h3>
                @if($listing->store->city)
                    <div class="text-sm text-zinc-500 flex items-center gap-1 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $listing->store->city }}, {{ $listing->store->state ?? 'Nigeria' }}
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($activeBadges as $badgeInfo)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 dark:bg-emerald-900/20 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ $badgeInfo['badge'] }}
                </span>
            @endforeach
        </div>

        {{-- Real Stats Grid — only real database values, graceful empty states --}}
        <div class="grid {{ $listing->store->experience_years ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 border-t border-b border-zinc-100 dark:border-zinc-800 py-4 mb-4">
            {{-- Rating: real value or honest empty state --}}
            <div class="text-center">
                @if($ratingAvg)
                    <div class="flex items-center justify-center gap-1 text-amber-500 font-black mb-0.5 text-lg">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        {{ $ratingAvg }}
                    </div>
                    <div class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">({{ $reviewCount }} reviews)</div>
                @else
                    <div class="text-sm font-bold text-zinc-400 mb-0.5">—</div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">No ratings yet</div>
                @endif
            </div>

            {{-- Years of experience: only shown when the store has the field populated --}}
            @if($listing->store->experience_years)
                <div class="text-center border-l border-zinc-100 dark:border-zinc-800">
                    <div class="flex items-center justify-center gap-1 text-zinc-900 dark:text-white font-black mb-0.5 text-lg">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        {{ $listing->store->experience_years }}
                    </div>
                    <div class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Yrs Experience</div>
                </div>
            @endif
        </div>

        <a href="{{ route('store.show', $listing->store->slug) }}" class="flex items-center justify-between text-sm font-bold text-sky-600 hover:text-sky-700 transition-colors">
            View Store Profile
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    {{-- Card 2: Price & Actions --}}
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6">
        <div class="flex items-start justify-between mb-2">
            <div class="text-xs font-black text-zinc-400 uppercase tracking-widest">{{ $isProduct ? 'Product Price' : 'Service Price' }}</div>
            @if($listing->stock === null || $listing->stock > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest border border-emerald-100 dark:border-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Available
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-[10px] font-black uppercase tracking-widest border border-red-100 dark:border-red-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Out of Stock
                </span>
            @endif
        </div>
        
        <div class="text-4xl font-black text-zinc-900 dark:text-white tracking-tighter mb-1">₦{{ number_format($listing->price, 0) }}</div>
        @if(!$isProduct)
            <div class="text-xs font-bold text-zinc-500 mb-6 uppercase tracking-widest">Starting From</div>
        @else
            <div class="mb-6"></div>
        @endif

        <div class="space-y-3">
            @if($isProduct && ($listing->stock === 0))
                <div class="w-full py-4 text-center rounded-xl bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 font-black text-sm border border-red-100 dark:border-red-900/30">
                    Out of Stock
                </div>
            @else
                @if($isProduct)
                    <form action="{{ route('cart.add') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                        <button type="submit" class="w-full h-14 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-black text-base shadow-lg shadow-sky-600/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Secure this Product
                        </button>
                    </form>
                @else
                    <button wire:click="$set('showBookingModal', true)" class="w-full h-14 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-black text-base shadow-lg shadow-amber-500/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ $primaryCtaText }}
                    </button>
                @endif
            @endif
            
            <a href="{{ route('store.show', $listing->store->slug) }}" class="w-full h-12 rounded-xl border-2 border-zinc-200 dark:border-zinc-700 hover:border-amber-500 dark:hover:border-amber-500 hover:text-amber-600 dark:hover:text-amber-500 text-zinc-700 dark:text-zinc-300 font-bold text-sm transition-all active:scale-[0.98] flex items-center justify-center gap-2 bg-white dark:bg-zinc-900 {{ $isProduct ? 'text-amber-600' : '' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Talk to this Business
            </a>
            
            @if($isProduct)
                <button x-data @click.prevent="$dispatch('add-to-compare', { id: {{ $listing->id }} })" class="w-full h-12 rounded-xl border-2 border-zinc-200 dark:border-zinc-700 hover:border-sky-600 text-zinc-700 dark:text-zinc-300 font-bold text-sm transition-all active:scale-[0.98] flex items-center justify-center gap-2 bg-white dark:bg-zinc-900 mt-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Compare Product
                </button>
            @endif
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-center gap-2 text-[10px] text-zinc-500 font-bold uppercase tracking-widest">
            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Protected by <span class="font-black text-zinc-900 dark:text-zinc-300">SahelEnergy Assurance</span>
        </div>
    </div>

    {{-- Card 3: Trust Strip --}}
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6">
        <h3 class="font-black text-zinc-900 dark:text-white mb-6 text-base">Why Choose This {{ $isProduct ? 'Product' : 'Service' }}</h3>
        <div class="space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 shrink-0 border border-emerald-100 dark:border-emerald-800/50">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-black text-zinc-900 dark:text-white">Secure Payment</div>
                    <div class="text-xs font-medium text-zinc-500 mt-1 leading-relaxed">Your payment is safe with SahelEnergy escrow system.</div>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-sky-50 dark:bg-sky-900/30 flex items-center justify-center text-sky-600 shrink-0 border border-sky-100 dark:border-sky-800/50">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-black text-zinc-900 dark:text-white">Verified Professional</div>
                    <div class="text-xs font-medium text-zinc-500 mt-1 leading-relaxed">Background-checked and verified engineering experts.</div>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 shrink-0 border border-amber-100 dark:border-amber-800/50">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-black text-zinc-900 dark:text-white">Energy Specialist</div>
                    <div class="text-xs font-medium text-zinc-500 mt-1 leading-relaxed">Specialized in reliable renewable energy solutions.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 4: Details at a glance (if any specs exist) --}}
    @if($groupedSpecs->isNotEmpty())
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6 hidden lg:block">
        <h3 class="font-black text-zinc-900 dark:text-white mb-4 text-base">{{ $isProduct ? 'Product Details' : 'Service Details' }}</h3>
        <div class="space-y-2">
            @php $count = 0; @endphp
            @foreach($groupedSpecs as $sectionTitle => $specs)
                @foreach($specs as $spec)
                    @if($count < 5)
                        <div class="flex justify-between items-center py-2.5 border-b border-zinc-100 dark:border-zinc-800 last:border-0">
                            <span class="text-xs font-bold text-zinc-500">{{ $spec['label'] }}</span>
                            <span class="text-xs font-black text-zinc-900 dark:text-white text-right max-w-[150px] truncate">{{ $spec['value'] }}</span>
                        </div>
                        @php $count++; @endphp
                    @endif
                @endforeach
            @endforeach
        </div>
    </div>
    @endif
</div>

@php 
    $sidebar = ob_get_clean(); 
@endphp

<div class="min-h-screen bg-zinc-50 dark:bg-zinc-950 listing-page-container">
<style>
    /* CRITICAL ISSUE 1 & 2: Hide global header, footer, and top padding on this specific page */
    header, footer, nav.navbar, .site-header, .site-footer { display: none !important; }
    body { padding-top: 0 !important; padding-bottom: 0 !important; background-color: #f4f4f5 !important; }
    
    /* Dedicated page container spacing */
    .listing-page-container { padding-top: 2rem; padding-bottom: 8rem; }
    
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    /* Accordion styles */
    details > summary { list-style: none; outline: none; }
    details > summary::-webkit-details-marker { display: none; }
    details[open] .acc-icon { transform: rotate(180deg); }
    
    /* Smooth image fade */
    #main-hero-img { transition: opacity 0.3s ease-in-out; }
    
    /* Desktop continuous narrative: disable accordion closing mechanics */
    @media (min-width: 1024px) {
        .desktop-always-open > summary { pointer-events: none; cursor: default; padding-bottom: 0 !important; border-bottom: none !important; }
        .desktop-always-open > summary .acc-icon { display: none; }
        .desktop-always-open { border: none !important; box-shadow: none !important; background: transparent !important; padding: 0 !important; }
        .desktop-always-open-content { padding: 0 !important; }
        
        .sticky-sidebar { position: sticky; top: 2rem; align-self: flex-start; }
    }
</style>
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        
        {{-- Breadcrumb Navigation (Top) --}}
        <nav class="mb-8 flex items-center text-xs font-black uppercase tracking-widest text-zinc-400 dark:text-zinc-500 flex-wrap gap-2">
            <a href="{{ route('home') }}" class="hover:text-sky-600 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ $isProduct ? route('products.index') : route('services.index') }}" class="hover:text-sky-600 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                {{ $isProduct ? 'Products' : 'Services' }}
            </a>
            @if($listing->category)
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-zinc-900 dark:text-zinc-300">{{ $listing->category->name }}</span>
            @endif
        </nav>

        {{-- Flash Messages --}}
        @if (session()->has('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 px-6 py-4 text-emerald-800 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-sm font-bold shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="mb-6 rounded-2xl bg-red-50 dark:bg-red-900/20 px-6 py-4 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800 text-sm font-bold shadow-sm">
                {{ session('error') }}
            </div>
        @endif
        
        {{-- ════════════════════════════════════════════════════════
             MAIN GRID: Unified Layout (Desktop: 2-Col, Mobile: 1-Col)
             ════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] xl:grid-cols-[1fr_420px] gap-8 xl:gap-12">
            
            {{-- ── LEFT COLUMN: Continuous Narrative ── --}}
            <div class="flex flex-col gap-6 lg:gap-10">
                
                {{-- 1. Hero Media: Video-First Architecture (services only) --}}
                @if(!$isProduct && $videoUrl && $videoThumb)
                    {{-- ── BLOCK 1: Video Hero (dominant, 16:9) ── --}}
                    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-md border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                        <a href="{{ $videoUrl }}" target="_blank" rel="noopener" class="block w-full relative group aspect-video bg-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                            {{-- Real YouTube / Vimeo thumbnail --}}
                            <img src="{{ $videoThumb }}"
                                 alt="Service video – {{ $listing->title }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">

                            {{-- Bottom gradient for depth --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>

                            {{-- Centered play button --}}
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-white/95 rounded-full flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-300 ring-4 ring-white/30">
                                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-zinc-900 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>


                            {{-- "Watch Video" label (bottom-left) --}}
                            <div class="absolute bottom-4 left-4 flex items-center gap-2 text-white text-xs font-black uppercase tracking-widest pointer-events-none">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                Watch Service Video
                            </div>
                        </a>
                    </div>

                    {{-- ── BLOCK 2: Image Gallery (below video, 30% visual weight) ── --}}
                    @if(!empty($listing->images))
                        <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                            {{-- Primary image viewer --}}
                            <div class="relative w-full bg-zinc-100 dark:bg-zinc-950" style="aspect-ratio: 16/7;">
                                <img id="main-hero-img"
                                     src="{{ Storage::url($listing->images[0]) }}"
                                     alt="{{ $listing->title }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>
                                <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-sm text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                                    {{ count($listing->images) }} Photos
                                </div>
                            </div>

                            {{-- Thumbnail strip --}}
                            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800 flex gap-3 overflow-x-auto no-scrollbar">
                                @foreach($listing->images as $i => $img)
                                    <button onclick="document.getElementById('main-hero-img').src='{{ Storage::url($img) }}'; document.querySelectorAll('.thumb-btn').forEach(b => b.classList.replace('border-sky-600','border-transparent')); this.classList.replace('border-transparent','border-sky-600');"
                                            class="thumb-btn flex-none w-20 h-16 sm:w-24 sm:h-20 rounded-xl overflow-hidden border-2 {{ $i === 0 ? 'border-sky-600' : 'border-transparent' }} hover:border-sky-400 transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                        <img src="{{ Storage::url($img) }}" loading="lazy" class="w-full h-full object-cover" alt="Gallery image {{ $i + 1 }}">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                @else
                    {{-- ── NO VIDEO: Original combined hero + gallery card ── --}}
                    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                        <div class="relative w-full aspect-video bg-zinc-100 dark:bg-zinc-950">
                            <img id="main-hero-img"
                                 src="{{ !empty($listing->images) ? Storage::url($listing->images[0]) : asset('fallback.png') }}"
                                 alt="{{ $listing->title }}"
                                 class="w-full h-full object-cover">
                        </div>

                        {{-- Thumbnail Strip --}}
                        @if(!empty($listing->images))
                            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800 flex gap-3 overflow-x-auto no-scrollbar">
                                @foreach($listing->images as $i => $img)
                                    <button onclick="document.getElementById('main-hero-img').src='{{ Storage::url($img) }}'; document.querySelectorAll('.thumb-btn').forEach(b => b.classList.replace('border-sky-600','border-transparent')); this.classList.replace('border-transparent','border-sky-600');"
                                            class="thumb-btn flex-none w-20 h-16 sm:w-24 sm:h-20 rounded-xl overflow-hidden border-2 {{ ($i === 0) ? 'border-sky-600' : 'border-transparent' }} hover:border-sky-400 transition-colors focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                        <img src="{{ Storage::url($img) }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Mobile only: Render Right Sidebar here, before content --}}
                <div class="lg:hidden">
                    {!! $sidebar !!}
                </div>

                {{-- 2. Title & Identity Summary (Desktop) / Title Only (Mobile) --}}
                <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                    <div class="inline-flex px-3 py-1 rounded-full bg-sky-50 dark:bg-sky-900/30 text-sky-700 dark:text-sky-400 text-[10px] font-black uppercase tracking-widest mb-5 border border-sky-100 dark:border-sky-800">
                        {{ $listing->category->name ?? ($isProduct ? 'Product' : 'Service') }}
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-zinc-900 dark:text-white leading-tight mb-5 tracking-tight">
                        {{ $listing->title }}
                    </h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-sm font-bold text-zinc-500 pb-6 border-b border-zinc-100 dark:border-zinc-800 mb-6">
                        @if($ratingAvg)
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-500">
                                    @for($i=1; $i<=5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= round($ratingAvg) ? 'text-amber-500' : 'text-zinc-200 dark:text-zinc-800' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-zinc-900 dark:text-white">{{ $ratingAvg }}</span>
                                <span class="text-zinc-400 font-medium">({{ $reviewCount }} reviews)</span>
                            </div>
                        @endif
                        @if($isProduct && $listing->condition)
                            <span class="text-zinc-300 dark:text-zinc-700">|</span>
                            <span class="text-zinc-700 dark:text-zinc-300 uppercase tracking-widest text-[10px]">{{ $listing->condition }}</span>
                        @endif
                    </div>

                    <div class="prose prose-zinc dark:prose-invert max-w-none text-zinc-600 dark:text-zinc-400 text-base leading-loose font-medium">
                        {{ $listing->description }}
                    </div>
                </div>

                {{-- 3. Specs / What's Included (Accordion on mobile, transparent block on desktop) --}}
                @if($groupedSpecs->isNotEmpty())
                    <details open class="desktop-always-open bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                        <summary class="flex items-center justify-between p-6 sm:p-8 cursor-pointer border-b border-zinc-100 dark:border-zinc-800">
                            <h2 class="text-xl font-black text-zinc-900 dark:text-white flex items-center gap-3">
                                <svg class="w-6 h-6 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                What's Included
                            </h2>
                            <svg class="w-5 h-5 text-zinc-400 acc-icon transition-transform duration-300 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="desktop-always-open-content p-6 sm:p-8 pt-6">
                            <div class="space-y-10">
                                @foreach($groupedSpecs as $sectionTitle => $specs)
                                    <div>
                                        <h3 class="text-xs font-black text-zinc-400 uppercase tracking-widest mb-5">{{ $sectionTitle }}</h3>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                            @foreach($specs as $spec)
                                                <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">{{ $spec['label'] }}</div>
                                                        <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $spec['value'] }} {{ $spec['unit'] ?? '' }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endif

                {{-- NEW: Service Specifications & Pricing Logistics (Services Only) --}}
                @if(!$isProduct)
                    @php
                        $techSpecs = $listing->technical_specifications ?? [];
                        $inspectionReq = $techSpecs['inspection_required'] ?? null;
                        $projectDuration = $techSpecs['project_duration'] ?? null;
                        $experienceLevel = $techSpecs['experience_level'] ?? null;
                        $warranty = $techSpecs['workmanship_warranty'] ?? null;
                        $customerNotes = $techSpecs['customer_notes'] ?? null;
                        
                        $pricingModel = $techSpecs['pricing_model'] ?? null;
                        $city = $listing->city ?? null;
                        $state = $listing->state ?? null;
                        $responseTime = $listing->response_time ?? null;
                        
                        $hasServiceSpecs = $inspectionReq || $projectDuration || $experienceLevel || $warranty || $customerNotes;
                        $hasPricingLogistics = $pricingModel || $city || $state || $responseTime;
                    @endphp

                    @if($hasServiceSpecs || $hasPricingLogistics)
                        <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8">
                            
                            @if($hasServiceSpecs)
                                <h2 class="text-xl font-black text-zinc-900 dark:text-white flex items-center gap-3 mb-6">
                                    <svg class="w-6 h-6 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    Service Specifications
                                </h2>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                                    @if($inspectionReq)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Inspection Required</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $inspectionReq }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($projectDuration)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Expected Duration</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $projectDuration }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($experienceLevel)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Experience Level</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $experienceLevel }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($warranty)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Warranty</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $warranty }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if($customerNotes)
                                    <div class="p-5 rounded-2xl bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800/50">
                                        <h4 class="text-xs font-black text-amber-700 dark:text-amber-500 uppercase tracking-widest mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Customer Preparation Notes
                                        </h4>
                                        <p class="text-sm font-medium text-amber-900 dark:text-amber-400">{{ $customerNotes }}</p>
                                    </div>
                                @endif
                            @endif

                            @if($hasPricingLogistics)
                                @if($hasServiceSpecs)
                                    <hr class="border-t border-zinc-100 dark:border-zinc-800 my-8">
                                @endif
                                <h2 class="text-xl font-black text-zinc-900 dark:text-white flex items-center gap-3 mb-6">
                                    <svg class="w-6 h-6 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Pricing & Logistics
                                </h2>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    @if($pricingModel)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Pricing Model</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $pricingModel }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($city)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">City</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $city }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($state)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">State</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $state }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($responseTime)
                                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-100 dark:border-zinc-800">
                                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <div>
                                                <div class="text-[11px] font-bold text-zinc-500 uppercase tracking-wider mb-0.5">Average Response Time</div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $responseTime }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                @endif

                {{-- 4. Reviews (Accordion on mobile) --}}
                @if($reviews && $reviews->isNotEmpty())
                    <details open class="desktop-always-open bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                        <summary class="flex items-center justify-between p-6 sm:p-8 cursor-pointer border-b border-zinc-100 dark:border-zinc-800">
                            <h2 class="text-xl font-black text-zinc-900 dark:text-white flex items-center gap-3">
                                <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                Customer Reviews ({{ $reviewCount }})
                            </h2>
                            <svg class="w-5 h-5 text-zinc-400 acc-icon transition-transform duration-300 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="desktop-always-open-content p-6 sm:p-8 pt-6">
                            <div class="space-y-6">
                                @foreach($reviews as $review)
                                    <div class="p-6 rounded-2xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800">
                                        <div class="flex items-center gap-4 mb-3">
                                            <div class="w-12 h-12 rounded-full bg-sky-100 dark:bg-sky-900/50 flex items-center justify-center text-sky-700 dark:text-sky-400 font-black text-lg border border-sky-200 dark:border-sky-800">
                                                {{ substr($review->user->name ?? 'U', 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-black text-zinc-900 dark:text-white">{{ $review->user->name ?? 'Anonymous' }}</div>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <div class="flex text-amber-500">
                                                        @for($r = 0; $r < $review->rating; $r++)
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                        @endfor
                                                    </div>
                                                    <span class="text-xs font-bold text-zinc-400">{{ $review->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400 italic font-medium pl-[4rem]">"{{ $review->comment }}"</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endif
                
                {{-- 5. Related Items (Desktop only here, hidden on mobile for later) --}}
                @if($relatedListings->count() > 0)
                    <div class="mt-10 lg:block hidden">
                        <h2 class="text-2xl font-black text-zinc-900 dark:text-white mb-6">Similar Offerings</h2>
                        <div class="grid grid-cols-2 gap-6">
                            @foreach($relatedListings->take(2) as $item)
                                @if($item->isProduct())
                                    @include('user.partials.product-card', ['product' => $item])
                                @else
                                    <x-service-card :listing="$item" />
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- ── RIGHT COLUMN: Sticky Sidebar ── --}}
            <div class="hidden lg:block sticky-sidebar">
                {!! $sidebar !!}
            </div>
            
        </div>
    </div>

    {{-- Mobile Sticky Bottom Action Bar --}}
    <div class="fixed bottom-0 left-0 right-0 p-4 pb-[calc(1rem+env(safe-area-inset-bottom))] bg-white/95 dark:bg-zinc-950/95 backdrop-blur-xl border-t border-zinc-200 dark:border-zinc-800 z-50 lg:hidden shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <div class="flex items-center justify-between gap-4 max-w-7xl mx-auto">
            @if($isProduct)
                @php
                    $stockText = 'In Stock';
                    $stockColor = 'text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800';
                    if ($listing->stock === 0) {
                        $stockText = 'Out of Stock';
                        $stockColor = 'text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800';
                    } elseif ($listing->stock !== null && $listing->stock > 0 && $listing->stock <= 5) {
                        $stockText = 'Limited Stock';
                        $stockColor = 'text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800';
                    }
                @endphp
                <div class="flex flex-col min-w-0 flex-1">
                    <div class="text-[10px] font-black {{ $stockColor }} px-2 py-0.5 rounded uppercase tracking-widest inline-block w-max mb-1">{{ $stockText }}</div>
                    <div class="text-lg font-black text-zinc-900 dark:text-white truncate">₦{{ number_format($listing->price, 0) }}</div>
                </div>
                <div class="flex-shrink-0 w-36 sm:w-48">
                    <form action="{{ route('cart.add') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                        <button type="submit" class="w-full h-12 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-black text-sm shadow-lg transition-all active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:outline-none disabled:opacity-50 disabled:cursor-not-allowed" {{ $listing->stock === 0 ? 'disabled' : '' }}>
                            Secure
                        </button>
                    </form>
                </div>
            @else
                <div class="flex flex-col min-w-0 flex-1">
                    @if(!empty($listing->store->availability_status))
                        @php
                            $statusColor = match($listing->store->availability_status) {
                                'available_now' => 'text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800',
                                'busy' => 'text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800',
                                'offline' => 'text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800',
                                default => 'text-zinc-700 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700',
                            };
                        @endphp
                        <div class="text-[10px] font-black {{ $statusColor }} px-2 py-0.5 rounded uppercase tracking-widest inline-block w-max mb-1">{{ ucwords(str_replace('_', ' ', $listing->store->availability_status)) }}</div>
                    @endif
                    <div class="text-lg font-black text-zinc-900 dark:text-white truncate">
                        @if($listing->price)
                            ₦{{ number_format($listing->price, 0) }}
                        @else
                            Request Quote
                        @endif
                    </div>
                </div>
                <div class="flex-shrink-0 w-36 sm:w-48">
                    <button wire:click="$set('showBookingModal', true)" class="w-full h-12 rounded-2xl bg-sky-600 hover:bg-sky-700 text-white font-black text-sm shadow-lg transition-all active:scale-[0.98] focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:outline-none">
                        {{ $primaryCtaText }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Booking Modal (Unchanged functionality, styling matched) --}}
    @if($showBookingModal)
        <div class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center px-4 py-6" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-zinc-900/80 backdrop-blur-sm" wire:click="$set('showBookingModal', false)"></div>
            <div class="relative w-full max-w-lg bg-white dark:bg-zinc-900 rounded-3xl shadow-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                <div class="flex items-center justify-between px-7 pt-7 pb-5 border-b border-zinc-100 dark:border-zinc-800">
                    <div>
                        <h3 class="text-xl font-black text-zinc-900 dark:text-white">Request Quote</h3>
                        <p class="text-xs font-bold text-zinc-500 mt-1 uppercase tracking-widest">{{ $listing->title }}</p>
                    </div>
                    <button wire:click="$set('showBookingModal', false)" class="w-10 h-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 hover:text-zinc-900 dark:hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="px-7 py-6 space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Preferred Date</label>
                        <input type="date" wire:model="bookingDate" min="{{ date('Y-m-d') }}" class="w-full h-14 rounded-2xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 focus:ring-2 focus:ring-sky-500 text-zinc-900 dark:text-white font-bold px-4">
                        @error('bookingDate') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Preferred Time <span class="text-zinc-300 font-normal">(Optional)</span></label>
                        <input type="time" wire:model="bookingTime" class="w-full h-14 rounded-2xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 focus:ring-2 focus:ring-sky-500 text-zinc-900 dark:text-white font-bold px-4">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Describe Your Needs</label>
                        <textarea wire:model="bookingNotes" rows="3" placeholder="e.g. 3-bedroom house, looking for 5kW solar system..." class="w-full rounded-2xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 focus:ring-2 focus:ring-sky-500 text-zinc-900 dark:text-white font-bold p-4 resize-none"></textarea>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-2xl bg-sky-50 dark:bg-sky-900/20 border border-sky-100 dark:border-sky-900/30">
                        <svg class="w-6 h-6 text-sky-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div>
                            <div class="text-sm font-black text-sky-900 dark:text-sky-200 mb-1">Starting from ₦{{ number_format($listing->price, 0) }}</div>
                            <p class="text-xs font-medium text-sky-700 dark:text-sky-400 leading-relaxed">Payment is held securely in escrow and only released to the professional after you confirm completion.</p>
                        </div>
                    </div>
                </div>

                <div class="px-7 pb-7 flex flex-col gap-3 border-t border-zinc-100 dark:border-zinc-800 pt-6">
                    <button wire:click="bookService" wire:loading.attr="disabled" class="w-full h-14 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-black text-base shadow-lg transition-all active:scale-[0.98] disabled:opacity-60 flex justify-center items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        <span wire:loading.remove>Confirm Quote Request</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Sending...
                        </span>
                    </button>
                    <p class="text-center text-[10px] font-black text-zinc-400 uppercase tracking-widest">No charge until professional accepts</p>
                </div>
            </div>
        </div>
    @endif
</div>
