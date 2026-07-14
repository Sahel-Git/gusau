<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['listing']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['listing']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'group relative bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:shadow-2xl transition-all duration-500 flex flex-col h-full'])); ?>>
    
    
    <div class="aspect-[16/10] overflow-hidden relative">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($listing->images)): ?>
            <img src="<?php echo e(Storage::url($listing->images[0])); ?>" alt="<?php echo e($listing->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <?php else: ?>
            <div class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6m10-7V9a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h6"/></svg>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->store && in_array($listing->store->availability_status, ['available_now', 'available_today'])): ?>
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">
                        <?php echo e($listing->store->availability_status === 'available_now' ? 'Available Now' : 'Available Today'); ?>

                    </span>
                </div>
            </div>
        <?php elseif($listing->store && $listing->store->availability_status === 'busy'): ?>
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">Busy</span>
                </div>
            </div>
        <?php elseif($listing->store && $listing->store->availability_status === 'offline'): ?>
            <div class="absolute top-4 right-4">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border border-zinc-200/50 dark:border-zinc-700/50 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-zinc-900 dark:text-white uppercase tracking-wider">Offline</span>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div class="absolute bottom-4 right-4">
            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-md text-white border border-white/20 shadow-lg">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-[10px] font-black uppercase tracking-widest">Serving <?php echo e($listing->city ?? 'Gusau & Local Areas'); ?></span>
            </div>
        </div>

        
        <div class="absolute bottom-4 left-4">
            <span class="px-3 py-1 rounded-lg bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-widest shadow-lg">
                <?php echo e($listing->category->name ?? 'Service'); ?>

            </span>
        </div>
    </div>

    
    <div class="p-6 flex flex-col flex-grow">
        
        
        <div class="flex flex-wrap gap-2 mb-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isVerified()): ?>
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800">Verified Expert</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->response_time): ?>
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border border-blue-100 dark:border-blue-800"><?php echo e($listing->response_time); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($listing->dynamic_rating_avg ?: $listing->rating_avg) >= 4.5 && ($listing->dynamic_reviews_count ?: $listing->reviews_count) > 5): ?>
                <span class="text-[9px] font-black uppercase tracking-tighter px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 border border-amber-100 dark:border-amber-800">Customer Favorite</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="flex items-center gap-3 mb-4">
            <div class="relative">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->store && $listing->store->logo_path): ?>
                    <img src="<?php echo e(Storage::url($listing->store->logo_path)); ?>" alt="<?php echo e($listing->store->name); ?>" class="w-12 h-12 rounded-2xl object-cover border border-zinc-100 dark:border-zinc-800 shadow-sm transition-transform group-hover:scale-110">
                <?php else: ?>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-black text-sm border border-indigo-100 dark:border-indigo-800 transition-transform group-hover:scale-110">
                        <?php echo e(substr($listing->store->name ?? 'S', 0, 1)); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isVerified()): ?>
                <div class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-blue-600 rounded-full border-2 border-white dark:border-zinc-900 flex items-center justify-center shadow-md">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="min-w-0">
                <h4 class="text-base font-black text-zinc-900 dark:text-white truncate leading-none mb-1.5">
                    <?php echo e($listing->store->name ?? 'Verified Professional'); ?>

                </h4>
                <div class="flex items-center gap-2">
                    <div class="flex text-amber-400">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 5; $i++): ?>
                            <svg class="w-3 h-3" fill="<?php echo e($i < ($listing->dynamic_rating_avg ?: $listing->rating_avg ?: 5) ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <span class="text-[10px] font-black text-zinc-500 uppercase tracking-widest"><?php echo e($listing->dynamic_reviews_count ?: $listing->reviews_count ?: 0); ?> customers served</span>
                </div>
            </div>
            <div class="ml-auto text-right">
                <div class="text-lg font-black text-zinc-900 dark:text-white tracking-tighter leading-none">
                    ₦<?php echo e(number_format($listing->price, 0)); ?>

                </div>
                <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest mt-1">Starting</div>
            </div>
        </div>

        
        <h3 class="text-base font-bold text-zinc-900 dark:text-white leading-tight mb-2 line-clamp-1">
            <?php echo e($listing->title); ?>

        </h3>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 mb-6 leading-relaxed">
            <?php echo e($listing->description); ?>

        </p>

        <?php
            $indicators = $listing->getServiceTrustIndicators();
        ?>

        
        <div class="grid grid-cols-2 gap-3 mb-6 pt-4 border-t border-zinc-100 dark:border-zinc-800/50">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-indigo-500 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Experience</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate"><?php echo e($indicators['experience']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-emerald-500 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0-2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Pricing Model</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate"><?php echo e($indicators['pricing_model']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-blue-500 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Response</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate"><?php echo e($indicators['response_time']); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-amber-500 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[8px] font-bold text-zinc-400 uppercase tracking-widest leading-none mb-1">Coverage</p>
                    <p class="text-[10px] font-bold text-zinc-900 dark:text-zinc-200 truncate"><?php echo e($indicators['coverage']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="mt-auto flex items-center gap-2">
            <a href="<?php echo e(route('listing.show', $listing->slug)); ?>" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-2xl text-xs font-bold transition-all shadow-md hover:shadow-indigo-500/25 active:scale-95">
                Book Now
            </a>
            <button class="w-12 h-12 rounded-2xl bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center text-zinc-600 dark:text-zinc-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all active:scale-95" title="Chat with Provider">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </button>
        </div>
    </div>
</div>
<?php /**PATH C:\PROJECTS\gusau\resources\views\components\service-card.blade.php ENDPATH**/ ?>