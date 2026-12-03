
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
        $packageIcon = 'M12 3 3 8l9 5 9-5-9-5z M3 8v8l9 5 9-5V8 M12 13v8';
        $calendarIcon = 'M8 2v4 M16 2v4 M3 10h18 M3 4h18v17H3z';
        $documentIcon = 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z M14 2v6h6 M8 13h8 M8 17h8';
    ?>

     <?php $__env->slot('header', null, []); ?> 

        <div class="flex w-full flex-wrap items-center justify-between gap-4">

            <div class="min-w-0">

                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-blue-700">
                    Equipment Details
                </p>

                <h1 class="page-title">
                    <?php echo e($equipment->name); ?>

                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    View equipment information, booking schedules and required documents.
                </p>

            </div>

            <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['status' => $equipment->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment->status)]); ?>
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

        </div>

     <?php $__env->endSlot(); ?>

    <div class="equipment-detail-page space-y-6">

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

        

        <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'equipment-showcase']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'equipment-showcase']); ?>

            <section aria-labelledby="equipment-showcase-heading"
                     class="grid items-center gap-6 lg:grid-cols-2">

                <div class="equipment-detail-media relative">

                    <?php if($equipment->photo_url): ?>

                        <img src="<?php echo e($equipment->photo_url); ?>"
                             alt="<?php echo e($equipment->name); ?>"
                             class="h-full w-full object-contain">

                    <?php else: ?>

                        <div class="catalog-placeholder flex flex-col items-center gap-4">

                            <svg class="h-24 w-24"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.25"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="<?php echo e($packageIcon); ?>"/>

                            </svg>

                            <span class="text-sm text-slate-600">
                                No equipment image available
                            </span>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-700">

                        <?php echo e($equipment->lab->name); ?>


                    </p>

                    <h2 id="equipment-showcase-heading"
                        class="mt-3 break-words text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">

                        <?php echo e($equipment->name); ?>


                    </h2>

                    <p class="mt-2 text-sm text-slate-600">

                        <?php echo e($equipment->lab->department->name); ?>


                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-3">

                        <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['status' => $equipment->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment->status)]); ?>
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

                        <span class="text-xs text-slate-600">
                            Serial: <?php echo e($equipment->serial_number); ?>

                        </span>

                    </div>

                    <div class="catalog-availability mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">

                        <p class="mb-2 text-sm font-bold text-slate-950">
                            Available now
                        </p>

                        <?php if (isset($component)) { $__componentOriginal9134e240ad23b071d6158bbd2ac12156 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9134e240ad23b071d6158bbd2ac12156 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.availability-glance','data' => ['equipment' => $equipment]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('availability-glance'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['equipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment)]); ?>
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

                    <div class="mt-5 space-y-3">

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reserve_equipment')): ?>

                            <?php if($equipment->status->blocksReservation()): ?>

                                <div class="flex items-center gap-3 rounded-xl bg-red-50 p-4 text-sm font-semibold text-red-800">

                                    <svg class="h-5 w-5 shrink-0"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         aria-hidden="true">

                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4 M12 16h.01"/>

                                    </svg>

                                    Under repair, cannot reserve

                                </div>

                            <?php else: ?>

                                <a href="<?php echo e(route('reservations.create', $equipment)); ?>"
                                   class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">

                                    <svg class="h-5 w-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="<?php echo e($calendarIcon); ?>"/>
                                        <path d="M12 13v5 M9.5 15.5h5"/>

                                    </svg>

                                    Reserve equipment

                                </a>

                            <?php endif; ?>

                        <?php endif; ?>

                        <?php if($isBorrower): ?>

                            <?php echo $__env->make('equipment._wishlist-action', [
                                'item' => $equipment
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $equipment)): ?>

                            <div class="flex flex-wrap gap-3">

                                <a href="<?php echo e(route('equipment.edit', $equipment)); ?>"
                                   class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                    Edit equipment

                                </a>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', [\App\Models\Document::class, $equipment])): ?>

                                    <a href="<?php echo e(route('documents.index', $equipment)); ?>"
                                       class="inline-flex min-h-11 items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                        Manage documents

                                    </a>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </section>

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

        

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">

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

                <section aria-labelledby="equipment-information-heading">

                    <h2 id="equipment-information-heading"
                        class="text-lg font-bold text-slate-950">

                        Equipment information

                    </h2>

                    <p class="mt-1 text-sm text-slate-600">
                        Identification, status and laboratory information.
                    </p>

                    <dl class="mt-5 grid gap-4 sm:grid-cols-2">

                        <div class="equipment-info-item">

                            <dt class="stat-label">Available now</dt>

                            <dd class="mt-2">
                                <?php if (isset($component)) { $__componentOriginal9134e240ad23b071d6158bbd2ac12156 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9134e240ad23b071d6158bbd2ac12156 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.availability-glance','data' => ['equipment' => $equipment]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('availability-glance'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['equipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment)]); ?>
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
                            </dd>

                        </div>

                        <div class="equipment-info-item">

                            <dt class="stat-label">Current status</dt>

                            <dd class="mt-2">
                                <?php if (isset($component)) { $__componentOriginal2ddbc40e602c342e508ac696e52f8719 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ddbc40e602c342e508ac696e52f8719 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge','data' => ['status' => $equipment->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment->status)]); ?>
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
                            </dd>

                        </div>

                        <div class="equipment-info-item">

                            <dt class="stat-label">Serial number</dt>

                            <dd class="mt-2 break-words text-sm font-semibold tabular-nums text-slate-950">
                                <?php echo e($equipment->serial_number); ?>

                            </dd>

                        </div>

                        <div class="equipment-info-item">

                            <dt class="stat-label">Laboratory</dt>

                            <dd class="mt-2 break-words text-sm font-semibold text-slate-950">
                                <?php echo e($equipment->lab->name); ?>

                            </dd>

                        </div>

                        <div class="equipment-info-item">

                            <dt class="stat-label">Department</dt>

                            <dd class="mt-2 break-words text-sm font-semibold text-slate-950">
                                <?php echo e($equipment->lab->department->name); ?>

                            </dd>

                        </div>

                        <div class="equipment-info-item">

                            <dt class="stat-label">Equipment tags</dt>

                            <dd class="mt-2 flex flex-wrap gap-2">

                                <?php $__empty_1 = true; $__currentLoopData = $equipment->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                        <?php echo e($tag->name); ?>

                                    </span>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                    <span class="text-sm text-slate-600">
                                        No tags assigned
                                    </span>

                                <?php endif; ?>

                            </dd>

                        </div>

                    </dl>

                    

                    <div class="mt-6 border-t border-slate-200 pt-5">

                        <div class="flex flex-wrap items-start justify-between gap-4">

                            <div>

                                <h3 class="text-base font-bold text-slate-950">
                                    Equipment QR code
                                </h3>

                                <p class="mt-1 text-sm text-slate-600">
                                    Use this code to identify the equipment.
                                </p>

                            </div>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $equipment)): ?>

                                <a href="<?php echo e(route('equipment.qr-label', $equipment)); ?>"
                                   class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                    <svg class="h-5 w-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.75"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M6 9V3h12v6 M6 17H3V9h18v8h-3 M6 14h12v7H6z"/>
                                        <path d="M17 12h1"/>

                                    </svg>

                                    Print QR label

                                </a>

                            <?php endif; ?>

                        </div>

                        <div class="mt-4">
                            <?php if (isset($component)) { $__componentOriginald5c8571ebab5cbfddeb5b4521d623d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5c8571ebab5cbfddeb5b4521d623d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.equipment-qr','data' => ['code' => $equipment->qr_code]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('equipment-qr'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['code' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment->qr_code)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5c8571ebab5cbfddeb5b4521d623d2c)): ?>
<?php $attributes = $__attributesOriginald5c8571ebab5cbfddeb5b4521d623d2c; ?>
<?php unset($__attributesOriginald5c8571ebab5cbfddeb5b4521d623d2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5c8571ebab5cbfddeb5b4521d623d2c)): ?>
<?php $component = $__componentOriginald5c8571ebab5cbfddeb5b4521d623d2c; ?>
<?php unset($__componentOriginald5c8571ebab5cbfddeb5b4521d623d2c); ?>
<?php endif; ?>
                        </div>

                    </div>

                </section>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

                <section aria-labelledby="booked-windows-heading">

                    <div class="flex items-start gap-3">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                              aria-hidden="true">

                            <svg class="h-6 w-6"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.75"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="<?php echo e($calendarIcon); ?>"/>

                            </svg>

                        </span>

                        <div class="min-w-0">

                            <h2 id="booked-windows-heading"
                                class="text-lg font-bold text-slate-950">

                                Booked windows

                            </h2>

                            <p class="mt-1 text-sm text-slate-600">
                                Upcoming reserved time slots.
                            </p>

                        </div>

                    </div>

                    <div class="mt-5 space-y-3">

                        <?php $__empty_1 = true; $__currentLoopData = $booked; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <article class="equipment-info-item">

                                <div class="flex flex-wrap items-start gap-3">

                                    <div class="dashboard-calendar-date flex min-w-14 shrink-0 flex-col items-center rounded-xl p-3"
                                         aria-hidden="true">

                                        <span class="text-xs font-bold uppercase">
                                            <?php echo e($b->starts_at->format('M')); ?>

                                        </span>

                                        <span class="text-2xl font-bold">
                                            <?php echo e($b->starts_at->format('d')); ?>

                                        </span>

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <p class="text-xs font-semibold text-slate-600">
                                            Booking starts
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-slate-950">

                                            <time datetime="<?php echo e($b->starts_at->toIso8601String()); ?>">
                                                <?php echo e($b->starts_at->format('M j, Y g:i A')); ?>

                                            </time>

                                        </p>

                                        <div class="my-3 border-t border-slate-200"></div>

                                        <p class="text-xs font-semibold text-slate-600">
                                            Booking ends
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-slate-950">

                                            <time datetime="<?php echo e($b->ends_at->toIso8601String()); ?>">
                                                <?php echo e($b->ends_at->format('M j, Y g:i A')); ?>

                                            </time>

                                        </p>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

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
                                No upcoming bookings.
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

                        <?php endif; ?>

                    </div>

                </section>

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

        

        <div>

            <?php if (isset($component)) { $__componentOriginalc1e2e4f45aea1ba50d86765299597f03 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1e2e4f45aea1ba50d86765299597f03 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.equipment-week-calendar','data' => ['equipment' => $equipment,'week' => $week,'bookings' => $weekBookings]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('equipment-week-calendar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['equipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($equipment),'week' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($week),'bookings' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($weekBookings)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1e2e4f45aea1ba50d86765299597f03)): ?>
<?php $attributes = $__attributesOriginalc1e2e4f45aea1ba50d86765299597f03; ?>
<?php unset($__attributesOriginalc1e2e4f45aea1ba50d86765299597f03); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1e2e4f45aea1ba50d86765299597f03)): ?>
<?php $component = $__componentOriginalc1e2e4f45aea1ba50d86765299597f03; ?>
<?php unset($__componentOriginalc1e2e4f45aea1ba50d86765299597f03); ?>
<?php endif; ?>

        </div>

        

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

            <section aria-labelledby="equipment-documents-heading">

                <div class="mb-5 flex items-start gap-3">

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                          aria-hidden="true">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="<?php echo e($documentIcon); ?>"/>

                        </svg>

                    </span>

                    <div class="min-w-0">

                        <h2 id="equipment-documents-heading"
                            class="text-lg font-bold text-slate-950">

                            Equipment documents

                        </h2>

                        <p class="mt-1 text-sm text-slate-600">
                            Review equipment instructions and required safety documents.
                        </p>

                    </div>

                </div>

                <?php if($isBorrower): ?>

                    <?php
                        $required = $equipment->documents->where('is_required', true);

                        $missingDownloads = $required->filter(
                            fn ($document) =>
                                ! $progress->get($document->id)?->pivot?->downloaded_at
                        );

                        $readCount = $required->filter(
                            fn ($document) =>
                                $progress->get($document->id)?->pivot?->acknowledged_at
                        )->count();
                    ?>

                    <?php if($required->isNotEmpty()): ?>

                        <div class="dashboard-progress-panel mb-5 rounded-2xl border p-5">

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <div>

                                    <h3 class="text-base font-bold text-slate-950">

                                        Required document progress

                                    </h3>

                                    <p class="mt-2 text-sm tabular-nums text-slate-600">

                                        <?php echo e($readCount); ?> of <?php echo e($required->count()); ?> required documents acknowledged

                                    </p>

                                </div>

                                <span class="text-3xl font-bold tabular-nums text-blue-700">

                                    <?php echo e(round(($readCount / $required->count()) * 100)); ?>%

                                </span>

                            </div>

                            <progress class="mt-4 h-3 w-full accent-blue-700"
                                      value="<?php echo e($readCount); ?>" max="<?php echo e($required->count()); ?>"
                                      aria-label="Required document acknowledgement progress"
                                      aria-valuetext="<?php echo e($readCount); ?> of <?php echo e($required->count()); ?> required documents acknowledged">
                                <?php echo e($readCount); ?> of <?php echo e($required->count()); ?>

                            </progress>

                            <form method="POST"
                                  action="<?php echo e(route('equipment.documents.acknowledge-all', $equipment)); ?>"
                                  class="mt-4">

                                <?php echo csrf_field(); ?>

                                <button type="submit"
                                        <?php if($missingDownloads->isNotEmpty() || $readCount === $required->count()): echo 'disabled'; endif; ?>
                                        aria-describedby="download-required-reason"
                                        class="min-h-11 rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60">

                                    Mark all as read

                                </button>

                                <p id="download-required-reason"
                                   class="mt-3 max-w-prose text-sm leading-relaxed text-slate-600">

                                    <?php echo e($missingDownloads->isNotEmpty()
                                        ? 'Download every required PDF first: '.$missingDownloads->pluck('title')->implode(', ').'.'
                                        : ($readCount === $required->count()
                                            ? 'All required documents are acknowledged.'
                                            : 'All required PDFs have been downloaded. Confirm you have read them before marking all as read.')); ?>


                                </p>

                            </form>

                        </div>

                    <?php endif; ?>

                <?php endif; ?>

                <div class="space-y-3">

                    <?php $__empty_1 = true; $__currentLoopData = $equipment->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php
                            $pivot = $progress->get($doc->id)?->pivot;
                        ?>

                        <article class="equipment-info-item">

                            <div class="flex flex-wrap items-center justify-between gap-4">

                                <div class="flex min-w-0 items-start gap-3">

                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"
                                          aria-hidden="true">

                                        <svg class="h-5 w-5"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.75"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="<?php echo e($documentIcon); ?>"/>

                                        </svg>

                                    </span>

                                    <div class="min-w-0">

                                        <h3 class="break-words text-sm font-semibold text-slate-950">
                                            <?php echo e($doc->title); ?>

                                        </h3>

                                        <p class="mt-1 text-xs text-slate-600">

                                            <?php echo e(ucfirst(str_replace('_', ' ', $doc->type))); ?>


                                        </p>

                                        <?php if($doc->is_required): ?>

                                            <span class="mt-2 inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">

                                                Required

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                                <div class="flex flex-wrap items-center gap-3">

                                    <?php if($isBorrower): ?>

                                        <?php if($pivot?->acknowledged_at): ?>

                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">

                                                Acknowledged

                                            </span>

                                        <?php elseif($pivot?->downloaded_at): ?>

                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">

                                                Downloaded, not acknowledged

                                            </span>

                                        <?php else: ?>

                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">

                                                Not downloaded

                                            </span>

                                        <?php endif; ?>

                                    <?php endif; ?>

                                    <a href="<?php echo e(route('documents.download', $doc)); ?>"
                                       aria-label="Download <?php echo e($doc->title); ?>"
                                       class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-slate-100">

                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round"
                                             aria-hidden="true">

                                            <path d="M12 3v12 M7 10l5 5 5-5 M4 17v4h16v-4"/>

                                        </svg>

                                        Download

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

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
                            No documents uploaded for this item.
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

                    <?php endif; ?>

                </div>

            </section>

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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/equipment/show.blade.php ENDPATH**/ ?>