<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-md mx-auto py-16">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-3xl mb-3">✚</div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome back</h1>
            <p class="text-sm text-gray-500 mt-1">Login with your username, phone number or email.</p>
        </div>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username / Phone / Email</label>
                <input type="text" name="login" value="<?php echo e(old('login')); ?>" required autofocus
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-500">
                    <input type="checkbox" name="remember" class="rounded"> Remember me
                </label>
                <a href="<?php echo e(route('home')); ?>" class="text-brand-600 hover:underline">Back to home</a>
            </div>
            <button class="w-full bg-brand-600 text-white rounded-lg py-2.5 text-sm font-semibold hover:bg-brand-700">Login</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Don't have an account?
            <a href="<?php echo e(route('register')); ?>" class="text-brand-600 font-semibold hover:underline">Register here</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/auth/login.blade.php ENDPATH**/ ?>