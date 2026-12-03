
<button <?php echo e($attributes->merge([
    'type' => 'submit',
    'class' => 'ui-button ui-button-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-transparent bg-blue-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-60'
])); ?>>
    <?php echo e($slot); ?>

</button>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/primary-button.blade.php ENDPATH**/ ?>