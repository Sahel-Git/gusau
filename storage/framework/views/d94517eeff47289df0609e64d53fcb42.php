<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\ActivityLog;

?>

<div class="space-y-6 max-w-6xl mx-auto">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Activity Logs</h1>
        <div class="w-64">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search logs..." class="w-full border rounded-lg p-2 dark:bg-zinc-800 dark:border-zinc-700">
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-sm">
            <thead class="text-left text-zinc-500">
                <tr>
                    <th class="pb-2">User</th>
                    <th class="pb-2">Action</th>
                    <th class="pb-2">Description</th>
                    <th class="pb-2">Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr class="border-t">
                        <td class="py-2"><?php echo e($log->user->name ?? 'System'); ?></td>
                        <td><?php echo e($log->action); ?></td>
                        <td><?php echo e($log->description); ?></td>
                        <td><?php echo e($log->created_at->format('d M Y, H:i')); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-zinc-500">
                            No activity logs found
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

    </div>

    <div class="mt-4">
        <?php echo e($logs->links()); ?>

    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/admin/logs/index.blade.php ENDPATH**/ ?>