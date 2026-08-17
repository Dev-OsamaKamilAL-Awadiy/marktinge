<?php $__env->startSection('title', 'Orders'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">All Orders</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor all customer orders and coordinate with pharmacy owners.</p>
        </div>
        <form method="GET" action="<?php echo e(route('admin.orders')); ?>" class="flex gap-2">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <option value="">All statuses</option>
                <?php $__currentLoopData = ['requested', 'confirmed', 'preparing', 'delivered', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Pharmacy</th>
                    <th class="px-4 py-3">Qty</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Update</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-900"><?php echo e($order->order_number); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($order->customer->name); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($order->product->name ?? '—'); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($order->pharmacy->pharmacy_name); ?></td>
                        <td class="px-4 py-3"><?php echo e($order->quantity); ?></td>
                        <td class="px-4 py-3 text-gray-400"><?php echo e($order->created_at->format('M d, H:i')); ?></td>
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
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($badge); ?>"><?php echo e($order->status); ?></span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" class="flex justify-end items-center gap-1">
                                <?php echo csrf_field(); ?>
                                <select name="status" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                                    <?php $__currentLoopData = ['requested', 'confirmed', 'preparing', 'delivered', 'cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($s); ?>" <?php if($order->status === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <button class="text-brand-600 hover:underline text-xs font-semibold">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="px-4 py-10 text-center text-gray-400">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/admin/orders.blade.php ENDPATH**/ ?>