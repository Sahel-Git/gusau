<?php $__env->startComponent('admin.layouts.app'); ?>
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm ring-1 ring-zinc-200 dark:border-zinc-800/50 p-6 mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white mb-2">Lead Engine Hub</h1>
        <p class="text-zinc-600 dark:text-zinc-400">Manage customer quote requests and vendor responses across the SahelEnergy marketplace.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-blue-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-4">
                <?php if (isset($component)) { $__componentOriginal74697c151ccb8418c53b50a995b31225 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal74697c151ccb8418c53b50a995b31225 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.document-text','data' => ['class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.document-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal74697c151ccb8418c53b50a995b31225)): ?>
<?php $attributes = $__attributesOriginal74697c151ccb8418c53b50a995b31225; ?>
<?php unset($__attributesOriginal74697c151ccb8418c53b50a995b31225); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal74697c151ccb8418c53b50a995b31225)): ?>
<?php $component = $__componentOriginal74697c151ccb8418c53b50a995b31225; ?>
<?php unset($__componentOriginal74697c151ccb8418c53b50a995b31225); ?>
<?php endif; ?>
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Quote Requests</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Review and manage inbound customer project requests before they are distributed to vendors.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500 transition-colors">
                Manage Requests &rarr;
            </a>
        </div>

        
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-indigo-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-4">
                <?php if (isset($component)) { $__componentOriginal91fd129b4949918c402a9ed21c33e67f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fd129b4949918c402a9ed21c33e67f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.chat-bubble-left-right','data' => ['class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.chat-bubble-left-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fd129b4949918c402a9ed21c33e67f)): ?>
<?php $attributes = $__attributesOriginal91fd129b4949918c402a9ed21c33e67f; ?>
<?php unset($__attributesOriginal91fd129b4949918c402a9ed21c33e67f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fd129b4949918c402a9ed21c33e67f)): ?>
<?php $component = $__componentOriginal91fd129b4949918c402a9ed21c33e67f; ?>
<?php unset($__componentOriginal91fd129b4949918c402a9ed21c33e67f); ?>
<?php endif; ?>
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Vendor Responses</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Monitor quotes submitted by vendors in response to customer project requests.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition-colors">
                View Responses &rarr;
            </a>
        </div>

        
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-6 shadow-sm flex flex-col hover:border-emerald-500/30 transition-colors">
            <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                <?php if (isset($component)) { $__componentOriginal4e4f522adb19cc742fb2b199df7e6c95 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e4f522adb19cc742fb2b199df7e6c95 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.users','data' => ['class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.users'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4e4f522adb19cc742fb2b199df7e6c95)): ?>
<?php $attributes = $__attributesOriginal4e4f522adb19cc742fb2b199df7e6c95; ?>
<?php unset($__attributesOriginal4e4f522adb19cc742fb2b199df7e6c95); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4e4f522adb19cc742fb2b199df7e6c95)): ?>
<?php $component = $__componentOriginal4e4f522adb19cc742fb2b199df7e6c95; ?>
<?php unset($__componentOriginal4e4f522adb19cc742fb2b199df7e6c95); ?>
<?php endif; ?>
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Customer Requests</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 flex-grow">Manage direct customer inquiries and custom energy solution requests.</p>
            <a href="#" class="inline-flex items-center justify-center w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500 transition-colors">
                Manage Customers &rarr;
            </a>
        </div>

        
        <div class="bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-2xl p-6 shadow-sm flex flex-col opacity-75">
            <div class="h-12 w-12 rounded-xl bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 flex items-center justify-center mb-4">
                <?php if (isset($component)) { $__componentOriginal82067727c95f13dc4198f80e35cb9c11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal82067727c95f13dc4198f80e35cb9c11 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.chart-bar','data' => ['class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.chart-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal82067727c95f13dc4198f80e35cb9c11)): ?>
<?php $attributes = $__attributesOriginal82067727c95f13dc4198f80e35cb9c11; ?>
<?php unset($__attributesOriginal82067727c95f13dc4198f80e35cb9c11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal82067727c95f13dc4198f80e35cb9c11)): ?>
<?php $component = $__componentOriginal82067727c95f13dc4198f80e35cb9c11; ?>
<?php unset($__componentOriginal82067727c95f13dc4198f80e35cb9c11); ?>
<?php endif; ?>
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Lead Analytics</h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6 flex-grow">Track conversion rates, average response times, and overall Lead Engine performance.</p>
            <button disabled class="inline-flex items-center justify-center w-full rounded-lg bg-zinc-200 dark:bg-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-500 dark:text-zinc-400 cursor-not-allowed">
                Coming Soon
            </button>
        </div>

        
        <div class="bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 border-dashed dark:border-zinc-700 rounded-2xl p-6 shadow-sm flex flex-col opacity-75">
            <div class="h-12 w-12 rounded-xl bg-zinc-200 dark:bg-zinc-700 text-zinc-500 dark:text-zinc-400 flex items-center justify-center mb-4">
                <?php if (isset($component)) { $__componentOriginalb07d48b1997b1d8be5c0db0dac7941df = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb07d48b1997b1d8be5c0db0dac7941df = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.document-chart-bar','data' => ['class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon.document-chart-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb07d48b1997b1d8be5c0db0dac7941df)): ?>
<?php $attributes = $__attributesOriginalb07d48b1997b1d8be5c0db0dac7941df; ?>
<?php unset($__attributesOriginalb07d48b1997b1d8be5c0db0dac7941df); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb07d48b1997b1d8be5c0db0dac7941df)): ?>
<?php $component = $__componentOriginalb07d48b1997b1d8be5c0db0dac7941df; ?>
<?php unset($__componentOriginalb07d48b1997b1d8be5c0db0dac7941df); ?>
<?php endif; ?>
            </div>
            <h2 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Export Reports</h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-6 flex-grow">Generate downloadable CSV and PDF reports for marketplace activity and lead quality.</p>
            <button disabled class="inline-flex items-center justify-center w-full rounded-lg bg-zinc-200 dark:bg-zinc-700 px-4 py-2 text-sm font-semibold text-zinc-500 dark:text-zinc-400 cursor-not-allowed">
                Coming Soon
            </button>
        </div>
    </div>
</div>
<?php echo $__env->renderComponent(); ?>
<?php /**PATH C:\PROJECTS\gusau\resources\views\admin\lead-engine\index.blade.php ENDPATH**/ ?>