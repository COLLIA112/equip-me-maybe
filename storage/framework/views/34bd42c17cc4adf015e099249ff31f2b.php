<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['code', 'size' => 144]));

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

foreach (array_filter((['code', 'size' => 144]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<figure class="w-fit rounded-md bg-white p-2 text-center text-slate-900">
    <div role="img" aria-label="QR code for <?php echo e($code); ?>">
        <?php echo e((new \SimpleSoftwareIO\QrCode\Generator())->format('svg')->size($size)->margin(4)->generate($code)); ?>

    </div>
    <figcaption class="font-mono text-sm"><?php echo e($code); ?></figcaption>
</figure>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/equipment-qr.blade.php ENDPATH**/ ?>