<?php $__env->startSection('title', 'Register'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-2xl mx-auto py-16">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-3xl mb-3">✚</div>
            <h1 class="text-2xl font-bold text-gray-900">Create your account</h1>
            <p class="text-sm text-gray-500 mt-1">Choose the type of account you want to create.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            <a href="<?php echo e(route('register.owner')); ?>" class="bg-white border-2 border-gray-200 rounded-2xl p-6 hover:border-brand-500 hover:shadow-lg transition text-center block">
                <div class="w-14 h-14 mx-auto rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl mb-3">🏪</div>
                <h2 class="font-bold text-gray-900">Pharmacy Owner</h2>
                <p class="text-sm text-gray-500 mt-2">
                    Register your pharmacy, upload your Commercial Register and ID documents, and start selling medicines.
                </p>
                <span class="inline-block mt-4 text-sm font-semibold text-brand-600">Create owner account →</span>
            </a>

            <a href="<?php echo e(route('register.customer')); ?>" class="bg-white border-2 border-gray-200 rounded-2xl p-6 hover:border-brand-500 hover:shadow-lg transition text-center block">
                <div class="w-14 h-14 mx-auto rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-3">👤</div>
                <h2 class="font-bold text-gray-900">Regular Customer</h2>
                <p class="text-sm text-gray-500 mt-2">
                    Find medicines, order them from nearby pharmacies, track your orders and rate the service.
                </p>
                <span class="inline-block mt-4 text-sm font-semibold text-brand-600">Create customer account →</span>
            </a>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Already have an account?
            <a href="<?php echo e(route('login')); ?>" class="text-brand-600 font-semibold hover:underline">Login</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/auth/register-role.blade.php ENDPATH**/ ?>