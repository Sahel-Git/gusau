<?php

use App\Models\Listing;
use App\Actions\CreateOrder;
use Illuminate\Validation\ValidationException;
use function Livewire\Volt\{state, mount, layout};

layout('user.layouts.app');

state([
    'listing', 
    'vendorListings',
    'relatedListings', 
    'reviews',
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
    
    // Prepare reviews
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
        
        // In a real app, redirect to a checkout/payment gateway here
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

<div class="min-h-screen bg-zinc-50 dark:bg-zinc-950 pt-32 pb-12">
    <div class="max-w-7xl mx-auto px-6">
        
        {{-- Breadcrumbs --}}
        <div class="mb-8 flex items-center text-sm font-medium text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
            <svg class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ $listing->isProduct() ? route('products.index') : route('services.index') }}" class="hover:text-indigo-600">
                {{ $listing->isProduct() ? 'Products' : 'Services' }}
            </a>
            <svg class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-zinc-900 dark:text-white truncate">{{ $listing->title }}</span>
        </div>

        @if (session()->has('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                {{ session('success') }}
            </div>
        @endif
        
        @if (session()->has('error'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-red-800 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20">
                {{ session('error') }}
            </div>
        @endif

        @if($listing->isService())
            {{-- ENTIRE SERVICE LAYOUT (Professional Engineering Workflow) --}}
            <div class="max-w-4xl mx-auto space-y-16 pb-24">
                
                {{-- 1. Service Overview & Header --}}
                <div class="text-center space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 text-xs font-black uppercase tracking-widest">
                        {{ $listing->category->name }}
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-zinc-900 dark:text-white tracking-tight leading-tight">
                        {{ $listing->title }}
                    </h1>
                    <div class="flex justify-center">
                        <a href="{{ route('store.show', $listing->store->slug) }}" class="inline-flex items-center gap-3 group bg-white dark:bg-zinc-900 px-6 py-3 rounded-full border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md transition-all">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center font-black text-indigo-600 dark:text-indigo-400">
                                {{ substr($listing->store->name, 0, 1) }}
                            </div>
                            <div class="text-left">
                                <div class="font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600 transition-colors">{{ $listing->store->name }}</div>
                                <div class="flex items-center gap-1 text-[10px] text-zinc-500 font-bold">
                                    <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    {{ $listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5 }} ({{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }} Reviews)
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 2. Service Highlights --}}
                <div class="prose prose-zinc dark:prose-invert max-w-none text-lg text-zinc-600 dark:text-zinc-400 leading-relaxed text-center">
                    {{ $listing->description }}
                </div>

                {{-- Grid for Pricing & Logistics --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- 3. Pricing Model --}}
                    <div class="bg-zinc-50 dark:bg-zinc-900/50 p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 flex flex-col justify-center items-center text-center">
                        <div class="text-xs font-black text-zinc-400 uppercase tracking-widest mb-2">{{ $listing->technical_specifications['pricing_model'] ?? 'Fixed Price' }}</div>
                        <div class="text-4xl font-black text-indigo-600 dark:text-indigo-400">₦{{ number_format($listing->price, 0) }}</div>
                    </div>

                    {{-- 4 & 5. Coverage & Response --}}
                    <div class="bg-zinc-50 dark:bg-zinc-900/50 p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 space-y-6">
                        @php
                            $indicators = $listing->getServiceTrustIndicators();
                            $notes = $listing->technical_specifications['customer_notes'] ?? null;
                            $warranty = $listing->technical_specifications['workmanship_warranty'] ?? null;
                            $duration = $listing->technical_specifications['project_duration'] ?? null;
                        @endphp
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Coverage Area</div>
                            <div class="text-lg font-bold text-zinc-900 dark:text-white">{{ $indicators['coverage'] }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Response Time</div>
                            <div class="text-lg font-bold text-emerald-600 dark:text-emerald-400">{{ $indicators['response_time'] }}</div>
                        </div>
                    </div>
                </div>

                {{-- Trust & Engineering Details --}}
                <div class="bg-white dark:bg-zinc-900 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
                    <div class="p-8 border-b border-zinc-100 dark:border-zinc-800/50 grid grid-cols-2 md:grid-cols-3 gap-8">
                        {{-- 6. Project Duration --}}
                        @if($duration)
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Project Duration</div>
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $duration }}</div>
                        </div>
                        @endif
                        
                        {{-- 7. Experience Level --}}
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Experience Level</div>
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $indicators['experience'] }}</div>
                        </div>

                        {{-- 8. Workmanship Warranty --}}
                        @if($warranty)
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Workmanship Warranty</div>
                            <div class="font-bold text-zinc-900 dark:text-white">{{ $warranty }}</div>
                        </div>
                        @endif
                    </div>

                    {{-- 9. Customer Preparation --}}
                    @if($notes)
                    <div class="p-8 bg-indigo-50/50 dark:bg-indigo-900/10">
                        <h4 class="text-sm font-black text-indigo-700 dark:text-indigo-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Customer Preparation
                        </h4>
                        <p class="text-zinc-700 dark:text-zinc-300 leading-relaxed">{{ $notes }}</p>
                    </div>
                    @endif
                </div>

                {{-- 10. Video Demonstration --}}
                @if($listing->video_url)
                <div class="space-y-6">
                    <h3 class="text-2xl font-black text-zinc-900 dark:text-white">Service Demonstration</h3>
                    <div class="aspect-video bg-zinc-100 dark:bg-zinc-900 rounded-[2.5rem] overflow-hidden border border-zinc-200 dark:border-zinc-800 flex items-center justify-center">
                        <a href="{{ $listing->video_url }}" target="_blank" class="group flex flex-col items-center gap-4 hover:scale-105 transition-transform">
                            <div class="w-20 h-20 bg-red-600 rounded-full flex items-center justify-center text-white shadow-xl shadow-red-600/30 group-hover:bg-red-700">
                                <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                            <span class="font-bold text-zinc-900 dark:text-white">Watch Video</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- 11. Gallery --}}
                @if(!empty($listing->images))
                <div class="space-y-6">
                    <h3 class="text-2xl font-black text-zinc-900 dark:text-white">Project Gallery</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($listing->images as $img)
                            <div class="aspect-square bg-zinc-100 dark:bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
                                <img src="{{ Storage::url($img) }}" alt="Gallery Image" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                {{-- Testimonials --}}
                @if($reviews && $reviews->isNotEmpty())
                <div class="space-y-6">
                    <h3 class="text-2xl font-black text-zinc-900 dark:text-white">Testimonials</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($reviews as $review)
                            <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 font-bold border border-indigo-100 dark:border-indigo-800">
                                        {{ substr($review->user->name ?? 'User', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $review->user->name ?? 'Anonymous' }}</div>
                                        <div class="flex items-center gap-2">
                                            <div class="flex text-amber-400">
                                                @for($r = 0; $r < $review->rating; $r++)
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                            <span class="text-[10px] text-zinc-400 font-bold">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-zinc-600 dark:text-zinc-400 italic">"{{ $review->comment }}"</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                {{-- 12. Book Service CTA (Sticky Mobile Footer) --}}
                <div class="fixed bottom-0 left-0 right-0 p-4 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md border-t border-zinc-200 dark:border-zinc-800 z-50 md:sticky md:bottom-6 md:mt-12 md:bg-transparent md:backdrop-blur-none md:border-none md:p-0 md:flex md:justify-center">
                    @php
                        $pricingModel = $listing->technical_specifications['pricing_model'] ?? 'Fixed Price';
                        $primaryCtaText = 'Book Service';
                        if ($pricingModel === 'Starting From' || $pricingModel === 'Quote Required') {
                            $primaryCtaText = 'Request Quote';
                        } elseif ($pricingModel === 'Inspection Required') {
                            $primaryCtaText = 'Schedule Inspection';
                        }
                    @endphp
                    <button wire:click="$set('showBookingModal', true)" class="w-full md:w-auto md:px-16 h-16 rounded-[2rem] bg-indigo-600 text-white font-black text-lg shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 hover:scale-105 transition-all active:scale-95">
                        {{ $primaryCtaText }}
                    </button>
                </div>
            </div>

        @else
            {{-- PRODUCT LAYOUT --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                {{-- Image Gallery --}}
                <div class="flex flex-col gap-6">
                    <div class="aspect-square bg-white dark:bg-zinc-900 rounded-[2.5rem] overflow-hidden shadow-sm border border-zinc-200 dark:border-zinc-800 relative group">
                        <img 
                            id="main-product-image"
                            src="{{ !empty($listing->images) ? Storage::url($listing->images[0]) : asset('fallback.png') }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                    </div>
                    
                    @if(count($listing->images ?? []) > 1)
                    <div class="flex gap-4 overflow-x-auto pb-2 no-scrollbar">
                        @foreach($listing->images ?? [] as $img)
                            <button onclick="changeImage('{{ Storage::url($img) }}')" class="flex-none w-24 aspect-square rounded-2xl overflow-hidden border-2 border-transparent hover:border-indigo-600 transition-all focus:border-indigo-600 outline-none">
                                <img src="{{ Storage::url($img) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                    @endif
                    
                    <script>
                    function changeImage(src) {
                        const mainImg = document.getElementById('main-product-image');
                        mainImg.style.opacity = '0';
                        setTimeout(() => {
                            mainImg.src = src;
                            mainImg.style.opacity = '1';
                        }, 200);
                    }
                    </script>

                    @if($listing->video_url)
                        <div class="mt-4 p-4 rounded-3xl bg-zinc-100 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800">
                            <h4 class="text-xs font-black text-zinc-900 dark:text-zinc-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                Project Video
                            </h4>
                            <a href="{{ $listing->video_url }}" target="_blank" class="block w-full py-3 text-center rounded-xl bg-white dark:bg-zinc-800 text-sm font-bold text-zinc-900 dark:text-white shadow-sm border border-zinc-200 dark:border-zinc-700 hover:border-red-500 dark:hover:border-red-500 hover:text-red-600 transition-colors">
                                Watch Video
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Details & Checkout --}}
                <div class="flex flex-col">
                    <div class="mb-8 flex items-center justify-between">
                        <a href="{{ route('store.show', $listing->store->slug) }}" class="flex items-center gap-3 group">
                            <div class="h-12 w-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center font-black text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800 shadow-sm transition-all group-hover:scale-110">
                                {{ substr($listing->store->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-black text-zinc-900 dark:text-white group-hover:text-indigo-600 transition-colors">{{ $listing->store->name }}</h3>
                                <div class="flex items-center gap-1.5 text-xs font-bold text-zinc-400">
                                    <span class="flex text-amber-400">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </span>
                                    <span>{{ $listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5 }} ({{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }} Reviews)</span>
                                </div>
                            </div>
                        </a>
                        
                        <div class="flex flex-wrap gap-2 justify-end">
                            @if($listing->isVerified())
                                <span class="px-3 py-1.5 rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 text-[10px] font-black uppercase tracking-widest border border-blue-200 dark:border-blue-800">Verified Expert</span>
                            @endif
                            @if($listing->condition)
                                <span class="px-3 py-1.5 rounded-xl bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 text-[10px] font-black uppercase tracking-widest border border-indigo-200 dark:border-indigo-800">{{ $listing->condition }}</span>
                            @endif
                            @if($listing->warranty && $listing->warranty !== 'No Warranty')
                                <span class="px-3 py-1.5 rounded-xl bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 text-[10px] font-black uppercase tracking-widest border border-zinc-200 dark:border-zinc-700">{{ $listing->warranty }}</span>
                            @endif
                        </div>
                    </div>

                    <h1 class="text-4xl lg:text-5xl font-black text-zinc-900 dark:text-white tracking-tight leading-tight mb-6">
                        {{ $listing->title }}
                    </h1>

                    <div class="flex items-center gap-6 mb-10 pb-10 border-b border-zinc-200 dark:border-zinc-800">
                        <div>
                            <div class="text-[10px] font-black text-zinc-400 uppercase tracking-[0.2em] mb-1">Price</div>
                            <div class="text-4xl font-black text-zinc-900 dark:text-white tracking-tighter">
                                ₦{{ number_format($listing->price, 0) }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-12">
                        <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-4">Description</h3>
                        <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed text-base">
                            {{ $listing->description }}
                        </p>
                    </div>

                    @php
                        $groupedSpecs = $listing->displaySpecifications();
                    @endphp

                    @if(!empty($groupedSpecs))
                        <div class="mb-12 border-t border-zinc-200 dark:border-zinc-800 pt-8">
                            <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-6">Technical Specifications</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach($groupedSpecs as $sectionTitle => $fields)
                                    <div class="bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl p-6 border border-zinc-200 dark:border-zinc-800">
                                        <h4 class="text-sm font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest mb-4">{{ $sectionTitle }}</h4>
                                        <div class="space-y-3">
                                            @foreach($fields as $label => $value)
                                                <div class="flex justify-between items-center py-2 border-b border-zinc-200/50 dark:border-zinc-800/50 text-sm">
                                                    <span class="text-zinc-500 dark:text-zinc-400 font-medium">{{ $label }}</span>
                                                    <span class="text-zinc-900 dark:text-white font-bold">{{ $value }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Action Area for Products --}}
                    <div class="flex flex-col sm:flex-row gap-4">
                        @if($listing->stock === null || $listing->stock === 0)
                            <div class="flex-1 text-center py-5 bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 font-black rounded-2xl uppercase tracking-widest">
                                Out of Stock
                            </div>
                        @else
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                                <button type="submit" class="w-full h-16 rounded-[1.5rem] bg-indigo-600 text-white font-black text-lg shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-95">
                                    Add to Cart
                                </button>
                            </form>
                        @endif

                        <button class="w-16 h-16 rounded-[1.5rem] bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center text-zinc-600 dark:text-zinc-400 hover:text-indigo-600 transition-all shadow-sm active:scale-95" title="Chat with Provider">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Product Reviews --}}
            @if($reviews && $reviews->isNotEmpty())
                <div class="mt-24 pt-24 border-t border-zinc-200 dark:border-zinc-800">
                    <h2 class="text-3xl font-black text-zinc-900 dark:text-white mb-8 flex items-center gap-3">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        Testimonials
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($reviews as $review)
                            <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 font-bold border border-indigo-100 dark:border-indigo-800">
                                        {{ substr($review->user->name ?? 'User', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-zinc-900 dark:text-white">{{ $review->user->name ?? 'Anonymous' }}</div>
                                        <div class="flex items-center gap-2">
                                            <div class="flex text-amber-400">
                                                @for($r = 0; $r < $review->rating; $r++)
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                            <span class="text-[10px] text-zinc-400 font-bold">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-zinc-600 dark:text-zinc-400 italic">"{{ $review->comment }}"</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

        {{-- Vendor Offerings --}}
        @if($vendorListings->count() > 0)
            <div class="mt-24 pt-24 border-t border-zinc-200 dark:border-zinc-800">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-zinc-900 dark:text-white">More from {{ $listing->store->name }}</h2>
                        <p class="text-zinc-500 mt-1">Discover other offerings from this provider</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($vendorListings as $item)
                        @if($item->isProduct())
                            @include('user.partials.product-card', ['product' => $item])
                        @else
                            <x-service-card :listing="$item" />
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Related Items --}}
        @if($relatedListings->count() > 0)
            <div class="mt-24 pt-24 border-t border-zinc-200 dark:border-zinc-800">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-zinc-900 dark:text-white">Related {{ $listing->isProduct() ? 'Products' : 'Services' }}</h2>
                        <p class="text-zinc-500 mt-1">Discover more from this category</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($relatedListings as $item)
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

    {{-- Booking Modal --}}
    @if($showBookingModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-zinc-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('showBookingModal', false)"></div>
                
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <div class="relative inline-block align-bottom bg-white dark:bg-zinc-900 rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-zinc-200 dark:border-zinc-800">
                    <div class="px-8 pt-8 pb-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-black text-zinc-900 dark:text-white leading-tight">Schedule Service</h3>
                            <button wire:click="$set('showBookingModal', false)" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition-colors">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Select Date</label>
                                <input type="date" wire:model="bookingDate" min="{{ date('Y-m-d') }}" class="w-full h-14 rounded-2xl bg-zinc-100 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 text-zinc-900 dark:text-white font-bold">
                                @error('bookingDate') <p class="mt-2 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Preferred Time (Optional)</label>
                                <input type="time" wire:model="bookingTime" class="w-full h-14 rounded-2xl bg-zinc-100 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 text-zinc-900 dark:text-white font-bold">
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Special Notes for Provider</label>
                                <textarea wire:model="bookingNotes" rows="3" placeholder="Explain your specific requirements..." class="w-full rounded-2xl bg-zinc-100 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 text-zinc-900 dark:text-white font-bold p-4"></textarea>
                            </div>

                            <div class="p-6 rounded-3xl bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800/50">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-bold text-zinc-600 dark:text-zinc-400">Service Price</span>
                                    <span class="text-lg font-black text-indigo-600 dark:text-indigo-400">₦{{ number_format($listing->price, 0) }}</span>
                                </div>
                                <p class="text-[10px] font-bold text-zinc-400 leading-relaxed uppercase tracking-tight">Payment will be held in escrow until you confirm the service is completed to your satisfaction.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-8 pb-8 flex flex-col gap-3">
                        <button wire:click="bookService" wire:loading.attr="disabled" class="w-full h-16 rounded-2xl bg-indigo-600 text-white font-black text-lg shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-95 disabled:opacity-50">
                            Confirm Booking
                        </button>
                        <p class="text-center text-[10px] font-bold text-zinc-400 uppercase tracking-widest">No charge until provider confirms</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
