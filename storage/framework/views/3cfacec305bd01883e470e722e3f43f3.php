<?php $__env->startSection('title', __('customer.title_complaints')); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('customer.my_complaints')); ?></h1>
        <p class="text-sm text-gray-500 mt-1"><?php echo e(__('customer.my_complaints_desc')); ?></p>
    </div>

    <div class="space-y-4 pb-8">
        <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm"><?php echo e($complaint->subject); ?></p>
                        <p class="text-xs text-gray-400">
                            <?php echo e(__('customer.complaint_number')); ?><?php echo e($complaint->id); ?> &middot; <?php echo e(__('customer.complaint_against')); ?> <?php echo e($complaint->pharmacy->pharmacy_name); ?> &middot; <?php echo e($complaint->created_at->format('M d, Y H:i')); ?>

                        </p>
                    </div>
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($complaint->status === 'open' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'); ?>">
                        <?php echo e(__($complaint->status)); ?>

                    </span>
                </div>
                <p class="text-sm text-gray-600 mt-3"><?php echo e($complaint->message); ?></p>
                <?php if($complaint->response): ?>
                    <div class="mt-3 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                        <strong><?php echo e(__('customer.admin_response')); ?>:</strong> <?php echo e($complaint->response); ?>

                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">✅</p>
                <p><?php echo e(__('customer.no_complaints')); ?></p>
                <p class="text-xs mt-2"><?php echo e(__('customer.complaints_hint')); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5"><?php echo e($complaints->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/customer/complaints.blade.php ENDPATH**/ ?>