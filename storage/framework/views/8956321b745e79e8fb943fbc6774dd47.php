<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="dark">
    <head>
        <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </head>
    <body class="min-h-screen bg-slate-50 antialiased dark:bg-neutral-950 relative overflow-x-hidden selection:bg-amber-500/30">
        <?php echo e($slot); ?>

        <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>

    </body>
</html>
<?php /**PATH C:\PROJECTS\gusau\resources\views/components/layouts/fullscreen.blade.php ENDPATH**/ ?>