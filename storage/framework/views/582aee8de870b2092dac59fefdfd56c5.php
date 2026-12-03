<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['field', 'label']));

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

foreach (array_filter((['field', 'label']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $current = request('sort') === $field;
    $direction = $current && request('direction') === 'asc' ? 'desc' : 'asc';
    $url = request()->url().'?'.http_build_query(array_merge(request()->except('page'), ['sort' => $field, 'direction' => $direction]));
?>
<a href="<?php echo e($url); ?>" class="font-semibold text-blue-700 hover:underline" aria-label="Sort by <?php echo e($label); ?> <?php echo e($direction === 'asc' ? 'ascending' : 'descending'); ?>"><?php echo e($label); ?><?php if($current): ?><span aria-hidden="true"> <?php echo e(request('direction') === 'asc' ? '↑' : '↓'); ?></span><?php endif; ?></a>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/sort-link.blade.php ENDPATH**/ ?>