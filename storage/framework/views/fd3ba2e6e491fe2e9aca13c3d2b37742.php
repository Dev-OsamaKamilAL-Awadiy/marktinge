<?php $__env->startSection('title', 'Edit User'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Edit User</h1>
        <p class="text-sm text-gray-500 mb-6">Manually adjust any user's information to fix issues or make corrections.</p>

        <?php if($user->isOwner()): ?>
            <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
                <h2 class="font-bold text-gray-900 mb-3">Verification Documents</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    <?php $__currentLoopData = [
                        ['label' => 'Commercial Register', 'file' => $user->cr_file, 'icon' => '📋'],
                        ['label' => 'Photo holding CR', 'file' => $user->cr_photo, 'icon' => '📸'],
                        ['label' => 'Personal ID', 'file' => $user->id_file, 'icon' => '🪪'],
                        ['label' => 'Photo holding ID', 'file' => $user->id_photo, 'icon' => '📸'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="border border-gray-200 rounded-lg p-3">
                            <p class="text-xs text-gray-400 mb-2"><?php echo e($doc['icon']); ?> <?php echo e($doc['label']); ?></p>
                            <?php if($doc['file'] && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc['file'])): ?>
                                <a href="<?php echo e(asset('storage/'.$doc['file'])); ?>" target="_blank" class="text-xs text-brand-600 font-semibold hover:underline">View document ↗</a>
                            <?php else: ?>
                                <span class="text-xs text-gray-400">Not uploaded</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.users.update', $user)); ?>" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone (9 digits) *</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <option value="customer" <?php if($user->role === 'customer'): echo 'selected'; endif; ?>>Customer</option>
                        <option value="owner" <?php if($user->role === 'owner'): echo 'selected'; endif; ?>>Pharmacy Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <option value="pending" <?php if($user->status === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                        <option value="approved" <?php if($user->status === 'approved'): echo 'selected'; endif; ?>>Approved</option>
                        <option value="rejected" <?php if($user->status === 'rejected'): echo 'selected'; endif; ?>>Rejected</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pharmacy Name</label>
                    <input type="text" name="pharmacy_name" value="<?php echo e(old('pharmacy_name', $user->pharmacy_name)); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Numbers</label>
                    <input type="text" name="contact_numbers" value="<?php echo e(old('contact_numbers', $user->contact_numbers)); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <input type="text" name="address" value="<?php echo e(old('address', $user->address)); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password <span class="text-gray-400 font-normal">(leave blank to keep current)</span></label>
                    <input type="password" name="password" minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div class="flex gap-3">
                <button class="bg-brand-600 text-white rounded-lg px-6 py-2.5 text-sm font-bold hover:bg-brand-700">Save Changes</button>
                <a href="<?php echo e(route('admin.users')); ?>" class="bg-white border border-gray-300 rounded-lg px-6 py-2.5 text-sm font-semibold text-gray-700 hover:border-brand-400">Cancel</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>