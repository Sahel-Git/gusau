@php
    $fullStore = $vendor;
    if ($vendor instanceof \App\Models\Store && !array_key_exists('business_reg_status', $vendor->getAttributes())) {
        // The store was queried with limited columns (e.g. from HomeController).
        // To resolve the root cause of missing trust attributes and avoid N+1 queries, 
        // we cache the full store model including CAC, location, and years active states.
        $fullStore = \Illuminate\Support\Facades\Cache::remember("store_full_{$vendor->id}", 300, function() use ($vendor) {
            return \App\Models\Store::find($vendor->id);
        });
    }
    
    $status_active = data_get($fullStore, 'status') === 'active' || data_get($fullStore, 'is_open', true);
    $is_verified = data_get($fullStore, 'is_verified', false) || (method_exists($fullStore, 'isVerified') && $fullStore->isVerified());
    $availability = data_get($fullStore, 'availability_status');
    $experience = data_get($fullStore, 'experience_years');
    
    $city = data_get($fullStore, 'city');
    $state = data_get($fullStore, 'state');
    
    // Resolve Category/Business Types
    $types = data_get($fullStore, 'business_types');
    $categoryName = 'Renewable Energy Partner';
    if (is_array($types) && !empty($types)) {
        $categoryName = implode(' & ', array_map('ucfirst', $types));
    } elseif (is_string($types) && !empty($types)) {
        $categoryName = ucfirst($types);
    } elseif (data_get($fullStore, 'category.name')) {
        $categoryName = data_get($fullStore, 'category.name');
    }

    // Resolve Specializations
    $specs = data_get($fullStore, 'specializations');
    $specialization = 'Solar Installation Specialist';
    if (is_array($specs) && !empty($specs)) {
        $specialization = implode(', ', array_map('ucfirst', $specs));
    } elseif (is_string($specs) && !empty($specs)) {
        $specialization = ucfirst($specs);
    }
@endphp

<div class="group bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-zinc-300 dark:hover:border-zinc-700 overflow-hidden flex flex-col h-full transition-all duration-300 relative">
    
    <!-- Energy Identity Accent Line -->
    <div class="h-1.5 w-full bg-gradient-to-r from-amber-500 via-sky-600 to-teal-500 shrink-0"></div>

    <a href="{{ route('store.show', data_get($fullStore, 'slug', 'mock-store')) }}" class="flex flex-col flex-grow text-inherit decoration-transparent group-hover:decoration-transparent p-6 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 rounded-b-2xl transition-all duration-300">
        
        <!-- Header: Logo, Name & Category -->
        <div class="flex items-start gap-4 mb-4">
            <div class="relative w-20 h-20 rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 shrink-0 shadow-sm">
                <img src="{{ data_get($fullStore, 'logo_url') ?? get_image_url(data_get($fullStore, 'logo_path'), 'store') }}" alt="{{ data_get($fullStore, 'name', 'Vendor') }}" loading="lazy" class="w-full h-full object-cover">
                @if($is_verified)
                    <div class="absolute -bottom-1 -right-1 w-5.5 h-5.5 bg-sky-500 rounded-full border-2 border-white dark:border-zinc-900 flex items-center justify-center shadow-sm" title="Verified Business">
                        <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                    </div>
                @endif
            </div>
            
            <div class="min-w-0 flex-1">
                <span class="text-[10px] font-black text-sky-600 dark:text-sky-400 uppercase tracking-widest block mb-0.5">
                    {{ $categoryName }}
                </span>
                <h3 class="text-lg font-black text-zinc-900 dark:text-white leading-tight group-hover:text-sky-600 group-hover:underline dark:group-hover:text-sky-400 transition-colors">
                    {{ data_get($fullStore, 'name', 'Energy Business') }}
                </h3>
                
                <div class="flex items-center gap-2 mt-1.5">
                    @if($status_active)
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest border border-emerald-100 dark:border-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            @if($availability === 'available_now')
                                Ready Now
                            @elseif($availability === 'available_today')
                                Ready Today
                            @else
                                Active
                            @endif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 text-[10px] font-black uppercase tracking-widest border border-zinc-200 dark:border-zinc-700">
                            Closed
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description / Bio -->
        <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-3 mb-4 leading-relaxed">
            {{ data_get($fullStore, 'bio', 'Trusted renewable energy vendor serving Northern Nigeria with premium solar products, professional installation, and expert consultation.') }}
        </p>

        <!-- Technical Energy Details -->
        <div class="border-t border-zinc-100 dark:border-zinc-800/60 py-3.5 space-y-2 text-xs text-zinc-600 dark:text-zinc-400">
            @if($city)
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-medium truncate">Operating out of {{ $city }}{{ $state ? ", {$state}" : '' }}</span>
            </div>
            @endif

            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span class="font-medium truncate">{{ $specialization }}</span>
            </div>

            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-teal-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                <span class="font-medium truncate">Residential & Commercial Energy Systems</span>
            </div>
        </div>

        <!-- Trust Statistics Row -->
        <div class="border-t border-zinc-100 dark:border-zinc-800/60 py-3.5 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
            <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ number_format((float)data_get($fullStore, 'rating', 5.0), 1) }} Rating</span>
            </div>
            
            @if($experience)
            <div class="flex items-center gap-1">
                <svg class="w-4 h-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $experience }}+ Years Active</span>
            </div>
            @endif

            <span class="text-[10px] font-black uppercase text-emerald-600 dark:text-emerald-400">Serving Northern Nigeria</span>
        </div>

        <!-- Trust Badges (Registered, Verified status) -->
        <div class="mt-auto">
            @if($fullStore instanceof \App\Models\Store)
                @php
                    $tsState = app(\App\Services\BusinessTrustService::class)->getTrustState($fullStore);
                    $activeBadges = $tsState['active_badges'] ?? [];
                @endphp
                @if(!empty($activeBadges))
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800/60 flex flex-wrap gap-1.5">
                    @foreach($activeBadges as $badgeInfo)
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded bg-zinc-50 dark:bg-zinc-800/50 text-[10px] font-bold text-zinc-700 dark:text-zinc-300 border border-zinc-200/60 dark:border-zinc-700/60 shadow-sm" title="SahelEnergy Vetted Badge">
                            <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $badgeInfo['badge'] }}
                        </span>
                    @endforeach
                </div>
                @endif
            @endif
        </div>
    </a>
    
    <!-- Action CTA -->
    <div class="p-6 pt-0 mt-2 shrink-0">
        <a href="{{ route('store.show', data_get($fullStore, 'slug', 'mock-store')) }}" class="w-full h-11 flex items-center justify-center bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm active:scale-[0.98] uppercase tracking-widest focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
            Visit Business Profile
        </a>
    </div>
</div>
