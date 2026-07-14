<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <a href="<?php echo e(route('user.quotes.index')); ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 flex items-center gap-1">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Back to Requests
        </a>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-zinc-200 dark:border-zinc-800 pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-zinc-900 dark:text-white mb-2"><?php echo e($quoteRequest->title); ?></h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <?php echo e($quoteRequest->location ?? 'Not specified'); ?>

                    <span class="mx-2">&bull;</span>
                    Created <?php echo e($quoteRequest->created_at->format('M d, Y')); ?>

                </p>
            </div>
            <div class="mt-4 md:mt-0 flex flex-col items-end">
                <?php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                        'active' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-400',
                        'closed' => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                        'cancelled' => 'bg-zinc-100 text-zinc-800 dark:bg-zinc-500/20 dark:text-zinc-400',
                        'expired' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                    ];
                    $colorClass = $statusColors[$quoteRequest->status] ?? 'bg-zinc-100 text-zinc-800';
                ?>
                <span class="px-3 py-1 text-sm rounded-full <?php echo e($colorClass); ?> capitalize font-semibold mb-2">
                    <?php echo e($quoteRequest->status); ?>

                </span>
                <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-3 py-1 rounded-full">
                    <?php echo e($quoteRequest->responses_count); ?> Vendor Response<?php echo e($quoteRequest->responses_count !== 1 ? 's' : ''); ?>

                </span>
            </div>
        </div>

        <div class="space-y-6">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Project Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl border border-zinc-100 dark:border-zinc-800">
                    <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-1">Customer Type</span>
                    <span class="text-base font-medium text-zinc-900 dark:text-white capitalize">
                        <?php echo e($quoteRequest->details['customer_type'] ?? 'Not specified'); ?>

                    </span>
                </div>
                
                <div class="bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl border border-zinc-100 dark:border-zinc-800">
                    <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-1">Estimated Budget</span>
                    <span class="text-base font-medium text-zinc-900 dark:text-white">
                        <?php echo e($quoteRequest->details['budget'] ?? 'Not specified'); ?>

                    </span>
                </div>
            </div>

            <div class="bg-zinc-50 dark:bg-zinc-800/50 p-5 rounded-xl border border-zinc-100 dark:border-zinc-800">
                <span class="block text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase mb-2">Full Description</span>
                <div class="text-base text-zinc-700 dark:text-zinc-300 whitespace-pre-wrap">
                    <?php echo e($quoteRequest->details['description'] ?? 'No description provided.'); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PROJECTS\gusau\resources\views/user/quotes/show.blade.php ENDPATH**/ ?>