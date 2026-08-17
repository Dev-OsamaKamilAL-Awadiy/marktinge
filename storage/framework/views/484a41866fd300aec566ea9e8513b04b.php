<?php $__env->startSection('title', 'Customer Registration'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-md mx-auto py-12">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Customer Registration</h1>
            <p class="text-sm text-gray-500 mt-2">Create your account to start ordering medicines.</p>
        </div>

        <form method="POST" action="<?php echo e(route('register.customer.submit')); ?>" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name (four parts) *</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="First Father Grandfather Family"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (9 digits) *</label>
                <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" required inputmode="numeric"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <p class="text-xs text-gray-400 mt-1">Must be exactly 9 digits. Otherwise you will see: "Please enter the number correctly."</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <input type="text" name="address" value="<?php echo e(old('address')); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm *</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <button class="w-full bg-brand-600 text-white rounded-lg py-2.5 text-sm font-bold hover:bg-brand-700">Create Account</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Already have an account? <a href="<?php echo e(route('login')); ?>" class="text-brand-600 font-semibold hover:underline">Login</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/auth/register-customer.blade.php ENDPATH**/ ?>