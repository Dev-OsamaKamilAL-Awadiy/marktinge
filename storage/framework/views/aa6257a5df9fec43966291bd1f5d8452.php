<?php $__env->startSection('title', __('home.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="text-center py-10 md:py-16">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-4xl mb-4 shadow-lg shadow-brand-200">✚</div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900">Pharmacy Hub</h1>
        <p class="mt-3 text-gray-500 max-w-2xl mx-auto text-sm md:text-base">
            <?php echo e(__('home.hero_subtitle')); ?>

        </p>

        <form action="<?php echo e(route('search')); ?>" method="GET" class="mt-8 max-w-2xl mx-auto">
            <div class="flex rounded-xl overflow-hidden shadow-lg border border-gray-200 bg-white">
                <input type="text" name="q" placeholder="<?php echo e(__('home.search_placeholder')); ?>"
                       class="flex-1 px-5 py-3.5 text-sm focus:outline-none">
                <button class="bg-brand-600 text-white px-6 md:px-10 text-sm font-semibold hover:bg-brand-700"><?php echo e(__('common.search')); ?></button>
            </div>
            <div class="mt-3 flex flex-wrap justify-center gap-2 text-xs text-gray-500">
                <span class="bg-gray-100 rounded-full px-3 py-1">💊 <?php echo e(__('home.search_by_medicine')); ?></span>
                <span class="bg-gray-100 rounded-full px-3 py-1">🏪 <?php echo e(__('home.search_by_pharmacy')); ?></span>
            </div>
        </form>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="<?php echo e(route('register')); ?>" class="bg-brand-600 text-white rounded-lg px-6 py-3 text-sm font-semibold hover:bg-brand-700"><?php echo e(__('home.join_owner')); ?></a>
            <a href="<?php echo e(route('register')); ?>" class="bg-white border border-gray-300 rounded-lg px-6 py-3 text-sm font-semibold text-gray-700 hover:border-brand-400"><?php echo e(__('home.join_customer')); ?></a>
        </div>
    </div>

    <section class="mt-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900"><?php echo e(__('home.available_pharmacies')); ?></h2>
            <a href="<?php echo e(route('pharmacies.index')); ?>" class="text-sm text-brand-600 font-medium hover:underline"><?php echo e(__('common.view_all_link')); ?></a>
        </div>
        <?php if($pharmacies->isEmpty()): ?>
            <p class="text-gray-400 text-sm"><?php echo e(__('home.no_pharmacies')); ?></p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php $__currentLoopData = $pharmacies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pharmacy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('pharmacies.show', $pharmacy)); ?>" class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center text-xl font-bold"><?php echo e(substr($pharmacy->pharmacy_name, 0, 1)); ?></div>
                            <div>
                                <h3 class="font-semibold text-gray-900"><?php echo e($pharmacy->pharmacy_name); ?></h3>
                                <p class="text-xs text-gray-400"><?php echo e($pharmacy->address ?? __('common.location_not_set')); ?></p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-3 text-xs text-gray-500">
                            <span>💊 <?php echo e($pharmacy->products_count); ?> <?php echo e(__('common.products')); ?></span>
                            <?php if($pharmacy->receivedReviews()->count()): ?>
                                <span class="star <?php echo e($pharmacy->averageRating() >= 1 ? 'active' : ''); ?>">★</span><span><?php echo e($pharmacy->averageRating()); ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="mt-12 pb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4"><?php echo e(__('home.recent_medicines')); ?></h2>
        <?php if($recentProducts->isEmpty()): ?>
            <p class="text-gray-400 text-sm"><?php echo e(__('home.no_medicines')); ?></p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php $__currentLoopData = $recentProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('pharmacies.show', $product->owner)); ?>" class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                        <div class="h-28 rounded-lg bg-gray-100 flex items-center justify-center text-4xl mb-3">💊</div>
                        <h3 class="font-semibold text-gray-900 text-sm"><?php echo e($product->name); ?></h3>
                        <p class="text-xs text-gray-400 mt-0.5"><?php echo e($product->owner->pharmacy_name); ?></p>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="font-bold text-brand-700">$<?php echo e(number_format($product->price, 2)); ?></span>
                            <span class="text-xs text-gray-400"><?php echo e($product->quantity); ?> <?php echo e(__('common.in_stock')); ?></span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/home.blade.php ENDPATH**/ ?>