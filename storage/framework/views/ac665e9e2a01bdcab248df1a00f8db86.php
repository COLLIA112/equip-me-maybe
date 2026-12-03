<?php
    $dueReturns = auth()->user()?->isBorrower()
        ? auth()->user()->reservations()->checkedOut()->where('ends_at', '<=', now()->addHours(2))->with('equipment')->orderBy('ends_at')->limit(3)->get()
        : collect();
?>
<?php if($dueReturns->isNotEmpty()): ?>
    <section aria-label="Return reminders" class="mb-4 space-y-2">
        <?php $__currentLoopData = $dueReturns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dueReturn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p role="status" class="rounded-md border px-4 py-3 text-sm <?php echo e($dueReturn->isOverdue() ? 'border-red-300 bg-red-50 text-red-900' : 'border-amber-300 bg-amber-50 text-amber-900'); ?>">
                <a class="font-semibold underline" href="<?php echo e(route('reservations.show', $dueReturn)); ?>"><?php echo e($dueReturn->equipment->name); ?></a>:
                <?php if($dueReturn->isOverdue()): ?>
                    Overdue since <?php echo e($dueReturn->ends_at->format('M j, Y g:i A')); ?>. Please arrange its return with your lab manager.
                <?php else: ?>
                    Due back <?php echo e($dueReturn->ends_at->diffForHumans()); ?> (<?php echo e($dueReturn->ends_at->format('g:i A')); ?>).
                <?php endif; ?>
            </p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
<?php endif; ?>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/return-reminders.blade.php ENDPATH**/ ?>