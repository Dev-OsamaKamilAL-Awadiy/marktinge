<?php $__env->startSection('title', 'Owner Registration'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-2xl mx-auto py-12">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Pharmacy Owner Registration</h1>
            <p class="text-sm text-gray-500 mt-2">
                Fill in your details and upload the required documents. Your account must be approved by the administrator before you can log in.
            </p>
        </div>

        <form method="POST" action="<?php echo e(route('register.owner.submit')); ?>" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-5 shadow-sm">
            <?php echo csrf_field(); ?>

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Personal Information</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Name *</label>
                        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone (9 digits) *</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" required inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <p class="text-xs text-gray-400 mt-1">Must be exactly 9 digits.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pharmacy Name *</label>
                        <input type="text" name="pharmacy_name" value="<?php echo e(old('pharmacy_name')); ?>" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Numbers *</label>
                        <input type="text" name="contact_numbers" value="<?php echo e(old('contact_numbers')); ?>" required placeholder="e.g. 771234567, 771234568" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" value="<?php echo e(old('address')); ?>" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                </div>
            </div>

            <hr>

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Verification Documents</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Commercial Register (CR) Copy *</label>
                        <input type="file" name="cr_file" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Photo Holding the CR *</label>
                        <input type="file" name="cr_photo" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Personal ID Copy *</label>
                        <input type="file" name="id_file" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Photo Holding the ID *</label>
                        <input type="file" name="id_photo" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Images only (max 5MB each). These documents are only visible to the administrator for verification.</p>
            </div>

            <hr>

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Account Security</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                </div>
            </div>

            <button class="w-full bg-brand-600 text-white rounded-lg py-3 text-sm font-bold hover:bg-brand-700">Submit Registration</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Already have an account? <a href="<?php echo e(route('login')); ?>" class="text-brand-600 font-semibold hover:underline">Login</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/auth/register-owner.blade.php ENDPATH**/ ?>