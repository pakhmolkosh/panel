<?php $__env->startSection('title', $project->name); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('projects.partials.tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="grid-dashboard">

    <section class="card">
        <div class="card-header"><h2 class="card-title">وضعیت وظایف پروژه</h2></div>
        <div class="card-body stat-row">
            <div class="stat-box">
                <div class="stat-num" style="color:#16a34a"><?php echo e(fa_num($stats['done'])); ?></div>
                <div class="stat-cap">انجام‌شده</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#dc2626"><?php echo e(fa_num($stats['late'])); ?></div>
                <div class="stat-cap">تأخیردار</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#2563eb"><?php echo e(fa_num($stats['onTime'])); ?></div>
                <div class="stat-cap">دارای زمان</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#6b7280"><?php echo e(fa_num($stats['unscheduled'])); ?></div>
                <div class="stat-cap">زمان‌بندی‌نشده</div>
            </div>
        </div>
        <div class="card-body">
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo e($project->progressPercent()); ?>%; background: <?php echo e($project->color); ?>"></div>
            </div>
            <div class="text-muted mt-1">پیشرفت کل: <?php echo e(fa_num($project->progressPercent())); ?>٪</div>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">پیشرفت اعضا</h2></div>
        <div class="card-body task-list">
            <?php $__empty_1 = true; $__currentLoopData = $memberProgress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="colleague-row">
                    <?php echo $__env->make('components.avatar', ['user' => $row['user']], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <div class="task-row-main">
                        <div class="task-row-title"><?php echo e($row['user']->name); ?></div>
                        <div class="progress-bar progress-thin">
                            <div class="progress-fill" style="width: <?php echo e($row['percent']); ?>%"></div>
                        </div>
                        <div class="task-row-sub"><?php echo e(fa_num($row['done'])); ?> از <?php echo e(fa_num($row['total'])); ?> کار انجام‌شده</div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">این پروژه عضوی ندارد.</div>
            <?php endif; ?>
        </div>
    </section>

    
    <?php if($canManage): ?>
        <section class="card span-2">
            <div class="card-header"><h2 class="card-title">تنظیمات پروژه</h2></div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('projects.update', $project)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <?php echo $__env->make('projects.partials.project-form', [
                        'formProject' => $project,
                        'workspaceMembers' => auth()->user()->workspace->users()->where('is_active', true)->orderBy('name')->get(),
                        'formMembers' => $project->members->pluck('users.id')->all(),
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <div class="btn-row">
                        <button type="submit" class="btn btn-primary">ذخیرهٔ تنظیمات</button>
                    </div>
                </form>

                <hr class="divider">

                <div class="btn-row">
                    <?php if($project->status === 'active'): ?>
                        <form method="POST" action="<?php echo e(route('projects.archive', $project)); ?>" onsubmit="return confirm('پروژه به آرشیو برود؟')">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-ghost">آرشیو کردن</button>
                        </form>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('projects.destroy', $project)); ?>" onsubmit="return confirm('حذف پروژه همهٔ وظایف و پیام‌هایش را هم پاک می‌کند. مطمئنید؟')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger">حذف پروژه</button>
                    </form>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/projects/show/overview.blade.php ENDPATH**/ ?>