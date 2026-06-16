<?php

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

?>

<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10">
    
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('admin.users.index')); ?>" class="text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white" wire:navigate>
                <?php if (isset($component)) { $__componentOriginale41799ef1b2ae0b0e320ff9b21dacd08 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale41799ef1b2ae0b0e320ff9b21dacd08 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.arrow-left','data' => ['class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.arrow-left'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale41799ef1b2ae0b0e320ff9b21dacd08)): ?>
<?php $attributes = $__attributesOriginale41799ef1b2ae0b0e320ff9b21dacd08; ?>
<?php unset($__attributesOriginale41799ef1b2ae0b0e320ff9b21dacd08); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale41799ef1b2ae0b0e320ff9b21dacd08)): ?>
<?php $component = $__componentOriginale41799ef1b2ae0b0e320ff9b21dacd08; ?>
<?php unset($__componentOriginale41799ef1b2ae0b0e320ff9b21dacd08); ?>
<?php endif; ?>
            </a>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">User Profile</h1>
        </div>
        
        <div class="flex items-center gap-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$user->isAdmin()): ?>
                <button wire:click="toggleSuspend" wire:confirm="Are you sure you want to change this user's status?" class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition-colors shadow-sm <?php echo e($user->status === 'active' ? 'bg-red-50 text-red-700 hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20 border border-red-200 dark:border-red-500/20' : 'bg-green-50 text-green-700 hover:bg-green-100 dark:bg-green-500/10 dark:text-green-400 dark:hover:bg-green-500/20 border border-green-200 dark:border-green-500/20'); ?>">
                    <?php if (isset($component)) { $__componentOriginale1bce67319e338f9ad471ba954633358 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale1bce67319e338f9ad471ba954633358 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.shield-exclamation','data' => ['class' => 'h-4 w-4 mr-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.shield-exclamation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4 mr-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale1bce67319e338f9ad471ba954633358)): ?>
