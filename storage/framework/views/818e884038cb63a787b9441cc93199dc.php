<?php

use App\Models\Page;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
    <?php $__env->startSection('title', $page->meta_title ?: ($page->title . ' - ' . config('app.name'))); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page->meta_description): ?>
        <?php $__env->startSection('meta_description', $page->meta_description); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <div class="px-6 py-10 md:px-12 md:py-16 border-b border-zinc-100 dark:border-zinc-800">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-4"><?php echo e($page->title); ?></h1>
            <div class="w-20 h-1.5 bg-indigo-600 rounded-full"></div>
        </div>
        
        <div class="px-6 py-8 md:px-12 md:py-12 prose prose-zinc dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-indigo-600 dark:prose-a:text-indigo-400 hover:prose-a:text-indigo-500">
            
            <?php echo $page->content; ?>

        </div>
    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/cms/page.blade.php ENDPATH**/ ?>