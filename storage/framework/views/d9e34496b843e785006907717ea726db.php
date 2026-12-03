<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['equipment']));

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

foreach (array_filter((['equipment']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php $glance = $equipment->availabilityGlance(); ?>
<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold tabular-nums <?php echo e($glance['classes']); ?>"><?php echo e($glance['label']); ?></span>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/availability-glance.blade.php ENDPATH**/ ?>