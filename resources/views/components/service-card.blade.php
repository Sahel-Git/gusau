@props(['listing'])

<div {{ $attributes->merge(['class' => 'group relative bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition-all duration-500 flex flex-col h-full']) }}>
    
    {{-- Content Section (Top) --}}
    <div class="p-6 flex flex-col flex-grow">
        
        {{-- Header Area: Small Image & Title --}}
        <div class="flex items-start gap-4 mb-5">
            <div class="w-16 h-16 shrink-0 rounded-2xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shadow-sm">
                @if(!empty($listing->images))
                    <img src="{{ Storage::url($listing->images[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6"/></svg>
                    </div>
                @endif
            </div>
            
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 text-[9px] font-black uppercase tracking-widest">{{ $listing->category->name ?? 'Service' }}</span>
                </div>
                <h3 class="text-base font-bold text-zinc-900 dark:text-white leading-tight line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    {{ $listing->title }}
                </h3>
            </div>
        </div>

        {{-- Provider Identity --}}
        <div class="flex items-center gap-3 mb-5 p-3 rounded-2xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800">
            <div class="relative">
                @if($listing->store && $listing->store->logo_path)
                    <img src="{{ Storage::url($listing->store->logo_path) }}" alt="{{ $listing->store->name }}" class="w-10 h-10 rounded-xl object-cover border border-zinc-200 dark:border-zinc-700">
                @else
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-black text-sm">
                        {{ substr($listing->store->name ?? 'P', 0, 1) }}
                    </div>
                @endif
                @if($listing->isVerified())
                <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-600 rounded-full border-2 border-white dark:border-zinc-900 flex items-center justify-center shadow-sm">
                    <svg class="w-2.5 h-2.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                </div>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="text-sm font-black text-zinc-900 dark:text-white truncate">
                    {{ $listing->store->name ?? 'Professional' }}
                </h4>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <div class="flex text-amber-400">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold text-zinc-500">{{ $listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5 }} ({{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }})</span>
                </div>
                @if($listing->store)
                    <div class="flex items-center gap-1 mt-1.5 flex-wrap">
                        @php
                            $tsState = app(\App\Services\BusinessTrustService::class)->getTrustState($listing->store);
                            $activeBadges = $tsState['active_badges'] ?? [];
                        @endphp
                        @foreach($activeBadges as $badgeInfo)
                            <span class="inline-flex items-center gap-1 rounded bg-teal-50 dark:bg-teal-500/10 px-1.5 py-0.5 text-[8px] font-bold text-teal-800 dark:text-teal-400 border border-teal-100 dark:border-teal-900/20">
                                {{ $badgeInfo['badge'] }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
            
            @if($listing->store && in_array($listing->store->availability_status, ['available_now', 'available_today']))
                <div class="shrink-0 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-100 dark:border-emerald-800">
                    <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span></span>
                    <span class="text-[9px] font-black text-emerald-700 dark:text-emerald-400 uppercase tracking-widest">Ready</span>
                </div>
            @endif
        </div>

        {{-- Dynamic Trust Badges --}}
        @php
            $desktopData = $listing->getCardBadges(4);
            $mobileData = $listing->getCardBadges(3);
        @endphp
        
        @if(!empty($desktopData['badges']))
            <div class="flex flex-wrap gap-2 mb-6">
                <!-- Desktop Badges -->
                @foreach($desktopData['badges'] as $badge)
                    <span class="hidden sm:flex px-2.5 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200/50 dark:border-zinc-700 text-[10px] font-bold text-zinc-700 dark:text-zinc-300 items-center gap-1.5 shadow-sm">
                        <svg class="w-3 h-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $badge }}
                    </span>
                @endforeach
                @if($desktopData['remaining'] > 0)
                    <span class="hidden sm:flex px-2.5 py-1 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 border border-dashed border-zinc-300 dark:border-zinc-700 text-[10px] font-bold text-zinc-500 items-center">
                        +{{ $desktopData['remaining'] }} Details
                    </span>
                @endif

                <!-- Mobile Badges -->
                @foreach($mobileData['badges'] as $badge)
                    <span class="sm:hidden flex px-2.5 py-1 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200/50 dark:border-zinc-700 text-[10px] font-bold text-zinc-700 dark:text-zinc-300 items-center gap-1.5 shadow-sm">
                        <svg class="w-3 h-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $badge }}
                    </span>
                @endforeach
                @if($mobileData['remaining'] > 0)
                    <span class="sm:hidden flex px-2.5 py-1 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 border border-dashed border-zinc-300 dark:border-zinc-700 text-[10px] font-bold text-zinc-500 items-center">
                        +{{ $mobileData['remaining'] }} Details
                    </span>
                @endif
            </div>
        @endif

        {{-- Pricing & CTA --}}
        <div class="mt-auto pt-5 border-t border-zinc-100 dark:border-zinc-800/50">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-0.5">
                        {{ $listing->technical_specifications['pricing_model'] ?? 'Fixed Price' }}
                    </div>
                    <div class="text-xl font-black text-zinc-900 dark:text-white leading-none">
                        ₦{{ number_format($listing->price, 0) }}
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button x-data @click.prevent="$dispatch('add-to-compare', { id: {{ $listing->id }} })" class="bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-600 dark:text-zinc-300 rounded-2xl p-3.5 transition-colors shrink-0" title="Compare">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </button>
                <a href="{{ route('listing.show', $listing->slug) }}" class="flex-1 block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3.5 rounded-2xl text-xs font-bold transition-all shadow-md hover:shadow-indigo-500/25 active:scale-95">
                    {{ ($listing->technical_specifications['pricing_model'] ?? '') === 'Quote Required' ? 'Request Quote' : 'View Service' }}
                </a>
            </div>
        </div>
    </div>
</div>
