
<p <?php echo e($attributes->merge([
    'class' => 'flex min-w-0 flex-col items-center gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm leading-relaxed text-slate-600 sm:px-6'
])); ?>>

    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-600"
          aria-hidden="true">

        <svg class="h-6 w-6"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.75"
             stroke-linecap="round"
             stroke-linejoin="round"
             focusable="false">

            <path d="M4 4h16l2 10v5a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-5L4 4z"/>

            <path d="M2 14h6l2 3h4l2-3h6"/>

        </svg>

    </span>

    <span class="max-w-md break-words">
        <?php echo e($slot); ?>

    </span>

</p>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/empty-state.blade.php ENDPATH**/ ?>