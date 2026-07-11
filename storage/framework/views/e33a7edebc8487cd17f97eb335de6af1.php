<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;

?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($store && $store->isPending()): ?>
            <div class="rounded-xl bg-amber-50 p-4 border border-amber-200 dark:bg-amber-500/10 dark:border-amber-500/20 flex gap-3">
                <svg class="h-6 w-6 text-amber-600 dark:text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <h3 class="text-sm font-bold text-amber-800 dark:text-amber-400">Store Pending Approval</h3>
                    <p class="text-sm text-amber-700 dark:text-amber-500 mt-1">Your store is currently under review by our team. You cannot publish listings or receive orders until approved.</p>
                </div>
            </div>
        <?php elseif($store && $store->isSuspended()): ?>
            <div class="rounded-xl bg-red-50 p-4 border border-red-200 dark:bg-red-500/10 dark:border-red-500/20 flex gap-3">
                <svg class="h-6 w-6 text-red-600 dark:text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <h3 class="text-sm font-bold text-red-800 dark:text-red-400">Store Suspended</h3>
                    <p class="text-sm text-red-700 dark:text-red-500 mt-1">Your store has been suspended. Listings are hidden from the marketplace and orders cannot be placed. Please contact support.</p>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        
        
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800/50 p-6 shadow-sm relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-teal-500/10 to-transparent pointer-events-none"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="h-16 w-16 rounded-xl bg-teal-500 text-white flex items-center justify-center text-2xl font-bold shadow-teal-500/30 shadow-lg">
                    <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                </div>
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                        vendor Store
                        <span class="inline-flex ml-2 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border 
                            <?php if($store && $store->isActive()): ?> bg-teal-100 text-teal-800 dark:bg-teal-500/20 dark:text-teal-400 border-teal-200 dark:border-teal-500/30
                            <?php elseif($store && $store->isSuspended()): ?> bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400 border-red-200 dark:border-red-500/30
                            <?php else: ?> bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 border-amber-200 dark:border-amber-500/30 <?php endif; ?>">
                            <?php echo e($store ? ucfirst($store->status) : 'Unknown'); ?> Seller
                        </span>
                    </h1>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Here is what is happening with your store today.</p>
                </div>
            </div>
            
            <div class="relative z-10 flex flex-wrap gap-3 w-full sm:w-auto">
                <a wire:navigate href="<?php echo e(route('vendor.settings')); ?>" class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-lg bg-white dark:bg-zinc-800 px-4 py-2 text-sm font-semibold text-zinc-700 dark:text-zinc-200 shadow-sm ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-all">
                    Store Settings
                </a>
                <a wire:navigate href="<?php echo e(route('vendor.listings', ['filter' => 'product'])); ?>" class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-500 hover:shadow-teal-500/30 transition-all">
                    + Add Product
                </a>
                <a wire:navigate href="<?php echo e(route('vendor.listings', ['filter' => 'service'])); ?>" class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 hover:shadow-indigo-500/30 transition-all">
                    + Add Service
                </a>
                
                <a wire:navigate href="<?php echo e(route('vendor.quotes.index')); ?>" class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 hover:shadow-blue-500/30 transition-all">
                    Quote Requests
                </a>
            </div>
        </div>

        
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-emerald-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Revenue</h3>
                    <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white">₦<?php echo e(number_format($totalRevenue, 2)); ?></p>
                <div class="mt-2 text-xs text-zinc-500"><span class="text-emerald-500 font-medium">+0%</span> from last month</div>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Sales</h3>
                    <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white"><?php echo e($totalSales); ?></p>
                <div class="mt-2 text-xs text-zinc-500"><span class="text-zinc-400 font-medium">0</span> orders this week</div>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-blue-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Active Offerings</h3>
                    <svg class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div class="flex gap-4 mt-1">
                    <div>
                        <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($activeProducts); ?></p>
                        <p class="text-xs text-zinc-500">Products</p>
                    </div>
                    <div class="w-px bg-zinc-200 dark:bg-zinc-700"></div>
                    <div>
                        <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($activeServices); ?></p>
                        <p class="text-xs text-zinc-500">Services</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-pink-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Store Views</h3>
                    <svg class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white"><?php echo e($storeViews); ?></p>
                <div class="mt-2 text-xs text-zinc-500">Last 30 days</div>
            </div>

            
            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-purple-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Open Quotes</h3>
                    <svg class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white"><?php echo e($openQuotes); ?></p>
                <div class="mt-2 text-xs text-zinc-500">Available opportunities</div>
            </div>

            <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-indigo-500/10 transition-transform group-hover:scale-150 duration-500 ease-out"></div>
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Won Projects</h3>
                    <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-3xl font-bold text-zinc-900 dark:text-white"><?php echo e($wonProjects); ?></p>
                <div class="mt-2 text-xs text-zinc-500">Accepted by customers</div>
            </div>
        </div>

        
        <div class="grid gap-6 lg:grid-cols-3">
            
            <div class="lg:col-span-2 rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Recent Sales</h2>
                    <a href="#" class="text-sm font-semibold text-teal-600 hover:text-teal-500 transition-colors">View all &rarr;</a>
                </div>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentSales->isEmpty()): ?>
                <div class="p-12 flex flex-col items-center justify-center text-center">
                    <div class="h-16 w-16 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-4 shadow-inner">
                        <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">No sales completed yet.</p>
                </div>
                <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Order & Item</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Customer</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Amount</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Order Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-zinc-900 dark:text-zinc-200">Payout Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors duration-150">
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm">
                                        <div class="font-medium text-zinc-900 dark:text-zinc-200">#<?php echo e(str_pad($sale->order_id, 4, '0', STR_PAD_LEFT)); ?></div>
                                        <div class="text-zinc-500"><?php echo e($sale->listing->title ?? 'Deleted Item'); ?> (x<?php echo e($sale->quantity); ?>)</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-500 dark:text-zinc-400">
                                        <?php echo e(optional($sale->order->user)->name ?? 'Guest'); ?>

                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-zinc-900 dark:text-zinc-200">
                                        ₦<?php echo e(number_format($sale->price * $sale->quantity, 2)); ?>

                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(optional($sale->order)->status === 'completed'): ?>
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Completed</span>
                                        <?php elseif(optional($sale->order)->status === 'pending'): ?>
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">Pending</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400"><?php echo e(ucfirst(optional($sale->order)->status ?? 'Unknown')); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sale->payout_status === 'paid'): ?>
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">Paid</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400">Unpaid</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden flex flex-col">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-900/50">
                    <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Quote Centre</h2>
                </div>
                
                <div class="p-6 flex-grow flex flex-col gap-4">
                    <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Open Quote Requests</span>
                        <span class="font-bold text-zinc-900 dark:text-white"><?php echo e($openQuotes); ?></span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Pending Responses</span>
                        <span class="font-bold text-zinc-900 dark:text-white"><?php echo e($pendingResponses); ?></span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-zinc-100 dark:border-zinc-800">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Accepted Quotes</span>
                        <span class="font-bold text-indigo-600 dark:text-indigo-400"><?php echo e($wonProjects); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Expiring Opportunities</span>
                        <span class="font-bold text-amber-600 dark:text-amber-400"><?php echo e($expiringOpportunities); ?></span>
                    </div>
                </div>

                <div class="p-6 pt-0 mt-auto">
                    <a wire:navigate href="<?php echo e(route('vendor.quotes.index')); ?>" class="w-full flex items-center justify-center gap-2 rounded-lg bg-zinc-900 dark:bg-zinc-100 px-4 py-2.5 text-sm font-semibold text-white dark:text-zinc-900 shadow-sm hover:bg-zinc-800 dark:hover:bg-white transition-all">
                        View Quotes &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>
    </div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/vendor/dashboard.blade.php ENDPATH**/ ?>