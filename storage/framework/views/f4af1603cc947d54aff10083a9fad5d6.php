<?php $isEdit = isset($equipment); ?>
<form method="POST" action="<?php echo e($isEdit ? route('equipment.update', $equipment) : route('equipment.store')); ?>" enctype="multipart/form-data" class="space-y-4">
    <?php echo csrf_field(); ?>
    <?php if($isEdit): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <?php if (! ($isEdit)): ?>
        <div>
            <label for="lab_id" class="block text-sm font-medium">Lab</label>
            <select id="lab_id" name="lab_id" class="mt-1 w-full rounded-md border-slate-300 text-sm" required>
                <?php $__currentLoopData = $labs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($lab->id); ?>" <?php if(old('lab_id') == $lab->id): echo 'selected'; endif; ?>><?php echo e($lab->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    <?php endif; ?>

    <div>
        <label for="name" class="block text-sm font-medium">Name</label>
        <input id="name" name="name" value="<?php echo e(old('name', $equipment->name ?? '')); ?>" required class="mt-1 w-full rounded-md border-slate-300 text-sm">
    </div>
    <div>
        <label for="serial_number" class="block text-sm font-medium">Serial number</label>
        <input id="serial_number" name="serial_number" value="<?php echo e(old('serial_number', $equipment->serial_number ?? '')); ?>" required class="mt-1 w-full rounded-md border-slate-300 text-sm">
    </div>
    <div>
        <label for="photo" class="block text-sm font-medium">Photo (JPG or PNG, max 2 MB)</label>
        <input type="file" id="photo" name="photo" accept="image/png,image/jpeg" class="mt-1 block w-full text-sm">
    </div>
    <div>
        <p class="text-sm font-medium">Tags</p>
        <?php $selected = old('tags', $isEdit ? $equipment->tags->pluck('id')->all() : []); ?>
        <div class="mt-1 grid grid-cols-2 gap-1 sm:grid-cols-3">
            <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="tags[]" value="<?php echo e($tag->id); ?>" class="rounded border-slate-300" <?php if(in_array($tag->id, $selected)): echo 'checked'; endif; ?>>
                    <?php echo e($tag->name); ?>

                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="flex gap-2">
        <button class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"><?php echo e($isEdit ? 'Save changes' : 'Create equipment'); ?></button>
        <a href="<?php echo e(route('equipment.index')); ?>" class="rounded-md border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Cancel</a>
    </div>
</form>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/equipment/_form.blade.php ENDPATH**/ ?>