<div class="group bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-zinc-300 dark:hover:border-zinc-700 overflow-hidden flex flex-col h-full transition-all duration-300 relative">
    
    <!-- Wishlist (Absolute Top Right) -->
    <button onclick="event.preventDefault(); this.classList.toggle('active'); this.querySelector('svg').setAttribute('fill', this.classList.contains('active') ? 'currentColor' : 'none'); this.style.color = this.classList.contains('active') ? '#ef4444' : '#71717a';" class="absolute top-3 right-3 w-8 h-8 bg-white/90 dark:bg-zinc-800/90 rounded-full flex items-center justify-center text-zinc-500 hover:text-red-500 shadow-sm z-10 transition-colors backdrop-blur-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
        <svg class="w-4 h-4 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
    </button>

    <a href="{{ route('listing.show', data_get($product, 'slug', 'mock-slug')) }}" class="flex flex-col flex-grow text-inherit decoration-transparent group-hover:decoration-transparent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 transition-all duration-300">
        
        <!-- Image & Stock Context -->
        <div class="relative h-48 w-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden shrink-0">
            <img src="{{ $product->primary_image_url ?? get_image_url(null) }}" alt="{{ data_get($product, 'title') }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out" onerror="this.src='{{ get_image_url(null) }}'; this.onerror=null;">
            
            <!-- Top Left Overlays -->
            <div class="absolute top-3 left-3 flex flex-col gap-1.5 items-start z-10">
                @if(!isset($product->stock))
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-500/90 text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">In Stock</span>
                @elseif($product->stock <= 0)
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-red-500/90 text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">Out of Stock</span>
                @elseif($product->stock <= 5)
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-500/90 text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">Limited Stock</span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-500/90 text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">In Stock</span>
                @endif
                
                @if(data_get($product, 'discount', null))
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-500/90 text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">{{ data_get($product, 'discount') }} OFF</span>
                @endif
            </div>
        </div>
        
        <div class="p-4 flex flex-col flex-grow">
            <!-- Business Identity (Who is selling? Can I trust them?) -->
            @if(data_get($product, 'store'))
                <div class="flex items-center gap-2 mb-3">
                    <div class="relative w-6 h-6 shrink-0 rounded-md overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700">
                        <img src="{{ data_get($product, 'store.logo_url') ?? get_image_url(data_get($product, 'store.logo_path'), 'store') }}" alt="{{ data_get($product, 'store.name') }}" loading="lazy" class="w-full h-full object-cover">
                    </div>
                    <div class="flex items-center gap-1 min-w-0">
                        <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300 truncate">{{ data_get($product, 'store.name', 'Sahel Mart') }}</span>
                        @if(data_get($product, 'store.is_verified', false) || (method_exists($product->store, 'isVerified') && $product->store->isVerified()))
                            <svg class="w-3.5 h-3.5 text-sky-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Core Offering (Product Name + Short Category) -->
            <div class="mb-1 text-[10px] font-black text-sky-600 dark:text-sky-400 uppercase tracking-widest">
                {{ data_get($product, 'category.name', 'Energy Product') }}
            </div>
            <h3 class="text-sm font-bold text-zinc-900 dark:text-white leading-snug line-clamp-2 mb-2 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                {{ data_get($product, 'title', data_get($product, 'name', 'Product Item')) }}
            </h3>

            <!-- Decision Data (Price) -->
            <div class="text-lg font-black text-zinc-900 dark:text-white mb-3 mt-auto">
                ₦{{ number_format((float) data_get($product, 'price', 0), 0) }}
            </div>

            <!-- Trust Summary (Rating + Badges + Location) -->
            <div class="mt-2 flex flex-col gap-2">
                <!-- Rating and Location Row -->
                <div class="flex items-center justify-between text-[11px] text-zinc-500 dark:text-zinc-400">
                    <div class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ number_format(data_get($product, 'rating_avg', 0), 1) }}</span>
                        <span>({{ data_get($product, 'reviews_count', 0) }})</span>
                    </div>
                    @if(data_get($product, 'store.city'))
                    <div class="flex items-center gap-1 truncate max-w-[50%]">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="truncate">{{ data_get($product, 'store.city') }}</span>
                    </div>
                    @endif
                </div>
                
                <!-- Business TrustService Badges -->
                @if(data_get($product, 'store'))
                    <div class="flex flex-wrap gap-1.5">
                        @php
                            $tsState = app(\App\Services\BusinessTrustService::class)->getTrustState($product->store);
                            $activeBadges = $tsState['active_badges'] ?? [];
                        @endphp
                        @foreach($activeBadges as $badgeInfo)
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800">
                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $badgeInfo['badge'] }}
                            </span>
                        @endforeach
                    </div>
                @endif
                
                <!-- Product Level Badges (Warranty/Condition) -->
                <div class="flex flex-wrap gap-1.5">
                    @php
                        $desktopData = $product->getCardBadges(2);
                    @endphp
                    @if(!empty($desktopData['badges']))
                        @foreach($desktopData['badges'] as $badge)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-zinc-100 text-zinc-600 border border-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-700">
                                {{ $badge }}
                            </span>
                        @endforeach
                    @else
                        @if(data_get($product, 'condition'))
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-zinc-100 text-zinc-600 border border-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-700">{{ data_get($product, 'condition') }}</span>
                        @endif
                        @if(data_get($product, 'warranty') && data_get($product, 'warranty') !== 'No Warranty')
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/20 dark:text-sky-400 dark:border-sky-800">{{ data_get($product, 'warranty') }}</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </a>
    
    <!-- Action Area (Compare + Primary CTA) -->
    <div class="p-4 pt-0 mt-3 border-t border-zinc-100 dark:border-zinc-800/60 shrink-0">
        <div class="flex items-center gap-2 pt-3">
            <button x-data @click.prevent="$dispatch('add-to-compare', { id: {{ data_get($product, 'id') }} })" class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-500 dark:text-zinc-400 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" title="Compare">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </button>
            <form action="{{ route('cart.add') }}" method="POST" class="w-full m-0">
                @csrf
                <input type="hidden" name="listing_id" value="{{ data_get($product, 'id') }}">
                <!-- Trust Blue CTA to match platform actions, reserve Amber for quotes -->
                <button type="submit" class="w-full h-10 flex items-center justify-center bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    Secure this Product
                </button>
            </form>
        </div>
    </div>
</div>