<?php $attributes = $__attributesOriginale1bce67319e338f9ad471ba954633358; ?>
<?php unset($__attributesOriginale1bce67319e338f9ad471ba954633358); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale1bce67319e338f9ad471ba954633358)): ?>
<?php $component = $__componentOriginale1bce67319e338f9ad471ba954633358; ?>
<?php unset($__componentOriginale1bce67319e338f9ad471ba954633358); ?>
<?php endif; ?>
                    <?php echo e($user->status === 'active' ? 'Suspend Account' : 'Activate Account'); ?>

                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('status')): ?>
        <div class="mb-6 p-4 rounded-lg bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/20">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
        <div class="mb-6 p-4 rounded-lg bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-400 border border-green-200 dark:border-green-500/20">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
        <div class="mb-6 p-4 rounded-lg bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-500/20">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border dark:border-zinc-800/50 p-6 object-cover relative overflow-hidden">
                <div class="flex items-start gap-6">
                    <div class="h-24 w-24 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center dark:bg-indigo-900/30 dark:text-indigo-400 flex-shrink-0 text-3xl font-bold border-4 border-white dark:border-zinc-900 shadow-sm">
                        <?php echo e($user->initials()); ?>

                    </div>
                    
                    <div class="flex-1 pt-2">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-zinc-900 dark:text-white"><?php echo e($user->name); ?></h2>
                            <div class="flex gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->status === 'active'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400 border border-green-200 dark:border-green-500/30">
                                        Active
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400 border border-red-200 dark:border-red-500/30">
                                        Suspended
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->isAdmin()): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400 border border-red-200 dark:border-red-500/30">Admin</span>
                                <?php elseif($user->role === 'vendor' && $user->vendor_type === 'service_provider'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-500/20 dark:text-purple-400 border border-purple-200 dark:border-purple-500/30">Provider</span>
                                <?php elseif($user->role === 'vendor'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30">Vendor</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-800 dark:bg-zinc-700/50 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700">Buyer</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <p class="text-zinc-500 dark:text-zinc-400 flex items-center gap-2 mt-1">
                            <?php if (isset($component)) { $__componentOriginalb2620669e6f3f9a8ec8b91c4a73fca6f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2620669e6f3f9a8ec8b91c4a73fca6f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.envelope','data' => ['class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.envelope'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2620669e6f3f9a8ec8b91c4a73fca6f)): ?>
<?php $attributes = $__attributesOriginalb2620669e6f3f9a8ec8b91c4a73fca6f; ?>
<?php unset($__attributesOriginalb2620669e6f3f9a8ec8b91c4a73fca6f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2620669e6f3f9a8ec8b91c4a73fca6f)): ?>
<?php $component = $__componentOriginalb2620669e6f3f9a8ec8b91c4a73fca6f; ?>
<?php unset($__componentOriginalb2620669e6f3f9a8ec8b91c4a73fca6f); ?>
<?php endif; ?>
                            <?php echo e($user->email); ?>

                        </p>
                        <p class="text-zinc-500 dark:text-zinc-400 flex items-center gap-2 mt-1 text-sm">
                            <?php if (isset($component)) { $__componentOriginalf48bb55ce6fd23a8de595ceefa5f14db = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf48bb55ce6fd23a8de595ceefa5f14db = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.calendar','data' => ['class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.calendar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf48bb55ce6fd23a8de595ceefa5f14db)): ?>
<?php $attributes = $__attributesOriginalf48bb55ce6fd23a8de595ceefa5f14db; ?>
<?php unset($__attributesOriginalf48bb55ce6fd23a8de595ceefa5f14db); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf48bb55ce6fd23a8de595ceefa5f14db)): ?>
<?php $component = $__componentOriginalf48bb55ce6fd23a8de595ceefa5f14db; ?>
<?php unset($__componentOriginalf48bb55ce6fd23a8de595ceefa5f14db); ?>
<?php endif; ?>
                            Joined <?php echo e($user->created_at->format('F j, Y')); ?> (<?php echo e($user->created_at->diffForHumans()); ?>)
                        </p>
                    </div>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->isVendor() || ($user->role === 'vendor')): ?>
                <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border dark:border-zinc-800/50 p-6">
                    <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal592e07866628a2032a88f28d47e45f91 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal592e07866628a2032a88f28d47e45f91 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.building-storefront','data' => ['class' => 'h-5 w-5 text-indigo-500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.building-storefront'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5 text-indigo-500']); ?>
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
                        Vendor Information
                    </h3>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($store): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-100 dark:border-zinc-800/50">
                                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Store Name</p>
                                <p class="mt-1 text-base font-semibold text-zinc-900 dark:text-white"><?php echo e($store->name); ?></p>
                            </div>
                            
                            <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-100 dark:border-zinc-800/50">
                                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Business Type</p>
                                <p class="mt-1 text-base font-semibold text-zinc-900 dark:text-white capitalize"><?php echo e(str_replace('_', ' ', $user->vendor_type ?? 'Product Seller')); ?></p>
                            </div>

                            <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-100 dark:border-zinc-800/50">
                                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Listings</p>
                                <p class="mt-1 text-base font-semibold text-zinc-900 dark:text-white"><?php echo e($listingsCount); ?></p>
                            </div>
                            
                            <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-800/30 border border-zinc-100 dark:border-zinc-800/50">
                                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Store Status</p>
                                <p class="mt-1 text-base font-semibold <?php echo e($store->status === 'approved' ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'); ?>"><?php echo e(ucfirst($store->status)); ?></p>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-end">
                            <a href="<?php echo e(route('store.show', $store->slug)); ?>" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium inline-flex items-center">
                                View Storefront <?php if (isset($component)) { $__componentOriginal907d253d71b32d64c487f317dab7cfd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal907d253d71b32d64c487f317dab7cfd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.arrow-top-right-on-square','data' => ['class' => 'h-4 w-4 ml-1.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.arrow-top-right-on-square'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4 ml-1.5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal907d253d71b32d64c487f317dab7cfd3)): ?>
<?php $attributes = $__attributesOriginal907d253d71b32d64c487f317dab7cfd3; ?>
<?php unset($__attributesOriginal907d253d71b32d64c487f317dab7cfd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal907d253d71b32d64c487f317dab7cfd3)): ?>
<?php $component = $__componentOriginal907d253d71b32d64c487f317dab7cfd3; ?>
<?php unset($__componentOriginal907d253d71b32d64c487f317dab7cfd3); ?>
<?php endif; ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="p-6 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 flex items-center justify-center text-center">
                            <div>
                                <?php if (isset($component)) { $__componentOriginalb10216a1593fdd74583b892a8c8d95b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb10216a1593fdd74583b892a8c8d95b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.exclamation-circle','data' => ['class' => 'h-8 w-8 text-amber-500 mx-auto mb-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.exclamation-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-8 w-8 text-amber-500 mx-auto mb-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb10216a1593fdd74583b892a8c8d95b0)): ?>
