<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

?>

<div class="min-h-screen relative overflow-hidden bg-slate-900">
    <!-- Hero Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-60 mix-blend-screen" style="background-image: url('/images/activation-hero.png');"></div>
        <!-- Overlays -->
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-900/60 to-slate-950/95"></div>
        <div class="absolute inset-0 bg-blue-950/40 mix-blend-multiply"></div>
        <!-- Extra glow -->
        <div class="absolute top-0 right-0 w-3/4 h-[800px] bg-amber-500/10 blur-[150px] rounded-full mix-blend-screen pointer-events-none"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 flex flex-col min-h-screen lg:h-screen px-4 py-6 sm:py-8 lg:py-4 max-w-7xl mx-auto w-full">
        
        <!-- Header Section -->
        <div class="text-center mb-8 sm:mb-12 lg:mb-2 lg:flex-shrink-0 pt-2 sm:pt-4 lg:pt-0 animate-in fade-in zoom-in duration-700 slide-in-from-bottom-8">
            <h1 class="text-3xl sm:text-4xl lg:text-[36px] xl:text-[40px] font-extrabold tracking-tight text-white mb-4 lg:mb-2 drop-shadow-xl leading-tight">
                Welcome, <?php echo e(auth()->user()->first_name ?? 'Member'); ?> 👋
            </h1>
            <p class="text-base sm:text-lg lg:text-[15px] text-blue-50 max-w-2xl mx-auto mb-8 lg:mb-4 leading-relaxed drop-shadow-md">
                Start your energy journey by choosing what you'd like to do next.
            </p>
            
            <!-- Trust Badge Pill -->
            <div class="inline-flex flex-wrap items-center justify-center gap-3 px-6 py-3 lg:px-4 lg:py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 shadow-xl text-sm lg:text-[11px] font-medium text-white">
                <div class="flex items-center gap-1.5"><?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'shield-check','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-emerald-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shield-check','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-emerald-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?> Trusted Products.</div>
                <span class="text-white/30 hidden sm:inline">•</span>
                <div class="flex items-center gap-1.5"><?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'check-badge','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-blue-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-badge','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-blue-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?> Verified Professionals.</div>
                <span class="text-white/30 hidden sm:inline">•</span>
                <div class="flex items-center gap-1.5"><?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'bolt','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-amber-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bolt','class' => 'w-4 h-4 lg:w-3.5 lg:h-3.5 text-amber-400']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?> Reliable Energy Solutions.</div>
            </div>
        </div>

        <!-- Central Content Wrapper (Expands naturally) -->
        <div class="lg:flex-1 lg:flex lg:flex-col lg:justify-center lg:py-2 w-full">
            
            <!-- Primary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-4 mb-12 sm:mb-16 lg:mb-4 max-w-6xl mx-auto w-full">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->cards()['primary']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <button wire:click="go('<?php echo e($card['route']); ?>')" wire:loading.attr="disabled" type="button" 
                class="group flex flex-col text-left h-full bg-white/5 hover:bg-white/10 backdrop-blur-xl border border-white/10 hover:border-white/20 rounded-[2rem] lg:rounded-3xl p-6 lg:p-5 transition-all duration-300 shadow-2xl hover:shadow-[0_0_40px_rgba(255,255,255,0.05)] hover:-translate-y-1 animate-in fade-in slide-in-from-bottom-12" style="animation-delay: <?php echo e($index * 150); ?>ms; animation-fill-mode: both;">
                
                <div class="flex items-center justify-center w-12 h-12 lg:w-10 lg:h-10 rounded-2xl lg:rounded-[14px] mb-6 lg:mb-3 transition-colors duration-300 shadow-inner border border-white/5
                    <?php if($card['color'] == 'amber'): ?> bg-amber-500/20 text-amber-400 group-hover:bg-amber-400 group-hover:text-amber-950 group-hover:shadow-amber-400/50
                    <?php elseif($card['color'] == 'blue'): ?> bg-blue-500/20 text-blue-400 group-hover:bg-blue-400 group-hover:text-blue-950 group-hover:shadow-blue-400/50
                    <?php elseif($card['color'] == 'emerald'): ?> bg-emerald-500/20 text-emerald-400 group-hover:bg-emerald-400 group-hover:text-emerald-950 group-hover:shadow-emerald-400/50
                    <?php endif; ?>">
                    <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => ''.e($card['icon']).'','class' => 'w-6 h-6 lg:w-5 lg:h-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($card['icon']).'','class' => 'w-6 h-6 lg:w-5 lg:h-5']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                </div>
                
                <h2 class="text-xl lg:text-[18px] font-bold text-white mb-3 lg:mb-1.5"><?php echo e($card['title']); ?></h2>
                <p class="text-blue-50/70 text-sm lg:text-[13px] leading-snug flex-grow mb-6 lg:mb-3"><?php echo e($card['desc']); ?></p>
                
                <div class="inline-flex font-bold text-sm lg:text-[13px] items-center gap-2 mt-auto transition-colors duration-300
                    <?php if($card['color'] == 'amber'): ?> text-amber-400 group-hover:text-amber-300
                    <?php elseif($card['color'] == 'blue'): ?> text-blue-400 group-hover:text-blue-300
                    <?php elseif($card['color'] == 'emerald'): ?> text-emerald-400 group-hover:text-emerald-300
                    <?php endif; ?>">
                    <?php echo e($card['button']); ?>

                </div>
            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

            <!-- Secondary Section -->
            <div class="max-w-4xl mx-auto w-full mb-12 sm:mb-16 lg:mb-0 animate-in fade-in duration-1000 delay-500 fill-mode-both">
                <div class="flex items-center gap-4 sm:gap-6 mb-8 lg:mb-4">
                    <div class="flex-1 h-px bg-gradient-to-r from-transparent to-white/20"></div>
                    <h3 class="text-[10px] sm:text-xs lg:text-[10px] font-bold tracking-[0.2em] text-white/50 uppercase text-center">Are you an Energy Professional?</h3>
                    <div class="flex-1 h-px bg-gradient-to-l from-transparent to-white/20"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->cards()['secondary']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <button wire:click="go('<?php echo e($card['route']); ?>')" wire:loading.attr="disabled" type="button" 
                        class="group flex flex-col sm:flex-row items-start sm:items-center text-left bg-white/5 hover:bg-white/10 backdrop-blur-xl border border-white/10 hover:border-white/20 rounded-2xl p-5 lg:p-4 transition-all duration-300 shadow-xl hover:-translate-y-1 gap-4 lg:gap-4">
                        
                        <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 lg:w-9 lg:h-9 rounded-xl lg:rounded-lg transition-colors duration-300 border border-white/5
                            <?php if($card['color'] == 'violet'): ?> bg-violet-500/20 text-violet-400 group-hover:bg-violet-400 group-hover:text-violet-950
                            <?php else: ?> bg-zinc-500/20 text-zinc-400 group-hover:bg-zinc-400 group-hover:text-zinc-950
                            <?php endif; ?>">
                            <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => ''.e($card['icon']).'','class' => 'w-6 h-6 lg:w-4 lg:h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($card['icon']).'','class' => 'w-6 h-6 lg:w-4 lg:h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                        </div>
                        
                        <div class="flex-1">
                            <h4 class="text-lg lg:text-[15px] font-bold text-white mb-1 lg:mb-0.5"><?php echo e($card['title']); ?></h4>
                            <p class="text-blue-50/60 text-sm lg:text-[11px] leading-tight mb-2 lg:mb-1"><?php echo e($card['desc']); ?></p>
                            <span class="inline-flex font-bold text-sm lg:text-[11px] transition-colors duration-300
                                <?php if($card['color'] == 'violet'): ?> text-violet-400 group-hover:text-violet-300
                                <?php else: ?> text-white group-hover:text-zinc-300
                                <?php endif; ?>">
                                <?php echo e($card['button']); ?>

                            </span>
                        </div>
                    </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Trust Footer -->
        <div class="mt-auto lg:flex-shrink-0 max-w-6xl mx-auto w-full bg-slate-950/40 backdrop-blur-2xl border border-white/10 rounded-[2rem] sm:rounded-[2.5rem] p-6 lg:px-6 lg:py-4 shadow-2xl animate-in fade-in duration-1000 delay-700 fill-mode-both">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-4">
                <!-- Item 1 -->
                <div class="flex flex-col lg:flex-row items-center lg:items-center text-center lg:text-left gap-3 lg:gap-3 group">
                    <div class="flex-shrink-0 w-10 h-10 lg:w-8 lg:h-8 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-emerald-400 group-hover:scale-110 group-hover:bg-emerald-500/20 transition-all duration-300">
                        <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'shield-check','class' => 'w-5 h-5 lg:w-4 lg:h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shield-check','class' => 'w-5 h-5 lg:w-4 lg:h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                    </div>
                    <div>
                        <h5 class="text-white font-bold text-sm lg:text-[12px] mb-0.5 lg:mb-0">Verified & Trusted</h5>
                        <p class="text-white/50 text-xs lg:text-[10px] leading-tight">Only verified vendors</p>
                    </div>
                </div>
                <!-- Item 2 -->
                <div class="flex flex-col lg:flex-row items-center lg:items-center text-center lg:text-left gap-3 lg:gap-3 group">
                    <div class="flex-shrink-0 w-10 h-10 lg:w-8 lg:h-8 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-amber-400 group-hover:scale-110 group-hover:bg-amber-500/20 transition-all duration-300">
                        <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'sparkles','class' => 'w-5 h-5 lg:w-4 lg:h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sparkles','class' => 'w-5 h-5 lg:w-4 lg:h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                    </div>
                    <div>
                        <h5 class="text-white font-bold text-sm lg:text-[12px] mb-0.5 lg:mb-0">Quality Guaranteed</h5>
                        <p class="text-white/50 text-xs lg:text-[10px] leading-tight">Reliable energy products</p>
                    </div>
                </div>
                <!-- Item 3 -->
                <div class="flex flex-col lg:flex-row items-center lg:items-center text-center lg:text-left gap-3 lg:gap-3 group">
                    <div class="flex-shrink-0 w-10 h-10 lg:w-8 lg:h-8 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-blue-400 group-hover:scale-110 group-hover:bg-blue-500/20 transition-all duration-300">
                        <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'chat-bubble-left-ellipsis','class' => 'w-5 h-5 lg:w-4 lg:h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chat-bubble-left-ellipsis','class' => 'w-5 h-5 lg:w-4 lg:h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                    </div>
                    <div>
                        <h5 class="text-white font-bold text-sm lg:text-[12px] mb-0.5 lg:mb-0">Local Support</h5>
                        <p class="text-white/50 text-xs lg:text-[10px] leading-tight">Built for Northern Nigeria</p>
                    </div>
                </div>
                <!-- Item 4 -->
                <div class="flex flex-col lg:flex-row items-center lg:items-center text-center lg:text-left gap-3 lg:gap-3 group">
                    <div class="flex-shrink-0 w-10 h-10 lg:w-8 lg:h-8 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-red-400 group-hover:scale-110 group-hover:bg-red-500/20 transition-all duration-300">
                        <?php if (isset($component)) { $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'e60dd9d2c3a62d619c9acb38f20d5aa5::icon.index','data' => ['name' => 'map-pin','class' => 'w-5 h-5 lg:w-4 lg:h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flux::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'map-pin','class' => 'w-5 h-5 lg:w-4 lg:h-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $attributes = $__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__attributesOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2)): ?>
<?php $component = $__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2; ?>
<?php unset($__componentOriginalc7d5f44bf2a2d803ed0b55f72f1f82e2); ?>
<?php endif; ?>
                    </div>
                    <div>
                        <h5 class="text-white font-bold text-sm lg:text-[12px] mb-0.5 lg:mb-0">Northern Nigeria</h5>
                        <p class="text-white/50 text-xs lg:text-[10px] leading-tight">Serving Sokoto & Zamfara</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/user/activation-hub.blade.php ENDPATH**/ ?>