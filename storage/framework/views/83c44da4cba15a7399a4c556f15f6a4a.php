
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <?php
        $initials = collect(
            preg_split('/\s+/u', trim($user->name))
        )->filter()
          ->take(2)
          ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
          ->implode('');
    ?>

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Personal Workspace
                </p>

                <h1 class="page-title">
                    <?php echo e(__('Profile')); ?>

                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Manage your personal information, password and account settings.
                </p>

            </div>

            <a href="<?php echo e(route('dashboard')); ?>"
               class="reservation-action-secondary inline-flex min-h-11 items-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold">

                <svg class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M19 12H5 M12 5l-7 7 7 7"/>

                </svg>

                Back to dashboard

            </a>

        </div>

     <?php $__env->endSlot(); ?>

    <div class="profile-page space-y-6">

        

        <section class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8"
                 aria-labelledby="profile-summary-heading">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex flex-wrap items-center gap-6">

                <div class="profile-hero-avatar flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl text-4xl font-bold"
                     role="img"
                     aria-label="<?php echo e($user->name); ?> initials avatar">

                    <?php echo e($initials); ?>


                </div>

                <div class="min-w-0 flex-1">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                        My account
                    </p>

                    <h2 id="profile-summary-heading"
                        class="mt-2 break-words text-3xl font-bold text-white">

                        <?php echo e($user->name); ?>


                    </h2>

                    <p class="mt-2 break-words text-sm text-blue-100">

                        <?php echo e($user->email); ?>


                    </p>

                    <span class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                        </svg>

                        Equip Me Maybe account

                    </span>

                </div>

                <div class="hidden lg:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 140 140"
                         class="h-32 w-32"
                         fill="none">

                        <circle cx="70" cy="70" r="65"
                                fill="white"
                                fill-opacity=".06"/>

                        <circle cx="70" cy="48" r="24"
                                fill="#93C5FD"/>

                        <path d="M25 120v-9a45 45 0 0 1 90 0v9Z"
                              fill="#60A5FA"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <circle cx="109" cy="102" r="24"
                                fill="#EFF6FF"/>

                        <path d="m98 102 7 7 15-16"
                              stroke="#1D4ED8"
                              stroke-width="4"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

            </div>

        </section>

        

        <div class="grid items-start gap-6 xl:grid-cols-[15rem_minmax(0,1fr)]">

            

            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'profile-navigation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'profile-navigation']); ?>

                <nav aria-label="Account settings">

                    <h2 class="mb-4 text-xs font-bold uppercase tracking-wider text-slate-600">

                        Account settings

                    </h2>

                    <ul class="space-y-2">

                        <li>

                            <a href="#profile-information"
                               class="profile-navigation-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                                </svg>

                                Personal information

                            </a>

                        </li>

                        <li>

                            <a href="#profile-security"
                               class="profile-navigation-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <rect x="4" y="10"
                                          width="16" height="11"
                                          rx="2"/>

                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                                </svg>

                                Password and security

                            </a>

                        </li>

                        <li>

                            <a href="#profile-danger-zone"
                               class="profile-navigation-link profile-danger-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold">

                                <svg class="h-5 w-5 shrink-0"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                </svg>

                                Danger zone

                            </a>

                        </li>

                    </ul>

                </nav>

             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

            

            <div class="min-w-0 space-y-6">

                <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['id' => 'profile-information','class' => 'profile-settings-card']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'profile-information','class' => 'profile-settings-card']); ?>

                    <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['id' => 'profile-security','class' => 'profile-settings-card']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'profile-security','class' => 'profile-settings-card']); ?>

                    <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['id' => 'profile-danger-zone','class' => 'profile-settings-card profile-danger-card']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'profile-danger-zone','class' => 'profile-settings-card profile-danger-card']); ?>

                    <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

            </div>

        </div>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/profile/edit.blade.php ENDPATH**/ ?>