<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

?>

<div class="space-y-6 max-w-4xl mx-auto">

    <h1 class="text-2xl font-bold">Business Settings</h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="p-4 bg-green-100 text-green-700 rounded-lg">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="space-y-6">
        
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Financial & Operational</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Commission -->
                <div>
                    <label class="block text-sm font-medium mb-1">Commission (%)</label>
                    <input type="number" wire:model="commission_percentage"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-medium mb-1">Delivery Fee (per km)</label>
                    <input type="number" wire:model="delivery_fee_per_km"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Min Withdrawal -->
                <div>
                    <label class="block text-sm font-medium mb-1">Minimum Withdrawal</label>
                    <input type="number" wire:model="min_withdrawal"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>

                <!-- Payout Delay -->
                <div>
                    <label class="block text-sm font-medium mb-1">Payout Delay (hours)</label>
                    <input type="number" wire:model="payout_delay_hours"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                </div>
            </div>

            <!-- COD Toggle -->
            <div class="flex items-center gap-3">
                <input type="checkbox" wire:model="cod_enabled" class="rounded border-gray-300 dark:border-zinc-700 dark:bg-zinc-800" />
                <span class="text-sm font-medium">Enable Cash on Delivery</span>
            </div>
        </div>

        
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Marketplace Contact Information</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Support Phone</label>
                    <input type="text" wire:model="support_phone" placeholder="+234 800 000 0000"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['support_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Support Email</label>
                    <input type="email" wire:model="support_email" placeholder="support@saheldigimart.com"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['support_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Business Address</label>
                    <input type="text" wire:model="business_address" placeholder="123 Market Street, Gusau"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['business_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Business Hours</label>
                    <input type="text" wire:model="business_hours" placeholder="Mon-Fri, 9:00 AM - 5:00 PM"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['business_hours'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">
            <h2 class="text-lg font-bold border-b pb-2 dark:border-zinc-700">Marketplace Social Links</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Facebook URL</label>
                    <input type="url" wire:model="facebook_url" placeholder="https://facebook.com/saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['facebook_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Instagram URL</label>
                    <input type="url" wire:model="instagram_url" placeholder="https://instagram.com/saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['instagram_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">TikTok URL</label>
                    <input type="url" wire:model="tiktok_url" placeholder="https://tiktok.com/@saheldigimart"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tiktok_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp URL</label>
                    <input type="url" wire:model="whatsapp_url" placeholder="https://wa.me/2348000000000"
                        class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700" />
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['whatsapp_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Save -->
        <div class="flex justify-end">
            <button wire:click="save"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 font-bold rounded-lg transition-colors shadow-sm">
                Save All Settings
            </button>
        </div>

    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/admin/settings/index.blade.php ENDPATH**/ ?>