<a href="<?php echo e(route('store.show', data_get($vendor, 'slug', 'mock-store'))); ?>" style="text-decoration: none; color: inherit; display: block; height: 100%;">
<div style="width: 100%; height: 100%; background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; position: relative; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;">
    <?php
        $status_active = data_get($vendor, 'status') === 'active' || data_get($vendor, 'is_open', true);
    ?>
    
    <div style="height: 90px; background: #d1d5db; display: flex; align-items: center; justify-content: center; position: relative;">
        <!-- Safe banner render using the correct banner_url accessor from the Store model -->
        <img src="<?php echo e(data_get($vendor, 'banner_url') ?? get_image_url(data_get($vendor, 'banner_path') ?? data_get($vendor, 'cover_path'), 'cover')); ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
        <span style="position: absolute; top: 8px; right: 8px; font-size: 0.625rem; font-weight: bold; padding: 2px 6px; border-radius: 4px; background: white; color: <?php echo e($status_active ? '#059669' : '#ef4444'); ?>; z-index: 2; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
            <?php echo e($status_active ? 'Open' : 'Closed'); ?>

        </span>
    </div>
    
    <div style="padding: 0.75rem; position: relative; flex: 1; display: flex; flex-direction: column;">
        <!-- Vendor Logo/Avatar -->
        <div style="width: 44px; height: 44px; background: white; border-radius: 50%; position: absolute; top: -22px; left: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; border: 2px solid white; z-index: 3;">
            <img src="<?php echo e(data_get($vendor, 'logo_url') ?? get_image_url(data_get($vendor, 'logo_path'), 'store')); ?>" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
        </div>
        
        <div style="margin-top: 20px; display: flex; flex-direction: column; flex: 1;">
            <h4 style="margin: 0; font-size: 0.95rem; font-weight: 700; color: #1f2937; display: flex; align-items: center; gap: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                <?php echo e(data_get($vendor, 'name', 'Vendor Store')); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'is_verified', false)): ?>
                    <svg style="width: 14px; height: 14px; color: #3b82f6; flex-shrink: 0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </h4>
            <div style="display: flex; align-items: center; margin-top: 4px; gap: 6px; font-size: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 2px;">
                    <span style="color: #fbbf24;">★</span>
                    <span style="font-weight: 500; color: #374151;"><?php echo e(data_get($vendor, 'rating', '4.9')); ?></span>
                </div>
                <span style="color: #9ca3af;">•</span>
                <span style="color: #6b7280; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo e(data_get($vendor, 'category.name', data_get($vendor, 'category', 'Store'))); ?></span>
            </div>
            
            <div style="display: flex; align-items: center; margin-top: auto; padding-top: 6px; gap: 8px; font-size: 0.7rem; color: #4b5563;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'has_products')): ?>
                    <span style="display: flex; align-items: center; gap: 2px; color: #059669; font-weight: 500;">
                        🛍️ Products
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'has_products') && data_get($vendor, 'has_services')): ?>
                    <span style="color: #9ca3af;">•</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'has_services')): ?>
                    <span style="display: flex; align-items: center; gap: 2px; color: #4f46e5; font-weight: 500;">
                        🛠️ Services
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>
</a>
<?php /**PATH C:\PROJECTS\gusau\resources\views/user/partials/vendor-card.blade.php ENDPATH**/ ?>