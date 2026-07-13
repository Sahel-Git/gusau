<a href="<?php echo e(route('store.show', data_get($vendor, 'slug', 'mock-store'))); ?>" style="text-decoration: none; color: inherit; display: block; height: 100%;">
<div style="width: 100%; height: 100%; background: white; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; position: relative; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)';">
    <?php
        $status_active = data_get($vendor, 'status') === 'active' || data_get($vendor, 'is_open', true);
    ?>
    
    <div style="height: 100px; background: #d1d5db; display: flex; align-items: center; justify-content: center; position: relative;">
        <!-- Safe banner render using the correct banner_url accessor from the Store model -->
        <img src="<?php echo e(data_get($vendor, 'banner_url') ?? get_image_url(data_get($vendor, 'banner_path') ?? data_get($vendor, 'cover_path'), 'cover')); ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
        
        <div style="position: absolute; top: 8px; right: 8px; display: flex; gap: 6px;">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'is_verified', false)): ?>
                <span style="font-size: 0.625rem; font-weight: bold; padding: 2px 6px; border-radius: 4px; background: rgba(59, 130, 246, 0.9); color: white; z-index: 2; box-shadow: 0 1px 2px rgba(0,0,0,0.2); backdrop-filter: blur(4px);">
                    Verified Seller
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span style="font-size: 0.625rem; font-weight: bold; padding: 2px 6px; border-radius: 4px; background: white; color: <?php echo e($status_active ? '#059669' : '#ef4444'); ?>; z-index: 2; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                <?php echo e($status_active ? 'Active' : 'Closed'); ?>

            </span>
        </div>
    </div>
    
    <div style="padding: 0.75rem; position: relative; flex: 1; display: flex; flex-direction: column;">
        <!-- Vendor Logo/Avatar -->
        <div style="width: 48px; height: 48px; background: white; border-radius: 50%; position: absolute; top: -24px; left: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; border: 2px solid white; z-index: 3;">
            <img src="<?php echo e(data_get($vendor, 'logo_url') ?? get_image_url(data_get($vendor, 'logo_path'), 'store')); ?>" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
        </div>
        
        <div style="margin-top: 24px; display: flex; flex-direction: column; flex: 1;">
            <h4 style="margin: 0; font-size: 1rem; font-weight: 800; color: #1f2937; display: flex; align-items: center; gap: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                <?php echo e(data_get($vendor, 'name', 'Vendor Store')); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(data_get($vendor, 'is_verified', false)): ?>
                    <svg style="width: 16px; height: 16px; color: #3b82f6; flex-shrink: 0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </h4>
            
            <p style="margin: 4px 0 0; font-size: 0.8rem; color: #6b7280; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.4;">
                <?php echo e(data_get($vendor, 'bio', 'Trusted local vendor offering top-quality products and services.')); ?>

            </p>
            
            <div style="display: flex; align-items: center; margin-top: 8px; gap: 8px; font-size: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 4px; color: #4b5563;">
                    <svg style="width: 14px; height: 14px; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <?php echo e(data_get($vendor, 'city', 'Local Area')); ?>

                </div>
            </div>
            
            <div style="display: flex; align-items: center; margin-top: 12px; padding-top: 8px; border-top: 1px solid #f3f4f6; gap: 12px; font-size: 0.7rem; color: #4b5563; font-weight: 600;">
                <span style="display: flex; align-items: center; gap: 4px; color: #1f2937;">
                    <span style="color: #fbbf24; font-size: 0.85rem;">★</span>
                    <?php echo e(data_get($vendor, 'rating', '4.9')); ?> Rating
                </span>
                <span style="color: #d1d5db;">|</span>
                <span style="display: flex; align-items: center; gap: 4px; color: #059669;">
                    🛍️ Products
                </span>
                <span style="display: flex; align-items: center; gap: 4px; color: #4f46e5;">
                    🛠️ Services
                </span>
            </div>

            <div style="margin-top: 12px;">
                <div style="width: 100%; text-align: center; background: #f9fafb; color: #10b981; font-weight: 700; font-size: 0.85rem; padding: 8px 0; border-radius: 6px; border: 1px solid #ecfdf5; transition: background 0.2s;" onmouseover="this.style.background='#ecfdf5';" onmouseout="this.style.background='#f9fafb';">
                    Visit Store
                </div>
            </div>
        </div>
    </div>
</div>
</a>
<?php /**PATH C:\PROJECTS\gusau\resources\views\user\partials\vendor-card.blade.php ENDPATH**/ ?>