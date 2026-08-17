<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'value', 'icon' => '', 'color' => 'bg-brand-50 text-brand-600']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['label', 'value', 'icon' => '', 'color' => 'bg-brand-50 text-brand-600']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="bg-white border border-gray-200 rounded-xl p-4">
    <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-lg flex items-center justify-center text-xl <?php echo e($color); ?>"><?php echo e($icon); ?></div>
        <div>
            <p class="text-xs text-gray-400"><?php echo e($label); ?></p>
            <p class="text-xl font-bold text-gray-900"><?php echo e($value); ?></p>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp2\htdocs\marktinge1\resources\views/components/stat-card.blade.php ENDPATH**/ ?>