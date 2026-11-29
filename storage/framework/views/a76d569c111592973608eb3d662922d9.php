<?php $__env->startSection('title', 'وظایف — '.$project->name); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('projects.partials.tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="toolbar">
    <div class="filter-chips">
        <a href="<?php echo e(route('projects.tasks', $project)); ?>" class="chip <?php echo e(! request('status') ? 'chip-active' : ''); ?>">همه</a>
        <a href="<?php echo e(route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'todo']))); ?>"
           class="chip <?php echo e(request('status') === 'todo' ? 'chip-active' : ''); ?>">انجام‌نشده</a>
        <a href="<?php echo e(route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'doing']))); ?>"
           class="chip <?php echo e(request('status') === 'doing' ? 'chip-active' : ''); ?>">در حال انجام</a>
        <a href="<?php echo e(route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'done']))); ?>"
           class="chip <?php echo e(request('status') === 'done' ? 'chip-active' : ''); ?>">انجام‌شده</a>
    </div>
    <select class="select select-inline" onchange="window.location=this.value">
        <option value="<?php echo e(route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['assignee' => null]))); ?>">همهٔ افراد</option>
        <?php $__currentLoopData = $projectMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e(route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['assignee' => $pm->id]))); ?>"
                    <?php if(request('assignee') == $pm->id): echo 'selected'; endif; ?>><?php echo e($pm->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="button" class="btn btn-primary" data-modal-open="taskModal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        وظیفهٔ جدید
    </button>
</div>

<div class="card">
    <div class="task-table">
        <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="task-table-row">
                <button type="button" class="task-status-btn" data-task-id="<?php echo e($t->id); ?>"
                        title="تغییر وضعیت سریع"
                        data-cycle-status="<?php echo e($t->status === 'todo' ? 'doing' : ($t->status === 'doing' ? 'done' : 'todo')); ?>">
                    <span class="status-dot status-<?php echo e($t->status); ?>"></span>
                </button>
                <button type="button" class="task-table-main" data-task-detail="<?php echo e($t->id); ?>">
                    <div class="task-row-title <?php echo e($t->status === 'done' ? 'line-through' : ''); ?>"><?php echo e($t->title); ?></div>
                    <div class="task-table-meta">
                        <?php $__currentLoopData = $t->labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge" style="background: <?php echo e($label->color); ?>1a; color: <?php echo e($label->color); ?>"><?php echo e($label->name); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($t->priority === 'high'): ?> <span class="badge badge-danger">اولویت زیاد</span> <?php endif; ?>
                        <?php if($t->recurring !== 'none'): ?> <span class="badge badge-soft">↻ تکرارشونده</span> <?php endif; ?>
                        <?php if($t->due_date): ?>
                            <span class="badge <?php echo e($t->isLate() ? 'badge-danger' : 'badge-soft'); ?>"><?php echo e(jdate($t->due_date, 'j F')); ?></span>
                        <?php endif; ?>
                        <?php if($t->checklistItems->count()): ?>
                            <span class="text-muted">✓ <?php echo e(fa_num($t->checklistItems->where('is_done', true)->count())); ?>/<?php echo e(fa_num($t->checklistItems->count())); ?></span>
                        <?php endif; ?>
                    </div>
                </button>
                <div class="avatar-stack">
                    <?php $__currentLoopData = $t->assignees->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('components.avatar', ['user' => $a, 'size' => 'avatar-xs'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty p-4">وظیفه‌ای با این فیلترها نیست.</div>
        <?php endif; ?>
    </div>
</div>


<div class="modal-backdrop" id="taskModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="وظیفهٔ جدید">
        <div class="modal-head">
            <h3>وظیفهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('tasks.store', $project)); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="redirect" value="projects.tasks">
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
    // تغییر وضعیت سریع از لیست (سه‌گانهٔ todo → doing → done)
    document.querySelectorAll('[data-cycle-status]').forEach(btn => {
        btn.addEventListener('click', () => {
            fetch('/tasks/' + btn.dataset.taskId + '/move', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: btn.dataset.cycleStatus })
            }).then(r => { if (r.ok) location.reload(); });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/projects/show/tasks.blade.php ENDPATH**/ ?>