<?php $attributes = $__attributesOriginalb10216a1593fdd74583b892a8c8d95b0; ?>
<?php unset($__attributesOriginalb10216a1593fdd74583b892a8c8d95b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb10216a1593fdd74583b892a8c8d95b0)): ?>
<?php $component = $__componentOriginalb10216a1593fdd74583b892a8c8d95b0; ?>
<?php unset($__componentOriginalb10216a1593fdd74583b892a8c8d95b0); ?>
<?php endif; ?>
                                <p class="text-amber-800 dark:text-amber-200 font-medium">No Store Profile</p>
                                <p class="text-sm text-amber-600 dark:text-amber-400/80 mt-1">This vendor has not set up their store profile yet.</p>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="space-y-6">
            
            
            <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border dark:border-zinc-800/50 p-6">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white mb-4 uppercase tracking-wider text-zinc-500">Activity & Security</h3>
                
                <div class="space-y-4">
                    <div class="flex items-start gap-3 pb-4 border-b border-zinc-100 dark:border-zinc-800/50">
                        <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 dark:text-zinc-400 shrink-0">
                            <?php if (isset($component)) { $__componentOriginal4a4fffe04433d6d6be16f26ad2650578 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4a4fffe04433d6d6be16f26ad2650578 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.clock','data' => ['class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.clock'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4a4fffe04433d6d6be16f26ad2650578)): ?>
<?php $attributes = $__attributesOriginal4a4fffe04433d6d6be16f26ad2650578; ?>
<?php unset($__attributesOriginal4a4fffe04433d6d6be16f26ad2650578); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4a4fffe04433d6d6be16f26ad2650578)): ?>
<?php $component = $__componentOriginal4a4fffe04433d6d6be16f26ad2650578; ?>
<?php unset($__componentOriginal4a4fffe04433d6d6be16f26ad2650578); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Last Login</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->last_login_at): ?>
                                    <?php echo e($user->last_login_at->format('M d, Y h:i A')); ?><br>
                                    <span class="text-zinc-400"><?php echo e($user->last_login_at->diffForHumans()); ?></span>
                                <?php else: ?>
                                    Never logged in
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-3 pb-4 border-b border-zinc-100 dark:border-zinc-800/50">
                        <div class="h-8 w-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 dark:text-zinc-400 shrink-0">
                            <?php if (isset($component)) { $__componentOriginal7cd4444762cf712b285caf3d6fc2f2bf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cd4444762cf712b285caf3d6fc2f2bf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.envelope-open','data' => ['class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.envelope-open'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cd4444762cf712b285caf3d6fc2f2bf)): ?>
<?php $attributes = $__attributesOriginal7cd4444762cf712b285caf3d6fc2f2bf; ?>
<?php unset($__attributesOriginal7cd4444762cf712b285caf3d6fc2f2bf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cd4444762cf712b285caf3d6fc2f2bf)): ?>
<?php $component = $__componentOriginal7cd4444762cf712b285caf3d6fc2f2bf; ?>
<?php unset($__componentOriginal7cd4444762cf712b285caf3d6fc2f2bf); ?>
<?php endif; ?>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Email Verification</p>
                            <p class="text-xs mt-1 <?php echo e($user->email_verified_at ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'); ?>">
                                <?php echo e($user->email_verified_at ? 'Verified on ' . $user->email_verified_at->format('M d, Y') : 'Unverified'); ?>

                            </p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button wire:click="sendPasswordResetLink" wire:loading.attr="disabled" class="w-full inline-flex items-center justify-center rounded-lg bg-zinc-900 dark:bg-white px-4 py-2 text-sm font-semibold text-white dark:text-zinc-900 hover:bg-zinc-800 dark:hover:bg-zinc-100 shadow-sm transition-colors disabled:opacity-50">
                            <?php if (isset($component)) { $__componentOriginal4047c68fd4c048751805a94f84af9876 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4047c68fd4c048751805a94f84af9876 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.key','data' => ['class' => 'h-4 w-4 mr-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.key'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4 mr-2']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4047c68fd4c048751805a94f84af9876)): ?>
<?php $attributes = $__attributesOriginal4047c68fd4c048751805a94f84af9876; ?>
<?php unset($__attributesOriginal4047c68fd4c048751805a94f84af9876); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4047c68fd4c048751805a94f84af9876)): ?>
<?php $component = $__componentOriginal4047c68fd4c048751805a94f84af9876; ?>
<?php unset($__componentOriginal4047c68fd4c048751805a94f84af9876); ?>
<?php endif; ?>
                            Send Password Reset Link
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire\admin\users\show.blade.php ENDPATH**/ ?>