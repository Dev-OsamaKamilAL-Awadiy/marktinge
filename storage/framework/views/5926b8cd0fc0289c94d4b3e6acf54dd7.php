<?php $__env->startSection('title', __('customer.title_orders')); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('customer.order_history')); ?></h1>
        <p class="text-sm text-gray-500 mt-1"><?php echo e(__('customer.order_history_desc')); ?></p>
    </div>

    <div class="space-y-4 pb-8">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-gray-900"><?php echo e($order->order_number); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($order->created_at->format('M d, Y H:i')); ?></p>
                    </div>
                    <?php
                        $badge = match($order->status) {
                            'requested' => 'bg-amber-50 text-amber-700',
                            'confirmed' => 'bg-blue-50 text-blue-700',
                            'preparing' => 'bg-purple-50 text-purple-700',
                            'delivered' => 'bg-green-50 text-green-700',
                            default => 'bg-red-50 text-red-700',
                        };
                        $progress = match($order->status) {
                            'requested' => 20, 'confirmed' => 40, 'preparing' => 70, 'delivered' => 100, default => 10,
                        };
                    ?>
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($badge); ?>"><?php echo e(__($order->status)); ?></span>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <div class="h-2 flex-1 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full bg-brand-600 rounded-full" style="width: <?php echo e($progress); ?>%"></div>
                    </div>
                    <span class="text-xs text-gray-400"><?php echo e($progress); ?>%</span>
                </div>

                <div class="mt-4 grid md:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">💊 <?php echo e(__('customer.medication')); ?></p>
                        <p class="font-semibold text-gray-900"><?php echo e($order->product->name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e(__('customer.qty_label')); ?>: <?php echo e($order->quantity); ?> &middot; $<?php echo e(number_format($order->product->price * $order->quantity, 2)); ?></p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">📋 <?php echo e(__('customer.usage_instructions')); ?></p>
                        <p class="text-gray-700"><?php echo e($order->usage_instructions ?? __('customer.follow_pharmacist')); ?></p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">🏪 <?php echo e(__('customer.pharmacy_label')); ?></p>
                        <a href="<?php echo e(route('pharmacies.show', $order->pharmacy)); ?>" class="font-semibold text-brand-600 hover:underline"><?php echo e($order->pharmacy->pharmacy_name); ?></a>
                        <p class="text-xs text-gray-500"><?php echo e($order->pharmacy->address ?? __('customer.location_not_set')); ?></p>
                        <p class="text-xs text-gray-500">📞 <?php echo e($order->pharmacy->contact_numbers ?? __('common.none')); ?></p>
                    </div>
                </div>

                <?php if($order->notes): ?>
                    <p class="mt-3 text-xs text-gray-500">📝 <?php echo e(__('common.notes')); ?>: <?php echo e($order->notes); ?></p>
                <?php endif; ?>

                <?php if($order->status === 'delivered'): ?>
                    <div class="mt-3">
                        <a href="<?php echo e(route('pharmacies.show', $order->pharmacy)); ?>#reviews" class="text-xs text-brand-600 font-semibold hover:underline">⭐ <?php echo e(__('customer.rate_pharmacy')); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">📦</p>
                <p><?php echo e(__('customer.no_orders_empty')); ?></p>
                <a href="<?php echo e(route('search', ['q' => ''])); ?>" class="inline-block mt-3 text-brand-600 font-semibold hover:underline"><?php echo e(__('customer.search_medicines')); ?> →</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/customer/orders.blade.php ENDPATH**/ ?>