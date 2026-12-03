<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['equipment', 'week', 'bookings']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['equipment', 'week', 'bookings']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<section class="mt-6" aria-labelledby="week-calendar-title">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
        <h2 id="week-calendar-title" class="text-lg font-bold">Weekly booking calendar</h2>
        <div class="flex flex-wrap gap-x-4 text-sm font-semibold text-blue-700">
            <a href="<?php echo e(route('equipment.show', [$equipment, 'week' => $week->copy()->subWeek()->toDateString()])); ?>" class="inline-flex min-h-11 items-center underline underline-offset-4" aria-label="Previous week starting <?php echo e($week->copy()->subWeek()->format('F j, Y')); ?>">Previous week</a>
            <a href="<?php echo e(route('equipment.show', [$equipment, 'week' => now()->startOfWeek()->toDateString()])); ?>" class="inline-flex min-h-11 items-center underline underline-offset-4">This week</a>
            <a href="<?php echo e(route('equipment.show', [$equipment, 'week' => $week->copy()->addWeek()->toDateString()])); ?>" class="inline-flex min-h-11 items-center underline underline-offset-4" aria-label="Next week starting <?php echo e($week->copy()->addWeek()->format('F j, Y')); ?>">Next week</a>
        </div>
    </div>
    <div class="responsive-table rounded-lg border border-slate-200 bg-white" role="region" aria-label="Weekly equipment bookings" tabindex="0">
        <table class="w-full table-fixed text-sm tabular-nums" style="min-width: 56rem">
            <caption class="p-3 text-left font-semibold">Week of <?php echo e($week->format('F j, Y')); ?>. Times shown in <?php echo e(config('app.timezone')); ?>.</caption>
            <thead><tr>
                <?php for($day = 0; $day < 7; $day++): ?>
                    <th scope="col" class="border-b border-r border-slate-200 bg-slate-50 p-3 text-left"><?php echo e($week->copy()->addDays($day)->format('D, M j')); ?></th>
                <?php endfor; ?>
            </tr></thead>
            <tbody><tr>
                <?php for($day = 0; $day < 7; $day++): ?>
                    <?php
                        $date = $week->copy()->addDays($day);
                        $daily = $bookings->filter(fn ($booking) => $booking->starts_at < $date->copy()->addDay() && $booking->ends_at > $date);
                    ?>
                    <td class="border-r border-slate-200 p-2 align-top">
                        <?php $__empty_1 = true; $__currentLoopData = $daily; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="mb-2 rounded-md bg-blue-50 p-2 text-blue-900">
                                <p class="font-semibold"><?php echo e($booking->status->label()); ?></p>
                                <p><time datetime="<?php echo e($booking->starts_at->toIso8601String()); ?>"><?php echo e($booking->starts_at->format('M j, Y g:i A')); ?></time> to <time datetime="<?php echo e($booking->ends_at->toIso8601String()); ?>"><?php echo e($booking->ends_at->format('M j, Y g:i A')); ?></time></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="p-2 text-slate-600">No bookings</p>
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr></tbody>
        </table>
    </div>
</section>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/equipment-week-calendar.blade.php ENDPATH**/ ?>