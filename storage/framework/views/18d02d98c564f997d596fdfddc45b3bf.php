<?php if($paginator->hasPages()): ?>
    <?php $control = 'inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border px-3 text-sm'; ?>
    <nav aria-label="<?php echo e(__('Pagination Navigation')); ?>" class="flex flex-wrap items-center justify-between gap-2 tabular-nums">
        <?php if($paginator->onFirstPage()): ?>
            <span aria-disabled="true" class="<?php echo e($control); ?> border-slate-200 bg-slate-50 text-slate-600">Previous</span>
        <?php else: ?>
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" class="<?php echo e($control); ?> border-slate-300 bg-white font-semibold text-blue-700 hover:bg-slate-100">Previous</a>
        <?php endif; ?>

        <span aria-current="page" class="text-sm text-slate-600 sm:hidden"><?php echo e(__('Page :page of :last', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()])); ?></span>
        <div class="hidden flex-wrap items-center gap-2 sm:flex">
            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="px-2 text-sm text-slate-600"><?php echo e($element); ?></span>
                <?php elseif(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span aria-current="page" class="<?php echo e($control); ?> border-blue-700 bg-blue-700 font-semibold text-white"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" aria-label="<?php echo e(__('Go to page :page', ['page' => $page])); ?>" class="<?php echo e($control); ?> border-slate-300 bg-white font-semibold text-blue-700 hover:bg-slate-100"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($paginator->hasMorePages()): ?>
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" class="<?php echo e($control); ?> border-slate-300 bg-white font-semibold text-blue-700 hover:bg-slate-100">Next</a>
        <?php else: ?>
            <span aria-disabled="true" class="<?php echo e($control); ?> border-slate-200 bg-slate-50 text-slate-600">Next</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>