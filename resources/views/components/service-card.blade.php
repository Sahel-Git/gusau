@props(['listing'])

<div {{ $attributes->merge(['class' => 'group relative bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition-all duration-500 flex flex-col h-full']) }}>
    
    {{-- Top Section: Provider Image/Cover --}}
    <div class="aspect-[16/10] overflow-hidden relative">
        @if(!empty($listing->images))
            <img src="{{ Storage::url($listing->images[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        @else
            <div class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6"/></svg>
            </div>
        @endif

        {{-- Availability Indicator Overlay --}}
        @if($listing->store && in_array($listing->store->availability_status, ['available_now', 'available_today']))
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">
                        {{ $listing->store->availability_status === 'available_now' ? 'Available Now' : 'Available Today' }}
                    </span>
                </div>
            </div>
        @elseif($listing->store && $listing->store->availability_status === 'busy')
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">Busy</span>
                </div>
            </div>
        @elseif($listing->store && $listing->store->availability_status === 'offline')
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">Offline</span>
                </div>
            </div>
        @endif

        {{-- Location Overlay (Prominent) --}}
        <div class="absolute bottom-4 right-4">
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-md text-white border border-white/20 shadow-lg">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-[10px] font-black uppercase tracking-widest">Serving {{ $listing->city ?? 'Gusau & Local Areas' }}</span>
            </div>
        </div>

        {{-- Category Badge --}}
        <div class="absolute bottom-4 left-4">
            <span class="px-3 py-1 rounded-lg bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-widest shadow-lg">
                {{ $listing->category->name ?? 'Service' }}
            </span>
        </div>
    </div>

    {{-- Content Section --}}
    <div class="p-6 flex flex-col flex-grow">
        
        {{-- Why Choose This Provider (Benefit Tags) --}}
        <div class="flex flex-wrap gap-2 mb-4">
            @if($listing->isVerified())
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800">Verified Expert</span>
            @endif
            @if($listing->response_time)
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border border-blue-100 dark:border-blue-800">{{ $listing->response_time }}</span>
            @endif
            @if(($listing->dynamic_rating_avg ?: $listing->rating_avg) >= 4.5 && ($listing->dynamic_reviews_count ?: $listing->reviews_count) > 5)
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 border border-amber-100 dark:border-amber-800">Customer Favorite</span>
            @endif
        </div>

        {{-- Provider Identity --}}
        <div class="flex items-center gap-3 mb-4">
            <div class="relative">
                @if($listing->store && $listing->store->logo_path)
                    <img src="{{ Storage::url($listing->store->logo_path) }}" alt="{{ $listing->store->name }}" class="w-12 h-12 rounded-2xl object-cover border border-zinc-100 dark:border-zinc-800 shadow-sm transition-transform group-hover:scale-110">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-black text-sm border border-indigo-100 dark:border-indigo-800 transition-transform group-hover:scale-110">
                        {{ substr($listing->store->name ?? 'S', 0, 1) }}
                    </div>
                @endif
                {{-- Verified Badge --}}
                @if($listing->isVerified())
                <div class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-blue-600 rounded-full border-2 border-white dark:border-zinc-900 flex items-center justify-center shadow-md">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                </div>
                @endif
            </div>
            <div class="min-w-0">
                <h4 class="text-base font-black text-zinc-900 dark:text-white truncate leading-none mb-1.5">
                    {{ $listing->store->name ?? 'Verified Professional' }}
                </h4>
                <div class="flex items-center gap-2">
                    <div class="flex text-amber-400">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-3 h-3" fill="{{ $i < ($listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        @endfor
                    </div>
                    <span class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">{{ $listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0 }} customers served</span>
                </div>
            </div>
            <div class="ml-auto text-right">
                <div class="text-lg font-black text-zinc-900 dark:text-white tracking-tighter leading-none">
                    ₦{{ number_format($listing->price, 0) }}
                </div>
                <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest mt-1">Starting</div>
            </div>
        </div>

        {{-- Service Description --}}
        <h3 class="text-base font-bold text-zinc-900 dark:text-white leading-tight mb-2 line-clamp-1">
            {{ $listing->title }}
        </h3>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 mb-6 leading-relaxed">
            {{ $listing->description }}
        </p>

        {{-- Trust Signals --}}
        <div class="grid grid-cols-2 gap-3 mb-6 pt-4 border-t border-zinc-100 dark:border-zinc-800/50">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Area</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate">{{ $listing->city ?? 'Ikeja, Lagos' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Response</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate">{{ $listing->response_time ?? 'Fast Reply' }}</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-auto flex items-center gap-2">
            <a href="{{ route('listing.show', $listing->slug) }}" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-2xl text-xs font-bold transition-all shadow-md hover:shadow-indigo-500/25 active:scale-95">
                Book Now
            </a>
            <button class="w-12 h-12 rounded-2xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center text-zinc-600 dark:text-zinc-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all active:scale-95" title="Chat with Provider">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </button>
        </div>
    </div>
</div>
