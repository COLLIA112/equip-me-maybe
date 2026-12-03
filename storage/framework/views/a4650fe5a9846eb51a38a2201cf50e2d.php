<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['filters', 'sort', 'direction', 'clearUrl', 'checklist' => false]));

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

foreach (array_filter((['filters', 'sort', 'direction', 'clearUrl', 'checklist' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<form method="GET" data-instant-filters class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
    <div>
        <label for="filter-required" class="block text-sm font-medium">Required status</label>
        <select id="filter-required" name="required" onchange="this.form.requestSubmit()" class="mt-1 rounded-md border-slate-300 text-sm">
            <option value="<?php echo e($checklist ? 'required' : ''); ?>" <?php if(($filters['required'] ?? ($checklist ? 'required' : 'all')) === ($checklist ? 'required' : 'all')): echo 'selected'; endif; ?>><?php echo e($checklist ? 'Required documents' : 'All documents'); ?></option>
            <?php if($checklist): ?><option value="all" <?php if(($filters['required'] ?? '') === 'all'): echo 'selected'; endif; ?>>All documents</option><?php else: ?><option value="required" <?php if(($filters['required'] ?? '') === 'required'): echo 'selected'; endif; ?>>Required documents</option><?php endif; ?>
            <option value="optional" <?php if(($filters['required'] ?? '') === 'optional'): echo 'selected'; endif; ?>>Optional documents</option>
        </select>
    </div>
    <div>
        <label for="filter-acknowledged" class="block text-sm font-medium"><?php echo e($checklist ? 'Your acknowledgement' : 'Borrower acknowledgements'); ?></label>
        <select id="filter-acknowledged" name="acknowledged" onchange="this.form.requestSubmit()" class="mt-1 rounded-md border-slate-300 text-sm">
            <option value="">Any acknowledgement</option>
            <option value="yes" <?php if(($filters['acknowledged'] ?? '') === 'yes'): echo 'selected'; endif; ?>><?php echo e($checklist ? 'Acknowledged' : 'Acknowledged by a borrower'); ?></option>
            <option value="no" <?php if(($filters['acknowledged'] ?? '') === 'no'): echo 'selected'; endif; ?>><?php echo e($checklist ? 'Still to acknowledge' : 'No borrower acknowledgements'); ?></option>
        </select>
    </div>
    <div>
        <label for="filter-sort" class="block text-sm font-medium">Sort by</label>
        <select id="filter-sort" name="sort" onchange="this.form.requestSubmit()" class="mt-1 rounded-md border-slate-300 text-sm">
            <?php $__currentLoopData = ['title' => 'Title', 'is_required' => 'Required status', 'created_at' => 'Date uploaded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if($sort === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label for="filter-direction" class="block text-sm font-medium">Order</label>
        <select id="filter-direction" name="direction" onchange="this.form.requestSubmit()" class="mt-1 rounded-md border-slate-300 text-sm"><option value="asc" <?php if($direction === 'asc'): echo 'selected'; endif; ?>>Ascending</option><option value="desc" <?php if($direction === 'desc'): echo 'selected'; endif; ?>>Descending</option></select>
    </div>
    <?php if(count(array_filter($filters, fn ($value) => $value !== null && $value !== ''))): ?>
        <a href="<?php echo e($clearUrl); ?>" class="rounded-md border border-slate-300 px-3 py-2 text-sm text-blue-700 hover:bg-slate-50">Clear filter</a>
    <?php endif; ?>
</form>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/components/document-filters.blade.php ENDPATH**/ ?>