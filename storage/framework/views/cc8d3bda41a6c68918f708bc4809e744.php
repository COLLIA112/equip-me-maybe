
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
    'label' => null,
]));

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

foreach (array_filter(([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
    'label' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $maxWidth = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth] ?? 'sm:max-w-2xl';
?>

<dialog

    x-data="{
        show: <?php echo \Illuminate\Support\Js::from($show)->toHtml() ?>,
        modalName: <?php echo \Illuminate\Support\Js::from($name)->toHtml() ?>,
        previousFocus: null,

        init() {
            this.$watch('show', value => {
                if (value) {
                    this.openDialog();
                } else {
                    this.closeDialog();
                }
            });

            if (this.show) {
                this.$nextTick(() => this.openDialog());
            }
        },

        openDialog() {
            if (this.$el.open) return;

            this.previousFocus = document.activeElement;

            this.$el.showModal();

            document.body.classList.add(
                'overflow-y-hidden'
            );
        },

        closeDialog() {
            if (this.$el.open) {
                this.$el.close();
            }
        },

        finishClose() {
            this.show = false;

            if (!document.querySelector('dialog[open]')) {
                document.body.classList.remove(
                    'overflow-y-hidden'
                );
            }

            if (
                this.previousFocus &&
                this.previousFocus.isConnected &&
                !this.previousFocus.closest('[inert]')
            ) {
                this.previousFocus.focus({
                    preventScroll: true
                });
            }

            this.previousFocus = null;
        }
    }"

    x-on:open-modal.window="
        if ($event.detail === modalName) {
            show = true
        }
    "

    x-on:close-modal.window="
        if ($event.detail === modalName) {
            show = false
        }
    "

    x-on:close.stop="
        if ($event.target === $el) {
            finishClose()
        } else {
            show = false
        }
    "

    x-on:cancel.prevent="show = false"

    x-on:click.self="show = false"

    aria-modal="true"

    aria-label="<?php echo e($label ?? ucfirst(str_replace(['-', '_'], ' ', $name))); ?>"

    class="ui-modal fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] overflow-y-auto overscroll-contain rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-950/60 <?php echo e($maxWidth); ?>"
>

    <div class="relative min-w-0">

        <div class="flex justify-end px-4 pt-4">

            <button type="button"
                    x-on:click="show = false"
                    aria-label="Close dialog"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100">

                <svg class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true"
                     focusable="false">

                    <path d="M6 6l12 12M18 6L6 18"/>

                </svg>

            </button>

        </div>

        <div class="min-w-0">

            <?php echo e($slot); ?>


        </div>

    </div>

</dialog>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/modal.blade.php ENDPATH**/ ?>