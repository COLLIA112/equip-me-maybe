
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
        $pageNotifications = $notifications->getCollection();

        $unreadCount = $pageNotifications
            ->filter(fn ($notification) => ! $notification->read_at)
            ->count();

        $readCount = $pageNotifications->count() - $unreadCount;

        $bellIcon = 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9 M10 21h4';

        $checkIcon = 'm5 12 4 4L19 6';

        $inboxIcon = 'M4 4h16l2 11v5H2v-5L4 4z M2 15h6l2 3h4l2-3h6';

        $notificationStats = [
            [
                'label' => 'Total notifications',
                'value' => $notifications->total(),
                'description' => 'All matching notifications',
                'tone' => 'blue',
                'icon' => $bellIcon,
            ],
            [
                'label' => 'Unread messages',
                'value' => $unreadCount,
                'description' => 'On this page',
                'tone' => 'amber',
                'icon' => $inboxIcon,
            ],
            [
                'label' => 'Read messages',
                'value' => $readCount,
                'description' => 'On this page',
                'tone' => 'emerald',
                'icon' => $checkIcon,
            ],
        ];
    ?>

    

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">

                    Communication Center

                </p>

                <h1 class="page-title">

                    Notifications

                </h1>

                <p class="mt-2 text-sm text-slate-600">

                    Stay updated on reservations, equipment activity
                    and return reminders.

                </p>

            </div>

            <?php if($notifications->isNotEmpty()): ?>

                <form method="POST"
                      action="<?php echo e(route('notifications.read-all')); ?>">

                    <?php echo csrf_field(); ?>

                    <button type="submit"
                            class="notification-read-all inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                        <svg class="h-5 w-5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true"
                             focusable="false">

                            <path d="m3 12 4 4 9-9"/>
                            <path d="m11 16 3 3 7-10"/>

                        </svg>

                        Mark all as read

                    </button>

                </form>

            <?php endif; ?>

        </div>

     <?php $__env->endSlot(); ?>

    <div class="notification-center space-y-6">

        

        <section aria-labelledby="notification-welcome-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex items-center justify-between gap-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">

                        Your activity inbox

                    </p>

                    <h2 id="notification-welcome-heading"
                        class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                        Stay connected. Stay informed.

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                        Keep track of reservation decisions, important
                        equipment updates and upcoming return reminders
                        in one convenient place.

                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">

                        <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">

                            <span class="h-2 w-2 rounded-full bg-blue-200"
                                  aria-hidden="true">
                            </span>

                            <?php echo e($unreadCount); ?> unread on this page

                        </span>

                    </div>

                </div>

                

                <div class="hidden shrink-0 sm:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 190 160"
                         class="h-40 w-48"
                         fill="none"
                         focusable="false">

                        <circle cx="95" cy="80" r="73"
                                fill="white"
                                fill-opacity=".06"/>

                        <circle cx="95" cy="80" r="60"
                                stroke="#BFDBFE"
                                stroke-opacity=".3"
                                stroke-dasharray="4 6"/>

                        <rect x="24" y="57"
                              width="124" height="83"
                              rx="14"
                              fill="#1E3A8A"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M24 59 86 101 148 59"
                              fill="#2563EB"
                              stroke="#BFDBFE"
                              stroke-width="2"
                              stroke-linejoin="round"/>

                        <rect x="42" y="17"
                              width="88" height="67"
                              rx="10"
                              fill="#EFF6FF"/>

                        <rect x="55" y="32"
                              width="48" height="6"
                              rx="3"
                              fill="#60A5FA"/>

                        <rect x="55" y="45"
                              width="62" height="5"
                              rx="2.5"
                              fill="#BFDBFE"/>

                        <rect x="55" y="57"
                              width="39" height="5"
                              rx="2.5"
                              fill="#BFDBFE"/>

                        <path d="M24 75 86 115 148 75v49a16 16 0 0 1-16 16H40a16 16 0 0 1-16-16Z"
                              fill="#2563EB"
                              stroke="#BFDBFE"
                              stroke-width="2"
                              stroke-linejoin="round"/>

                        <circle cx="150" cy="42" r="30"
                                fill="#DBEAFE"/>

                        <path d="M162 39a12 12 0 0 0-24 0c0 9-5 11-5 13h34c0-2-5-4-5-13Z"
                              stroke="#1D4ED8"
                              stroke-width="2.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                        <path d="M146 58h8"
                              stroke="#1D4ED8"
                              stroke-width="3"
                              stroke-linecap="round"/>

                        <circle cx="170" cy="21" r="8"
                                fill="#60A5FA"
                                stroke="#DBEAFE"
                                stroke-width="2"/>

                    </svg>

                </div>

            </div>

        </section>

        

        <section aria-labelledby="notification-overview-heading">

            <div class="mb-4">

                <h2 id="notification-overview-heading"
                    class="text-xl font-bold text-slate-950">

                    Inbox overview

                </h2>

                <p class="mt-1 text-sm text-slate-600">

                    A summary of your notification activity.

                </p>

            </div>

            <dl class="grid gap-4 sm:grid-cols-3">

                <?php $__currentLoopData = $notificationStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'notification-stat-card','dataTone' => ''.e($stat['tone']).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'notification-stat-card','data-tone' => ''.e($stat['tone']).'']); ?>

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <dt class="stat-label">

                                    <?php echo e($stat['label']); ?>


                                </dt>

                                <dd class="stat-number">

                                    <?php echo e($stat['value']); ?>


                                </dd>

                            </div>

                            <span class="notification-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     focusable="false">

                                    <path d="<?php echo e($stat['icon']); ?>"/>

                                </svg>

                            </span>

                        </div>

                        <p class="mt-3 text-xs text-slate-600">

                            <?php echo e($stat['description']); ?>


                        </p>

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

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </dl>

        </section>

        

        <section aria-labelledby="notification-list-heading">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="notification-list-heading"
                        class="text-xl font-bold text-slate-950">

                        Recent notifications

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Review updates and important system messages.

                    </p>

                </div>

                <?php if (isset($component)) { $__componentOriginalfc48ac68acedf728f602aa8b61a15100 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc48ac68acedf728f602aa8b61a15100 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.list-summary','data' => ['paginator' => $notifications]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('list-summary'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($notifications)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc48ac68acedf728f602aa8b61a15100)): ?>
<?php $attributes = $__attributesOriginalfc48ac68acedf728f602aa8b61a15100; ?>
<?php unset($__attributesOriginalfc48ac68acedf728f602aa8b61a15100); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc48ac68acedf728f602aa8b61a15100)): ?>
<?php $component = $__componentOriginalfc48ac68acedf728f602aa8b61a15100; ?>
<?php unset($__componentOriginalfc48ac68acedf728f602aa8b61a15100); ?>
<?php endif; ?>

            </div>

            <div class="notification-inbox space-y-4">

                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <?php
                        $isUnread = ! $notification->read_at;

                        $notificationTitle = $notification->data['title']
                            ?? 'Notification';

                        $notificationUrl = $notification->data['url']
                            ?? '';

                        $hasSafeUrl =
                            is_string($notificationUrl)
                            && str_starts_with($notificationUrl, '/')
                            && ! str_starts_with($notificationUrl, '//')
                            && ! str_contains($notificationUrl, '\\')
                            && ! preg_match('/[\x00-\x20\x7f]/', $notificationUrl);
                    ?>

                    <article class="ui-card notification-card premium-notification <?php echo e($isUnread ? 'notification-unread' : ''); ?>"
                             data-unread="<?php echo e($isUnread ? 'true' : 'false'); ?>"
                             aria-labelledby="notification-title-<?php echo e($notification->id); ?>">

                        <div class="flex items-start gap-4">

                            

                            <span class="notification-message-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                                  aria-hidden="true">

                                <svg class="h-6 w-6"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.75"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     focusable="false">

                                    <?php if($isUnread): ?>

                                        <path d="<?php echo e($bellIcon); ?>"/>

                                    <?php else: ?>

                                        <path d="<?php echo e($inboxIcon); ?>"/>

                                    <?php endif; ?>

                                </svg>

                            </span>

                            

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <h3 id="notification-title-<?php echo e($notification->id); ?>"
                                                class="break-words text-base font-bold text-slate-950">

                                                <?php echo e($notificationTitle); ?>


                                            </h3>

                                            <?php if($isUnread): ?>

                                                <span class="notification-state-unread inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold">

                                                    <span class="notification-unread-dot h-2 w-2 shrink-0 rounded-full"
                                                          aria-hidden="true">
                                                    </span>

                                                    Unread

                                                </span>

                                            <?php else: ?>

                                                <span class="notification-state-read inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold">

                                                    <svg class="h-3.5 w-3.5"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="<?php echo e($checkIcon); ?>"/>

                                                    </svg>

                                                    Read

                                                </span>

                                            <?php endif; ?>

                                        </div>

                                        

                                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">

                                            <span class="inline-flex items-center gap-1.5">

                                                <svg class="h-3.5 w-3.5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M12 7v5l3 2"/>

                                                </svg>

                                                <time datetime="<?php echo e($notification->created_at->toIso8601String()); ?>">

                                                    <?php echo e($notification->created_at->format('M j, Y g:i A')); ?>


                                                </time>

                                            </span>

                                            <span aria-hidden="true">&middot;</span>

                                            <span>

                                                <?php echo e($notification->created_at->diffForHumans()); ?>


                                            </span>

                                        </div>

                                    </div>

                                </div>

                                

                                <div class="notification-message-body mt-4 rounded-xl p-4">

                                    <p class="break-words text-sm leading-relaxed text-slate-700">

                                        <?php echo e($notification->data['message'] ?? ''); ?>


                                    </p>

                                </div>

                                

                                <?php if($hasSafeUrl || $isUnread): ?>

                                    <div class="notification-actions mt-4 flex flex-wrap items-center gap-3">

                                        <?php if($hasSafeUrl): ?>

                                            <a href="<?php echo e($notificationUrl); ?>"
                                               aria-label="View details: <?php echo e($notificationTitle); ?>"
                                               class="notification-view-button reservation-action-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                                                View details

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M5 12h14 M12 5l7 7-7 7"/>

                                                </svg>

                                            </a>

                                        <?php endif; ?>

                                        <?php if($isUnread): ?>

                                            <form method="POST"
                                                  action="<?php echo e(route('notifications.read', $notification->id)); ?>">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <button type="submit"
                                                        aria-label="Mark as read: <?php echo e($notificationTitle); ?>"
                                                        class="notification-mark-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="<?php echo e($checkIcon); ?>"/>

                                                    </svg>

                                                    Mark as read

                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    

                    <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'notification-empty-card text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'notification-empty-card text-center']); ?>

                        <div class="mx-auto max-w-md px-3 py-10 sm:py-14">

                            <div class="notification-empty-art mx-auto mb-6 flex h-32 w-32 items-center justify-center rounded-full"
                                 aria-hidden="true">

                                <svg viewBox="0 0 120 120"
                                     class="h-24 w-24"
                                     fill="none"
                                     focusable="false">

                                    <circle cx="60" cy="60" r="52"
                                            fill="currentColor"
                                            fill-opacity=".05"/>

                                    <rect x="18" y="45"
                                          width="84" height="57"
                                          rx="10"
                                          fill="currentColor"
                                          fill-opacity=".1"
                                          stroke="currentColor"
                                          stroke-width="2"/>

                                    <path d="M18 50 60 76 102 50"
                                          stroke="currentColor"
                                          stroke-width="2"
                                          stroke-linejoin="round"/>

                                    <rect x="37" y="15"
                                          width="46" height="48"
                                          rx="7"
                                          fill="currentColor"
                                          fill-opacity=".15"
                                          stroke="currentColor"
                                          stroke-width="2"/>

                                    <path d="m48 38 8 8 16-18"
                                          stroke="currentColor"
                                          stroke-width="3"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>

                                    <path d="M15 23h10 M20 18v10 M95 18h10 M100 13v10"
                                          stroke="currentColor"
                                          stroke-width="2"
                                          stroke-linecap="round"/>

                                </svg>

                            </div>

                            <h3 class="text-xl font-bold text-slate-950">

                                No notifications yet

                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-slate-600">

                                Reservation updates, equipment activity
                                and return reminders will appear here.

                            </p>

                            <a href="<?php echo e(route('dashboard')); ?>"
                               class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                                Back to dashboard

                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M5 12h14 M12 5l7 7-7 7"/>

                                </svg>

                            </a>

                        </div>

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

                <?php endif; ?>

            </div>

        </section>

        

        <div class="mt-6">

            <?php echo e($notifications->links()); ?>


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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/notifications/index.blade.php ENDPATH**/ ?>