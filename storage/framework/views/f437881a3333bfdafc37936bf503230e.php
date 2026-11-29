<?php $__env->startSection('title', 'داشبورد'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <h1 class="page-title">سلام <?php echo e(auth()->user()->name); ?> 👋</h1>
    <p class="page-sub">امروز <?php echo e(jdate(now(), 'l j F Y')); ?> — <?php echo e($doneCountToday); ?> کار امروز انجام دادی.</p>
</div>

<div class="grid-dashboard">

    
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">کارهای من</h2>
            <span class="badge badge-soft"><?php echo e(fa_num($myTasks->count())); ?></span>
        </div>
        <div class="card-body task-list">
            <?php $__empty_1 = true; $__currentLoopData = $myTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <button type="button" class="task-row" data-task-detail="<?php echo e($task->id); ?>">
                    <span class="task-dot" style="background: <?php echo e($task->status === 'doing' ? '#2563eb' : ($task->isLate() ? '#dc2626' : '#d97706')); ?>"></span>
                    <div class="task-row-main">
                        <div class="task-row-title"><?php echo e($task->title); ?></div>
                        <div class="task-row-sub">
                            <?php echo e($task->project->name); ?>

                            <?php if($task->due_date): ?>
                                · <?php echo e($task->isLate() ? '⚠ تأخیر: ' : 'مهلت: '); ?><?php echo e(jdate($task->due_date, 'j F')); ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">هیچ کار بازی نداری 🎉</div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">پیگیری از دیگران</h2>
            <span class="badge badge-soft"><?php echo e(fa_num($followingTasks->count())); ?></span>
        </div>
        <div class="card-body task-list">
            <?php $__empty_1 = true; $__currentLoopData = $followingTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <button type="button" class="task-row" data-task-detail="<?php echo e($task->id); ?>">
                    <div class="task-row-main">
                        <div class="task-row-title"><?php echo e($task->title); ?></div>
                        <div class="task-row-sub">
                            <?php echo e($task->project->name); ?>

                            <?php if($task->assignees->isNotEmpty()): ?>
                                · <?php echo e($task->assignees->pluck('name')->join('، ')); ?>

                            <?php else: ?>
                                · بدون انجام‌دهنده
                            <?php endif; ?>
                        </div>
                    </div>
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">وظیفه‌ای برای پیگیری نیست.</div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="card">
        <div class="card-header"><h2 class="card-title">همکارانم</h2></div>
        <div class="card-body task-list">
            <?php $__empty_1 = true; $__currentLoopData = $colleagues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colleague): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="colleague-row">
                    <?php echo $__env->make('components.avatar', ['user' => $colleague], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <div class="task-row-main">
                        <div class="task-row-title">
                            <?php echo e($colleague->name); ?>

                            <?php if($colleague->is_birthday): ?> <span class="birthday">🎉 تولدشه!</span> <?php endif; ?>
                        </div>
                        <div class="task-row-sub">
                            <?php echo e($colleague->job_title ?: 'عضو تیم'); ?> · <?php echo e(fa_num($colleague->open_tasks)); ?> کار باز
                        </div>
                    </div>
                    <button type="button" class="icon-btn" data-chat-with="<?php echo e($colleague->id); ?>" title="گفتگوی شخصی">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 12h8M8 8h8m-8 8h5l3 3v-3h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h2v-4z"/></svg>
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">هنوز همکاری نداری.</div>
            <?php endif; ?>
        </div>
    </section>

    
    <?php if(auth()->user()->isAdmin()): ?>
        <section class="card">
            <div class="card-header"><h2 class="card-title">وضعیت پروژه‌ها</h2></div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $projectProgress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="progress-row">
                        <div class="progress-labels">
                            <span><?php echo e($project->name); ?></span>
                            <span class="text-muted"><?php echo e(fa_num($project->done_tasks_count)); ?> از <?php echo e(fa_num($project->tasks_count)); ?></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo e($project->tasks_count ? round($project->done_tasks_count * 100 / $project->tasks_count) : 0); ?>%; background: <?php echo e($project->color); ?>"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">پروژه‌ای ثبت نشده است.</div>
                <?php endif; ?>
            </div>
        </section>

        <section class="card stat-card">
            <div class="card-body">
                <div class="stat-value"><?php echo e(format_amount($unpaidTotal)); ?></div>
                <div class="stat-label">تومان درآمد معوقه (اسناد تسویه‌نشده)</div>
                <a class="link-btn" href="<?php echo e(route('crm.index')); ?>">مشاهده CRM ←</a>
            </div>
        </section>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // گفتگوی شخصی سریع از داشبورد
    document.querySelectorAll('[data-chat-with]').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            fetch('/chat/private/' + btn.dataset.chatWith, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
            }).then(r => { if (r.redirected) location.href = r.url; else location.reload(); });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/dashboard/index.blade.php ENDPATH**/ ?>