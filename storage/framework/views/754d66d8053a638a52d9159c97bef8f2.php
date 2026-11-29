<?php $__env->startSection('title', 'تقویم — '.$project->name); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('projects.partials.tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php
    $prev = $jm === 1 ? [$jy - 1, 12] : [$jy, $jm - 1];
    $next = $jm === 12 ? [$jy + 1, 1] : [$jy, $jm + 1];
?>

<div class="calendar-head">
    <a class="icon-btn" href="<?php echo e(route('projects.calendar', array_merge(['project' => $project->id], ['jy' => $prev[0], 'jm' => $prev[1]]))); ?>" aria-label="ماه قبل">‹</a>
    <h2 class="calendar-title"><?php echo e($monthName); ?> <?php echo e(fa_num($jy)); ?></h2>
    <a class="icon-btn" href="<?php echo e(route('projects.calendar', array_merge(['project' => $project->id], ['jy' => $next[0], 'jm' => $next[1]]))); ?>" aria-label="ماه بعد">›</a>
    <a class="link-btn" href="<?php echo e(route('projects.calendar', $project)); ?>">ماه جاری</a>
</div>

<div class="card">
    <div class="calendar-grid">
        <div class="cal-weekday">شنبه</div>
        <div class="cal-weekday">یکشنبه</div>
        <div class="cal-weekday">دوشنبه</div>
        <div class="cal-weekday">سه‌شنبه</div>
        <div class="cal-weekday">چهارشنبه</div>
        <div class="cal-weekday">پنجشنبه</div>
        <div class="cal-weekday">جمعه</div>

        <?php for($i = 0; $i < $firstWeekday; $i++): ?>
            <div class="cal-cell cal-empty"></div>
        <?php endfor; ?>

        <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
            <?php
                // تاریخ میلادی این روز شمسی برای تطبیق وظایف
                $g = \App\Support\Jalali::toGregorian($jy, $jm, $day);
                $key = $g->format('Y-m-d');
                $dayTasks = $tasks->get($key, collect());
                $isToday = implode('/', jago()) === fa_num($jy).'/'.fa_num($jm).'/'.fa_num($day);
            ?>
            <div class="cal-cell <?php echo e($isToday ? 'cal-today' : ''); ?>">
                <div class="cal-day"><?php echo e(fa_num($day)); ?></div>
                <div class="cal-tasks">
                    <?php $__currentLoopData = $dayTasks->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="cal-task status-<?php echo e($t->status); ?>" data-task-detail="<?php echo e($t->id); ?>"
                                title="<?php echo e($t->title); ?>"><?php echo e(\Illuminate\Support\Str::limit($t->title, 18)); ?></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($dayTasks->count() > 3): ?>
                        <span class="cal-more">+<?php echo e(fa_num($dayTasks->count() - 3)); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/projects/show/calendar.blade.php ENDPATH**/ ?>