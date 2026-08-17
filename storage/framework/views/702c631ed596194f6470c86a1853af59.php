<?php $__env->startSection('title', 'Complaints'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Customer Complaints</h1>
        <p class="text-sm text-gray-500 mt-1">Complaints are forwarded here and to the pharmacy owner. Take action if necessary.</p>
    </div>

    <div class="space-y-4 pb-8">
        <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">⚠️</span>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm"><?php echo e($complaint->subject); ?></p>
                            <p class="text-xs text-gray-400">
                                Complaint #<?php echo e($complaint->id); ?> &middot; by <?php echo e($complaint->customer->name); ?>

                                &middot; against <?php echo e($complaint->pharmacy->pharmacy_name); ?>

                                &middot; <?php echo e($complaint->created_at->format('M d, Y H:i')); ?>

                            </p>
                        </div>
                    </div>
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($complaint->status === 'open' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'); ?>"><?php echo e($complaint->status); ?></span>
                </div>
                <p class="text-sm text-gray-600 mt-3"><?php echo e($complaint->message); ?></p>

                <?php if($complaint->response): ?>
                    <div class="mt-3 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                        <strong>Resolution:</strong> <?php echo e($complaint->response); ?>

                    </div>
                <?php endif; ?>

                <?php if($complaint->status === 'open'): ?>
                    <form method="POST" action="<?php echo e(route('admin.complaints.resolve', $complaint)); ?>" class="mt-3 flex gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="response" placeholder="Resolution note (optional)" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <button class="bg-green-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-green-700">Mark Resolved</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">✅</p>
                <p>No complaints yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5"><?php echo e($complaints->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/admin/complaints.blade.php ENDPATH**/ ?>