<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Refund;
use Illuminate\Support\Facades\DB;
use App\Services\TrustScoreService;

?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Order #<?php echo e($order->id); ?></h1>
        </div>
        
        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
            <?php echo e($order->status === 'completed' ? 'bg-green-100 text-green-800' : ''); ?>

            <?php echo e($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ''); ?>

            <?php echo e($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : ''); ?>

            <?php echo e($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : ''); ?>

            <?php echo e(!in_array($order->status, ['completed', 'pending', 'cancelled', 'processing']) ? 'bg-gray-100 text-gray-800' : ''); ?>

        ">
            <?php echo e(ucfirst(str_replace('_', ' ', $order->status))); ?>

        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- SECTION 1: ORDER SUMMARY -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Order Summary</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Order ID</p>
                        <p class="font-medium text-gray-900">#<?php echo e($order->id); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Amount</p>
                        <p class="font-medium text-gray-900">₦<?php echo e(number_format($order->total_amount, 2)); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Order Status</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->status === 'completed'): ?>
                            <span class="inline-flex text-sm font-medium text-green-700 bg-green-50 px-2 py-1 rounded-md border border-green-200">Completed</span>
                        <?php else: ?>
                            <select wire:change="updateStatus($event.target.value)" class="text-sm rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 w-full py-1">
                                <option value="<?php echo e($order->status); ?>"><?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->getAllowedStatuses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($opt !== $order->status): ?>
                                        <option value="<?php echo e($opt); ?>"><?php echo e(ucwords(str_replace('_', ' ', $opt))); ?></option>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Method</p>
                        <p class="font-medium text-gray-900 uppercase"><?php echo e(str_replace('_', ' ', $order->payment_method)); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Status</p>
                        <p class="font-medium text-gray-900"><?php echo e(ucfirst($order->payment_status)); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Created At</p>
                        <p class="font-medium text-gray-900"><?php echo e($order->created_at->format('M d, Y h:i A')); ?></p>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: VENDOR BREAKDOWN -->
            <div class="space-y-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-2 border-b pb-2">Vendor Breakdown</h2>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $groupedOrderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storeId => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $store = $items->first()->store;
                    ?>
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-50">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-md font-bold text-gray-800"><?php echo e(optional($store)->name ?? 'Unknown Store'); ?></h3>
                                <p class="text-sm text-gray-500">Vendor: <?php echo e(optional(optional($store)->user)->name ?? 'Unknown Vendor'); ?></p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item name</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price unit</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Earnings</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commission</th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Payout status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo e(optional($item->listing)->title ?? $item->product_name ?? $item->item_name ?? $item->title ?? 'Item #' . $item->id); ?>

                                                </div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                                <?php echo e($item->quantity); ?>

                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                                ₦<?php echo e(number_format($item->price, 2)); ?>

                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                ₦<?php echo e(number_format($item->earnings ?? 0, 2)); ?>

                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                ₦<?php echo e(number_format($item->commission_amount ?? 0, 2)); ?>

                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-right">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?php echo e(strtolower($item->payout_status) === 'paid' ? 'bg-green-100 text-green-800' : ''); ?>

                                                    <?php echo e(strtolower($item->payout_status) === 'pending' ? 'bg-yellow-100 text-yellow-800' : ''); ?>

                                                    <?php echo e(strtolower($item->payout_status) === 'failed' ? 'bg-red-100 text-red-800' : ''); ?>

                                                    <?php echo e(!in_array(strtolower($item->payout_status), ['paid', 'pending', 'failed']) ? 'bg-gray-100 text-gray-800' : ''); ?>

                                                ">
                                                    <?php echo e(ucfirst($item->payout_status ?? 'N/A')); ?>

                                                </span>
                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="bg-white rounded-2xl shadow-sm p-6 text-center">
                        <p class="text-sm text-gray-500">No items found for this order.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- ORDER TIMELINE -->
            <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Order Timeline</h2>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($histories->isNotEmpty()): ?>
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <div class="border-l-2 border-blue-200 pl-4 relative">
                                <div class="absolute w-2 h-2 bg-blue-500 rounded-full -left-[5px] top-1.5"></div>
                                <div class="mb-1">
                                    <span class="text-sm font-semibold text-gray-800"><?php echo e(ucfirst(str_replace('_', ' ', $history->status))); ?></span>
                                    <span class="text-xs text-gray-500 ml-2"><?php echo e($history->created_at->format('M d, Y h:i A')); ?></span>
                                </div>
                                <p class="text-sm text-gray-600 font-medium pb-1"><?php echo e($history->note); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($history->user): ?>
                                    <p class="text-xs text-gray-500">By: <?php echo e($history->user->name); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="py-4 text-center text-sm text-gray-500">
                        No timeline records found.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>

        <!-- Sidebar Content -->
        <div class="space-y-6">
            
            <!-- SECTION 2: CUSTOMER INFO -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border-t-4 border-blue-500">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Customer Info</h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->user): ?>
                    <div class="space-y-3 mt-4">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase tracking-wide">Name</span>
                            <span class="text-sm font-medium text-gray-900"><?php echo e($order->user->name); ?></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase tracking-wide">Email</span>
                            <span class="text-sm font-medium text-gray-900"><?php echo e($order->user->email); ?></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 uppercase tracking-wide">Phone</span>
                            <span class="text-sm font-medium text-gray-900"><?php echo e($order->user->phone ?? 'N/A'); ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 mt-4">Guest User / Information Unavailable</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- DISPUTE SECTION -->
            <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Dispute Status</h2>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->is_disputed): ?>
                    <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                        <div class="flex items-center space-x-2 mb-2">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <span class="text-sm font-bold text-red-800">Order is Disputed</span>
                        </div>
                        <p class="text-sm text-red-700 font-medium"><?php echo e($order->dispute_reason); ?></p>
                    </div>

                    <!-- REFUND PANEL -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($activeRefund)): ?>
                        <div class="mt-4 p-4 border rounded-lg <?php echo e($activeRefund->status === 'pending' ? 'bg-yellow-50 border-yellow-200' : ($activeRefund->status === 'approved' ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200')); ?>">
                            <h3 class="font-semibold text-sm mb-2 text-gray-800">Refund Status: 
                                <span class="capitalize <?php echo e($activeRefund->status === 'pending' ? 'text-yellow-600' : ($activeRefund->status === 'approved' ? 'text-green-600' : ($activeRefund->status === 'manual_review_required' ? 'text-orange-600' : 'text-gray-600'))); ?>"><?php echo e(str_replace('_', ' ', $activeRefund->status)); ?></span>
                            </h3>
                            <p class="text-sm text-gray-600 mb-1"><strong>Amount:</strong> ₦<?php echo e(number_format($activeRefund->amount, 2)); ?></p>
                            <p class="text-sm text-gray-600 mb-3"><strong>Reason:</strong> <?php echo e($activeRefund->reason); ?></p>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeRefund->status === 'pending'): ?>
                                <div class="flex gap-2 mt-3 pt-3 border-t border-yellow-200/50">
                                    <button wire:click="processRefund(<?php echo e($activeRefund->id); ?>, 'approve')" class="flex-1 px-3 py-1.5 bg-green-600 text-white rounded text-sm font-medium hover:bg-green-700 transition">Approve</button>
                                    <button wire:click="processRefund(<?php echo e($activeRefund->id); ?>, 'reject')" class="flex-1 px-3 py-1.5 bg-gray-600 text-white rounded text-sm font-medium hover:bg-gray-700 transition">Reject</button>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="mt-4 border-t pt-4">
                            <h3 class="text-sm font-semibold text-gray-800 mb-3">Initiate Refund</h3>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                                <div class="mb-3 text-sm text-red-600"><?php echo e(session('error')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                                <div class="mb-3 text-sm text-green-600"><?php echo e(session('success')); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 font-medium mb-1">Amount (₦)</label>
                                    <input type="number" step="0.01" wire:model="refundAmount" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 text-sm" placeholder="0.00">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['refundAmount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 font-medium mb-1">Reason</label>
                                    <textarea wire:model="refundReason" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 text-sm" rows="2" placeholder="Explain refund..."></textarea>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['refundReason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                
                                <button wire:click="initiateRefund" type="button" class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900 transition">
                                    Initiate Refund
                                </button>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php else: ?>
                    <div class="flex items-center space-x-2 text-gray-700 bg-green-50 p-3 rounded-lg border border-green-100 mb-4">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm font-medium text-green-800">No Active Disputes</span>
                    </div>

                    <div class="space-y-3">
                        <textarea wire:model="disputeReason" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 text-sm" rows="3" placeholder="Reason for dispute..."></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['disputeReason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-xs text-red-600"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <button wire:click="markAsDisputed" type="button" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition">
                            Mark as Disputed
                        </button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- ADMIN NOTES -->
            <div class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Admin Notes</h2>
                <div class="space-y-3">
                    <textarea wire:model="adminNotes" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm" rows="5" placeholder="Enter private admin notes..."></textarea>
                    <button wire:click="saveAdminNotes" type="button" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                        Save Note
                    </button>
                </div>
            </div>
            
        </div>
    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire\admin\orders\show.blade.php ENDPATH**/ ?>