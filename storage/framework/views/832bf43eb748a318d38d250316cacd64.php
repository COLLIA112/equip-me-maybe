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
     <?php $__env->slot('header', null, []); ?> <h1 class="page-title"><?php echo e($department->name); ?> <?php echo e($type === 'usage' ? 'usage report' : 'breakdown report'); ?></h1> <?php $__env->endSlot(); ?>
    <div class="mb-5 flex flex-wrap items-center gap-3 print:hidden"><button type="button" onclick="window.print()" class="rounded bg-blue-700 px-4 py-2 font-semibold text-white">Print report</button><a class="text-blue-700 underline" href="<?php echo e(route('department.index', ['period' => $range['period'], 'from' => $range['from'], 'to' => $range['to']])); ?>">Back to department</a></div>
    <h2 class="text-xl font-bold"><?php echo e($department->name); ?> · <?php echo e(ucfirst($type)); ?></h2>
    <p class="my-3 text-sm"><?php echo e($range['from']); ?> through <?php echo e($range['to']); ?></p>
    <div class="responsive-table print:overflow-visible"><table class="min-w-full text-sm">
        <?php if($type === 'usage'): ?>
            <caption class="mb-2 text-left">Usage by equipment. Utilization uses 24-hour calendar capacity and unions overlapping approved, checked-out and returned booking hours.</caption>
            <thead><tr><?php $__currentLoopData = ['Lab', 'Equipment', 'Serial', 'Requests', 'Breakdowns', 'Booked hours', 'Capacity hours', 'Utilization']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th scope="col" class="border p-2 text-left"><?php echo e($heading); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $usageRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td class="border p-2"><?php echo e($row['lab']); ?></td><td class="border p-2"><?php echo e($row['name']); ?></td><td class="border p-2"><?php echo e($row['serial_number']); ?></td><td class="border p-2"><?php echo e($row['reservations']); ?></td><td class="border p-2"><?php echo e($row['breakdowns']); ?></td><td class="border p-2"><?php echo e(number_format($row['booked_hours'], 1)); ?></td><td class="border p-2"><?php echo e(number_format($row['capacity_hours'], 1)); ?></td><td class="border p-2"><?php echo e(number_format($row['utilization'], 1)); ?>%</td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="border p-3">No equipment in this department.</td></tr><?php endif; ?>
        <?php else: ?>
            <caption class="mb-2 text-left">Breakdowns reported within the selected period. Total recorded repair cost: <?php echo e(number_format($costTotal, 2)); ?></caption>
            <thead><tr><?php $__currentLoopData = ['Lab', 'Equipment', 'Reported', 'Issue', 'Reporter', 'Borrower of record', 'Repair cost', 'Resolved']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th scope="col" class="border p-2 text-left"><?php echo e($heading); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $breakdownRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td class="border p-2"><?php echo e($log->equipment->lab->name); ?></td><td class="border p-2"><?php echo e($log->equipment->name); ?></td><td class="border p-2"><?php echo e($log->created_at->format('M j, Y')); ?></td><td class="border p-2"><?php echo e($log->issue); ?></td><td class="border p-2"><?php echo e($log->reporter->name); ?></td><td class="border p-2"><?php echo e($log->reservation?->user?->name ?? 'None'); ?></td><td class="border p-2"><?php echo e($log->repair_cost !== null ? number_format((float) $log->repair_cost, 2) : 'Not recorded'); ?></td><td class="border p-2"><?php echo e($log->resolved_at?->format('M j, Y') ?? 'Open'); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="border p-3">No breakdowns in this period.</td></tr><?php endif; ?>
        <?php endif; ?>
        </tbody>
    </table></div>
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
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/department/export.blade.php ENDPATH**/ ?>