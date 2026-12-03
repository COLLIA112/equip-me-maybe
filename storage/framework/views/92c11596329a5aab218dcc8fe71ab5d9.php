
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

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Reservation Management
                </p>

                <h1 class="page-title">
                    My reservations
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Track requests, booking schedules and returns.
                </p>

            </div>

            <a href="<?php echo e(route('equipment.index')); ?>"
               class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">

                    <path d="M12 5v14 M5 12h14"/>

                </svg>

                New reservation

            </a>

        </div>

     <?php $__env->endSlot(); ?>

    <div class="reservations-page space-y-6">

        

        <section aria-labelledby="reservation-welcome-heading"
                 class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8">

            <div class="dashboard-hero-decoration"
                 aria-hidden="true">
            </div>

            <div class="relative flex items-center justify-between gap-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                        Your borrowing workspace
                    </p>

                    <h2 id="reservation-welcome-heading"
                        class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                        Every reservation, in one place.

                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                        Stay organized, monitor your requests and keep track of equipment return schedules.

                    </p>

                    <a href="#reservation-history"
                       class="dashboard-hero-button mt-5 inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold">

                        View reservation history

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M12 5v14 M5 12l7 7 7-7"/>

                        </svg>

                    </a>

                </div>

                

                <div class="hidden shrink-0 lg:block"
                     aria-hidden="true">

                    <svg viewBox="0 0 190 160"
                         class="h-40 w-48"
                         fill="none"
                         focusable="false">

                        <circle cx="95" cy="80" r="72"
                                fill="white"
                                fill-opacity=".06"/>

                        <rect x="25" y="29"
                              width="128" height="112"
                              rx="15"
                              fill="#1E3A8A"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M25 64h128"
                              stroke="#BFDBFE"
                              stroke-width="2"/>

                        <path d="M55 20v25 M123 20v25"
                              stroke="#DBEAFE"
                              stroke-width="7"
                              stroke-linecap="round"/>

                        <rect x="43" y="78"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="78" y="78"
                              width="20" height="17"
                              rx="4" fill="#DBEAFE"/>

                        <rect x="113" y="78"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="43" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="78" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <rect x="113" y="109"
                              width="20" height="17"
                              rx="4" fill="#60A5FA"/>

                        <circle cx="151" cy="117" r="31"
                                fill="#DBEAFE"/>

                        <path d="m136 117 10 10 20-22"
                              stroke="#1D4ED8"
                              stroke-width="5"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

            </div>

        </section>

        

        <form method="GET"
              data-instant-filters
              class="ui-card reservation-filter-panel">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

                <div class="flex min-w-0 items-start gap-3">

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
                            Filter reservations
                        </h2>

                        <p id="reservation-filter-help"
                           class="mt-1 text-sm text-slate-600">

                            Results update automatically when you select a status.

                        </p>

                    </div>

                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">

                    <?php echo e($reservations->total()); ?> matching reservations

                </span>

            </div>

            <div class="flex flex-wrap items-end gap-3">

                <div class="min-w-0 flex-1 sm:max-w-xs">

                    <label for="reservation-status"
                           class="mb-2 block text-sm font-semibold">

                        Reservation status

                    </label>

                    <select id="reservation-status"
                            name="status"
                            aria-describedby="reservation-filter-help"
                            onchange="this.form.requestSubmit()"
                            class="min-h-11 w-full rounded-xl border-slate-300 text-sm">

                        <option value="">All statuses</option>

                        <?php $__currentLoopData = \App\Enums\ReservationStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <option value="<?php echo e($status->value); ?>" <?php if(($filters['status'] ?? '') === $status->value): echo 'selected'; endif; ?>>
                                <?php echo e($status->label()); ?>

                            </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                </div>

                <?php $__currentLoopData = ['sort', 'direction', 'overdue']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php if(isset($filters[$key])): ?>

                        <input type="hidden"
                               name="<?php echo e($key); ?>"
                               value="<?php echo e($filters[$key]); ?>">

                    <?php endif; ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                    Apply filters

                </button>

                <?php if($activeFilters): ?>

                    <a href="<?php echo e(route('reservations.index', ['clear' => 1])); ?>"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-blue-700 hover:bg-slate-100">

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

        

        <section id="reservation-history"
                 aria-labelledby="reservation-history-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="reservation-history-heading"
                        class="text-xl font-bold text-slate-950">

                        Reservation history

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Select an equipment name to view reservation details.

                    </p>

                </div>

                <span class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium tabular-nums text-slate-600">

                    Showing <?php echo e($reservations->firstItem() ?? 0); ?>–<?php echo e($reservations->lastItem() ?? 0); ?> of <?php echo e($reservations->total()); ?>


                </span>

            </div>

            <p class="mb-3 text-xs text-slate-600">

                Scroll the table horizontally if needed.

            </p>

            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['role' => 'region','ariaLabel' => 'Reservations table','tabindex' => '0','class' => 'responsive-table ui-table reservation-history-table p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['role' => 'region','aria-label' => 'Reservations table','tabindex' => '0','class' => 'responsive-table ui-table reservation-history-table p-0']); ?>

                <table class="w-full text-left text-sm">

                    <caption class="sr-only">
                        My equipment reservations
                    </caption>

                    <thead class="bg-slate-100 text-slate-700">

                        <tr>

                            <?php $__currentLoopData = [
                                'equipment' => 'Equipment',
                                'starts_at' => 'Window',
                                'status' => 'Status'
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <th scope="col"
                                    class="px-4 py-4"
                                    <?php if(($filters['sort'] ?? 'starts_at') === $key): ?>
                                        aria-sort="<?php echo e(($filters['direction'] ?? 'desc') === 'asc' ? 'ascending' : 'descending'); ?>"
                                    <?php endif; ?>>

                                    <a class="inline-flex items-center gap-2 underline underline-offset-4"
                                       href="<?php echo e(request()->fullUrlWithQuery([
                                            'sort' => $key,
                                            'direction' => ($filters['sort'] ?? 'starts_at') === $key && ($filters['direction'] ?? 'desc') === 'asc' ? 'desc' : 'asc',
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

                                                <?php if(($filters['direction'] ?? 'desc') === 'asc'): ?>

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
                                Lab
                            </th>

                            <th scope="col" class="px-4 py-4">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr class="border-t border-slate-200">

                                

                                <th scope="row"
                                    class="px-4 py-4 text-left font-medium">

                                    <div class="flex min-w-0 items-start gap-3">

                                        <span class="reservation-panel-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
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

                                            <p class="mt-1 text-xs font-normal text-slate-600">

                                                Reservation #<?php echo e($r->id); ?>


                                            </p>

                                        </div>

                                    </div>

                                </th>

                                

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

                                            <p class="mt-2 text-xs font-semibold text-slate-600">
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

                                    <div class="flex flex-wrap items-center gap-2">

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

                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">

                                                <svg class="h-3.5 w-3.5 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M12 3 2 21h20L12 3z M12 9v4 M12 17h.01"/>

                                                </svg>

                                                Overdue

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                    <?php if($r->rejection_reason): ?>

                                        <div class="mt-3 max-w-sm rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">

                                            <strong>Reason:</strong>

                                            <?php echo e($r->rejection_reason); ?>


                                        </div>

                                    <?php endif; ?>

                                </td>

                                

                                <td class="px-4 py-4">

                                    <div class="flex items-center gap-2">

                                        <svg class="h-4 w-4 shrink-0 text-slate-500"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.75"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="M9 3h6 M10 3v7L4 19a1 1 0 0 0 1 2h14a1 1 0 0 0 1-2l-6-9V3 M7 15h10"/>

                                        </svg>

                                        <span class="break-words text-sm font-medium">

                                            <?php echo e($r->equipment->lab->name); ?>


                                        </span>

                                    </div>

                                </td>

                                

                                <td class="px-4 py-4">

                                    <div class="flex min-w-36 flex-col items-stretch gap-2">

                                        <a href="<?php echo e(route('reservations.show', $r)); ?>"
                                           class="reservation-action-primary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-blue-700 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-800">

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

                                        <?php if($r->canReserveAgain(auth()->user())): ?>

                                            <a href="<?php echo e(route('reservations.again', $r)); ?>"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M3 12a9 9 0 1 0 3-6.7 M3 4v6h6"/>

                                                </svg>

                                                Reserve again

                                            </a>

                                        <?php endif; ?>

                                        <?php if($r->status === \App\Enums\ReservationStatus::Approved): ?>

                                            <a href="<?php echo e(route('reservations.calendar', $r)); ?>"
                                               class="reservation-action-secondary inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                <svg class="h-4 w-4 shrink-0"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.75"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round"
                                                     aria-hidden="true">

                                                    <path d="M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z"/>

                                                </svg>

                                                Add to calendar (.ics)

                                            </a>

                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $r)): ?>

                                            <form method="POST"
                                                  action="<?php echo e(route('reservations.cancel', $r)); ?>"
                                                  data-confirm="Cancel this reservation?">

                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>

                                                <button type="submit"
                                                        aria-label="Cancel reservation <?php echo e($r->id); ?>"
                                                        class="reservation-action-danger inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-red-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">

                                                    <svg class="h-4 w-4 shrink-0"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         aria-hidden="true">

                                                        <path d="M6 6l12 12 M18 6L6 18"/>

                                                    </svg>

                                                    Cancel reservation

                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td colspan="5" class="p-6">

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
                                            : 'You have no reservations yet.'); ?>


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

                                    <div class="mt-4 flex justify-center">

                                        <?php if($activeFilters): ?>

                                            <a href="<?php echo e(route('reservations.index', ['clear' => 1])); ?>"
                                               class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                                Clear filters

                                            </a>

                                        <?php else: ?>

                                            <a href="<?php echo e(route('equipment.index')); ?>"
                                               class="inline-flex min-h-11 items-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                                                Browse equipment

                                            </a>

                                        <?php endif; ?>

                                    </div>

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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/reservations/index.blade.php ENDPATH**/ ?>