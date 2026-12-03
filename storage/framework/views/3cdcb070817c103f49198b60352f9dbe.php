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
     <?php $__env->slot('header', null, []); ?> <h1 class="page-title">Maintenance log</h1> <?php $__env->endSlot(); ?>

    <form method="GET" data-instant-filters class="mb-5 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div>
            <label for="maintenance-status" class="block text-sm font-medium">Maintenance status</label>
            <select id="maintenance-status" name="status" onchange="this.form.requestSubmit()" class="mt-1 rounded-md border-slate-300 text-sm">
                <option value="">All entries</option>
                <option value="open" <?php if(($filters['status'] ?? '') === 'open'): echo 'selected'; endif; ?>>Open</option>
                <option value="resolved" <?php if(($filters['status'] ?? '') === 'resolved'): echo 'selected'; endif; ?>>Resolved</option>
            </select>
        </div>
        <?php if(isset($filters['sort'])): ?><input type="hidden" name="sort" value="<?php echo e($filters['sort']); ?>"><?php endif; ?>
        <?php if(isset($filters['direction'])): ?><input type="hidden" name="direction" value="<?php echo e($filters['direction']); ?>"><?php endif; ?>
        <?php if($activeFilters): ?><a href="<?php echo e(route('maintenance.index', ['clear' => 1])); ?>" class="text-sm font-semibold text-blue-700 underline">Clear filter</a><?php endif; ?>
        <noscript><button class="rounded bg-blue-700 px-3 py-2 text-sm text-white">Update results</button></noscript>
    </form>
    <?php if (isset($component)) { $__componentOriginalfc48ac68acedf728f602aa8b61a15100 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc48ac68acedf728f602aa8b61a15100 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.list-summary','data' => ['paginator' => $logs]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('list-summary'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logs)]); ?>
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

    <?php if($equipment->isNotEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-6']); ?>
            <h2 class="mb-3 font-medium">Report a breakdown</h2>
            <form method="POST" action="<?php echo e(route('maintenance.store')); ?>" class="grid gap-3 sm:grid-cols-3">
                <?php echo csrf_field(); ?>
                <select aria-label="Equipment to report" name="equipment_id" required class="rounded-md border-slate-300 text-sm">
                    <option value="">Choose equipment</option>
                    <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e->id); ?>"><?php echo e($e->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input aria-label="Breakdown description" name="issue" placeholder="What is wrong?" required class="rounded-md border-slate-300 text-sm sm:col-span-1">
                <div><label for="repair-cost" class="block text-sm font-medium">Repair cost (optional)</label><input id="repair-cost" name="repair_cost" type="number" min="0" max="9999999999.99" step="0.01" value="<?php echo e(old('repair_cost')); ?>" class="mt-1 w-full rounded-md border-slate-300 text-sm"></div>
                <button class="rounded-md bg-red-700 px-4 py-2 text-sm font-medium text-white hover:bg-red-800">Report and mark under repair</button>
            </form>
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
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-6']); ?>Add equipment in your scope before reporting a breakdown. <?php echo $__env->renderComponent(); ?>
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

    <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['role' => 'region','ariaLabel' => 'Maintenance table','tabindex' => '0','class' => 'responsive-table p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['role' => 'region','aria-label' => 'Maintenance table','tabindex' => '0','class' => 'responsive-table p-0']); ?>
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr><th class="px-4 py-3">Equipment</th><th class="px-4 py-3"><?php if (isset($component)) { $__componentOriginalb67281f77a791c7d418e1c0be2caa755 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb67281f77a791c7d418e1c0be2caa755 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sort-link','data' => ['field' => 'issue','label' => 'Issue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sort-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'issue','label' => 'Issue']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $attributes = $__attributesOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $component = $__componentOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__componentOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?></th><th class="px-4 py-3"><?php if (isset($component)) { $__componentOriginalb67281f77a791c7d418e1c0be2caa755 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb67281f77a791c7d418e1c0be2caa755 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sort-link','data' => ['field' => 'created_at','label' => 'Reported']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sort-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'created_at','label' => 'Reported']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $attributes = $__attributesOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $component = $__componentOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__componentOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?></th><th class="px-4 py-3">Reported by</th><th class="px-4 py-3">Borrower of record</th><th class="px-4 py-3">Repair cost</th><th class="px-4 py-3"><?php if (isset($component)) { $__componentOriginalb67281f77a791c7d418e1c0be2caa755 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb67281f77a791c7d418e1c0be2caa755 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sort-link','data' => ['field' => 'resolved_at','label' => 'Status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sort-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => 'resolved_at','label' => 'Status']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $attributes = $__attributesOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__attributesOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb67281f77a791c7d418e1c0be2caa755)): ?>
<?php $component = $__componentOriginalb67281f77a791c7d418e1c0be2caa755; ?>
<?php unset($__componentOriginalb67281f77a791c7d418e1c0be2caa755); ?>
<?php endif; ?></th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-t align-top">
                    <td class="px-4 py-3 font-medium"><?php echo e($log->equipment->name); ?><p class="text-xs font-normal text-slate-500"><?php echo e($log->equipment->lab->name); ?></p></td>
                    <td class="px-4 py-3"><?php echo e($log->issue); ?></td>
                    <td class="px-4 py-3"><?php echo e($log->created_at->format('M j, Y')); ?></td>
                    <td class="px-4 py-3"><?php echo e($log->reporter->name); ?></td>
                    <td class="px-4 py-3"><?php echo e($log->reservation?->user?->name ?? 'None'); ?></td>
                    <td class="px-4 py-3"><?php echo e($log->repair_cost !== null ? number_format((float) $log->repair_cost, 2) : 'Not recorded'); ?></td>
                    <td class="px-4 py-3">
                        <?php if($log->resolved_at): ?><span class="text-green-700">Resolved <?php echo e($log->resolved_at->format('M j')); ?></span><?php else: ?><span class="text-red-700">Open</span><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <?php if (! ($log->resolved_at)): ?>
                            <form method="POST" action="<?php echo e(route('maintenance.resolve', $log)); ?>" data-confirm="Mark as resolved?">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="text-blue-600 hover:underline">Resolve</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="p-4"><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?><?php echo e($activeFilters ? 'No maintenance entries match these filters.' : 'No maintenance entries. Report a breakdown to start the history.'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?></td></tr>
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
    <div class="mt-4"><?php echo e($logs->links()); ?></div>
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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/maintenance/index.blade.php ENDPATH**/ ?>