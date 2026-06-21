<?php

use App\Models\User;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

?>

<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border dark:border-zinc-800/50 p-4 mb-6 mt-0">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Market Analytics</h1>
            
            <div>
                <select wire:model.live="period" class="rounded-lg border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-shadow">
                    <option value="today">Today</option>
                    <option value="last_7_days">Last 7 Days</option>
                    <option value="last_30_days">Last 30 Days</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Revenue & Order Clarity KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <div class="flex flex-col gap-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Volume (Orders)</h3>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e(number_format($totalOrders)); ?></p>
            </div>
            <div class="mt-auto text-sm text-zinc-500">
                <span class="font-medium text-blue-600 dark:text-blue-400"><?php echo e($conversionRate); ?>%</span> conversion rate
            </div>
        </div>

        <div class="flex flex-col gap-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total GMV</h3>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">₦<?php echo e(number_format($totalGmv)); ?></p>
            </div>
        </div>

        <div class="flex flex-col gap-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden ring-inset focus-within:ring-green-500">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Platform Commission</h3>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">₦<?php echo e(number_format($platformCommission)); ?></p>
            </div>
        </div>

        <div class="flex flex-col gap-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 relative overflow-hidden">
            <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Vendor Earnings</h3>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">₦<?php echo e(number_format($vendorEarnings)); ?></p>
            </div>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Orders Over Time</h2>
            <div class="h-64 flex items-end gap-[2px] text-zinc-400">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $ordersChart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="flex-1 bg-blue-100 dark:bg-blue-900/50 rounded-t-sm hover:bg-blue-200 dark:hover:bg-blue-800/50 transition-colors" 
                         style="height: <?php echo e(max(($data->total / max(1, $ordersChart->max('total'))) * 100, 2)); ?>%" 
                         title="<?php echo e($data->date); ?>: <?php echo e($data->total); ?> orders"></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="w-full flex justify-center items-center h-full text-sm">No order data available yet.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Completed GMV Over Time</h2>
            <div class="h-64 flex items-end gap-[2px] text-zinc-400">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $revenueChart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="flex-1 bg-green-100 dark:bg-green-900/50 rounded-t-sm hover:bg-green-200 dark:hover:bg-green-800/50 transition-colors" 
                         style="height: <?php echo e(max(($data->total_revenue / max(1, $revenueChart->max('total_revenue'))) * 100, 2)); ?>%" 
                         title="<?php echo e($data->date); ?>: ₦<?php echo e(number_format($data->total_revenue)); ?>"></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="w-full flex justify-center items-center h-full text-sm">No revenue data available yet.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Order Funnel -->
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Order Funnel Drop-off</h2>
            <div class="text-sm font-semibold text-zinc-500">Overall Conversion: <span class="text-blue-600"><?php echo e($conversionRate); ?>%</span></div>
        </div>

        <div class="space-y-4">
            <?php 
                $maxFunnel = max(1, $totalOrders); 
            ?>
            
            <div class="w-full relative group">
                <div class="flex justify-between text-sm mb-1 font-medium text-zinc-600 dark:text-zinc-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-yellow-400"></span> Pending</span> 
                    <span><?php echo e($funnel['pending']); ?> (<?php echo e(round(($funnel['pending'] / $maxFunnel) * 100, 1)); ?>%)</span>
                </div>
                <div class="h-3 bg-zinc-100 rounded-full dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-yellow-400 rounded-full transition-all duration-500" style="width: <?php echo e(($funnel['pending'] / $maxFunnel) * 100); ?>%"></div>
                </div>
            </div>

            <div class="w-full relative group">
                <div class="flex justify-between text-sm mb-1 font-medium text-zinc-600 dark:text-zinc-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-blue-400"></span> Accepted</span> 
                    <span><?php echo e($funnel['accepted']); ?> (<?php echo e(round(($funnel['accepted'] / $maxFunnel) * 100, 1)); ?>%)</span>
                </div>
                <div class="h-3 bg-zinc-100 rounded-full dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-blue-400 rounded-full transition-all duration-500" style="width: <?php echo e(($funnel['accepted'] / $maxFunnel) * 100); ?>%"></div>
                </div>
            </div>

            <div class="w-full relative group">
                <div class="flex justify-between text-sm mb-1 font-medium text-zinc-600 dark:text-zinc-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-indigo-400"></span> Processing</span> 
                    <span><?php echo e($funnel['processing']); ?> (<?php echo e(round(($funnel['processing'] / $maxFunnel) * 100, 1)); ?>%)</span>
                </div>
                <div class="h-3 bg-zinc-100 rounded-full dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-indigo-400 rounded-full transition-all duration-500" style="width: <?php echo e(($funnel['processing'] / $maxFunnel) * 100); ?>%"></div>
                </div>
            </div>

            <div class="w-full relative group">
                <div class="flex justify-between text-sm mb-1 font-medium text-zinc-600 dark:text-zinc-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-500"></span> Completed</span> 
                    <span><?php echo e($funnel['completed']); ?> (<?php echo e(round(($funnel['completed'] / $maxFunnel) * 100, 1)); ?>%)</span>
                </div>
                <div class="h-3 bg-zinc-100 rounded-full dark:bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-green-500 rounded-full transition-all duration-500" style="width: <?php echo e(($funnel['completed'] / $maxFunnel) * 100); ?>%"></div>
                </div>
            </div>

            <div class="w-full relative group mt-6 pt-4 border-t border-dashed border-zinc-200 dark:border-zinc-800">
                <div class="flex justify-between text-sm mb-1 font-medium text-red-600 dark:text-red-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-red-400"></span> Drop-off / Cancelled</span> 
                    <span><?php echo e($funnel['cancelled']); ?> (<?php echo e(round(($funnel['cancelled'] / $maxFunnel) * 100, 1)); ?>%)</span>
                </div>
                <div class="h-3 bg-red-50 rounded-full dark:bg-red-900/20 overflow-hidden">
                    <div class="h-full bg-red-400 rounded-full transition-all duration-500" style="width: <?php echo e(($funnel['cancelled'] / $maxFunnel) * 100); ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Refund & Dispute + Vendor Risk -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Refund & Dispute Analytics -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Refunds & Disputes Overview</h2>
            
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl text-center border border-zinc-100 dark:border-zinc-800">
                    <div class="text-2xl font-bold text-red-600"><?php echo e($approvedRefunds); ?></div>
                    <div class="text-[10px] font-semibold text-zinc-500 uppercase tracking-widest mt-1">Approved Refunds</div>
                </div>
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl text-center border border-zinc-100 dark:border-zinc-800">
                    <div class="text-2xl font-bold text-orange-600"><?php echo e($refundRate); ?>%</div>
                    <div class="text-[10px] font-semibold text-zinc-500 uppercase tracking-widest mt-1">Refund Rate</div>
                </div>
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl text-center border border-zinc-100 dark:border-zinc-800">
                    <div class="text-2xl font-bold text-purple-600"><?php echo e($totalDisputes); ?></div>
                    <div class="text-[10px] font-semibold text-zinc-500 uppercase tracking-widest mt-1">Total Disputes</div>
                </div>
            </div>

            <h3 class="text-sm font-bold text-zinc-700 dark:text-zinc-300 mb-3">Recent Processing</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm whitespace-nowrap">
                    <thead class="text-left text-zinc-500 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="pb-2 font-medium">Order ID</th>
                            <th class="pb-2 font-medium">Customer</th>
                            <th class="pb-2 font-medium">Amount</th>
                            <th class="pb-2 font-medium text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentRefunds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $refund): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <tr class="border-b border-zinc-100 dark:border-zinc-800/50 last:border-0 group">
                                <td class="py-3">
                                    <a href="<?php echo e(route('admin.orders.show', $refund->order_id)); ?>" class="text-blue-600 hover:underline">#<?php echo e($refund->order_id); ?></a>
                                </td>
                                <td class="py-3 text-zinc-700 dark:text-zinc-300"><?php echo e(collect(explode(' ', $refund->user->name ?? 'N/A'))->first()); ?></td>
                                <td class="py-3 font-semibold text-red-600">₦<?php echo e(number_format($refund->amount)); ?></td>
                                <td class="py-3 text-right">
                                    <span class="px-2 py-1 bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300 rounded-md text-xs font-medium"><?php echo e(ucfirst($refund->status)); ?></span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="4" class="py-6 text-center text-zinc-500 text-sm">No recent refunds found.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Vendor Risk Dashboard -->
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50 flex flex-col h-full">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4 border-b border-zinc-100 dark:border-zinc-800 pb-3">Vendor Risk Indicators</h2>
            
            <div class="flex-1 space-y-5 overflow-y-auto pr-2">
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($flaggedVendors->count() > 0 || $lowTrustVendors->count() > 0): ?>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-900/20 p-4 rounded-xl flex flex-col items-center justify-center text-center">
                        <div class="text-sm font-semibold text-red-800 dark:text-red-400 mb-1">Flagged System</div>
                        <div class="text-3xl font-black text-red-600 my-1"><?php echo e($flaggedVendors->count()); ?></div>
                    </div>
                    
                    <div class="bg-orange-50 dark:bg-orange-900/10 border border-orange-100 dark:border-orange-900/20 p-4 rounded-xl flex flex-col items-center justify-center text-center">
                        <div class="text-sm font-semibold text-orange-800 dark:text-orange-400 mb-1">Low Trust (<50)</div>
                        <div class="text-3xl font-black text-orange-600 my-1"><?php echo e($lowTrustVendors->count()); ?></div>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Risk Lists -->
                <div class="space-y-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($riskyVendors->count() > 0): ?>
                    <div>
                        <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2 flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> High Refund Threshold Met</h3>
                        <div class="space-y-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $riskyVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="flex items-center justify-between p-2.5 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800 rounded-lg">
                                    <a href="<?php echo e(route('admin.vendors.show', $vendor->id)); ?>" class="font-medium text-sm text-zinc-900 dark:text-zinc-100 hover:text-blue-600 transition-colors truncate max-w-[150px]"><?php echo e($vendor->name); ?></a>
                                    <span class="text-xs font-bold text-white bg-red-500/90 py-0.5 px-2 rounded-full shadow-sm"><?php echo e($vendor->risk_count); ?> Refunds</span>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($disputeVendors->count() > 0): ?>
                    <div>
                        <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-widest mb-2 flex items-center gap-2"><span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span> High Dispute Threshold Met</h3>
                        <div class="space-y-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $disputeVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="flex items-center justify-between p-2.5 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800 rounded-lg">
                                    <a href="<?php echo e(route('admin.vendors.show', $vendor->id)); ?>" class="font-medium text-sm text-zinc-900 dark:text-zinc-100 hover:text-blue-600 transition-colors truncate max-w-[150px]"><?php echo e($vendor->name); ?></a>
                                    <span class="text-xs font-bold text-white bg-purple-500/90 py-0.5 px-2 rounded-full shadow-sm"><?php echo e($vendor->dispute_count); ?> Disputes</span>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($riskyVendors->count() === 0 && $disputeVendors->count() === 0 && $flaggedVendors->count() === 0 && $lowTrustVendors->count() === 0): ?>
                        <div class="h-32 flex flex-col items-center justify-center text-center px-4 rounded-xl bg-green-50 dark:bg-green-900/10 border border-green-100 dark:border-green-900/20">
                            <?php if (isset($component)) { $__componentOriginal99e1287553cbf55f278732425b3f00bd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal99e1287553cbf55f278732425b3f00bd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.check-circle','data' => ['class' => 'w-8 h-8 text-green-500 mb-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.check-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-8 h-8 text-green-500 mb-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal99e1287553cbf55f278732425b3f00bd)): ?>
