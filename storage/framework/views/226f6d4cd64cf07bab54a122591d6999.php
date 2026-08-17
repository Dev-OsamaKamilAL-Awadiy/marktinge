<!DOCTYPE html>
<html lang="<?php echo e($currentLocale ?? 'ar'); ?>" dir="<?php echo e($currentLocale === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Pharmacy Hub'); ?> &mdash; Pharmacy Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <?php if($currentLocale === 'ar'): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Noto Kufi Arabic', sans-serif; }</style>
    <?php endif; ?>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#effcf7',
                            100: '#d9f7ec',
                            200: '#b6eed9',
                            300: '#85dfc1',
                            400: '#52c8a5',
                            500: '#2ead8c',
                            600: '#208b72',
                            700: '#1b6f5d',
                            800: '#18594c',
                            900: '#164a40',
                        },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .star { color: #d1d5db; }
        .star.active { color: #f59e0b; }
        html[dir="rtl"] { text-align: right; }
        html[dir="rtl"] .text-left { text-align: right !important; }
        html[dir="rtl"] .text-right { text-align: left !important; }
        html[dir="rtl"] .pl-10 { padding-left: 0 !important; padding-right: 2.5rem !important; }
        html[dir="rtl"] .pr-4 { padding-right: 0 !important; padding-left: 1rem !important; }
        html[dir="rtl"] .pr-3 { padding-right: 0 !important; padding-left: 0.75rem !important; }
        html[dir="rtl"] .ml-auto { margin-left: 0 !important; margin-right: auto !important; }
        html[dir="rtl"] .mr-3 { margin-right: 0 !important; margin-left: 0.75rem !important; }
        html[dir="rtl"] .-right-0\\.5 { right: auto !important; left: -0.125rem !important; }
        html[dir="rtl"] .left-3 { left: auto !important; right: 0.75rem !important; }
        html[dir="rtl"] .rounded-l-full { border-top-left-radius: 9999px !important; border-top-right-radius: 0 !important; border-bottom-left-radius: 9999px !important; border-bottom-right-radius: 0 !important; }
        html[dir="rtl"] .list-disc { list-style-position: inside; }
        html[dir="rtl"] .pl-4 { padding-left: 0 !important; padding-right: 1rem !important; }
        html[dir="rtl"] .truncate { direction: ltr; unicode-bidi: bidi-override; }
        html[dir="rtl"] [dir="ltr"] { direction: ltr; unicode-bidi: embed; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <?php if(auth()->guard()->check()): ?>
        <?php echo $__env->make('layouts.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="flex min-h-screen">
            <aside class="hidden lg:block w-60 shrink-0 bg-brand-900 text-white">
                <?php echo $__env->make('layouts.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </aside>
            <main class="flex-1 min-w-0 bg-gray-50">
                <div class="lg:hidden bg-brand-900 text-white">
                    <?php echo $__env->make('layouts.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="p-4 md:p-8 max-w-7xl mx-auto">
                    <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    <?php else: ?>
        <div class="bg-gray-50 min-h-screen">
            <div class="p-4 md:p-8 max-w-7xl mx-auto">
                <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/layouts/app.blade.php ENDPATH**/ ?>