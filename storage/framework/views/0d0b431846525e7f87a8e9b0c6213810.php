<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SahelEnergy - Premium Solar Solutions & Energy Services</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: { sans: ['Inter', 'sans-serif'] },
                    }
                }
            }
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>
<body class="antialiased bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans selection:bg-indigo-500/30 selection:text-indigo-900">

    
    <nav class="fixed top-0 w-full z-50 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800 transition-all">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-500/30">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="font-extrabold text-xl tracking-tight hidden sm:block">Sahel<span class="text-indigo-600">Energy</span></span>
            </div>
            
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-zinc-600 dark:text-zinc-300">
                <a href="#product-marketplace" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Solar Products</a>
                <a href="#service-marketplace" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Energy Services</a>
                <a href="#b2b-solutions" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Commercial</a>
            </div>

            <div class="flex items-center gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php
                            $dashboardUrl = route('dashboard');
                            if (auth()->user()->isAdmin()) $dashboardUrl = route('admin.dashboard');
                            elseif (auth()->user()->isVendor()) $dashboardUrl = route('vendor.dashboard');
                        ?>
                        <a href="<?php echo e($dashboardUrl); ?>" class="text-sm font-bold bg-zinc-100 dark:bg-zinc-800 px-4 py-2 rounded-full hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-colors">My Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-sm font-semibold hover:text-indigo-600 transition-colors">Log in</a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="text-sm font-semibold bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-4 py-2 rounded-full hover:-translate-y-0.5 hover:shadow-lg transition-all">Sign up &rarr;</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </nav>

    
    <section id="hero" class="relative pt-32 pb-16 sm:pt-40 sm:pb-24 overflow-hidden">
        
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-indigo-100 via-transparent to-transparent dark:from-indigo-900/10 pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 h-[500px] w-[500px] rounded-full bg-indigo-500/20 dark:bg-indigo-600/10 blur-[100px] -z-10 pointer-events-none"></div>
        <div class="absolute top-32 -left-24 h-96 w-96 rounded-full bg-purple-500/20 dark:bg-purple-600/10 blur-[80px] -z-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-sm font-semibold mb-6 ring-1 ring-inset ring-indigo-500/20">
                <span class="flex h-2 w-2 rounded-full bg-indigo-600 animate-pulse"></span>
                Powering the Future Together
            </div>
            <h1 class="mx-auto max-w-5xl text-5xl font-extrabold tracking-tight sm:text-7xl text-balance">
                Discover exceptional <span class="bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-500 bg-clip-text text-transparent bg-[length:200%_auto] animate-gradient">solar solutions</span> and energy services.
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-zinc-600 dark:text-zinc-400 text-balance leading-relaxed">
                Connect with verified installers, explore premium solar equipment, and easily request competitive quotes tailored exactly to your energy needs.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?php echo e(route('quote.request')); ?>" class="w-full sm:w-auto rounded-full bg-indigo-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition-all hover:-translate-y-1 hover:shadow-xl hover:bg-indigo-500">
                    Request a Quote
                </a>
                <a href="#product-marketplace" class="w-full sm:w-auto rounded-full bg-white dark:bg-zinc-900 px-8 py-3.5 text-sm font-bold text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-200 dark:ring-zinc-800 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800 flex items-center justify-center gap-2">
                    Browse Products
                </a>
                <a href="#service-marketplace" class="w-full sm:w-auto rounded-full bg-white dark:bg-zinc-900 px-8 py-3.5 text-sm font-bold text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-200 dark:ring-zinc-800 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800 flex items-center justify-center gap-2">
                    Browse Services
                </a>
            </div>
        </div>
    </section>

    
    <section id="quick-actions" class="py-12 bg-white dark:bg-zinc-900 border-y border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="<?php echo e(route('quote.request')); ?>" class="group flex items-center gap-4 p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800 hover:border-indigo-200 dark:hover:border-indigo-500/30 transition-all">
                    <div class="h-12 w-12 rounded-xl bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Request Quote</h3>
                        <p class="text-xs text-zinc-500">Get multiple bids</p>
                    </div>
                </a>
                
                <a href="#product-marketplace" class="group flex items-center gap-4 p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800 hover:border-indigo-200 dark:hover:border-indigo-500/30 transition-all">
                    <div class="h-12 w-12 rounded-xl bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Shop Solar</h3>
                        <p class="text-xs text-zinc-500">Panels, inverters & more</p>
                    </div>
                </a>

                <a href="#service-marketplace" class="group flex items-center gap-4 p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800 hover:border-indigo-200 dark:hover:border-indigo-500/30 transition-all">
                    <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Find Installers</h3>
                        <p class="text-xs text-zinc-500">Verified professionals</p>
                    </div>
                </a>

                <a href="#b2b-solutions" class="group flex items-center gap-4 p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800 hover:border-indigo-200 dark:hover:border-indigo-500/30 transition-all">
                    <div class="h-12 w-12 rounded-xl bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">Commercial</h3>
                        <p class="text-xs text-zinc-500">B2B Energy Solutions</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($featuredCategories) && $featuredCategories->isNotEmpty()): ?>
    <section id="product-marketplace" class="py-20 bg-white dark:bg-zinc-900 border-b border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">Featured Solar Categories</h2>
                    <p class="text-zinc-500 mt-2">Explore premium solar panels, inverters, batteries, and accessories.</p>
                </div>
            </div>
            
            <div class="flex overflow-x-auto pb-6 sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-6 snap-x sm:snap-none -mx-6 px-6 sm:mx-0 sm:px-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $featuredCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <a href="<?php echo e(route('category.show', $category->slug)); ?>" class="group flex flex-col p-6 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800/50 hover:border-indigo-200 dark:hover:border-indigo-500/30 hover:shadow-sm transition-all duration-300 min-w-[280px] sm:min-w-0 snap-center">
                        <div class="flex items-start justify-between mb-4">
                            <div class="h-14 w-14 rounded-2xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-100 dark:border-zinc-800 flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon): ?>
                                    <i class="<?php echo e($category->icon); ?> text-2xl"></i>
                                <?php elseif($category->image_path): ?>
                                    <img src="<?php echo e(Storage::url($category->image_path)); ?>" alt="<?php echo e($category->name); ?>" class="h-8 w-8 object-contain">
                                <?php else: ?>
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->children_count > 0): ?>
                            <span class="bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 text-xs font-semibold px-2 py-1 rounded-md">
                                <?php echo e($category->children_count); ?> Sub<?php echo e($category->children_count > 1 ? 's' : ''); ?>

                            </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <h3 class="font-bold text-lg text-zinc-900 dark:text-zinc-100 line-clamp-1 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors"><?php echo e($category->name); ?></h3>
                        <p class="text-sm text-zinc-500 mt-1 line-clamp-2 mb-4 flex-grow"><?php echo e($category->description ?? 'Explore premium solar equipment.'); ?></p>
                        
                        <div class="mt-auto pt-4 border-t border-zinc-100 dark:border-zinc-800/50 flex items-center justify-between text-sm">
                            <span class="text-zinc-600 dark:text-zinc-400 font-medium"><?php echo e(number_format($category->approved_listings_count ?? 0)); ?> Products</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-semibold group-hover:translate-x-1 transition-transform">Browse &rarr;</span>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section id="trust-layer" class="py-16 bg-zinc-50 dark:bg-zinc-950/50 border-b border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white mb-10">Why Choose SahelEnergy?</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="flex flex-col items-center">
                    <div class="h-16 w-16 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400 flex items-center justify-center mb-4">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Verified Vendors</h3>
                    <p class="text-sm text-zinc-500">Every installer and supplier is fully vetted for quality and reliability.</p>
                </div>

                <div class="flex flex-col items-center">
                    <div class="h-16 w-16 rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 flex items-center justify-center mb-4">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Secure Transactions</h3>
                    <p class="text-sm text-zinc-500">Your payments and project funds are protected every step of the way.</p>
                </div>

                <div class="flex flex-col items-center">
                    <div class="h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400 flex items-center justify-center mb-4">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Local Support</h3>
                    <p class="text-sm text-zinc-500">Access professionals in your area for immediate assistance and maintenance.</p>
                </div>

                <div class="flex flex-col items-center">
                    <div class="h-16 w-16 rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 flex items-center justify-center mb-4">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2">Quality Assured</h3>
                    <p class="text-sm text-zinc-500">Only top-tier equipment and expert services make it to our marketplace.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="lead-engine" class="py-20 bg-indigo-600 dark:bg-indigo-900">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-white mb-4">How Our Quote Process Works</h2>
            <p class="text-indigo-100 mb-12 max-w-2xl mx-auto">Skip the hassle of calling multiple installers. We bring the best solar bids directly to you.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-8 mb-12 relative">
                <div class="hidden sm:block absolute top-8 left-[10%] right-[10%] h-0.5 bg-indigo-400/50 -z-0"></div>
                
                <div class="flex flex-col items-center relative z-10">
                    <div class="h-16 w-16 rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold text-2xl shadow-lg mb-4">1</div>
                    <h3 class="font-bold text-white mb-2">Submit Request</h3>
                    <p class="text-sm text-indigo-100">Tell us about your energy needs and location.</p>
                </div>
                
                <div class="flex flex-col items-center relative z-10">
                    <div class="h-16 w-16 rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold text-2xl shadow-lg mb-4">2</div>
                    <h3 class="font-bold text-white mb-2">Vendors Respond</h3>
                    <p class="text-sm text-indigo-100">Qualified local professionals send their competitive bids.</p>
                </div>
                
                <div class="flex flex-col items-center relative z-10">
                    <div class="h-16 w-16 rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold text-2xl shadow-lg mb-4">3</div>
                    <h3 class="font-bold text-white mb-2">Review Quotes</h3>
                    <p class="text-sm text-indigo-100">Compare pricing, timelines, and warranties securely.</p>
                </div>
                
                <div class="flex flex-col items-center relative z-10">
                    <div class="h-16 w-16 rounded-full bg-white text-indigo-600 flex items-center justify-center font-bold text-2xl shadow-lg mb-4">4</div>
                    <h3 class="font-bold text-white mb-2">Choose Best Solution</h3>
                    <p class="text-sm text-indigo-100">Select the proposal that perfectly fits your budget and needs.</p>
                </div>
            </div>
            
            <a href="<?php echo e(route('quote.request')); ?>" class="inline-flex items-center gap-2 rounded-full bg-white text-indigo-600 px-8 py-4 font-bold shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all">
                Request a Quote Now
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($trendingCategories) && $trendingCategories->isNotEmpty()): ?>
    <section id="service-marketplace" class="py-20 bg-zinc-50 dark:bg-zinc-950/50 border-b border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white flex items-center gap-2">
                        Trending Energy Services
                        <svg class="h-6 w-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path></svg>
                    </h2>
                    <p class="text-zinc-500 mt-2">Top requested services from installation to maintenance.</p>
                </div>
            </div>
            
            <div class="flex overflow-x-auto pb-6 gap-4 snap-x -mx-6 px-6 sm:mx-0 sm:px-0">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $trendingCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <a href="<?php echo e(route('category.show', $category->slug)); ?>" class="flex-none snap-center group relative overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-indigo-500 shadow-sm hover:shadow-md transition-all duration-300 w-64 p-5 flex flex-col">
                        <div class="flex justify-between items-start mb-4">
                            <div class="h-12 w-12 rounded-xl bg-orange-50 dark:bg-orange-900/10 text-orange-500 flex items-center justify-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon): ?>
                                    <i class="<?php echo e($category->icon); ?> text-xl"></i>
                                <?php else: ?>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <span class="inline-flex items-center gap-1 py-0.5 px-2 rounded-full text-xs font-bold bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400">
                                Trending
                            </span>
                        </div>
                        <h3 class="font-bold text-zinc-900 dark:text-white mb-1 group-hover:text-indigo-600 dark:group-hover:text-indigo-400"><?php echo e($category->name); ?></h3>
                        <p class="text-xs text-zinc-500 mb-4"><?php echo e(number_format($category->approved_listings_count ?? 0)); ?> active listings</p>
                        
                        <div class="mt-auto w-full h-1 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                            <div class="h-full bg-orange-400 rounded-full" style="width: <?php echo e(min(100, max(10, $category->popularity_score ?? 10))); ?>%"></div>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section id="b2b-solutions" class="py-20 bg-white dark:bg-zinc-900 border-b border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="lg:w-1/2">
                    <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white mb-4">Commercial & Institutional Solutions</h2>
                    <p class="text-zinc-600 dark:text-zinc-400 mb-8 text-lg">Power your business operations with reliable, scalable solar energy systems. Tailored for heavy-duty requirements.</p>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-900 dark:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-zinc-900 dark:text-white">Schools & Hospitals</h4>
                                <p class="text-sm text-zinc-500">Uninterrupted power for critical institutional needs.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-900 dark:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-zinc-900 dark:text-white">Farms & Agriculture</h4>
                                <p class="text-sm text-zinc-500">Solar irrigation and rural off-grid systems.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-900 dark:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-zinc-900 dark:text-white">Offices & Factories</h4>
                                <p class="text-sm text-zinc-500">Reduce overhead costs and stabilize productivity.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="rounded-3xl bg-zinc-100 dark:bg-zinc-800 p-8 text-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500/10 to-transparent"></div>
                        <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-4 relative z-10">Need a Commercial Quote?</h3>
                        <p class="text-zinc-600 dark:text-zinc-400 mb-8 relative z-10">Use our centralized quote engine to describe your commercial project and receive comprehensive proposals from our top-tier B2B vendors.</p>
                        <a href="<?php echo e(route('quote.request')); ?>" class="inline-flex rounded-full bg-indigo-600 px-8 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-500 relative z-10">Request Project Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="latest-offerings" class="py-24 bg-zinc-50 dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12 flex flex-col sm:flex-row justify-between items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl text-zinc-900 dark:text-white">Newly Added Offerings</h2>
                    <p class="mt-4 text-zinc-600 dark:text-zinc-400">Discover hand-picked items and premium services from our trusted vendors.</p>
                </div>
                <a href="<?php echo e(route('register')); ?>" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 flex items-center gap-1">
                    View Complete Catalog <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestListings ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="group flex flex-col rounded-3xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="aspect-[4/3] bg-zinc-100 dark:bg-zinc-800 relative overflow-hidden">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($listing->images)): ?>
                                <img src="<?php echo e(Storage::url($listing->images[0])); ?>" alt="<?php echo e($listing->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            
                            
                            <div class="absolute bottom-4 left-4 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-sm rounded-full px-3 py-1 font-bold text-zinc-900 dark:text-white shadow-lg border border-zinc-200 dark:border-zinc-700">
                                $<?php echo e(number_format($listing->price, 2)); ?>

                            </div>
                        </div>
                        
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">
                                    <?php echo e($listing->type === 'product' ? 'Product' : 'Service'); ?>

                                </span>
                                <span class="text-xs text-zinc-500 truncate"><?php echo e($listing->category->name ?? 'Uncategorized'); ?></span>
                            </div>
                            
                            <h3 class="font-bold text-zinc-900 dark:text-white text-lg line-clamp-1 mb-1 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                <?php echo e($listing->title); ?>

                            </h3>
                            
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 line-clamp-2 mb-4">
                                <?php echo e($listing->description); ?>

                            </p>
                            
                            <div class="mt-auto pt-4 border-t border-zinc-100 dark:border-zinc-800/50 flex items-center justify-between">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->store && $listing->store->slug): ?>
                                    <a href="<?php echo e(route('store.show', $listing->store->slug)); ?>" class="flex items-center gap-2 group/store hover:opacity-80 transition-opacity">
                                        <div class="h-6 w-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold shadow-sm group-hover/store:bg-indigo-600 group-hover/store:text-white transition-colors">
                                            <?php echo e(substr($listing->store->name ?? 'S', 0, 1)); ?>

                                        </div>
                                        <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 truncate w-24 group-hover/store:text-indigo-600 dark:group-hover/store:text-indigo-400 transition-colors"><?php echo e($listing->store->name ?? 'Store'); ?></span>
                                    </a>
                                    <a href="<?php echo e(route('store.show', $listing->store->slug)); ?>" class="text-zinc-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" title="Visit Store">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    </a>
                                <?php else: ?>
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">S</div>
                                        <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400 truncate w-24">Store</span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 4; $i++): ?>
                        <div class="group flex flex-col rounded-3xl bg-white dark:bg-zinc-900 shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden opacity-60 pointer-events-none">
                            <div class="aspect-[4/3] bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-300">
                                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="p-5 flex flex-col">
                                <h3 class="font-bold text-zinc-400 mb-2">Placeholder Listing <?php echo e($i); ?></h3>
                                <div class="h-2 w-full bg-zinc-200 dark:bg-zinc-800 rounded mb-2"></div>
                                <div class="h-2 w-2/3 bg-zinc-200 dark:bg-zinc-800 rounded mb-4"></div>
                                <div class="font-bold text-zinc-500">$99.00</div>
                            </div>
                        </div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($latestListings ?? collect())->count() > 0): ?>
            <div class="mt-12 text-center">
                <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center gap-2 rounded-full bg-zinc-900 dark:bg-white px-6 py-3 text-sm font-bold text-white dark:text-zinc-900 shadow-sm hover:-translate-y-0.5 transition-transform">
                    Sign up to see more
                </a>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    
    <section id="learning-center" class="py-20 bg-white dark:bg-zinc-900 border-t border-zinc-100 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white mb-10 text-center">Energy Learning Center</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <a href="#" class="group block rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 hover:shadow-md transition-all">
                    <div class="h-10 w-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2 group-hover:text-indigo-600 transition-colors">Solar Basics</h3>
                    <p class="text-sm text-zinc-500">Understand how solar energy works and how it can power your home.</p>
                </a>
                
                <a href="#" class="group block rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 hover:shadow-md transition-all">
                    <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2 group-hover:text-indigo-600 transition-colors">Choosing an Inverter</h3>
                    <p class="text-sm text-zinc-500">A guide to finding the right inverter for your specific load needs.</p>
                </a>
                
                <a href="#" class="group block rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 hover:shadow-md transition-all">
                    <div class="h-10 w-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2 group-hover:text-indigo-600 transition-colors">Battery Buying Guide</h3>
                    <p class="text-sm text-zinc-500">Learn about lithium-ion vs tubular batteries and longevity.</p>
                </a>
                
                <a href="#" class="group block rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 hover:shadow-md transition-all">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h3 class="font-bold text-zinc-900 dark:text-white mb-2 group-hover:text-indigo-600 transition-colors">Energy Saving Tips</h3>
                    <p class="text-sm text-zinc-500">Practical advice to lower consumption and maximize solar efficiency.</p>
                </a>
            </div>
        </div>
    </section>

    
    <?php echo $__env->make('user.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>
</html><?php /**PATH C:\PROJECTS\gusau\resources\views/welcome.blade.php ENDPATH**/ ?>