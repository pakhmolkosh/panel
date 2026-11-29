<?php $__env->startSection('title', 'پروژه‌ها'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1 class="page-title">پروژه‌ها</h1>
        <p class="page-sub"><?php echo e(fa_num($activeProjects->count())); ?> پروژهٔ فعال</p>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Project::class)): ?>
        <button type="button" class="btn btn-primary" data-modal-open="projectModal">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            پروژهٔ جدید
        </button>
    <?php endif; ?>
</div>

<?php if($activeProjects->isEmpty()): ?>
    <div class="card"><div class="card-body empty">هنوز پروژه‌ای ساخته نشده است. اولین پروژه را بسازید!</div></div>
<?php endif; ?>

<div class="project-grid">
    <?php $__currentLoopData = $activeProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('projects.show', $project)); ?>" class="project-card">
            <span class="project-bar" style="background: <?php echo e($project->color); ?>"></span>
            <div class="project-card-head">
                <h3><?php echo e($project->name); ?></h3>
                <?php if($project->deadline): ?>
                    <span class="badge <?php echo e($project->deadline->isPast() ? 'badge-danger' : 'badge-soft'); ?>">
                        مهلت: <?php echo e(jdate($project->deadline, 'Y/m/d')); ?>

                    </span>
                <?php endif; ?>
            </div>
            <p class="project-card-desc"><?php echo e(\Illuminate\Support\Str::limit($project->description, 90)); ?></p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo e($project->progressPercent()); ?>%; background: <?php echo e($project->color); ?>"></div>
            </div>
            <div class="project-card-foot">
                <span class="text-muted"><?php echo e(fa_num($project->done_tasks_count)); ?> از <?php echo e(fa_num($project->tasks_count)); ?> وظیفه</span>
                <div class="avatar-stack">
                    <?php $__currentLoopData = $project->members->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('components.avatar', ['user' => $member], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($project->members->count() > 4): ?>
                        <span class="avatar avatar-sm avatar-more">+<?php echo e(fa_num($project->members->count() - 4)); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if($archivedProjects->isNotEmpty()): ?>
    <h2 class="section-title">آرشیو</h2>
    <div class="project-grid">
        <?php $__currentLoopData = $archivedProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="project-card is-archived">
                <span class="project-bar" style="background: <?php echo e($project->color); ?>"></span>
                <div class="project-card-head"><h3><?php echo e($project->name); ?></h3><span class="badge badge-soft">آرشیو</span></div>
                <div class="project-card-foot">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage', $project)): ?>
                        <form method="POST" action="<?php echo e(route('projects.restore', $project)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-ghost btn-sm">خروج از آرشیو</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>


<div class="modal-backdrop" id="projectModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="پروژهٔ جدید">
        <div class="modal-head">
            <h3>پروژهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('projects.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('projects.partials.project-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ایجاد پروژه</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/projects/index.blade.php ENDPATH**/ ?>