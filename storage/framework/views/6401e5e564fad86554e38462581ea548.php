
<form method="POST"
      action="<?php echo e(route($wishlisted ? 'wishlist.destroy' : 'wishlist.store', $item)); ?>"
      class="catalog-wishlist-form">

    <?php echo csrf_field(); ?>

    <?php if($wishlisted): ?>
        <?php echo method_field('DELETE'); ?>
    <?php endif; ?>

    <button type="submit"
            data-wishlisted="<?php echo e($wishlisted ? 'true' : 'false'); ?>"
            class="catalog-wishlist-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold"
            aria-label="<?php echo e($wishlisted
                ? 'Remove from wishlist: '.$item->name
                : 'Save to wishlist: '.$item->name); ?>">

        <svg class="h-5 w-5 shrink-0"
             viewBox="0 0 24 24"
             fill="<?php echo e($wishlisted ? 'currentColor' : 'none'); ?>"
             stroke="currentColor"
             stroke-width="1.75"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true"
             focusable="false">

            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>

        </svg>

        <span>

            <?php echo e($wishlisted ? 'Remove from wishlist' : 'Save to wishlist'); ?>


        </span>

    </button>

</form>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/equipment/_wishlist-action.blade.php ENDPATH**/ ?>