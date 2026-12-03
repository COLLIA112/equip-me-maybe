
<?php
    $canUseWishlist = auth()->user()->isBorrower();
?>

<p id="equipment-units-help"
   class="mb-4 text-sm text-slate-600">

    Select an equipment name to view its details and availability.
    Scroll the table horizontally if needed.

</p>

<div class="responsive-table ui-table rounded-xl border border-slate-200 bg-white"
     role="region"
     aria-label="Equipment units"
     aria-describedby="equipment-units-help"
     tabindex="0">

    <table class="w-full text-left text-sm">

        <caption class="sr-only">
            Matching equipment units
        </caption>

        <thead class="border-b border-slate-200 bg-slate-100 text-slate-700">

            <tr>

                <th scope="col" class="px-4 py-4">
                    Equipment
                </th>

                <th scope="col" class="px-4 py-4">
                    Serial number
                </th>

                <th scope="col" class="px-4 py-4">
                    Laboratory
                </th>

                <th scope="col" class="px-4 py-4">
                    Department
                </th>

                <th scope="col" class="px-4 py-4">
                    Availability
                </th>

                <?php if($canUseWishlist): ?>

                    <th scope="col" class="px-4 py-4">
                        Wishlist
                    </th>

                <?php endif; ?>

            </tr>

        </thead>

        <tbody>

            <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <tr class="border-t border-slate-200">

                    <th scope="row"
                        class="px-4 py-4 text-left font-medium">

                        <div class="flex items-center gap-3">

                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700"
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

                            <a href="<?php echo e(route('equipment.show', $item)); ?>"
                               class="inline-flex min-h-11 items-center font-semibold text-blue-700 underline underline-offset-4">

                                <?php echo e($item->name); ?>


                            </a>

                        </div>

                    </th>

                    <td class="px-4 py-4 tabular-nums">

                        <?php echo e($item->serial_number); ?>


                    </td>

                    <td class="px-4 py-4">

                        <?php echo e($item->lab->name); ?>


                    </td>

                    <td class="px-4 py-4">

                        <?php echo e($item->lab->department->name); ?>


                    </td>

                    <td class="px-4 py-4">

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

                    </td>

                    <?php if($canUseWishlist): ?>

                        <td class="px-4 py-4">

                            <?php echo $__env->make('equipment._wishlist-action', [
                                'item' => $item,
                                'wishlisted' => in_array($item->id, $wishlistIds)
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        </td>

                    <?php endif; ?>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </tbody>

    </table>

</div>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/equipment/_units.blade.php ENDPATH**/ ?>