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

    <div class="grid gap-6 bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm">

        <!-- Commission -->
        <div>
            <label class="block text-sm font-medium mb-1">Commission (%)</label>
            <input type="number" wire:model="commission_percentage"
                class="w-full border rounded-lg p-2" />
        </div>

        <!-- Delivery Fee -->
        <div>
            <label class="block text-sm font-medium mb-1">Delivery Fee (per km)</label>
            <input type="number" wire:model="delivery_fee_per_km"
                class="w-full border rounded-lg p-2" />
        </div>

        <!-- Min Withdrawal -->
        <div>
            <label class="block text-sm font-medium mb-1">Minimum Withdrawal</label>
            <input type="number" wire:model="min_withdrawal"
                class="w-full border rounded-lg p-2" />
        </div>

        <!-- Payout Delay -->
        <div>
            <label class="block text-sm font-medium mb-1">Payout Delay (hours)</label>
            <input type="number" wire:model="payout_delay_hours"
                class="w-full border rounded-lg p-2" />
        </div>

        <!-- COD Toggle -->
        <div class="flex items-center gap-3">
            <input type="checkbox" wire:model="cod_enabled" />
            <span>Enable Cash on Delivery</span>
        </div>

        <!-- Save -->
        <button wire:click="save"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
            Save Settings
        </button>

    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire\admin\settings\index.blade.php ENDPATH**/ ?>