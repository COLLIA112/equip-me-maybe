
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>"
      data-theme="system">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Equip Me Maybe')); ?></title>

    <script>
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
          rel="stylesheet">

    <?php if(file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?>

</head>

<body class="auth-page font-sans antialiased">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:p-3 focus:text-blue-900">

        Skip to content

    </a>

    <div class="auth-layout">

        

        <header class="auth-brand-panel relative overflow-hidden">

            <div class="auth-brand-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex h-full flex-col justify-between gap-8">

                

                <a href="/"
                   class="flex w-fit items-center gap-3 rounded-lg text-white">

                    <span class="auth-logo flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                          aria-hidden="true">

                        <svg class="h-7 w-7"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 3 3 8l9 5 9-5-9-5z"/>
                            <path d="M3 8v8l9 5 9-5V8"/>
                            <path d="M12 13v8"/>

                        </svg>

                    </span>

                    <span>

                        <span class="block text-xl font-bold tracking-tight">

                            Equip Me Maybe

                        </span>

                        <span class="mt-1 block text-xs text-blue-100">

                            Laboratory Equipment Management

                        </span>

                    </span>

                </a>

                

                <div class="auth-brand-content hidden lg:block">

                    

                    <div class="auth-illustration mx-auto mb-8 max-w-sm"
                         aria-hidden="true">

                        <svg viewBox="0 0 340 260"
                             class="h-auto w-full"
                             fill="none"
                             focusable="false">

                            <circle cx="170" cy="130" r="122"
                                    fill="white"
                                    fill-opacity=".04"/>

                            <circle cx="170" cy="130" r="102"
                                    stroke="#93C5FD"
                                    stroke-opacity=".3"
                                    stroke-dasharray="5 8"/>

                            <ellipse cx="170" cy="232"
                                     rx="115" ry="13"
                                     fill="#020617"
                                     fill-opacity=".2"/>

                            

                            <rect x="30" y="66"
                                  width="206" height="140"
                                  rx="15"
                                  fill="#1E40AF"
                                  stroke="#93C5FD"
                                  stroke-width="2"/>

                            <rect x="43" y="79"
                                  width="180" height="104"
                                  rx="8"
                                  fill="#0F172A"/>

                            <g stroke="#334155">

                                <path d="M43 100h180"/>
                                <path d="M43 121h180"/>
                                <path d="M43 142h180"/>
                                <path d="M43 163h180"/>

                                <path d="M79 79v104"/>
                                <path d="M115 79v104"/>
                                <path d="M151 79v104"/>
                                <path d="M187 79v104"/>

                            </g>

                            <path d="M53 132h25l16-36 24 70 22-57 19 23h50"
                                  stroke="#6EE7B7"
                                  stroke-width="3"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                            <circle cx="52" cy="194" r="3"
                                    fill="#6EE7B7"/>

                            <rect x="66" y="191"
                                  width="38" height="6"
                                  rx="3"
                                  fill="#60A5FA"/>

                            <path d="M19 214h228l-14 13H33Z"
                                  fill="#93C5FD"/>

                            

                            <rect x="217" y="34"
                                  width="91" height="152"
                                  rx="17"
                                  fill="#DBEAFE"
                                  stroke="#EFF6FF"
                                  stroke-width="2"/>

                            <rect x="230" y="48"
                                  width="65" height="39"
                                  rx="6"
                                  fill="#1E3A5F"/>

                            <text x="262.5" y="73"
                                  fill="#93C5FD"
                                  font-size="19"
                                  font-weight="700"
                                  text-anchor="middle">0.00</text>

                            <circle cx="262.5" cy="122" r="23"
                                    fill="#60A5FA"
                                    stroke="#1E40AF"
                                    stroke-width="2"/>

                            <path d="M262.5 107v25"
                                  stroke="#1E40AF"
                                  stroke-width="6"
                                  stroke-linecap="round"/>

                            <circle cx="247" cy="166" r="6"
                                    fill="#334155"/>

                            <circle cx="278" cy="166" r="6"
                                    fill="#EF4444"/>

                            

                            <rect x="9" y="21"
                                  width="65" height="65"
                                  rx="16"
                                  fill="#EFF6FF"/>

                            <path d="m25 54 12 12 21-26"
                                  stroke="#2563EB"
                                  stroke-width="4"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                            <circle cx="310" cy="210" r="6"
                                    fill="#60A5FA"/>

                            <circle cx="104" cy="23" r="5"
                                    fill="#BFDBFE"/>

                        </svg>

                    </div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-widest text-blue-200">

                        Your laboratory workspace

                    </p>

                    <h2 class="auth-brand-heading text-4xl font-bold leading-tight text-white">

                        Great projects start with the right equipment.

                    </h2>

                    <p class="mt-4 max-w-md text-sm leading-relaxed text-blue-100">

                        Discover, reserve and manage university laboratory
                        resources through one organized workspace.

                    </p>

                    <ul class="mt-7 space-y-4">

                        <?php $__currentLoopData = [
                            'Explore laboratory equipment',
                            'Manage your reservations',
                            'Stay informed on borrowing activity',
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <li class="flex items-center gap-3 text-sm text-blue-100">

                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white/10"
                                      aria-hidden="true">

                                    <svg class="h-4 w-4"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <path d="m5 12 4 4L19 6"/>

                                    </svg>

                                </span>

                                <?php echo e($feature); ?>


                            </li>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </ul>

                </div>

                <p class="hidden text-xs text-blue-200 lg:block">

                    Equip Me Maybe &middot; University Laboratory Workspace

                </p>

            </div>

        </header>

        

        <main id="main-content"
              tabindex="-1"
              class="auth-main">

            <div class="auth-content-wrapper">

                <div class="auth-card">

                    <?php echo e($slot); ?>


                </div>

                <footer class="auth-footer mt-6 text-center">

                    <p class="text-xs">

                        &copy; <?php echo e(now()->year); ?> Equip Me Maybe

                    </p>

                    <p class="mt-1 text-xs">

                        University Equipment Management System

                    </p>

                </footer>

            </div>

        </main>

    </div>

    <div id="submission-status"
         role="status"
         aria-live="polite"
         hidden
         class="fixed bottom-4 right-4 z-50 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-lg">

        Processing your request...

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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/layouts/guest.blade.php ENDPATH**/ ?>