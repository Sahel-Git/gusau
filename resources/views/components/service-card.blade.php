@props(['listing'])

<a href="{{ route('listing.show', $listing->slug) }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" {{ $attributes->merge(['class' => 'block group h-full focus:outline-none']) }}>
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col h-full relative">
        
        {{-- 1. Business Identity (Top) --}}
        <div class="px-6 pt-6 pb-4 border-b border-zinc-100 dark:border-zinc-800/60 bg-zinc-50/50 dark:bg-zinc-900/50 flex items-center gap-4">
            <div class="relative shrink-0">
                @if($listing->store && $listing->store->logo_path)
                    <img src="{{ Storage::url($listing->store->logo_path) }}" alt="{{ $listing->store->name }}" class="w-14 h-14 rounded-2xl object-cover border border-zinc-200 dark:border-zinc-700 bg-white">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-sky-50 dark:bg-sky-900/20 flex items-center justify-center text-sky-600 dark:text-sky-400 font-black text-xl border border-sky-100 dark:border-sky-800/30">
                        {{ substr($listing->store->name ?? 'P', 0, 1) }}
                    </div>
                @endif
                @if($listing->isVerified())
                <div class="absolute -top-1.5 -right-1.5 w-6 h-6 bg-sky-500 rounded-full border-2 border-white dark:border-zinc-900 flex items-center justify-center shadow-sm" title="Verified Professional">
                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                </div>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="text-base font-extrabold text-zinc-900 dark:text-white truncate flex items-center gap-2">
                    {{ $listing->store->name ?? 'Professional Installer' }}
                </h4>
                <div class="flex items-center gap-3 mt-1 text-xs">
                    @if($listing->store && $listing->store->city)
                        <span class="flex items-center gap-1 text-zinc-500 dark:text-zinc-400 font-medium truncate">
                            <svg class="w-3.5 h-3.5 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $listing->store->city }}{{ $listing->store->state ? ', ' . $listing->store->state : '' }}</span>
                        </span>
                    @endif
                    <div class="flex items-center gap-1 shrink-0">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $listing->dynamic_rating_avg ?: $listing->rating_avg ?: '5.0' }}</span>
                        <span class="text-zinc-500">({{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }})</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Service Identity & 3. Customer Value --}}
        <div class="px-6 py-5 flex-grow">
            <div class="flex gap-4 mb-5">
                <div class="w-16 h-16 shrink-0 rounded-2xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shadow-sm relative">
                    @if(!empty($listing->images))
                        <img src="{{ Storage::url($listing->images[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6"/></svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1 min-w-0 flex flex-col justify-center">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400 text-[10px] font-black uppercase tracking-widest">{{ $listing->category->name ?? 'Service' }}</span>
                        @if($listing->store && in_array($listing->store->availability_status, ['available_now', 'available_today']))
                            <div class="flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-900/20 text-[10px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-widest border border-emerald-100 dark:border-emerald-800/30">
                                <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span></span>
                                Ready
                            </div>
                        @endif
                    </div>
                    <h3 class="text-lg font-black text-zinc-900 dark:text-white leading-tight line-clamp-2 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                        {{ $listing->title }}
                    </h3>
                </div>
            </div>

            @if($listing->description)
                <p class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2 leading-relaxed mb-1">
                    {{ Str::limit(strip_tags($listing->description), 120) }}
                </p>
            @endif

            {{-- 4. Trust Badges --}}
            @if($listing->store)
                <div class="flex flex-wrap gap-1.5 mt-4">
                    @php
                        // Using cache for badges to prevent N+1 just like Vendor Card
                        $storeId = $listing->store->id;
                        $tsState = \Illuminate\Support\Facades\Cache::remember("store_trust_{$storeId}_mini", 3600, function() use ($storeId) {
                            $fullStore = \App\Models\Store::find($storeId);
                            if ($fullStore) {
                                return app(\App\Services\BusinessTrustService::class)->getTrustState($fullStore);
                            }
                            return ['active_badges' => []];
                        });
                        $activeBadges = $tsState['active_badges'] ?? [];
                        $badgesToShow = array_slice($activeBadges, 0, 3);
                    @endphp
                    @foreach($badgesToShow as $badgeInfo)
                        <span class="inline-flex items-center gap-1 rounded bg-sky-50 dark:bg-sky-500/10 px-2 py-1 text-[10px] font-bold text-sky-800 dark:text-sky-400 border border-sky-100 dark:border-sky-900/20 shadow-sm" title="{{ $badgeInfo['description'] ?? '' }}">
                            <svg class="w-3 h-3 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $badgeInfo['badge'] }}
                        </span>
                    @endforeach
                    @if(count($activeBadges) > 3)
                        <span class="inline-flex items-center gap-1 rounded bg-zinc-50 dark:bg-zinc-800/50 px-2 py-1 text-[10px] font-bold text-zinc-500 border border-dashed border-zinc-200 dark:border-zinc-700">
                            +{{ count($activeBadges) - 3 }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Pricing & CTA (Bottom) --}}
        <div class="px-6 py-5 mt-auto border-t border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between bg-zinc-50/50 dark:bg-zinc-900/50">
            <div>
                <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-1">
                    {{ $listing->technical_specifications['pricing_model'] ?? 'Professional Service' }}
                </div>
                <div class="text-xl font-black text-zinc-900 dark:text-white leading-none">
                    {{ $listing->price > 0 ? '₦' . number_format($listing->price, 0) : 'Custom Quote' }}
                </div>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center justify-center bg-sky-600 group-hover:bg-sky-500 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-md group-hover:shadow-sky-500/30">
                    {{ ($listing->technical_specifications['pricing_model'] ?? '') === 'Quote Required' || $listing->price == 0 ? 'Request Quote' : 'Explore Service' }}
                </span>
            </div>
        </div>
    </div>
</a>
