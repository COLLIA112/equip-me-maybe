
<!DOCTYPE html>

<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>"
      data-theme="<?php echo e(auth()->user()->preferences['theme'] ?? 'system'); ?>"
      class="<?php echo \Illuminate\Support\Arr::toCssClasses([
          'dark' => (auth()->user()->preferences['theme'] ?? 'system') === 'dark'
      ]); ?>">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, viewport-fit=cover">

    <meta name="csrf-token"
          content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Equip Me Maybe')); ?></title>

    <script>
        if (
            document.documentElement.dataset.theme === 'dark' ||
            (
                document.documentElement.dataset.theme === 'system' &&
                window.matchMedia('(prefers-color-scheme: dark)').matches
            )
        ) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
          rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/app.css',
        'resources/js/app.js'
    ]); ?>

</head>

<body class="workspace-page bg-slate-50 font-sans text-slate-800 antialiased">

    <div x-data="workspaceNavigation"

         @keydown.escape.window="
             if (sidebar && !document.querySelector('dialog[open]')) {
                 closeMenu()
             }
         "

         @resize.window="resetOnDesktop()"

         class="workspace-layout lg:min-h-screen print:block">

        

        <a href="#main-content"
           :inert="sidebar"
           class="sr-only focus:not-sr-only focus:fixed focus:left-[calc(1rem+env(safe-area-inset-left,0px))] focus:top-[calc(1rem+env(safe-area-inset-top,0px))] focus:z-50 focus:rounded-lg focus:bg-white focus:p-3 focus:font-semibold focus:text-blue-900 print:hidden">

            Skip to content

        </a>

        

        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        

        <div class="workspace-content min-w-0"
     :inert="sidebar">

            

            <div class="flex min-h-14 items-center gap-3 bg-slate-900 px-4 py-2 text-white lg:hidden print:hidden">

                <button type="button"
                        x-ref="openMenu"
                        @click="openMenu()"
                        aria-label="Open navigation"
                        aria-controls="workspace-navigation"
                        :aria-expanded="sidebar.toString()"
                        class="inline-grid h-11 w-11 shrink-0 place-items-center rounded-lg hover:bg-slate-800">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         aria-hidden="true"
                         focusable="false">

                        <path d="M4 6h16M4 12h16M4 18h16"/>

                    </svg>

                </button>

                <span class="min-w-0 break-words text-sm font-bold sm:text-base">

                    Equip Me Maybe

                </span>

            </div>

            

            <?php if (isset($component)) { $__componentOriginala17d7cd07741866a8682a247c64af8d7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala17d7cd07741866a8682a247c64af8d7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workspace-tools','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('workspace-tools'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala17d7cd07741866a8682a247c64af8d7)): ?>
<?php $attributes = $__attributesOriginala17d7cd07741866a8682a247c64af8d7; ?>
<?php unset($__attributesOriginala17d7cd07741866a8682a247c64af8d7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala17d7cd07741866a8682a247c64af8d7)): ?>
<?php $component = $__componentOriginala17d7cd07741866a8682a247c64af8d7; ?>
<?php unset($__componentOriginala17d7cd07741866a8682a247c64af8d7); ?>
<?php endif; ?>

            

            <?php if(isset($header)): ?>

                <header class="border-b border-slate-200 bg-white print:hidden">

                    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-5 sm:px-6 lg:px-8">

                        <?php echo e($header); ?>


                    </div>

                </header>

            <?php endif; ?>

            

            <main id="main-content"
                  tabindex="-1"
                  class="mx-auto w-full min-w-0 max-w-7xl px-4 py-6 sm:px-6 lg:px-8 print:px-0 print:py-0">

                <?php if (isset($component)) { $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $attributes = $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $component = $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>

                <?php if(view()->exists('components.return-reminders')): ?>

                    <?php if (isset($component)) { $__componentOriginalf901562155e178d0b9e79a3f254955d2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf901562155e178d0b9e79a3f254955d2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.return-reminders','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('return-reminders'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf901562155e178d0b9e79a3f254955d2)): ?>
<?php $attributes = $__attributesOriginalf901562155e178d0b9e79a3f254955d2; ?>
<?php unset($__attributesOriginalf901562155e178d0b9e79a3f254955d2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf901562155e178d0b9e79a3f254955d2)): ?>
<?php $component = $__componentOriginalf901562155e178d0b9e79a3f254955d2; ?>
<?php unset($__componentOriginalf901562155e178d0b9e79a3f254955d2); ?>
<?php endif; ?>

                <?php endif; ?>

                <?php echo e($slot); ?>


            </main>

        </div>

    </div>

    

    <div id="submission-status"
         role="status"
         aria-live="polite"
         aria-atomic="true"
         hidden
         class="fixed bottom-4 left-4 right-4 z-50 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-900 shadow-lg sm:left-auto sm:max-w-sm print:hidden">
    </div>

    

    <?php if (isset($component)) { $__componentOriginalc44eb547b9799a0e4f62294149f13577 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc44eb547b9799a0e4f62294149f13577 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-action','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-action'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc44eb547b9799a0e4f62294149f13577)): ?>
<?php $attributes = $__attributesOriginalc44eb547b9799a0e4f62294149f13577; ?>
<?php unset($__attributesOriginalc44eb547b9799a0e4f62294149f13577); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc44eb547b9799a0e4f62294149f13577)): ?>
<?php $component = $__componentOriginalc44eb547b9799a0e4f62294149f13577; ?>
<?php unset($__componentOriginalc44eb547b9799a0e4f62294149f13577); ?>
<?php endif; ?>

</body>

</html>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>