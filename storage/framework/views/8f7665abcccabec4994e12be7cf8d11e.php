
<?php $currentRoute = request()->route()->getName(); ?>

<div class="project-head">
    <a href="<?php echo e(route('projects.index')); ?>" class="icon-btn only-mobile" aria-label="بازگشت">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
    </a>
    <span class="project-dot" style="background: <?php echo e($project->color); ?>"></span>
    <h1 class="page-title"><?php echo e($project->name); ?></h1>
    <?php if($project->deadline): ?>
        <span class="badge badge-soft">مهلت: <?php echo e(jdate($project->deadline, 'Y/m/d')); ?></span>
    <?php endif; ?>
</div>

<nav class="tabs">
    <a href="<?php echo e(route('projects.show', $project)); ?>" class="tab <?php echo e($tab === 'overview' ? 'active' : ''); ?>">داشبورد</a>
    <a href="<?php echo e(route('projects.tasks', $project)); ?>" class="tab <?php echo e($tab === 'tasks' ? 'active' : ''); ?>">وظایف</a>
    <a href="<?php echo e(route('projects.board', $project)); ?>" class="tab <?php echo e($tab === 'board' ? 'active' : ''); ?>">بورد</a>
    <a href="<?php echo e(route('projects.calendar', $project)); ?>" class="tab <?php echo e($tab === 'calendar' ? 'active' : ''); ?>">تقویم</a>
    <a href="<?php echo e(route('projects.gantt', $project)); ?>" class="tab <?php echo e($tab === 'gantt' ? 'active' : ''); ?>">گانت</a>
    <a href="<?php echo e(route('projects.group-chat', $project)); ?>" class="tab <?php echo e($tab === 'chat' ? 'active' : ''); ?>">گروه پروژه</a>
</nav>
<?php /**PATH /home/mbsjir/panel/resources/views/projects/partials/tabs.blade.php ENDPATH**/ ?>