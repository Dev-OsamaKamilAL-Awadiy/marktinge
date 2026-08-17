<?php $__env->startSection('title', __('customer.title_dashboard')); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('customer.welcome')); ?>, <?php echo e(auth()->user()->name); ?></h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e(__('customer.customer_dashboard_desc')); ?></p>
        </div>
        <a href="<?php echo e(route('pharmacies.index')); ?>" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700 w-fit"><?php echo e(__('customer.browse_pharmacies')); ?></a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => ''.e(__('customer.total_orders')).'','value' => ''.e($stats['orders']).'','icon' => '📦','color' => 'bg-cyan-50 text-cyan-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('customer.total_orders')).'','value' => ''.e($stats['orders']).'','icon' => '📦','color' => 'bg-cyan-50 text-cyan-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => ''.e(__('customer.delivered')).'','value' => ''.e($stats['delivered']).'','icon' => '✅','color' => 'bg-green-50 text-green-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('customer.delivered')).'','value' => ''.e($stats['delivered']).'','icon' => '✅','color' => 'bg-green-50 text-green-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => ''.e(__('customer.pending')).'','value' => ''.e($stats['pending']).'','icon' => '⏳','color' => 'bg-amber-50 text-amber-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('customer.pending')).'','value' => ''.e($stats['pending']).'','icon' => '⏳','color' => 'bg-amber-50 text-amber-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => ''.e(__('customer.my_reviews')).'','value' => ''.e($stats['reviews']).'','icon' => '⭐','color' => 'bg-purple-50 text-purple-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e(__('customer.my_reviews')).'','value' => ''.e($stats['reviews']).'','icon' => '⭐','color' => 'bg-purple-50 text-purple-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl overflow-x-auto">
            <div class="flex items-center justify-between px-5 pt-4 pb-3">
                <h3 class="font-bold text-gray-900"><?php echo e(__('customer.recent_activity')); ?></h3>
                <a href="<?php echo e(route('customer.orders')); ?>" class="text-xs text-brand-600 font-semibold hover:underline"><?php echo e(__('common.view')); ?> →</a>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                        <th class="px-4 py-3"><?php echo e(__('common.order')); ?></th>
                        <th class="px-4 py-3"><?php echo e(__('common.product')); ?></th>
                        <th class="px-4 py-3"><?php echo e(__('common.pharmacy')); ?></th>
                        <th class="px-4 py-3"><?php echo e(__('common.status')); ?></th>
                        <th class="px-4 py-3"><?php echo e(__('common.date')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3 font-semibold text-gray-900"><?php echo e($order->order_number); ?></td>
                            <td class="px-4 py-3"><?php echo e($order->product->name); ?></td>
                            <td class="px-4 py-3">
                                <a href="<?php echo e(route('pharmacies.show', $order->pharmacy)); ?>" class="text-brand-600 hover:underline"><?php echo e($order->pharmacy->pharmacy_name); ?></a>
                            </td>
                            <td class="px-4 py-3">
                                <?php
                                    $badge = match($order->status) {
                                        'requested' => 'bg-amber-50 text-amber-700',
                                        'confirmed' => 'bg-blue-50 text-blue-700',
                                        'preparing' => 'bg-purple-50 text-purple-700',
                                        'delivered' => 'bg-green-50 text-green-700',
                                        default => 'bg-red-50 text-red-700',
                                    };
                                ?>
                                <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($badge); ?>"><?php echo e(__($order->status)); ?></span>
                            </td>
                            <td class="px-4 py-3 text-gray-400"><?php echo e($order->created_at->format('M d')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400"><?php echo e(__('customer.no_orders_yet')); ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-900 mb-3">🕐 <?php echo e(__('customer.recent_searches')); ?></h3>
                <?php $__empty_1 = true; $__currentLoopData = $recentSearches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $search): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between py-1.5 text-sm">
                        <span class="text-gray-700">🔍 <?php echo e($search->term); ?></span>
                        <span class="text-xs text-gray-400"><?php echo e($search->created_at->diffForHumans()); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-400"><?php echo e(__('customer.no_recent_searches')); ?></p>
                <?php endif; ?>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-900 mb-3">🏪 <?php echo e(__('customer.pharmacies_dealt_with')); ?></h3>
                <?php $__empty_1 = true; $__currentLoopData = $recentPharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('pharmacies.show', $pharmacy)); ?>" class="block py-1.5 text-sm text-brand-600 hover:underline"><?php echo e($pharmacy->pharmacy_name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-400"><?php echo e(__('customer.no_pharmacies_dealt')); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <h2 class="text-lg font-bold text-gray-900 mb-3"><?php echo e(__('customer.available_medicines')); ?></h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-8">
        <?php $__empty_1 = true; $__currentLoopData = $availableProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('pharmacies.show', $product->owner)); ?>" class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                <div class="h-24 rounded-lg bg-gray-100 flex items-center justify-center text-3xl mb-3">💊</div>
                <h3 class="font-semibold text-gray-900 text-sm"><?php echo e($product->name); ?></h3>
                <p class="text-xs text-gray-400 mt-0.5"><?php echo e($product->owner->pharmacy_name); ?></p>
                <div class="mt-2 flex items-center justify-between">
                    <span class="font-bold text-brand-700">$<?php echo e(number_format($product->price, 2)); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($product->quantity); ?> <?php echo e(__('common.units_in_stock')); ?></span>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400 text-sm col-span-full"><?php echo e(__('customer.no_medicines')); ?></p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>