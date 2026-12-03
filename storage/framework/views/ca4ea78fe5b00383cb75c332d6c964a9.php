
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
        $pageReservations = $reservations->getCollection();

        $pendingCount = $pageReservations->filter(
            fn ($r) => $r->status === \App\Enums\ReservationStatus::Pending
        )->count();

        $approvedCount = $pageReservations->filter(
            fn ($r) => $r->status === \App\Enums\ReservationStatus::Approved
        )->count();

        $checkedOutCount = $pageReservations->filter(
            fn ($r) => $r->status === \App\Enums\ReservationStatus::CheckedOut
        )->count();

        $overdueCount = $pageReservations->filter(
            fn ($r) => $r->isOverdue()
        )->count();

        $queueStats = [
            [
                'label' => 'Pending requests',
                'value' => $pendingCount,
                'tone' => 'amber',
                'icon' => 'M12 8v4l3 2 M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z',
            ],
            [
                'label' => 'Approved bookings',
                'value' => $approvedCount,
                'tone' => 'emerald',
                'icon' => 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M8 12l3 3 5-6',
            ],
            [
                'label' => 'Checked out',
                'value' => $checkedOutCount,
                'tone' => 'blue',
                'icon' => 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8',
            ],
            [
                'label' => 'Overdue returns',
                'value' => $overdueCount,
                'tone' => 'rose',
                'icon' => 'M12 3 2 21h20L12 3z M12 9v4 M12 17h.01',
            ],
        ];
    ?>

    

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">

                    Laboratory Management

                </p>

                <h1 class="page-title">

                    Reservation queue

                </h1>

                <p class="mt-2 text-sm text-slate-600">

                    Review requests and manage equipment handovers and returns.

                </p>

            </div>

            <a href="<?php echo e(route('reservations.counter')); ?>"
               class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 7h18 M3 17h18 M7 3l-4 4 4 4 M17 13l4 4-4 4"/>

                </svg>

                Open handover and return counter

            </a>

        </div>

     <?php $__env->endSlot(); ?>

    <div class="reservation-queue-page space-y-6">

        

        <section aria-labelledby="queue-overview-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="queue-overview-heading"
                        class="text-xl font-bold text-slate-950">

                        Queue overview

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Reservation activity on the current results page.

                    </p>

                </div>

                <span class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600">

                    <?php echo e($reservations->total()); ?> matching requests

                </span>

            </div>

            <dl class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">

                <?php $__currentLoopData = $queueStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'queue-stat-card','dataTone' => ''.e($stat['tone']).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'queue-stat-card','data-tone' => ''.e($stat['tone']).'']); ?>

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <dt class="stat-label">

                                    <?php echo e($stat['label']); ?>


                                </dt>

                                <dd class="stat-number">

                                    <?php echo e($stat['value']); ?>


                                </dd>

                            </div>

                            <span class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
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

                            On this page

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

        

        <div class="grid gap-4 sm:grid-cols-2">

            <a href="<?php echo e(route('reservations.queue', ['status' => 'pending'])); ?>"
               class="queue-shortcut group flex min-w-0 items-center gap-4 rounded-2xl border p-4">

                <span data-tone="amber"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 8v4l3 2"/>
                        <circle cx="12" cy="12" r="9"/>

                    </svg>

                </span>

                <span class="min-w-0 flex-1">

                    <span class="block text-sm font-bold text-slate-950 group-hover:underline">

                        Review pending requests

                    </span>

                    <span class="mt-1 block text-xs text-slate-600">

                        Focus on requests awaiting approval.

                    </span>

                </span>

                <svg class="h-5 w-5 shrink-0 text-slate-500"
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

            <a href="<?php echo e(route('reservations.queue', ['overdue' => 1])); ?>"
               class="queue-shortcut group flex min-w-0 items-center gap-4 rounded-2xl border p-4">

                <span data-tone="rose"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                    </svg>

                </span>

                <span class="min-w-0 flex-1">

                    <span class="block text-sm font-bold text-slate-950 group-hover:underline">

                        Monitor overdue returns

                    </span>

                    <span class="mt-1 block text-xs text-slate-600">

                        Review equipment past its return deadline.

                    </span>

                </span>

                <svg class="h-5 w-5 shrink-0 text-slate-500"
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

        

        <form method="GET"
              data-instant-filters
              class="ui-card queue-filter-panel">

            <div class="mb-6 flex items-start gap-3">

                <span class="reservation-panel-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M4 7h16 M4 12h16 M4 17h16"/>
                        <circle cx="8" cy="7" r="2"/>
                        <circle cx="16" cy="12" r="2"/>
                        <circle cx="10" cy="17" r="2"/>

                    </svg>

                </span>

                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-slate-950">

                        Filter reservation requests

                    </h2>

                    <p id="queue-filter-help"
                       class="mt-1 text-sm text-slate-600">

                        Search results update automatically while typing.
                        Use Apply filters to update the selected status and return date.

                    </p>

                </div>

            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="min-w-0">

                    <label for="queue-borrower"
                           class="mb-2 block text-sm font-semibold">

                        Borrower name or email

                    </label>

                    <div class="relative">

                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 5 5"/>

                        </svg>

                        <input id="queue-borrower"
                               name="q"
                               type="search"
                               data-filter-search
                               aria-describedby="queue-filter-help"
                               value="<?php echo e($filters['q'] ?? ''); ?>"
                               maxlength="150"
                               placeholder="Search borrower"
                               class="queue-search-input min-h-11 w-full rounded-xl border-slate-300 pl-10 text-sm">

                    </div>

                </div>

                <div class="min-w-0">

                    <label for="queue-status"
                           class="mb-2 block text-sm font-semibold">

                        Status

                    </label>

                    <select id="queue-status"
                            name="status"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">Open reservations</option>

                        <?php $__currentLoopData = \App\Enums\ReservationStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <option value="<?php echo e($status->value); ?>" <?php if(($filters['status'] ?? '') === $status->value): echo 'selected'; endif; ?>>
                                <?php echo e($status->label()); ?>

                            </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                </div>

                <div class="min-w-0">

                    <label for="queue-overdue"
                           class="mb-2 block text-sm font-semibold">

                        Return date

                    </label>

                    <select id="queue-overdue"
                            name="overdue"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">All return dates</option>

                        <option value="1" <?php if((string) ($filters['overdue'] ?? '') === '1'): echo 'selected'; endif; ?>>
                            Overdue returns
                        </option>

                    </select>

                </div>

            </div>

            <?php $__currentLoopData = ['sort', 'direction']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <?php if(isset($filters[$key])): ?>

                    <input type="hidden"
                           name="<?php echo e($key); ?>"
                           value="<?php echo e($filters[$key]); ?>">

                <?php endif; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="mt-5 flex flex-wrap gap-3">

                <button type="submit"
                        class="min-h-11 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                    Apply filters

                </button>

                <?php if($activeFilters): ?>

                    <a href="<?php echo e(route('reservations.queue', ['clear' => 1])); ?>"
                       class="reservation-action-secondary inline-flex min-h-11 items-center gap-2 rounded-xl border px-4 py-3 text-sm font-semibold">

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <path d="M6 6l12 12 M18 6L6 18"/>

                        </svg>

                        Clear filters

                    </a>

                <?php endif; ?>

            </div>

        </form>

        

        <form id="bulk-reservations"
              method="POST"
              action="<?php echo e(route('reservations.bulk')); ?>"
              data-confirm="Apply this action to the selected pending reservations?"
              class="ui-card queue-bulk-panel">

            <?php echo csrf_field(); ?>

            <div class="mb-5 flex items-start gap-3">

                <span data-tone="violet"
                      class="queue-stat-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
                      aria-hidden="true">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="3" width="6" height="6" rx="1"/>
                        <rect x="3" y="15" width="6" height="6" rx="1"/>
                        <path d="M13 6h8 M13 18h8 M13 12h8"/>

                    </svg>

                </span>

                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-slate-950">

                        Bulk actions

                    </h2>

                    <p id="bulk-action-help"
                       class="mt-1 text-sm text-slate-600">

                        Select pending reservations from the table below to approve
                        or reject multiple requests at once. Maximum of 50 requests.

                    </p>

                </div>

            </div>

            <div class="grid items-end gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="min-w-0">

                    <label for="bulk-action"
                           class="mb-2 block text-sm font-semibold">

                        Selected pending requests

                    </label>

                    <select name="action"
                            id="bulk-action"
                            aria-describedby="bulk-action-help"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="approve">
                            Approve selected
                        </option>

                        <option value="reject">
                            Reject selected
                        </option>

                    </select>

                </div>

                <div class="min-w-0">

                    <label for="bulk-reason"
                           class="mb-2 block text-sm font-semibold">

                        Rejection reason (optional)

                    </label>

                    <input name="rejection_reason"
                           id="bulk-reason"
                           maxlength="1000"
                           placeholder="Enter a reason"
                           class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                </div>

                <button type="submit"
                        class="queue-bulk-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white">

                    Apply to selected (maximum 50)

                </button>

            </div>

        </form>

        

        <?php if(session('bulk_result.errors')): ?>

            <div role="status"
                 class="rounded-xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-900">

                <div class="flex items-start gap-3">

                    <svg class="h-6 w-6 shrink-0"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                    </svg>

                    <div class="min-w-0">

                        <p class="font-bold">

                            Some selected requests could not be changed:

                        </p>

                        <ul class="mt-2 list-disc space-y-2 pl-5">

                            <?php $__currentLoopData = session('bulk_result.errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <li>

                                    Reservation #<?php echo e($id); ?>:
                                    <?php echo e(implode(' ', $messages)); ?>


                                </li>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </ul>

                    </div>

                </div>

            </div>

        <?php endif; ?>

        

        <section aria-labelledby="queue-results-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="queue-results-heading"
                        class="text-xl font-bold text-slate-950">

                        Reservation requests

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Review each reservation and its available management actions.

                    </p>

                </div>

                <span class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium tabular-nums text-slate-600">

                    Showing <?php echo e($reservations->firstItem() ?? 0); ?>–<?php echo e($reservations->lastItem() ?? 0); ?> of <?php echo e($reservations->total()); ?>


                </span>

            </div>

            <p class="mb-3 text-xs text-slate-600">

                Select an equipment name to view reservation details.
                Scroll horizontally to access all table columns.

            </p>

            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['role' => 'region','ariaLabel' => 'Reservation queue table','tabindex' => '0','class' => 'responsive-table ui-table queue-table p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['role' => 'region','aria-label' => 'Reservation queue table','tabindex' => '0','class' => 'responsive-table ui-table queue-table p-0']); ?>

                <table class="w-full text-left text-sm">

                    <caption class="sr-only">

                        Laboratory reservation requests and management actions

                    </caption>

                    <thead class="bg-slate-100 text-slate-700">

                        <tr>

                            <th scope="col" class="px-3 py-4">

                                <span class="sr-only">

                                    Select pending request

                                </span>

                            </th>

                            <?php $__currentLoopData = [
                                'equipment' => 'Equipment',
                                'borrower' => 'Borrower',
                                'starts_at' => 'Window',
                                'status' => 'Status'
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <th scope="col"
                                    class="px-4 py-4"
                                    <?php if(($filters['sort'] ?? 'starts_at') === $key): ?>
                                        aria-sort="<?php echo e(($filters['direction'] ?? 'asc') === 'asc' ? 'ascending' : 'descending'); ?>"
                                    <?php endif; ?>>

                                    <a class="inline-flex items-center gap-2 underline underline-offset-4"
                                       href="<?php echo e(request()->fullUrlWithQuery([
                                            'sort' => $key,
                                            'direction' => ($filters['sort'] ?? 'starts_at') === $key
                                                && ($filters['direction'] ?? 'asc') === 'asc'
                                                ? 'desc'
                                                : 'asc',
                                            'page' => null
                                       ])); ?>">

                                        <?php echo e($label); ?>


                                        <svg class="h-3.5 w-3.5 shrink-0"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <?php if(($filters['sort'] ?? 'starts_at') === $key): ?>

                                                <?php if(($filters['direction'] ?? 'asc') === 'asc'): ?>

                                                    <path d="M12 19V5 M5 12l7-7 7 7"/>

                                                <?php else: ?>

                                                    <path d="M12 5v14 M5 12l7 7 7-7"/>

                                                <?php endif; ?>

                                            <?php else: ?>

                                                <path d="M8 18V6 M5 9l3-3 3 3 M16 6v12 M13 15l3 3 3-3"/>

                                            <?php endif; ?>

                                        </svg>

                                    </a>

                                </th>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <th scope="col" class="px-4 py-4">

                                Documents

                            </th>

                            <th scope="col" class="px-4 py-4">

                                Actions

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <?php
                                $ok = $compliance[$r->id] ?? false;
                                $missing = $missingDocuments[$r->id] ?? [];

                                $borrowerInitials = collect(
                                    preg_split('/\s+/u', trim($r->user->name))
                                )->filter()
                                  ->take(2)
                                  ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                  ->implode('');
                            ?>

                            <tr class="queue-reservation-row border-t border-slate-200"
                                data-overdue="<?php echo e($r->isOverdue() ? 'true' : 'false'); ?>">

                                

                                <td class="queue-selection-cell px-3 py-4">

                                    <?php if($r->status === \App\Enums\ReservationStatus::Pending): ?>

                                        <input type="checkbox"
                                               form="bulk-reservations"
                                               name="reservation_ids[]"
                                               value="<?php echo e($r->id); ?>"
                                               aria-label="Select reservation <?php echo e($r->id); ?> for <?php echo e($r->equipment->name); ?>"
                                               class="h-5 w-5 rounded border-slate-400">

                                    <?php endif; ?>

                                </td>

                                

                                <th scope="row"
                                    class="px-4 py-4 text-left font-medium">

                                    <div class="flex min-w-0 items-start gap-3">

                                        <span class="reservation-panel-icon flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                                              aria-hidden="true">

                                            <svg class="h-5 w-5"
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

                                        <div class="min-w-0">

                                            <a href="<?php echo e(route('reservations.show', $r)); ?>"
                                               class="break-words font-bold text-blue-700 underline underline-offset-4">

                                                <?php echo e($r->equipment->name); ?>


                                            </a>

                                            <p class="mt-1 text-xs text-slate-600">

                                                Reservation #<?php echo e($r->id); ?>


                                            </p>

                                            <?php if($r->is_class_session): ?>

                                                <span class="queue-faculty-label mt-2 inline-flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.75"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="m2 9 10-5 10 5-10 5-10-5z M6 11v6c4 3 8 3 12 0v-6"/>

                                                    </svg>

                                                    Faculty class session

                                                </span>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </th>

                                

                                <td class="px-4 py-4">

                                    <div class="flex items-center gap-3">

                                        <span class="queue-borrower-avatar flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                                              aria-hidden="true">

                                            <?php echo e($borrowerInitials); ?>


                                        </span>

                                        <span class="min-w-0 break-words text-sm font-semibold">

                                            <?php echo e($r->user->name); ?>


                                        </span>

                                    </div>

                                </td>

                                

                                <td class="px-4 py-4">

                                    <div class="flex items-start gap-3">

                                        <div class="dashboard-calendar-date flex min-w-12 shrink-0 flex-col items-center rounded-lg p-2"
                                             aria-hidden="true">

                                            <span class="text-xs font-bold uppercase">

                                                <?php echo e($r->starts_at->format('M')); ?>


                                            </span>

                                            <span class="text-xl font-bold">

                                                <?php echo e($r->starts_at->format('d')); ?>


                                            </span>

                                        </div>

                                        <div class="min-w-0">

                                            <p class="text-xs font-semibold text-slate-600">

                                                Starts

                                            </p>

                                            <time datetime="<?php echo e($r->starts_at->toIso8601String()); ?>"
                                                  class="block text-sm">

                                                <?php echo e($r->starts_at->format('M j, Y g:i A')); ?>


                                            </time>

                                            <p class="mt-3 text-xs font-semibold text-slate-600">

                                                Ends

                                            </p>

                                            <time datetime="<?php echo e($r->ends_at->toIso8601String()); ?>"
                                                  class="block text-sm">

                                                <?php echo e($r->ends_at->format('M j, Y g:i A')); ?>


                                            </time>

                                        </div>

                                    </div>

                                </td>

                                

                                <td class="px-4 py-4">

                                    <div class="flex flex-col items-start gap-2">

                                        <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['status' => $r->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $attributes = $__attributesOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__attributesOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ddbc40e602c342e508ac696e52f8719)): ?>
