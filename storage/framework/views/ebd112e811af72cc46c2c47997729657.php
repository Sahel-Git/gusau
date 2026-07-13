<?php

$user = auth()->user();
$ordersCount = 0; // Placeholder until Orders backend is built
$savedItemsCount = 0; // Placeholder
$totalSpent = 0;

$quoteRequestsCount = \App\Models\QuoteRequest::where('user_id', $user->id)->count();

$recentQuotes = \App\Models\QuoteRequest::where('user_id', $user->id)
    ->withCount('responses')
    ->latest()
    ->take(4)
    ->get();

$recentOrders = [];

?>


<?php $__env->startSection('content'); ?>
<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-500 via-purple-600 to-indigo-700 p-8 text-white shadow-lg">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    Welcome back, <?php echo e(explode(' ', $user->name)[0]); ?>

                </h1>
                <p class="mt-3 max-w-2xl text-indigo-100 text-lg">
                    Manage your energy projects, track active quotes, and oversee your solar installations securely.
                </p>
            </div>
            <div class="mt-6 md:mt-0 flex items-center gap-4">
                <a href="<?php echo e(route('home')); ?>" class="rounded-full bg-white px-6 py-2.5 text-sm font-bold text-indigo-600 shadow-sm transition-all hover:bg-indigo-50 hover:scale-105">
                    Back to Homepage
                </a>
            </div>
        </div>
        
        <div class="absolute -right-20 -top-24 h-96 w-96 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-20 h-72 w-72 rounded-full bg-purple-400/20 blur-3xl pointer-events-none"></div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-2">
        <a href="<?php echo e(route('quote.request')); ?>" class="group flex flex-col items-center justify-center p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-indigo-300 dark:hover:border-indigo-500/30 transition-all text-center">
            <div class="h-10 w-10 mb-2 rounded-full bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-indigo-600">Request Quote</span>
        </a>
        
        <a href="<?php echo e(route('products.index')); ?>" class="group flex flex-col items-center justify-center p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-amber-300 dark:hover:border-amber-500/30 transition-all text-center">
            <div class="h-10 w-10 mb-2 rounded-full bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-amber-600">Browse Products</span>
        </a>

        <a href="<?php echo e(route('services.index')); ?>" class="group flex flex-col items-center justify-center p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-emerald-300 dark:hover:border-emerald-500/30 transition-all text-center">
            <div class="h-10 w-10 mb-2 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-emerald-600">Browse Services</span>
        </a>

        <a href="<?php echo e(route('user.quotes.index')); ?>" class="group flex flex-col items-center justify-center p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm hover:border-blue-300 dark:hover:border-blue-500/30 transition-all text-center">
            <div class="h-10 w-10 mb-2 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <span class="text-sm font-bold text-zinc-900 dark:text-white group-hover:text-blue-600">My Quotes</span>
        </a>
    </div>

    
    <div class="grid gap-6 sm:grid-cols-3 mt-2">
        <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Active Quotes</h3>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($quoteRequestsCount); ?></p>
            </div>
        </div>

        <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Orders</h3>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($ordersCount); ?></p>
            </div>
        </div>

        <div class="flex items-center gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Saved Items</h3>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($savedItemsCount); ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 mb-4">
        
        <div class="lg:col-span-2">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">Recent Quote Requests</h2>
                <a href="<?php echo e(route('user.quotes.index')); ?>" class="text-sm font-bold text-indigo-600 hover:text-indigo-500">View All &rarr;</a>
            </div>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($recentQuotes ?? []) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentQuotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="bg-white dark:bg-zinc-900 rounded-xl p-5 border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-zinc-900 dark:text-white line-clamp-1 flex-1 pr-2"><?php echo e($quote->title); ?></h3>
                                <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                                        'active' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-400',
                                        'closed' => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                                        'cancelled' => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/20 dark:text-zinc-400',
                                        'expired' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                                    ];
                                    $colorClass = $statusColors[$quote->status] ?? 'bg-zinc-100 text-zinc-800';
                                ?>
                                <span class="text-xs px-2.5 py-1 rounded-full <?php echo e($colorClass); ?> font-semibold uppercase shrink-0">
                                    <?php echo e($quote->status); ?>

                                </span>
                            </div>
                            <div class="text-sm text-zinc-500 dark:text-zinc-400 mb-4"><?php echo e($quote->created_at->format('M d, Y')); ?> &bull; <?php echo e($quote->location ?? 'Anywhere'); ?></div>
                        </div>
                        <div class="flex justify-between items-center border-t border-zinc-100 dark:border-zinc-800 pt-3">
                            <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800 px-3 py-1 rounded-full">
                                <?php echo e($quote->responses_count); ?> Response<?php echo e($quote->responses_count !== 1 ? 's' : ''); ?>

                            </span>
                            <a href="<?php echo e(route('user.quotes.show', $quote)); ?>" class="text-sm font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800">View Details</a>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="py-12 text-center text-zinc-500 bg-zinc-50 dark:bg-zinc-900/50 rounded-2xl border border-zinc-200 dark:border-zinc-800 border-dashed">
                    <div class="h-12 w-12 mx-auto rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-3">
                        <svg class="h-6 w-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="font-medium text-zinc-900 dark:text-white">No active quotes</p>
                    <p class="text-sm mt-1 mb-4 text-zinc-500">Get multiple bids for your next energy project.</p>
                    <a href="<?php echo e(route('quote.request')); ?>" class="text-sm font-bold text-indigo-600 hover:text-indigo-500">Request a Quote</a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Recent Orders</h2>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($recentOrders ?? []) > 0): ?>
                    <div class="flex flex-col gap-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentOrders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="bg-white dark:bg-zinc-900 rounded-xl p-4 border border-zinc-200 dark:border-zinc-800 shadow-sm flex justify-between items-center">
                            <div>
                                <div class="font-bold text-sm text-zinc-900 dark:text-white">Order #<?php echo e($order->id); ?></div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400"><?php echo e($order->created_at->format('M d')); ?></div>
                            </div>
                            <span class="text-[10px] px-2 py-0.5 rounded-full <?php if($order->status == 'completed'): ?> bg-green-100 text-green-700 <?php elseif($order->status == 'pending'): ?> bg-yellow-100 text-yellow-700 <?php else: ?> bg-zinc-100 text-zinc-700 <?php endif; ?> font-semibold uppercase">
                                <?php echo e($order->status); ?>

                            </span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="py-6 text-center text-zinc-500 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 border-dashed text-sm">
                        No recent orders.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Saved Items</h2>
                </div>
                <div class="py-6 text-center text-zinc-500 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 border-dashed text-sm">
                    No items saved yet.
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PROJECTS\gusau\resources\views\user\dashboard.blade.php ENDPATH**/ ?>