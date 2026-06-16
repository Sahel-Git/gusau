<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

?>

<div class="flex flex-col gap-6 w-full max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
    
    <div class="mt-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Store Analytics
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Detailed performance metrics for your products.</p>
        </div>
        <div>
            <select wire:model.live="range" class="bg-white dark:bg-zinc-800 text-sm font-medium text-zinc-700 dark:text-zinc-200 shadow-sm ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 rounded-lg px-3 py-1.5 focus:border-indigo-500 focus:ring-indigo-500">
                <option value="7days">Last 7 Days (Weekly)</option>
                <option value="30days">Last 30 Days (Monthly)</option>
                <option value="12months">Last 12 Months (Annual)</option>
            </select>
        </div>
    </div>

    
    <div class="grid gap-6 sm:grid-cols-4">
        <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Revenue (All Time)</h3>
            <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">₦<?php echo e(number_format($this->metrics->totalRevenue, 2)); ?></p>
        </div>
        <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Orders (All Time)</h3>
            <p class="text-3xl font-bold text-zinc-900 dark:text-white"><?php echo e($this->metrics->totalOrders); ?></p>
        </div>
        <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 bg-indigo-50/50 dark:bg-indigo-900/10">
            <h3 class="text-sm font-medium text-indigo-600/80 dark:text-indigo-400/80">Revenue (Selected Range)</h3>
            <p class="text-3xl font-bold text-indigo-700 dark:text-indigo-400">₦<?php echo e(number_format($this->metrics->recentRevenue, 2)); ?></p>
        </div>
        <div class="flex flex-col gap-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 bg-indigo-50/50 dark:bg-indigo-900/10">
            <h3 class="text-sm font-medium text-indigo-600/80 dark:text-indigo-400/80">Orders (Selected Range)</h3>
            <p class="text-3xl font-bold text-indigo-700 dark:text-indigo-400"><?php echo e($this->metrics->recentOrders); ?></p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        
        <div class="lg:col-span-2 rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 overflow-hidden">
            <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800 flex items-center justify-between bg-zinc-50 dark:bg-zinc-900/50">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Sales Over Time</h2>
            </div>
            <div class="p-6">
                <!-- Fallback simplified UI Chart simulation since adding massive JS libraries violates minimal MVP -->
                <div class="relative h-64 w-full flex items-end justify-between gap-2 pt-10" x-data="{
                    sales: <?php echo e($this->metrics->chartSales); ?>,
                    dates: <?php echo e($this->metrics->chartDates); ?>

                }">
                    <?php
                        $maxSale = max(json_decode($this->metrics->chartSales)) ?: 1;
                    ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = json_decode($this->metrics->chartSales); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $saleAmount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $heightPercentage = ($saleAmount / $maxSale) * 100;
                            // Ensure a minimum height so 0 values have a sliver
                            $heightPercentage = max($heightPercentage, 2); 
                        ?>
                        
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="relative w-full rounded-t-sm bg-indigo-100 hover:bg-indigo-500 dark:bg-indigo-900/30 dark:hover:bg-indigo-500/80 transition-colors" style="height: <?php echo e($heightPercentage); ?>%;">
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 bg-zinc-800 text-white text-xs px-2 py-1 rounded shadow pointer-events-none transition-opacity whitespace-nowrap z-10">
                                    ₦<?php echo e(number_format($saleAmount, 2)); ?>

                                </div>
                            </div>
                            <span class="text-[10px] sm:text-xs text-zinc-500 -rotate-45 origin-top-left sm:rotate-0 sm:origin-center mt-2"><?php echo e(json_decode($this->metrics->chartDates)[$index]); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 py-5 flex flex-col h-full">
            <div class="px-6 pb-4 border-b border-zinc-200 dark:border-zinc-800 mb-2">
                <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Top Products (Selected Range)</h2>
            </div>
            
            <div class="flex-1 overflow-y-auto px-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->metrics->topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="py-3 flex items-center justify-between <?php echo e(!$loop->last ? 'border-b border-zinc-100 dark:border-zinc-800/50' : ''); ?>">
                        <div class="flex-1 min-w-0 pr-4">
                            <h4 class="text-sm font-semibold text-zinc-900 dark:text-white truncate">
                                <?php echo e(optional($top->listing)->title ?? 'Unknown'); ?>

                            </h4>
                            <p class="text-xs text-zinc-500"><?php echo e($top->total_sold); ?> sold</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="text-sm font-bold text-teal-600 dark:text-teal-400">₦<?php echo e(number_format($top->total_revenue, 2)); ?></span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="py-8 text-center flex flex-col items-center">
                        <svg class="h-8 w-8 text-zinc-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <p class="text-sm text-zinc-500">Not enough data to determine top products.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/vendor/analytics.blade.php ENDPATH**/ ?>