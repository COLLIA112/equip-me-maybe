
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
        $isBorrower = auth()->user()->isBorrower();
        $searchId = $model === null ? 'global-search' : 'model-search';
        $activeFilters = count(\Illuminate\Support\Arr::except($filters, ['q']));

        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';

        $heartIcon = 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z';
    ?>

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Equipment Management
                </p>

                <h1 class="page-title">
                    <?php echo e($model ?? 'Equipment catalog'); ?>

                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Discover laboratory equipment and explore available resources.
                </p>

            </div>

            <div class="flex flex-wrap items-center gap-3">

                <?php if($isBorrower): ?>

                    <a href="<?php echo e(route('wishlist.index')); ?>"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                        <svg class="h-5 w-5 shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="<?php echo e($heartIcon); ?>"/>

                        </svg>

                        My wishlist

                    </a>

                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Equipment::class)): ?>

                    <a href="<?php echo e(route('equipment.create')); ?>"
                       class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">

                        <svg class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             aria-hidden="true">

                            <path d="M12 5v14 M5 12h14"/>

                        </svg>

                        Add equipment

                    </a>

                <?php endif; ?>

            </div>

        </div>

     <?php $__env->endSlot(); ?>

    <div class="catalog-page space-y-6">

        <?php if($model !== null): ?>

            <a href="<?php echo e(route('equipment.index')); ?>"
               class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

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

                Back to equipment catalog

            </a>

        <?php else: ?>

            

            <section class="dashboard-hero relative overflow-hidden rounded-2xl p-6 text-white sm:p-8"
                     aria-labelledby="catalog-welcome-heading">

                <div class="dashboard-hero-decoration"
                     aria-hidden="true">
                </div>

                <div class="relative flex items-center justify-between gap-6">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase tracking-widest text-blue-100">
                            Explore our resources
                        </p>

                        <h2 id="catalog-welcome-heading"
                            class="mt-3 text-2xl font-bold text-white sm:text-3xl">

                            The right equipment for every project.

                        </h2>

                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">

                            Find equipment, check availability and discover the resources you need for your laboratory activities.

                        </p>

                        <a href="#catalog-search"
                           class="dashboard-hero-button mt-5 inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold">

                            Explore catalog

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

                        <svg viewBox="0 0 180 150"
                             class="h-36 w-44"
                             fill="none">

                            <circle cx="90" cy="75" r="65"
                                    fill="white" fill-opacity=".07"/>

                            <rect x="24" y="38"
                                  width="112" height="76" rx="12"
                                  fill="#1E3A8A"
                                  stroke="#BFDBFE" stroke-width="2"/>

                            <rect x="34" y="48"
                                  width="92" height="53" rx="5"
                                  fill="#60A5FA"/>

                            <path d="M13 120h134l-8 10H21Z"
                                  fill="#DBEAFE"/>

                            <rect x="108" y="14"
                                  width="55" height="55" rx="15"
                                  fill="#EFF6FF"/>

                            <circle cx="132" cy="37" r="11"
                                    stroke="#1D4ED8"
                                    stroke-width="3"/>

                            <path d="m140 45 9 9"
                                  stroke="#1D4ED8"
                                  stroke-width="3"
                                  stroke-linecap="round"/>

                            <path d="M52 75h54 M79 58v34"
                                  stroke="#DBEAFE"
                                  stroke-width="3"
                                  stroke-linecap="round"/>

                        </svg>

                    </div>

                </div>

            </section>

        <?php endif; ?>

        

        <form id="catalog-search"
              method="GET"
              role="search"
              aria-label="Equipment catalog"
              data-instant-filters
              class="ui-card catalog-filter-panel">

            <?php if($model !== null): ?>
                <input type="hidden" name="model" value="<?php echo e($model); ?>">
            <?php endif; ?>

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 class="text-lg font-bold text-slate-950">
                        Find equipment
                    </h2>

                    <p id="catalog-filter-help"
                       class="mt-1 text-sm text-slate-600">

                        Search by model, serial number or QR code.
                        Results update automatically as you search or change filters.

                    </p>

                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">

                    <?php echo e($equipment->total()); ?> results

                </span>

            </div>

            <div class="flex flex-wrap items-end gap-3 sm:flex-nowrap">

                <div class="min-w-0 flex-1">

                    <label for="<?php echo e($searchId); ?>"
                           class="mb-2 block text-sm font-semibold">

                        <?php echo e($model === null ? 'Search equipment' : 'Search this model'); ?>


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

                        <input id="<?php echo e($searchId); ?>"
                               type="search"
                               name="q"
                               data-filter-search
                               <?php if($model === null): ?> data-global-search aria-keyshortcuts="Alt+/" <?php endif; ?>
                               aria-describedby="catalog-filter-help"
                               value="<?php echo e($filters['q'] ?? ''); ?>"
                               maxlength="150"
                               placeholder="Model, serial, or QR"
                               class="catalog-search-input min-h-11 w-full rounded-xl border-slate-300 pl-10 text-base sm:text-sm">

                    </div>

                </div>

                <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-700 px-5 text-sm font-semibold text-white hover:bg-blue-800">

                    <?php echo e($model === null ? 'Search' : 'Search model'); ?>


                </button>

            </div>

            <?php if($model === null): ?>

                <p class="mt-2 text-xs text-slate-600">
                    Keyboard shortcut: Alt + /
                </p>

            <?php endif; ?>

            <details data-filter-disclosure
                     class="catalog-filter-disclosure group mt-5 rounded-xl border border-slate-200"
                     <?php if($activeFilters || $sort !== 'name' || $direction !== 'asc'): ?> open <?php endif; ?>>

                <summary class="min-h-11 cursor-pointer rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-100">

                    Filters and sorting

                    <?php if($activeFilters): ?>

                        <span class="ml-2 font-medium tabular-nums text-slate-600">
                            (<?php echo e($activeFilters); ?> active)
                        </span>

                    <?php endif; ?>

                </summary>

                <div class="grid gap-4 border-t border-slate-200 p-4 sm:grid-cols-2 xl:grid-cols-3">

                    <label class="block min-w-0 text-sm font-medium">

                        Department

                        <select onchange="this.form.requestSubmit()"
                                name="department_id"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">All departments</option>

                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($d->id); ?>" <?php if(($filters['department_id'] ?? '') == $d->id): echo 'selected'; endif; ?>><?php echo e($d->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Lab

                        <select onchange="this.form.requestSubmit()"
                                name="lab_id"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">All labs</option>

                            <?php $__currentLoopData = $labs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($l->id); ?>" <?php if(($filters['lab_id'] ?? '') == $l->id): echo 'selected'; endif; ?>><?php echo e($l->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Equipment status

                        <select onchange="this.form.requestSubmit()"
                                name="status"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">Any status</option>

                            <?php $__currentLoopData = \App\Enums\EquipmentStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s->value); ?>" <?php if(($filters['status'] ?? '') === $s->value): echo 'selected'; endif; ?>><?php echo e($s->label()); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Equipment tag

                        <select onchange="this.form.requestSubmit()"
                                name="tag"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="">Any tag</option>

                            <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($t->id); ?>" <?php if(($filters['tag'] ?? '') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Sort by

                        <select name="sort"
                                onchange="this.form.requestSubmit()"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <?php $__currentLoopData = [
                                'name' => 'Name',
                                'serial_number' => 'Serial number',
                                'status' => 'Status',
                                'created_at' => 'Date added'
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <option value="<?php echo e($value); ?>" <?php if($sort === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                    </label>

                    <label class="block min-w-0 text-sm font-medium">

                        Order

                        <select name="direction"
                                onchange="this.form.requestSubmit()"
                                class="mt-2 min-h-11 w-full rounded-lg border-slate-300 text-base sm:text-sm">

                            <option value="asc" <?php if($direction === 'asc'): echo 'selected'; endif; ?>>Ascending</option>
                            <option value="desc" <?php if($direction === 'desc'): echo 'selected'; endif; ?>>Descending</option>

                        </select>

                    </label>

                    <button type="submit"
                            class="min-h-11 rounded-lg bg-blue-700 px-4 text-sm font-semibold text-white hover:bg-blue-800">

                        Apply filters

                    </button>

                </div>

            </details>

            <?php if(count($filters)): ?>

                <a href="<?php echo e(route('equipment.index', $model === null ? ['clear' => 1] : ['model' => $model])); ?>"
                   class="mt-3 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-blue-700 underline underline-offset-4">

                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         aria-hidden="true">

                        <path d="M6 6l12 12 M18 6L6 18"/>

                    </svg>

                    Clear filter

                </a>

            <?php endif; ?>

        </form>

        

        <section aria-labelledby="catalog-results-heading">

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <div>

                    <h2 id="catalog-results-heading"
                        class="text-xl font-bold text-slate-950">

                        <?php echo e($model === null ? 'Browse equipment' : 'Equipment units'); ?>


                    </h2>

                    <p class="mt-1 text-sm text-slate-600">

                        Select equipment to view its details and availability.

                    </p>

                </div>

                <?php if (isset($component)) { $__componentOriginalfc48ac68acedf728f602aa8b61a15100 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc48ac68acedf728f602aa8b61a15100 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.list-summary','data' => ['paginator' => $equipment]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('list-summary'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment)]); ?>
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

            <?php if($equipment->isEmpty()): ?>

                <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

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

                        <?php echo e(count($filters) || $model !== null
                            ? 'No equipment matches your filters. Clear the filters to see all available items.'
                            : 'No equipment has been added yet. Please check back later.'); ?>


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

            <?php elseif($showUnits): ?>

                <?php echo $__env->make('equipment._units', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php else: ?>

                <div class="catalog-grid grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $item = $group['unit'];

                            $url = $item
                                ? route('equipment.show', $item)
                                : route('equipment.index', ['model' => $group['name']] + $modelFilters);
                        ?>

                        <article class="equipment-card catalog-card flex min-w-0 flex-col">

                            <div class="equipment-card-media relative">

                                <?php if($group['photo_url']): ?>

                                    <img src="<?php echo e($group['photo_url']); ?>"
                                         alt="<?php echo e($item?->name ?? $group['name']); ?>"
                                         loading="lazy"
                                         class="h-full w-full object-contain">

                                <?php else: ?>

                                    <div class="catalog-placeholder flex flex-col items-center gap-3">

                                        <svg class="h-16 w-16"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.25"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="<?php echo e($packageIcon); ?>"/>

                                        </svg>

                                        <span class="text-xs font-medium text-slate-600">
                                            No equipment image available
                                        </span>

                                    </div>

                                <?php endif; ?>

                                <?php if(! $item): ?>

                                    <span class="catalog-model-label absolute left-3 top-3 rounded-full px-3 py-1.5 text-xs font-semibold">

                                        Multiple units

                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="flex flex-1 flex-col p-5">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">

                                    <?php echo e($item ? 'Equipment unit' : 'Equipment model'); ?>


                                </p>

                                <h3 class="text-lg font-bold leading-snug">

                                    <a href="<?php echo e($url); ?>"
                                       class="inline-flex min-h-11 max-w-full items-center break-words text-blue-800 underline decoration-blue-300 underline-offset-4 hover:decoration-current">

                                        <?php echo e($item?->name ?? $group['name']); ?>


                                    </a>

                                </h3>

                                <?php if($item): ?>

                                    <div class="catalog-availability mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">

                                        <p class="mb-2 text-xs font-semibold text-slate-600">

                                            Availability

                                        </p>

                                        <?php if (isset($component)) { $__componentOriginal9134e240ad23b071d6158bbd2ac12156 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9134e240ad23b071d6158bbd2ac12156 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.availability-glance','data' => ['equipment' => $item]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('availability-glance'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['equipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9134e240ad23b071d6158bbd2ac12156)): ?>
<?php $attributes = $__attributesOriginal9134e240ad23b071d6158bbd2ac12156; ?>
<?php unset($__attributesOriginal9134e240ad23b071d6158bbd2ac12156); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9134e240ad23b071d6158bbd2ac12156)): ?>
<?php $component = $__componentOriginal9134e240ad23b071d6158bbd2ac12156; ?>
<?php unset($__componentOriginal9134e240ad23b071d6158bbd2ac12156); ?>
<?php endif; ?>

                                    </div>

                                <?php else: ?>

                                    <dl class="mt-4 grid grid-cols-2 gap-3">

                                        <div class="catalog-count rounded-xl border border-slate-200 bg-slate-50 p-3">

                                            <dt class="text-xs font-semibold text-slate-600">
                                                Quantity:
                                            </dt>

                                            <dd class="mt-1 text-2xl font-bold tabular-nums text-slate-950">
                                                <?php echo e($group['quantity']); ?>

                                            </dd>

                                        </div>

                                        <div class="catalog-count rounded-xl border border-slate-200 bg-slate-50 p-3">

                                            <dt class="text-xs font-semibold text-slate-600">
                                                Available:
                                            </dt>

                                            <dd class="mt-1 text-2xl font-bold tabular-nums <?php echo e($group['available'] > 0 ? 'text-green-700' : 'text-slate-600'); ?>">
                                                <?php echo e($group['available']); ?>

                                            </dd>

                                        </div>

                                    </dl>

                                    <p class="sr-only">Quantity: <?php echo e($group['quantity']); ?>. Available: <?php echo e($group['available']); ?>.</p>

                                <?php endif; ?>

                                <div class="mt-auto space-y-3 pt-5">

                                    <a href="<?php echo e($url); ?>"
                                       class="catalog-details-button inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800">

                                        <?php echo e($item ? 'View equipment details' : 'View equipment units'); ?>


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

                                    <?php if($item && $isBorrower): ?>

                                        <?php echo $__env->make('equipment._wishlist-action', [
                                            'item' => $item,
                                            'wishlisted' => in_array($item->id, $wishlistIds)
                                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            <?php endif; ?>

            <div class="mt-6">
                <?php echo e($equipment->links()); ?>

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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/equipment/index.blade.php ENDPATH**/ ?>