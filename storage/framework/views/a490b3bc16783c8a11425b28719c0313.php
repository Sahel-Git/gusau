<?php

use Livewire\Volt\Component;
use App\Models\Listing;
use Livewire\Attributes\Layout;

?>

<div class="space-y-8 max-w-6xl mx-auto pb-12">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Admin Review Workspace</h1>
            <p class="text-sm text-zinc-500 mt-1">Moderation panel for listings pending approval.</p>
        </div>
        <a href="<?php echo e(route('admin.approvals')); ?>" class="text-sm font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
            &larr; Back to Queue
        </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
        <div class="p-4 bg-emerald-50 text-emerald-800 rounded-xl font-medium border border-emerald-200">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION A: Listing Overview</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing Title</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->title); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Vendor</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->vendor->name ?? 'Unknown'); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Store</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->store->name ?? 'Unknown'); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Category</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->category->name ?? 'None'); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing Type</div>
                <div class="font-semibold text-zinc-900 capitalize"><?php echo e($listing->type); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Current Status</div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize
                    <?php echo e($listing->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ''); ?>

                    <?php echo e($listing->status === 'pending' ? 'bg-amber-100 text-amber-800' : ''); ?>

                    <?php echo e($listing->status === 'rejected' ? 'bg-red-100 text-red-800' : ''); ?>

                    <?php echo e($listing->status === 'changes_requested' ? 'bg-blue-100 text-blue-800' : ''); ?>

                    <?php echo e($listing->status === 'draft' ? 'bg-zinc-100 text-zinc-800' : ''); ?>">
                    <?php echo e(str_replace('_', ' ', $listing->status)); ?>

                </span>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Submission Date</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->created_at->format('M d, Y H:i')); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Listing ID</div>
                <div class="font-mono text-sm text-zinc-700">#<?php echo e($listing->id); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Images Count</div>
                <div class="font-semibold text-zinc-900"><?php echo e(is_array($listing->images) ? count($listing->images) : 0); ?> Images</div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Video Availability</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->video_url ? 'Available' : 'None'); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Specification Completion</div>
                <div class="font-semibold text-zinc-900">
                    <?php echo e(is_array($listing->technical_specifications) && count($listing->technical_specifications) > 0 ? count($listing->technical_specifications) . ' Traits' : 'None'); ?>

                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION B: Commercial Information</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isProduct()): ?>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Price</div>
                    <div class="font-bold text-emerald-600 text-lg">₦<?php echo e(number_format($listing->price, 2)); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Condition</div>
                    <div class="font-semibold text-zinc-900 capitalize"><?php echo e(str_replace('_', ' ', $listing->condition ?? 'N/A')); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Warranty</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->warranty ?? 'None'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Stock</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->stock ?? 0); ?> Units</div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Brand</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->brand ?? 'Unbranded'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Model</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->model ?? 'N/A'); ?></div>
                </div>
            <?php else: ?>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Pricing Model</div>
                    <div class="font-bold text-emerald-600 text-lg">₦<?php echo e(number_format($listing->price, 2)); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Project Duration</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->duration ?? 'Variable'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Response Time</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->response_time ?? 'Standard'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Coverage Area</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->coverage_area ?? 'Local'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Experience Level</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->experience_level ?? 'Professional'); ?></div>
                </div>
                <div>
                    <div class="text-xs text-zinc-500 mb-1">Workmanship Warranty</div>
                    <div class="font-semibold text-zinc-900"><?php echo e($listing->workmanship_warranty ?? 'None'); ?></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION C: Technical Specifications</h2>
        </div>
        <div class="p-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_array($listing->technical_specifications) && count($listing->technical_specifications) > 0): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listing->technical_specifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="flex flex-col border-b border-zinc-100 pb-2">
                            <span class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-1"><?php echo e(ucwords(str_replace('_', ' ', $key))); ?></span>
                            <span class="text-sm font-medium text-zinc-900">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_array($value)): ?>
                                    <?php echo e(implode(', ', $value)); ?>

                                <?php else: ?>
                                    <?php echo e($value); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="p-4 bg-zinc-50 border border-dashed border-zinc-200 rounded-xl text-center">
                    <p class="text-sm text-zinc-500">No technical specifications provided.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->isService()): ?>
        <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
                <h2 class="text-lg font-bold text-zinc-900">SECTION D: Service Scope & Details</h2>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-zinc-700 text-sm">
                    
                    <div>
                        <h4 class="font-bold text-zinc-900 mb-2">Detailed Scope</h4>
                        <?php echo nl2br(e($listing->description)); ?>

                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        
        <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
            <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
                <h2 class="text-lg font-bold text-zinc-900">SECTION D: Description</h2>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-zinc-700 text-sm">
                    <?php echo nl2br(e($listing->description)); ?>

                </div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION E: Gallery</h2>
        </div>
        <div class="p-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($listing->images) && count($listing->images) > 0): ?>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listing->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="aspect-square bg-zinc-100 rounded-xl border border-zinc-200 overflow-hidden relative group">
                            <img src="<?php echo e(Storage::url($img)); ?>" class="w-full h-full object-cover">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index === 0): ?>
                                <div class="absolute top-2 left-2 bg-indigo-600 text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-sm">Main</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="p-4 bg-zinc-50 border border-dashed border-zinc-200 rounded-xl text-center mb-6">
                    <p class="text-sm text-zinc-500">No images provided.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listing->video_url): ?>
                <div class="mt-4">
                    <h4 class="text-sm font-bold text-zinc-900 mb-2">Video Link</h4>
                    <a href="<?php echo e($listing->video_url); ?>" target="_blank" class="text-sm text-indigo-600 hover:underline flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>
                        <?php echo e($listing->video_url); ?>

                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    
    <section class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
        <div class="border-b border-zinc-200 bg-zinc-50 px-6 py-4">
            <h2 class="text-lg font-bold text-zinc-900">SECTION F: Vendor Information</h2>
        </div>
        <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
            <div>
                <div class="text-xs text-zinc-500 mb-1">Store Name</div>
                <div class="font-semibold text-zinc-900"><?php echo e($listing->store->name ?? 'Unknown'); ?></div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Verification Status</div>
                <div class="font-semibold <?php echo e(($listing->store && $listing->store->is_verified) ? 'text-emerald-600' : 'text-amber-600'); ?>">
                    <?php echo e(($listing->store && $listing->store->is_verified) ? 'Verified Vendor' : 'Unverified'); ?>

                </div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Marketplace Join Date</div>
                <div class="font-semibold text-zinc-900">
                    <?php echo e($listing->vendor ? $listing->vendor->created_at->format('M Y') : 'Unknown'); ?>

                </div>
            </div>
            <div>
                <div class="text-xs text-zinc-500 mb-1">Vendor Status</div>
                <div class="font-semibold text-zinc-900 capitalize">
                    <?php echo e($listing->vendor ? $listing->vendor->status ?? 'Active' : 'Unknown'); ?>

                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-zinc-900 rounded-2xl shadow-sm overflow-hidden sticky bottom-6 z-10">
        <div class="p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-white">SECTION G: Moderation Decision</h2>
                <p class="text-sm text-zinc-400">Your actions will immediately affect marketplace visibility.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button wire:click="approve" wire:confirm="Are you sure you want to approve this listing? It will become visible to the public." class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-sm transition-colors shadow-sm">
                    Approve
                </button>
                <button wire:click="requestChanges" class="px-5 py-2.5 bg-zinc-800 border border-amber-500/50 hover:bg-zinc-700 text-amber-400 font-bold rounded-xl text-sm transition-colors shadow-sm">
                    Request Changes
                </button>
                <button wire:click="reject" wire:confirm="Are you sure you want to reject this listing?" class="px-5 py-2.5 bg-zinc-800 border border-red-500/50 hover:bg-zinc-700 text-red-400 font-bold rounded-xl text-sm transition-colors shadow-sm">
                    Reject
                </button>
                <div class="w-px h-8 bg-zinc-700 mx-2 hidden sm:block"></div>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-5 py-2.5 bg-white text-zinc-900 hover:bg-zinc-100 font-bold rounded-xl text-sm transition-colors shadow-sm">
                    Edit Listing
                </a>
                <a href="<?php echo e(route('admin.approvals')); ?>" class="px-5 py-2.5 bg-zinc-800 text-zinc-300 hover:bg-zinc-700 font-bold rounded-xl text-sm transition-colors shadow-sm">
                    Back to Queue
                </a>
            </div>
        </div>
    </section>
</div><?php /**PATH C:\PROJECTS\gusau\resources\views\livewire/admin/listings/review.blade.php ENDPATH**/ ?>