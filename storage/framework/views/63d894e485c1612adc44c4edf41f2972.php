<?php $__env->startSection('title', 'Users'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
            <p class="text-sm text-gray-500 mt-1">View, approve, edit or add users in the system.</p>
        </div>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700 w-fit">+ Add User</a>
    </div>

    <form method="GET" action="<?php echo e(route('admin.users')); ?>" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search name, phone, pharmacy..."
               class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none w-64">
        <select name="role" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">All roles</option>
            <option value="owner" <?php if(request('role') === 'owner'): echo 'selected'; endif; ?>>Pharmacy Owner</option>
            <option value="customer" <?php if(request('role') === 'customer'): echo 'selected'; endif; ?>>Customer</option>
        </select>
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">All statuses</option>
            <option value="pending" <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>Pending</option>
            <option value="approved" <?php if(request('status') === 'approved'): echo 'selected'; endif; ?>>Approved</option>
            <option value="rejected" <?php if(request('status') === 'rejected'): echo 'selected'; endif; ?>>Rejected</option>
        </select>
        <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Pharmacy</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900"><?php echo e($user->name); ?></td>
                        <td class="px-4 py-3">
                            <span class="text-xs rounded-full px-2.5 py-1 <?php echo e($user->role === 'owner' ? 'bg-brand-50 text-brand-700' : 'bg-blue-50 text-blue-700'); ?>">
                                <?php echo e($user->role === 'owner' ? 'Owner' : 'Customer'); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($user->phone); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo e($user->pharmacy_name ?? '—'); ?></td>
                        <td class="px-4 py-3">
                            <?php
                                $badge = match($user->status) { 'pending' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-green-50 text-green-700', default => 'bg-red-50 text-red-700' };
                            ?>
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize <?php echo e($badge); ?>"><?php echo e($user->status); ?></span>
                        </td>
                        <td class="px-4 py-3 text-gray-400"><?php echo e($user->created_at->format('M d, Y')); ?></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-1.5">
                                <?php if($user->isOwner()): ?>
                                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="text-brand-600 hover:underline text-xs font-semibold" title="View documents">📄 View</a>
                                    <?php if($user->status === 'pending'): ?>
                                        <form method="POST" action="<?php echo e(route('admin.users.approve', $user)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button class="text-green-600 hover:underline text-xs font-semibold">Approve</button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('admin.users.reject', $user)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button class="text-red-600 hover:underline text-xs font-semibold">Reject</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="text-gray-500 hover:text-gray-800 text-xs">✏️ Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" onsubmit="return confirm('Delete this user? This cannot be undone.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="text-red-500 hover:text-red-700 text-xs">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/admin/users/index.blade.php ENDPATH**/ ?>