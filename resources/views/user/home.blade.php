@extends('user.layouts.app')

@section('content')

    <!-- MAIN MARKETPLACE WRAPPER -->
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

        <!-- 1. HERO -->
        <section id="hero">
            <div class="flex flex-col lg:flex-row gap-6 items-stretch">
                <!-- LEFT SIDE (Banner) -->
                <div class="flex-3 bg-gradient-to-br from-slate-900 to-sky-950 rounded-2xl text-white p-6 lg:p-10 relative overflow-hidden flex flex-col justify-center shadow-lg w-full lg:w-3/4">
                    <div class="relative z-10">
                        <span class="bg-white/10 backdrop-blur-md px-4 py-1.5 rounded-full text-[10px] font-black border border-white/20 uppercase tracking-widest text-amber-400">
                            NORTHERN NIGERIA'S TRUSTED SOLAR MARKETPLACE
                        </span>
                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mt-5 mb-3 leading-tight drop-shadow-md">
                            Reliable Solar Solutions.<br>Trusted Local Vendors.
                        </h1>
                        <p class="text-base opacity-90 mb-8 max-w-xl leading-relaxed">
                            Shop quality solar products, hire verified professionals, and power your future with confidence.
                        </p>
                        
                        <!-- Trust Signals -->
                        <div class="flex flex-wrap gap-4 text-xs font-bold opacity-90">
                            <span class="flex items-center gap-1.5 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-lg border border-white/10">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Verified Local Vendors
                            </span>
                            <span class="flex items-center gap-1.5 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-lg border border-white/10">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Secure Checkout
                            </span>
                            <span class="flex items-center gap-1.5 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-lg border border-white/10">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                Fast Delivery
                            </span>
                        </div>
                    </div>
                    <!-- Decorative Elements -->
                    <div class="absolute -right-20 -top-20 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute right-40 -bottom-32 w-64 h-64 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
                </div>

                <!-- RIGHT SIDE (Featured Stores) -->
                <div class="flex-1 bg-white dark:bg-zinc-900 rounded-2xl p-5 shadow-sm border border-zinc-200 dark:border-zinc-800 flex flex-col min-w-[280px] lg:w-1/4">
                    @php $heroVendor = is_object($vendors ?? null) ? $vendors->first() : (is_array($vendors ?? null) ? ($vendors[0] ?? null) : null); @endphp
                    @if($heroVendor)
                        <div class="flex flex-col h-full justify-center">
                            <div class="flex items-center gap-4 mb-4">
                                <img src="{{ data_get($heroVendor, 'logo_url') ?? get_image_url(data_get($heroVendor, 'logo_path'), 'store') }}" class="w-14 h-14 rounded-full object-cover shadow-sm border border-zinc-100 dark:border-zinc-800">
                                <div>
                                    <h3 class="text-base font-black text-zinc-900 dark:text-white flex items-center gap-1">
                                        {{ data_get($heroVendor, 'name', 'Store Name') }}
                                        @if(data_get($heroVendor, 'is_verified'))
                                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </h3>
                                    <div class="text-[10px] uppercase tracking-widest font-bold text-zinc-500 dark:text-zinc-400 mt-0.5">{{ data_get($heroVendor, 'category.name', 'Energy Partner') }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-1 mb-4">
                                <span class="text-amber-400 text-sm">★</span>
                                <span class="text-sm font-bold text-zinc-900 dark:text-white">
                                    @if(data_get($heroVendor, 'rating'))
                                        {{ data_get($heroVendor, 'rating') }}
                                    @else
                                        <span class="text-zinc-500 text-xs font-normal">No ratings yet</span>
                                    @endif
                                </span>
                            </div>

                            <a href="{{ route('store.show', data_get($heroVendor, 'slug', 'mock-store')) }}" class="mt-auto w-full py-2.5 bg-sky-50 hover:bg-sky-100 dark:bg-sky-900/20 dark:hover:bg-sky-900/40 text-sky-600 dark:text-sky-400 text-center rounded-xl font-bold text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                                View Store >
                            </a>
                        </div>
                    @else
                        <div class="py-8 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-xl border border-dashed border-zinc-200 dark:border-zinc-700 text-sm h-full flex items-center justify-center">
                            No vendors available
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- 3. FEATURED SOLAR PRODUCTS -->
        <section id="featured-products">
            @php $totalVisibleProducts = count($trendingProducts ?? []) + count($fastDeliveryProducts ?? []) + count($recommendedProducts ?? []); @endphp
            @include('user.partials.section-title', [
                'title' => 'Featured Energy Products', 
                'subtitle' => 'Top-tier solar panels, inverters, and batteries. ' . ($totalVisibleProducts > 0 ? $totalVisibleProducts . ' Products Available.' : ''),
                'action' => 'Shop All', 
                'action_url' => route('products.index')
            ])
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @if(!empty($trendingProducts) && count($trendingProducts))
                    @foreach ($trendingProducts as $product)
                        @include('user.partials.product-card', ['product' => $product])
                    @endforeach
                @else
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No featured products currently available.
                    </div>
                @endif
            </div>
        </section>

        <!-- 5. ENERGY SERVICES -->
        <section id="energy-services" class="mt-12">
            @php
                $services = \App\Models\Listing::services()
                    ->publiclyVisible()
                    ->with(['store', 'category'])
                    ->latest()
                    ->take(4)
                    ->get();
                $totalVisibleServices = \App\Models\Listing::services()->publiclyVisible()->count();
            @endphp
            @include('user.partials.section-title', [
                'title' => 'Featured Energy Services',
                'subtitle' => 'Professional installation, maintenance and energy solutions. ' . ($totalVisibleServices > 0 ? $totalVisibleServices . ' Services Available.' : ''),
                'action' => 'View all services >',
                'action_url' => route('services.index')
            ])
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @forelse($services as $service)
                    <a href="{{ route('listing.show', $service->slug) }}" class="group flex flex-col sm:flex-row items-stretch bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 hover:shadow-md transition-all overflow-hidden">
                        <div class="w-full sm:w-1/3 h-48 sm:h-auto bg-zinc-100 dark:bg-zinc-800 flex-shrink-0 relative overflow-hidden">
                            <img src="{{ $service->primary_image_url }}" alt="{{ $service->title }}" loading="lazy" class="w-full h-full object-cover absolute inset-0 group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="flex-1 p-5 sm:p-6 flex flex-col min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="px-2 py-0.5 rounded bg-sky-50 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400 text-[10px] font-black uppercase tracking-widest">{{ $service->category->name ?? 'Service' }}</span>
                                @if(!empty($service->store->availability_status))
                                    @php
                                        $statusColor = match($service->store->availability_status) {
                                            'available_now' => 'bg-emerald-500/90',
                                            'busy' => 'bg-amber-500/90',
                                            'offline' => 'bg-red-500/90',
                                            default => 'bg-zinc-500/90',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded {{ $statusColor }} text-white text-[10px] font-black uppercase tracking-widest backdrop-blur-sm shadow-sm">{{ ucwords(str_replace('_', ' ', $service->store->availability_status)) }}</span>
                                @endif
                            </div>
                            <h4 class="text-lg font-bold text-zinc-900 dark:text-white truncate group-hover:text-sky-600 transition-colors leading-tight">{{ $service->title }}</h4>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">By {{ $service->store->name ?? 'Sahel Energy Partner' }}</p>
                            
                            <div class="mt-auto pt-4 flex items-center justify-between">
                                <div class="text-lg font-black text-zinc-900 dark:text-white">
                                    ₦{{ number_format((float) $service->price, 0) }}
                                </div>
                                <span class="text-sm font-bold text-sky-600">Get a Custom Quote <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No energy services currently available.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- SERVICES FROM THE SPECIALISTS -->
        <section id="featured-specialists" class="mt-12">
            @include('user.partials.section-title', [
                'title' => 'Services From the Specialists',
                'subtitle' => 'Connect with certified solar and renewable energy engineering professionals.',
                'action' => 'View All Services >',
                'action_url' => route('services.index')
            ])

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse($serviceCategories ?? [] as $category)
                    <a href="{{ route('services.index', ['category' => $category->slug]) }}" class="group flex flex-col sm:flex-row items-center bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 hover:shadow-md transition-all overflow-hidden p-5 gap-4">
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 flex-shrink-0 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                            @if($category->image_path)
                                <img src="{{ Storage::url($category->image_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @elseif($category->icon)
                                <i class="{{ $category->icon }} text-2xl text-sky-600"></i>
                            @else
                                <span class="text-2xl font-black text-sky-600">{{ substr($category->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-base font-extrabold text-zinc-900 dark:text-white truncate group-hover:text-sky-600 transition-colors">{{ $category->name }}</h4>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-1">{{ $category->description ?? 'Professional renewable energy services.' }}</p>
                            <p class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 mt-1 uppercase tracking-wider">{{ $category->providers_count }} Professionals Available</p>
                        </div>
                        <div class="flex-shrink-0 flex items-center justify-center">
                            <span class="text-xs font-bold text-sky-600 bg-sky-50 dark:bg-sky-950 px-3 py-1.5 rounded-xl border border-sky-100 dark:border-sky-900 group-hover:bg-sky-600 group-hover:text-white transition-all">Explore Services →</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No service categories currently available.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 4. LEAD ENGINE (PROMINENT) -->
        <section id="lead-engine" class="mt-12">
            <div class="bg-gradient-to-r from-sky-700 to-sky-900 rounded-3xl p-8 lg:p-12 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 border border-sky-800">
                <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
                
                <div class="relative z-10 flex-1 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/30 border border-sky-400/30 text-sky-100 text-xs font-black uppercase tracking-wider mb-4">
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        SahelEnergy Lead Engine
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-black mb-4 leading-tight">Can't find exactly what you need?</h2>
                    <p class="text-sky-100 text-lg mb-6 leading-relaxed">
                        Submit a single Quote Request describing your custom energy project. Qualified local vendors will respond with competitive offers. Compare, select the best solution, and power your future.
                    </p>
                    <ul class="flex flex-col sm:flex-row gap-4 sm:gap-8 text-sm font-bold opacity-90 mb-8">
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Request Custom Quote</li>
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Compare Products</li>
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Get Professional Advice</li>
                    </ul>
                </div>

                <div class="relative z-10 w-full md:w-auto">
                    <a href="{{ route('quote.request') }}" class="flex items-center justify-center w-full md:w-auto bg-amber-500 text-zinc-900 hover:bg-amber-400 px-8 py-4 rounded-xl font-black text-lg shadow-lg hover:scale-105 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                        Find the Right Solution
                    </a>
                </div>
            </div>
        </section>

        <!-- 6. FEATURED INSTALLERS -->
        <section id="featured-installers">
            @include('user.partials.section-title', [
                'title' => 'Certified Installers & Partners', 
                'subtitle' => 'Specialized solar installers, consultants, and equipment suppliers.',
                'action' => 'View All'
            ])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($vendors ?? [] as $vendor)
                    @include('user.partials.vendor-card', ['vendor' => $vendor])
                @empty
                    @for($i = 0; $i < 2; $i++)
                        @include('user.partials.vendor-skeleton')
                    @endfor
                @endforelse
            </div>
        </section>

        <!-- 10. WHY CHOOSE SAHELENERGY -->
        <section id="why-choose-us" class="mt-12">
            @include('user.partials.section-title', [
                'title' => 'Why Choose SahelEnergy',
                'subtitle' => 'Vetted professionals, verified equipment, secure transactions.'
            ])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-3xl p-8">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Verified Vendors</h4>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Every installer and store is thoroughly vetted for quality.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Genuine Products</h4>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Authentic solar panels, inverters, and components.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Secure Payments</h4>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Protected transactions powered by industry leaders.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-500/20 text-amber-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Local Support</h4>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">On-the-ground assistance across the Sahel region.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. FEATURED STORES -->
        <!-- Preserving the marketplace store discovery experience layout -->
        <section id="featured-stores">
            @include('user.partials.section-title', [
                'title' => 'Discover Official Stores', 
                'subtitle' => 'Browse verified merchants for direct equipment purchases.',
                'action' => 'Browse Stores'
            ])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($vendors ?? [] as $vendor)
                    @include('user.partials.vendor-card', ['vendor' => $vendor])
                @empty
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No featured stores currently available.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 8. RECOMMENDED PRODUCTS -->
        <section id="recommended-products">
            @include('user.partials.section-title', [
                'title' => 'Recommended For You',
                'subtitle' => 'Based on your energy profile and history.'
            ])
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @if(!empty($recommendedProducts) && count($recommendedProducts))
                    @foreach ($recommendedProducts as $product)
                        @include('user.partials.product-card', ['product' => $product])
                    @endforeach
                @else
                    @if(!empty($fastDeliveryProducts) && count($fastDeliveryProducts))
                        @foreach ($fastDeliveryProducts as $product)
                            @include('user.partials.product-card', ['product' => $product])
                        @endforeach
                    @else
                        <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                            Continue browsing to see recommendations.
                        </div>
                    @endif
                @endif
            </div>
        </section>

        <!-- 9. LEARNING CORNER -->
        <section id="learning-corner">
            @include('user.partials.section-title', [
                'title' => 'Learning Corner',
                'subtitle' => 'Educational guides and resources for your solar journey.'
            ])
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="{{ asset('images/placeholder-solar.jpg') }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-amber-400 tracking-wider mb-1 block">Beginner Guide</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Solar Basics 101</h3>
                    </div>
                </a>
                
                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="{{ asset('images/placeholder-inverter.jpg') }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-blue-400 tracking-wider mb-1 block">Buying Guide</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Choosing an Inverter</h3>
                    </div>
                </a>

                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="{{ asset('images/placeholder-battery.jpg') }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-sky-400 tracking-wider mb-1 block">Storage</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Battery Buying Guide</h3>
                    </div>
                </a>

                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="{{ asset('images/placeholder-saving.jpg') }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-emerald-400 tracking-wider mb-1 block">Efficiency</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Energy Saving Tips</h3>
                    </div>
                </a>
            </div>
        </section>



        <!-- 11. ENERGY JOURNEY -->
        <section id="energy-journey">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-black text-zinc-900 dark:text-white">Your Energy Journey</h2>
                <p class="text-zinc-500 dark:text-zinc-400 mt-2">A simple path to reliable power.</p>
            </div>
            
            <div class="relative max-w-4xl mx-auto">
                <div class="hidden md:block absolute top-1/2 left-0 right-0 h-1 bg-zinc-200 dark:bg-zinc-800 -translate-y-1/2 z-0"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-white dark:bg-zinc-900 border-4 border-emerald-500 text-emerald-600 rounded-full flex items-center justify-center font-black mb-4">1</div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Discover</h4>
                        <p class="text-xs text-zinc-500">Explore solar products and energy services.</p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-white dark:bg-zinc-900 border-4 border-blue-500 text-blue-600 rounded-full flex items-center justify-center font-black mb-4">2</div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Request</h4>
                        <p class="text-xs text-zinc-500">Submit a custom quote for your project.</p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-white dark:bg-zinc-900 border-4 border-sky-500 text-sky-600 rounded-full flex items-center justify-center font-black mb-4">3</div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Compare</h4>
                        <p class="text-xs text-zinc-500">Review responses from certified vendors.</p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-white dark:bg-zinc-900 border-4 border-amber-500 text-amber-600 rounded-full flex items-center justify-center font-black mb-4">4</div>
                        <h4 class="font-bold text-zinc-900 dark:text-white mb-1">Power</h4>
                        <p class="text-xs text-zinc-500">Enjoy reliable, clean energy for your home.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 12. FUTURE-READY PLACEHOLDERS -->
        <section id="future-ready" class="pb-10">
            @include('user.partials.section-title', [
                'title' => 'Coming Soon to SahelEnergy',
                'subtitle' => 'We are constantly expanding our ecosystem to serve you better.'
            ])
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-xl p-4 text-center opacity-70">
                    <div class="w-8 h-8 mx-auto bg-zinc-200 dark:bg-zinc-700 text-zinc-500 rounded-full flex items-center justify-center mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white mb-1">Solar Calculator</h5>
                    <span class="text-[10px] uppercase font-bold text-emerald-600">Coming Soon</span>
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-xl p-4 text-center opacity-70">
                    <div class="w-8 h-8 mx-auto bg-zinc-200 dark:bg-zinc-700 text-zinc-500 rounded-full flex items-center justify-center mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white mb-1">Energy Financing</h5>
                    <span class="text-[10px] uppercase font-bold text-emerald-600">Coming Soon</span>
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-xl p-4 text-center opacity-70">
                    <div class="w-8 h-8 mx-auto bg-zinc-200 dark:bg-zinc-700 text-zinc-500 rounded-full flex items-center justify-center mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white mb-1">Project Tracking</h5>
                    <span class="text-[10px] uppercase font-bold text-emerald-600">Coming Soon</span>
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-xl p-4 text-center opacity-70">
                    <div class="w-8 h-8 mx-auto bg-zinc-200 dark:bg-zinc-700 text-zinc-500 rounded-full flex items-center justify-center mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white mb-1">Consumption Analytics</h5>
                    <span class="text-[10px] uppercase font-bold text-emerald-600">Coming Soon</span>
                </div>
            </div>
        </section>

    </div>
@endsection