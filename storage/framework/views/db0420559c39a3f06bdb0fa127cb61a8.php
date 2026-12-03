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
     <?php $__env->slot('header', null, []); ?> <h1 class="page-title">Required documents</h1> <?php $__env->endSlot(); ?>
    <p class="mb-4 text-sm text-slate-600">Download each document first, then acknowledge it. Your lab manager cannot approve or hand over equipment until this is done.</p>
    <?php if (isset($component)) { $__componentOriginal6f55758d5b41e6dd935eb8b7f6a61c1a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6f55758d5b41e6dd935eb8b7f6a61c1a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document-filters','data' => ['filters' => $filters,'sort' => $sort,'direction' => $direction,'clearUrl' => route('documents.checklist', ['clear' => 1]),'checklist' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document-filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($filters),'sort' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sort),'direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($direction),'clear-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('documents.checklist', ['clear' => 1])),'checklist' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6f55758d5b41e6dd935eb8b7f6a61c1a)): ?>
<?php $attributes = $__attributesOriginal6f55758d5b41e6dd935eb8b7f6a61c1a; ?>
<?php unset($__attributesOriginal6f55758d5b41e6dd935eb8b7f6a61c1a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6f55758d5b41e6dd935eb8b7f6a61c1a)): ?>
<?php $component = $__componentOriginal6f55758d5b41e6dd935eb8b7f6a61c1a; ?>
<?php unset($__componentOriginal6f55758d5b41e6dd935eb8b7f6a61c1a); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalfc48ac68acedf728f602aa8b61a15100 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc48ac68acedf728f602aa8b61a15100 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.list-summary','data' => ['paginator' => $documents]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('list-summary'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($documents)]); ?>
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
    <div class="mb-5 rounded-lg border border-slate-200 bg-white p-4">
        <p class="mb-2 text-sm font-semibold"><?php echo e($checklistProgress['acknowledged']); ?> of <?php echo e($checklistProgress['total']); ?> matching documents acknowledged</p>
        <progress class="h-3 w-full accent-blue-700" value="<?php echo e($checklistProgress['acknowledged']); ?>" max="<?php echo e(max(1, $checklistProgress['total'])); ?>" aria-label="Filtered document acknowledgement progress"><?php echo e($checklistProgress['acknowledged']); ?> of <?php echo e($checklistProgress['total']); ?></progress>
    </div>
    <div class="space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $pivot = $doc->users->first()?->pivot; ?>
            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'flex flex-wrap items-center justify-between gap-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'flex flex-wrap items-center justify-between gap-3']); ?>
                <div>
                    <p class="font-medium"><?php echo e($doc->title); ?></p>
                    <p class="text-sm text-slate-500">For <a href="<?php echo e(route('equipment.show', $doc->equipment)); ?>" class="text-blue-700 underline"><?php echo e($doc->equipment->name); ?></a></p>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="<?php echo e(route('documents.download', $doc)); ?>" class="rounded-md border border-slate-300 px-3 py-1.5 hover:bg-slate-50">Download</a>
                    <?php if($pivot?->acknowledged_at): ?>
                        <span class="rounded-full bg-green-100 px-3 py-1 text-green-800">Acknowledged</span>
                    <?php else: ?>
                        <form method="POST" action="<?php echo e(route('documents.acknowledge', $doc)); ?>">
                            <?php echo csrf_field(); ?>
                            <button <?php if(! $pivot?->downloaded_at): echo 'disabled'; endif; ?> class="rounded-md bg-blue-600 px-3 py-1.5 text-white disabled:cursor-not-allowed disabled:opacity-40">I have read this</button>
                        </form>
                    <?php endif; ?>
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
<?php $component->withAttributes([]); ?><?php echo e(count($filters) ? 'No documents match your filters for your open reservations. Clear the filters to view your required checklist.' : 'No required documents for your open reservations.'); ?> <?php echo $__env->renderComponent(); ?>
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
    <div class="mt-4"><?php echo e($documents->links()); ?></div>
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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/documents/checklist.blade.php ENDPATH**/ ?>