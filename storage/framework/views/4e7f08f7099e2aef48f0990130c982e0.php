<?php $__env->startSection('title', 'بورد — '.$project->name); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('projects.partials.tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="toolbar">
    <span class="text-muted">کارت‌ها را بکشید و در ستون دیگر رها کنید (در موبایل: نگه‌داشتن و کشیدن)</span>
    <button type="button" class="btn btn-primary" data-modal-open="taskModal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        وظیفهٔ جدید
    </button>
</div>

<div class="board" id="kanbanBoard" data-project="<?php echo e($project->id); ?>">
    <?php
        $columns = [
            'todo' => ['انجام‌نشده', $todo],
            'doing' => ['در حال انجام', $doing],
            'done' => ['انجام‌شده', $done],
        ];
    ?>

    <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => [$title, $colTasks]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="board-col" data-status="<?php echo e($status); ?>">
            <div class="board-col-head">
                <h3><?php echo e($title); ?></h3>
                <span class="badge badge-soft"><?php echo e(fa_num($colTasks->count())); ?></span>
            </div>
            <div class="board-cards" data-status="<?php echo e($status); ?>">
                <?php $__currentLoopData = $colTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('tasks.partials.board-card', ['t' => $t], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <button type="button" class="board-add" data-modal-open="taskModal" data-preset-status="<?php echo e($status); ?>">+ وظیفهٔ جدید</button>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="modal-backdrop" id="taskModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="وظیفهٔ جدید">
        <div class="modal-head">
            <h3>وظیفهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('tasks.store', $project)); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="redirect" value="projects.board">
            <input type="hidden" name="status" id="presetStatusField" value="todo">
            <?php echo $__env->make('tasks.partials.form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت وظیفه</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // انتخاب وضعیت از پیش‌تعیین‌شده هنگام باز کردن مودال از ستون
    document.querySelectorAll('[data-preset-status]').forEach(btn => {
        btn.addEventListener('click', () => {
            const field = document.getElementById('presetStatusField');
            if (field) field.value = btn.dataset.presetStatus;
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/projects/show/board.blade.php ENDPATH**/ ?>