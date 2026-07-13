<?php $__env->startSection('content'); ?>

    <!-- MAIN MARKETPLACE WRAPPER -->
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-12">

        <!-- 1. HERO -->
        <section id="hero">
            <div class="flex flex-col lg:flex-row gap-6 items-stretch">
                <!-- LEFT SIDE (Banner) -->
                <div class="flex-3 bg-gradient-to-br from-emerald-500 to-teal-700 rounded-2xl text-white p-8 lg:p-12 relative overflow-hidden flex flex-col justify-center shadow-lg w-full lg:w-3/4">
                    <div class="relative z-10">
                        <span class="bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-extrabold border border-white/40 uppercase tracking-wide">
                            Power Your Future
                        </span>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mt-6 mb-4 leading-tight drop-shadow-md">
                            Discover. Compare.<br>Connect. Request.
                        </h1>
                        <p class="text-lg md:text-xl opacity-95 mb-8 max-w-2xl leading-relaxed">
                            Welcome to the SahelEnergy Marketplace. Explore top-tier solar products, book certified energy services, or request custom project quotes from trusted local vendors.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center justify-center bg-white text-emerald-700 uppercase font-black px-8 py-3.5 rounded-full shadow-xl hover:scale-105 hover:bg-zinc-50 transition-all duration-200">
                                Shop Products
                            </a>
                            <a href="<?php echo e(route('services.index')); ?>" class="inline-flex items-center justify-center bg-white/10 text-white uppercase font-black px-8 py-3.5 rounded-full border-2 border-white hover:bg-white/20 hover:scale-105 transition-all duration-200">
                                Explore Services
                            </a>
                        </div>
                        
                        <!-- Trust Signals -->
                        <div class="mt-10 flex flex-wrap gap-6 text-sm font-bold opacity-90">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Verified Local Vendors
                            </span>
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Secure Checkout
                            </span>
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Fast Delivery
                            </span>
                        </div>
                    </div>
                    <!-- Decorative Elements -->
                    <div class="absolute -right-20 -top-20 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute right-40 -bottom-32 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                </div>

                <!-- RIGHT SIDE (Featured Stores) -->
                <div class="flex-1 bg-white dark:bg-zinc-900 rounded-2xl p-6 shadow-sm border border-zinc-200 dark:border-zinc-800 flex flex-col min-w-[300px] lg:w-1/4">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-black text-zinc-900 dark:text-white">Featured Vendors</h3>
                        <span class="text-xs text-emerald-600 font-bold uppercase cursor-pointer hover:text-emerald-500">View all</span>
                    </div>

                    <div class="flex-1 flex flex-col justify-around gap-4">
                        <?php $heroVendors = is_object($vendors ?? null) ? $vendors->take(4) : array_slice($vendors ?? [], 0, 4); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($heroVendors) && count($heroVendors)): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $heroVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <a href="<?php echo e(route('store.show', data_get($vendor, 'slug', 'mock-store'))); ?>" class="flex items-center gap-4 group">
                                    <img src="<?php echo e(data_get($vendor, 'logo_url') ?? get_image_url(data_get($vendor, 'logo_path'), 'store')); ?>" class="w-12 h-12 rounded-full object-cover shadow-sm group-hover:scale-105 transition-transform">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-zinc-900 dark:text-white truncate group-hover:text-emerald-600 transition-colors">
                                            <?php echo e(data_get($vendor, 'name', 'Store Name')); ?>

                                        </h4>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5 truncate"><?php echo e(data_get($vendor, 'category.name', 'Energy Partner')); ?></div>
                                        <div class="flex items-center gap-1 mt-1">
                                            <span class="text-amber-400 text-xs">★</span>
                                            <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300"><?php echo e(data_get($vendor, 'rating', '4.9')); ?></span>
                                        </div>
                                    </div>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php else: ?>
                            <div class="py-8 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-xl border border-dashed border-zinc-200 dark:border-zinc-700 text-sm">
                                No vendors available
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. QUICK ACTIONS -->
        <section id="quick-actions">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="<?php echo e(route('products.index')); ?>" class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-all text-center">
                    <div class="h-12 w-12 mb-3 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-emerald-600">Browse Products</span>
                </a>

                <a href="<?php echo e(route('services.index')); ?>" class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-teal-300 dark:hover:border-teal-500/30 transition-all text-center">
                    <div class="h-12 w-12 mb-3 rounded-full bg-teal-100 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-teal-600">Browse Services</span>
                </a>

                <a href="<?php echo e(route('quote.request')); ?>" class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-500/30 transition-all text-center">
                    <div class="h-12 w-12 mb-3 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-blue-600">Request Quote</span>
                </a>

                <a href="#featured-installers" class="group flex flex-col items-center justify-center p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-500/30 transition-all text-center">
                    <div class="h-12 w-12 mb-3 rounded-full bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600">Find Installers</span>
                </a>
            </div>
        </section>

        <!-- 3. FEATURED SOLAR PRODUCTS -->
        <section id="featured-products">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Featured Energy Products', 
                'subtitle' => 'Top-tier solar panels, inverters, and batteries.',
                'action' => 'Shop All', 
                'action_url' => route('products.index')
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($trendingProducts) && count($trendingProducts)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $trendingProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php echo $__env->make('user.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No featured products currently available.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- 4. LEAD ENGINE (PROMINENT) -->
        <section id="lead-engine">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-800 rounded-3xl p-8 lg:p-12 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
                
                <div class="relative z-10 flex-1 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/30 border border-blue-400/30 text-blue-100 text-xs font-black uppercase tracking-wider mb-4">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        SahelEnergy Lead Engine
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-black mb-4 leading-tight">Can't find exactly what you need?</h2>
                    <p class="text-blue-100 text-lg mb-6 leading-relaxed">
                        Submit a single Quote Request describing your custom energy project. Qualified local vendors will respond with competitive offers. Compare, select the best solution, and power your future.
                    </p>
                    <ul class="flex flex-col sm:flex-row gap-4 sm:gap-8 text-sm font-bold opacity-90 mb-8">
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> One Request</li>
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Multiple Bids</li>
                        <li class="flex items-center gap-2"><svg class="w-5 h-5 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Zero Obligation</li>
                    </ul>
                </div>

                <div class="relative z-10 w-full md:w-auto">
                    <a href="<?php echo e(route('quote.request')); ?>" class="flex items-center justify-center w-full md:w-auto bg-white text-blue-700 px-8 py-4 rounded-xl font-black text-lg shadow-lg hover:scale-105 transition-transform">
                        Start Custom Quote
                    </a>
                </div>
            </div>
        </section>

        <!-- 5. ENERGY SERVICES -->
        <section id="energy-services">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Energy Services & Installation',
                'subtitle' => 'Professional installation, maintenance, repairs, and consultation.',
                'action' => 'Explore Services',
                'action_url' => route('services.index')
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($serviceCategories) && count($serviceCategories)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $serviceCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <a href="<?php echo e(route('services.index', ['category' => $category->slug])); ?>" class="group flex items-center bg-white dark:bg-zinc-900 rounded-xl p-4 shadow-sm border border-zinc-200 dark:border-zinc-800 hover:shadow-md hover:-translate-y-1 transition-all">
                            <div class="w-16 h-16 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800 flex-shrink-0">
                                <img src="<?php echo e(get_image_url($category->image_path, 'service')); ?>" alt="<?php echo e($category->name); ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 px-4 min-w-0">
                                <h4 class="text-base font-bold text-zinc-900 dark:text-white truncate group-hover:text-emerald-600 transition-colors"><?php echo e($category->name); ?></h4>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 truncate"><?php echo e($category->description ?? 'Professional ' . strtolower($category->name)); ?></p>
                                <div class="flex items-center gap-2 mt-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->providers_count > 0): ?>
                                        <span class="bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded text-[10px] font-bold"><?php echo e($category->providers_count); ?> Pros</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <span class="text-[10px] text-zinc-500 dark:text-zinc-400 font-medium">&bull; Near You</span>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 w-8 h-8 rounded-full flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No energy services currently available.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- 6. FEATURED INSTALLERS -->
        <section id="featured-installers">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Certified Installers & Partners', 
                'subtitle' => 'Specialized solar installers, consultants, and equipment suppliers.',
                'action' => 'View All'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $vendors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php echo $__env->make('user.partials.vendor-card', ['vendor' => $vendor], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 2; $i++): ?>
                        <?php echo $__env->make('user.partials.vendor-skeleton', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- 7. FEATURED STORES -->
        <!-- Preserving the marketplace store discovery experience layout -->
        <section id="featured-stores">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Discover Official Stores', 
                'subtitle' => 'Browse verified merchants for direct equipment purchases.',
                'action' => 'Browse Stores'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $vendors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php echo $__env->make('user.partials.vendor-card', ['vendor' => $vendor], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                        No featured stores currently available.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- 8. RECOMMENDED PRODUCTS -->
        <section id="recommended-products">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Recommended For You',
                'subtitle' => 'Based on your energy profile and history.'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($recommendedProducts) && count($recommendedProducts)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recommendedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php echo $__env->make('user.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($fastDeliveryProducts) && count($fastDeliveryProducts)): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $fastDeliveryProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <?php echo $__env->make('user.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php else: ?>
                        <div class="col-span-full py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-dashed border-zinc-200 dark:border-zinc-700">
                            Continue browsing to see recommendations.
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <!-- 9. LEARNING CORNER -->
        <section id="learning-corner">
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Learning Corner',
                'subtitle' => 'Educational guides and resources for your solar journey.'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="<?php echo e(asset('images/placeholder-solar.jpg')); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-amber-400 tracking-wider mb-1 block">Beginner Guide</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Solar Basics 101</h3>
                    </div>
                </a>
                
                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="<?php echo e(asset('images/placeholder-inverter.jpg')); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-blue-400 tracking-wider mb-1 block">Buying Guide</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Choosing an Inverter</h3>
                    </div>
                </a>

                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="<?php echo e(asset('images/placeholder-battery.jpg')); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-purple-400 tracking-wider mb-1 block">Storage</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Battery Buying Guide</h3>
                    </div>
                </a>

                <a href="#" class="group block relative h-48 rounded-2xl overflow-hidden shadow-sm pointer-events-none opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-zinc-900/20 z-10"></div>
                    <img src="<?php echo e(asset('images/placeholder-saving.jpg')); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNlNWU3ZWIiLz48L3N2Zz4='" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 p-5 z-20">
                        <span class="text-[10px] font-black uppercase text-emerald-400 tracking-wider mb-1 block">Efficiency</span>
                        <h3 class="text-white font-bold text-lg leading-tight">Energy Saving Tips</h3>
                    </div>
                </a>
            </div>
        </section>

        <!-- 10. MARKETPLACE TRUST LAYER -->
        <section id="trust-layer">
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
                    <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-500/20 text-purple-600 flex items-center justify-center flex-shrink-0">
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
                        <div class="w-12 h-12 bg-white dark:bg-zinc-900 border-4 border-indigo-500 text-indigo-600 rounded-full flex items-center justify-center font-black mb-4">3</div>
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
            <?php echo $__env->make('user.partials.section-title', [
                'title' => 'Coming Soon to SahelEnergy',
                'subtitle' => 'We are constantly expanding our ecosystem to serve you better.'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PROJECTS\gusau\resources\views\user\home.blade.php ENDPATH**/ ?>