<?php

use App\Models\FaqCategory;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20" x-data="{ activeAccordion: null }">
    <?php $__env->startSection('title', 'Frequently Asked Questions - ' . config('app.name', 'Market')); ?>
    <?php $__env->startSection('meta_description', 'Find answers to common questions about buying, selling, services, payments, delivery and using Sahel DigiMart.'); ?>

    <div class="text-center mb-12 md:mb-16">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-4">Frequently Asked Questions</h1>
        <p class="text-zinc-500 dark:text-zinc-400 max-w-2xl mx-auto">Find answers to the most common questions about using our marketplace.</p>
    </div>

    <div class="space-y-12">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                <div class="px-6 py-5 border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50">
                    <h2 class="text-xl font-bold text-zinc-900 dark:text-white"><?php echo e($category->name); ?></h2>
                </div>
                
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="px-6">
                            <button 
                                @click="activeAccordion = activeAccordion === <?php echo e($faq->id); ?> ? null : <?php echo e($faq->id); ?>"
                                class="w-full text-left py-5 flex items-center justify-between focus:outline-none group"
                            >
                                <span class="font-semibold text-zinc-900 dark:text-zinc-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors pr-4"><?php echo e($faq->question); ?></span>
                                <span class="ml-2 flex-shrink-0 text-zinc-400 group-hover:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5 transition-transform duration-200" :class="activeAccordion === <?php echo e($faq->id); ?> ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </button>
                            <div 
                                x-show="activeAccordion === <?php echo e($faq->id); ?>"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-[-10px]"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                style="display: none;"
                                class="pb-5 text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed"
                            >
                                <?php echo nl2br(e($faq->answer)); ?>

                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="text-center py-20 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800">
                <div class="w-16 h-16 bg-zinc-50 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Check Back Soon</h3>
                <p class="text-zinc-500 mt-1">We are currently updating our knowledge base.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="mt-16 text-center border-t border-zinc-200 dark:border-zinc-800 pt-12">
        <p class="text-zinc-600 dark:text-zinc-400 mb-4">Didn't find what you're looking for?</p>
        <a href="/contact" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-bold rounded-full text-indigo-600 bg-indigo-50 hover:bg-indigo-100 dark:text-indigo-400 dark:bg-indigo-500/10 dark:hover:bg-indigo-500/20 transition-colors ring-1 ring-inset ring-indigo-500/20">
            Contact our support team
        </a>
    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire\faq\index.blade.php ENDPATH**/ ?>