<?php $component = $__componentOriginal2ddbc40e602c342e508ac696e52f8719; ?>
<?php unset($__componentOriginal2ddbc40e602c342e508ac696e52f8719); ?>
<?php endif; ?>

                                        <?php if($r->isOverdue()): ?>

                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                                </svg>

                                                Overdue

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </td>

                                

                                <td id="compliance-<?php echo e($r->id); ?>"
                                    class="px-4 py-4">

                                    <?php if($ok): ?>

                                        <div class="queue-compliance-panel rounded-xl border p-3"
                                             data-compliance="complete">

                                            <div class="flex items-start gap-2">

                                                <svg class="mt-0.5 h-5 w-5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="m8 12 3 3 5-6"/>

                                                </svg>

                                                <span class="text-sm font-semibold">

                                                    All acknowledged

                                                </span>

                                            </div>

                                        </div>

                                    <?php else: ?>

                                        <div class="queue-compliance-panel rounded-xl border p-3"
                                             data-compliance="missing">

                                            <div class="flex items-start gap-2">

                                                <svg class="mt-0.5 h-5 w-5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     aria-hidden="true">

                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M12 8v4 M12 16h.01"/>

                                                </svg>

                                                <p class="text-sm font-semibold">

                                                    Missing acknowledgement

                                                </p>

                                            </div>

                                            <p class="mt-2 break-words text-xs leading-relaxed">

                                                Must acknowledge: <?php echo e(implode(', ', $missing)); ?>.

                                            </p>

                                        </div>

                                    <?php endif; ?>

                                </td>

                                

                                <td class="px-4 py-4">

                                    <div class="queue-action-stack flex flex-col gap-3">

                                        

                                        <?php if($r->status === \App\Enums\ReservationStatus::Pending): ?>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.approve', $r)); ?>"
                                                  class="w-full">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <button type="submit"
                                                        <?php if(! $ok): echo 'disabled'; endif; ?>
                                                        aria-describedby="compliance-<?php echo e($r->id); ?>"
                                                        class="queue-approve-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">

                                                    <svg class="h-5 w-5 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="m5 12 4 4L19 6"/>

                                                    </svg>

                                                    Approve

                                                </button>

                                            </form>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.reject', $r)); ?>"
                                                  data-confirm="Reject this request?"
                                                  class="queue-action-panel w-full space-y-2 rounded-xl border p-3">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <label for="rejection-reason-<?php echo e($r->id); ?>"
                                                       class="block text-xs font-semibold">

                                                    Rejection reason (optional)

                                                </label>

                                                <input id="rejection-reason-<?php echo e($r->id); ?>"
                                                       name="rejection_reason"
                                                       maxlength="1000"
                                                       value="<?php echo e(old('rejection_reason')); ?>"
                                                       placeholder="Enter a reason"
                                                       class="min-h-11 w-full rounded-lg border-slate-300 text-sm">

                                                <button type="submit"
                                                        class="queue-reject-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         aria-hidden="true">

                                                        <path d="M6 6l12 12 M18 6L6 18"/>

                                                    </svg>

                                                    Reject

                                                </button>

                                            </form>

                                        

                                        <?php elseif($r->status === \App\Enums\ReservationStatus::Approved): ?>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.handover', $r)); ?>"
                                                  class="w-full">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <button type="submit"
                                                        <?php if(! $ok): echo 'disabled'; endif; ?>
                                                        aria-describedby="compliance-<?php echo e($r->id); ?>"
                                                        class="queue-handover-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">

                                                    <svg class="h-5 w-5 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.75"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="M3 7h18 M3 17h18 M7 3l-4 4 4 4 M17 13l4 4-4 4"/>

                                                    </svg>

                                                    Hand over

                                                </button>

                                            </form>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.revoke', $r)); ?>"
                                                  data-confirm="Cancel this approved booking?"
                                                  class="queue-action-panel w-full space-y-2 rounded-xl border p-3">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <label for="cancellation-reason-<?php echo e($r->id); ?>"
                                                       class="block text-xs font-semibold">

                                                    Cancellation reason (required)

                                                </label>

                                                <input id="cancellation-reason-<?php echo e($r->id); ?>"
                                                       name="cancellation_reason"
                                                       required
                                                       minlength="5"
                                                       maxlength="1000"
                                                       placeholder="Enter cancellation reason"
                                                       class="min-h-11 w-full rounded-lg border-slate-300 text-sm">

                                                <button type="submit"
                                                        class="reservation-action-danger inline-flex min-h-11 w-full items-center justify-center rounded-lg border px-3 py-2 text-sm font-semibold">

                                                    Cancel booking

                                                </button>

                                            </form>

                                        

                                        <?php elseif($r->status === \App\Enums\ReservationStatus::CheckedOut): ?>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.return', $r)); ?>"
                                                  data-confirm="Record this item as returned?"
                                                  class="queue-action-panel w-full space-y-3 rounded-xl border p-3">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <p class="text-xs font-bold text-slate-950">

                                                    Record equipment return

                                                </p>

                                                <?php echo $__env->make('reservations._return-condition', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                                                <button type="submit"
                                                        class="queue-handover-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white">

                                                    <svg class="h-5 w-5 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.75"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round"
                                                         aria-hidden="true">

                                                        <path d="M3 12a9 9 0 1 0 3-6.7 M3 4v6h6"/>

                                                    </svg>

                                                    Receive return

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <a href="<?php echo e(route('reservations.show', $r)); ?>"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border px-3 py-2 text-sm font-semibold">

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

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td colspan="7" class="p-6">

                                    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

                                        <?php echo e($activeFilters
                                            ? 'No reservations match your filters.'
                                            : 'No open reservations for your lab.'); ?>


                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>

                                    <?php if($activeFilters): ?>

                                        <div class="mt-4 flex justify-center">

                                            <a href="<?php echo e(route('reservations.queue', ['clear' => 1])); ?>"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center rounded-xl border px-4 py-2 text-sm font-semibold">

                                                Clear filters

                                            </a>

                                        </div>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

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

            <div class="mt-6">

                <?php echo e($reservations->links()); ?>


            </div>

        </section>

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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/reservations/queue.blade.php ENDPATH**/ ?>