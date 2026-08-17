<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center text-lg">✚</span>
                <span class="text-lg font-bold text-brand-700 hidden sm:block">Pharmacy Hub</span>
            </a>
        </div>

        <form action="<?php echo e(route('search')); ?>" method="GET" class="flex-1 max-w-xl">
            <div class="relative">
                <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                       placeholder="<?php echo e(__('common.search')); ?>..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>
        </form>

        <div class="flex items-center gap-3">
            
            <a href="<?php echo e(route('lang.switch', $currentLocale === 'ar' ? 'en' : 'ar')); ?>"
               class="flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-brand-600 border border-gray-200 rounded-lg px-3 py-1.5 hover:border-brand-400 transition"
               title="<?php echo e(__('common.switch_lang')); ?>">
                🌐 <?php echo e(__('common.switch_lang')); ?>

            </a>

            <?php if(auth()->guard()->check()): ?>
                <?php ($unread = auth()->user()->notifications()->where('is_read', false)->count()); ?>
                <a href="<?php echo e(route('notifications.index')); ?>" class="relative text-gray-600 hover:text-brand-600 p-2">
                    🔔
                    <?php if($unread > 0): ?>
                        <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] rounded-full h-4 min-w-4 px-1 flex items-center justify-center font-bold"><?php echo e($unread); ?></span>
                    <?php endif; ?>
                </a>
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold leading-tight"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-gray-500 capitalize"><?php echo e(auth()->user()->role); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="text-sm text-gray-600 hover:text-red-600 border border-gray-200 rounded-lg px-3 py-1.5 hover:border-red-300"><?php echo e(__('common.logout')); ?></button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-gray-600 hover:text-brand-600"><?php echo e(__('common.login')); ?></a>
                <a href="<?php echo e(route('register')); ?>" class="text-sm font-semibold bg-brand-600 text-white rounded-lg px-4 py-2 hover:bg-brand-700"><?php echo e(__('common.register')); ?></a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/layouts/partials/topbar.blade.php ENDPATH**/ ?>