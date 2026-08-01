<div style="width: 100%; height: 100%; background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; display: flex; flex-direction: column; position: relative; transition: transform 0.2s, box-shadow 0.2s;">
    <a href="<?php echo e(route('listing.show', data_get($product, 'slug', 'mock-slug'))); ?>" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; flex: 1;">
        <div style="height: 140px; background: #e5e7eb; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;">
            <!-- Safe Image Render -->
            <img src="<?php echo e($product->primary_image_url ?? get_image_url(null)); ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.8; transition: transform 0.3s;" onerror="this.src='<?php echo e(get_image_url(null)); ?>'; this.onerror=null;">
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($product, 'discount', null)): ?>
                <span style="position: absolute; top: 8px; left: 8px; background: #ef4444; color: white; margin:0; font-size: 0.625rem; font-weight: bold; padding: 2px 6px; border-radius: 4px; z-index: 2;"><?php echo e(data_get($product, 'discount')); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        
        <div style="padding: 0.75rem 0.75rem 0 0.75rem; display: flex; flex-direction: column; flex: 1;">
            <h4 style="margin: 0; font-size: 0.875rem; font-weight: 600; color: #1f2937; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                <?php echo e(data_get($product, 'title', data_get($product, 'name', 'Product Item'))); ?>

            </h4>
            
            <div style="display: flex; align-items: center; margin-top: 4px; gap: 4px;">
                <span style="color: #fbbf24; font-size: 0.75rem;">★</span>
                <span style="font-size: 0.75rem; font-weight: 500; color: #374151;"><?php echo e(number_format(data_get($product, 'rating_avg', 0), 1)); ?></span>
                <span style="font-size: 0.75rem; color: #9ca3af;">•</span>
                <span style="font-size: 0.7rem; color: #6b7280; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?php echo e(data_get($product, 'reviews_count', 0)); ?> reviews
                </span>
            </div>

            <div style="font-size: 0.7rem; color: #6b7280; margin-top: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                <?php echo e(data_get($product, 'store.name', 'Sahel Mart')); ?> • <?php echo e(data_get($product, 'category.name', 'Essentials')); ?>

            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($product, 'store')): ?>
                <div style="display: flex; gap: 4px; align-items: center; margin-top: 4px; flex-wrap: wrap;">
                    <?php
                        $tsState = app(\App\Services\BusinessTrustService::class)->getTrustState($product->store);
                        $activeBadges = $tsState['active_badges'] ?? [];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activeBadges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badgeInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <span style="font-size: 0.6rem; color: #0d9488; background: #ccfbf1; padding: 1px 4px; border-radius: 4px; font-weight: bold; border: 1px solid #99f6e4; display: inline-block;">
                            <?php echo e($badgeInfo['badge']); ?>

                        </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            
            <div style="margin-top: 6px; display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($product, 'stock', 0) > 0): ?>
                    <span style="font-size: 0.65rem; color: #059669; background: #d1fae5; padding: 2px 6px; border-radius: 4px; font-weight: 600;">In Stock</span>
                <?php else: ?>
                    <span style="font-size: 0.65rem; color: #ef4444; background: #fee2e2; padding: 2px 6px; border-radius: 4px; font-weight: 600;">Out Of Stock</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <?php
                    $desktopData = $product->getCardBadges(3);
                    $mobileData = $product->getCardBadges(2);
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($desktopData['badges'])): ?>
                    <!-- Desktop Badges -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $desktopData['badges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <span class="hidden sm:inline-block" style="font-size: 0.65rem; color: #4338ca; background: #e0e7ff; padding: 2px 6px; border-radius: 4px; font-weight: 600;">
                            <?php echo e($badge); ?>

                        </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($desktopData['remaining'] > 0): ?>
                        <span class="hidden sm:inline-block" style="font-size: 0.65rem; color: #374151; background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-weight: 600;">+<?php echo e($desktopData['remaining']); ?> More</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Mobile Badges -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $mobileData['badges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <span class="sm:hidden inline-block" style="font-size: 0.65rem; color: #4338ca; background: #e0e7ff; padding: 2px 6px; border-radius: 4px; font-weight: 600;">
                            <?php echo e($badge); ?>

                        </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mobileData['remaining'] > 0): ?>
                        <span class="sm:hidden inline-block" style="font-size: 0.65rem; color: #374151; background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-weight: 600;">+<?php echo e($mobileData['remaining']); ?> More</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($product, 'condition')): ?>
                        <span style="font-size: 0.65rem; color: #4338ca; background: #e0e7ff; padding: 2px 6px; border-radius: 4px; font-weight: 600;"><?php echo e(data_get($product, 'condition')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($product, 'warranty') && data_get($product, 'warranty') !== 'No Warranty'): ?>
                        <span style="font-size: 0.65rem; color: #374151; background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-weight: 600;"><?php echo e(data_get($product, 'warranty')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </a>
    
    <!-- Wishlist Icon Toggle - Absolute positioned but outside the a tag -->
    <button onclick="event.preventDefault(); this.classList.toggle('active'); this.querySelector('svg').setAttribute('fill', this.classList.contains('active') ? 'currentColor' : 'none'); this.style.color = this.classList.contains('active') ? '#ef4444' : '#6b7280';" style="position: absolute; top: 8px; right: 8px; background: white; border: none; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.1); color: #6b7280; padding: 0; z-index: 10; transition: all 0.2s;">
        <svg style="width: 16px; height: 16px; transition: all 0.2s;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
    </button>

    <div style="padding: 0.75rem; margin-top: auto; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <span style="font-weight: 700; font-size: 0.875rem; color: #10b981;">₦<?php echo e(number_format((float) data_get($product, 'price', 0), 0)); ?></span>
            
            <div class="cart-action-container flex items-center gap-2" style="position: relative;">
                <button x-data @click.prevent="$dispatch('add-to-compare', { id: <?php echo e(data_get($product, 'id')); ?> })" class="bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-600 dark:text-zinc-300 rounded-full p-1.5 transition-colors" title="Compare">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </button>
                <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="listing_id" value="<?php echo e(data_get($product, 'id')); ?>">
                    <button type="submit" style="background: #10b981; color: white; border: none; border-radius: 9999px; font-weight: 600; font-size: 0.75rem; padding: 4px 10px; cursor: pointer; white-space: nowrap; transition: background 0.2s; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
        
    </div>
</div>
<?php /**PATH C:\PROJECTS\gusau\resources\views/user/partials/product-card.blade.php ENDPATH**/ ?>