<?php $attributes = $__attributesOriginal99e1287553cbf55f278732425b3f00bd; ?>
<?php unset($__attributesOriginal99e1287553cbf55f278732425b3f00bd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal99e1287553cbf55f278732425b3f00bd)): ?>
<?php $component = $__componentOriginal99e1287553cbf55f278732425b3f00bd; ?>
<?php unset($__componentOriginal99e1287553cbf55f278732425b3f00bd); ?>
<?php endif; ?>
                            <p class="text-sm font-semibold text-green-800 dark:text-green-400">All Systems Clear</p>
                            <p class="text-xs text-green-600 dark:text-green-500/70">No high-risk vendors detected in this period.</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Top Vendors & Stores -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Top Vendors (by Revenue)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-zinc-500 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="pb-2 font-medium">Vendor</th>
                            <th class="pb-2 text-right font-medium">Vendor Earnings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <tr class="border-b border-zinc-100 dark:border-zinc-800/50 last:border-0 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="py-3">
                                    <a href="<?php echo e(route('admin.vendors.show', $vendor->id)); ?>" class="font-medium text-zinc-900 dark:text-zinc-100 hover:text-blue-600 flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center text-xs font-bold text-zinc-600 dark:text-zinc-300">
                                            <?php echo e(substr($vendor->name, 0, 1)); ?>

                                        </div>
                                        <?php echo e($vendor->name); ?>

                                    </a>
                                </td>
                                <td class="py-3 text-right text-green-600 font-bold">₦<?php echo e(number_format($vendor->total_revenue)); ?></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="2" class="py-6 text-center text-zinc-500 border border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg">No vendor revenue data available.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Top Stores (by Volume)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-zinc-500 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="pb-2 font-medium">Store</th>
                            <th class="pb-2 text-right font-medium">Items Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topStores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $store): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <tr class="border-b border-zinc-100 dark:border-zinc-800/50 last:border-0 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="py-3">
                                    <a href="<?php echo e(route('admin.stores.show', $store->id)); ?>" class="font-medium text-zinc-900 dark:text-zinc-100 hover:text-blue-600 flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center text-xs font-bold text-zinc-600 dark:text-zinc-300">
                                            <?php if (isset($component)) { $__componentOriginal592e07866628a2032a88f28d47e45f91 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal592e07866628a2032a88f28d47e45f91 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.building-storefront','data' => ['class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.building-storefront'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal592e07866628a2032a88f28d47e45f91)): ?>
<?php $attributes = $__attributesOriginal592e07866628a2032a88f28d47e45f91; ?>
<?php unset($__attributesOriginal592e07866628a2032a88f28d47e45f91); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal592e07866628a2032a88f28d47e45f91)): ?>
<?php $component = $__componentOriginal592e07866628a2032a88f28d47e45f91; ?>
<?php unset($__componentOriginal592e07866628a2032a88f28d47e45f91); ?>
<?php endif; ?>
                                        </div>
                                        <?php echo e($store->name); ?>

                                    </a>
                                </td>
                                <td class="py-3 text-right">
                                    <span class="inline-flex items-center justify-center bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 py-1 px-3 rounded-full text-xs font-bold ring-1 ring-inset ring-blue-700/10 dark:ring-blue-400/20">
                                        <?php echo e(number_format($store->orders_count)); ?> Items
                                    </span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="2" class="py-6 text-center text-zinc-500 border border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg">No store order data available.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Marketplace Category Intelligence -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Top Categories -->
        <div class="lg:col-span-1 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Top Categories</h2>
            <div class="space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-100 dark:border-zinc-800 rounded-xl">
                        <div>
                            <div class="font-medium text-sm text-zinc-900 dark:text-zinc-100"><?php echo e($category->name); ?></div>
                            <div class="text-xs text-zinc-500 mt-1 flex gap-2">
                                <span><i class="fas fa-eye w-3"></i> <?php echo e(number_format($category->views_count)); ?> views</span>
                                <span><i class="fas fa-shopping-bag w-3"></i> <?php echo e(number_format($category->completed_orders_count)); ?> orders</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-orange-600 bg-orange-100 dark:bg-orange-900/30 py-1 px-2.5 rounded-full shadow-sm ring-1 ring-orange-500/20">
                            <?php echo e(number_format($category->popularity_score)); ?> pts
                        </span>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="py-6 text-center text-zinc-500 border border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg text-sm">No category analytics available.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Trending Categories -->
        <div class="lg:col-span-1 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4">Trending Engine Top 10</h2>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $trendingCategoriesAnalytics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="flex items-center gap-3">
                        <div class="text-xs font-black text-zinc-400 dark:text-zinc-500 w-4 text-right"><?php echo e($index + 1); ?></div>
                        <div class="flex-1 flex items-center justify-between p-2 bg-white dark:bg-zinc-900 border-b border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                            <span class="font-medium text-sm text-zinc-700 dark:text-zinc-300 truncate max-w-[140px]"><?php echo e($category->name); ?></span>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-zinc-500">+<?php echo e(number_format($category->weekly_views)); ?> this week</span>
                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="py-6 text-center text-zinc-500 border border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg text-sm">No trending data available.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Category Health Dashboard -->
        <div class="lg:col-span-1 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 border dark:border-zinc-800/50">
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-4 border-b border-zinc-100 dark:border-zinc-800 pb-3">Category Health</h2>
            
            <div class="space-y-4 mt-2">
                <div class="bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-900/20 p-4 rounded-xl flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-red-800 dark:text-red-400">Empty Categories</div>
                        <div class="text-xs text-red-600 dark:text-red-500/70 mt-1">Active but zero listings</div>
                    </div>
                    <div class="text-2xl font-black text-red-600"><?php echo e(number_format($categoryHealth['no_listings'])); ?></div>
                </div>

                <div class="bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700 p-4 rounded-xl flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">Inactive Categories</div>
                        <div class="text-xs text-zinc-500 mt-1">Hidden from public marketplace</div>
                    </div>
                    <div class="text-2xl font-black text-zinc-600 dark:text-zinc-400"><?php echo e(number_format($categoryHealth['inactive'])); ?></div>
                </div>

                <div class="bg-orange-50 dark:bg-orange-900/10 border border-orange-100 dark:border-orange-900/20 p-4 rounded-xl flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-orange-800 dark:text-orange-400">Low Performing</div>
                        <div class="text-xs text-orange-600 dark:text-orange-500/70 mt-1">Popularity score < 10</div>
                    </div>
                    <div class="text-2xl font-black text-orange-600"><?php echo e(number_format($categoryHealth['low_performing'])); ?></div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire\admin\analytics\index.blade.php ENDPATH**/ ?>