<?php $__env->startSection('title', 'مانیتورینگ'); ?>

<?php $__env->startPush('head'); ?>
    <script src="<?php echo e(asset('assets/js/chart.umd.min.js')); ?>" defer></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <h1 class="page-title">مانیتورینگ</h1>
    <p class="page-sub">نمای مدیریتی از وضعیت کل میزکار</p>
</div>

<nav class="tabs">
    <a href="<?php echo e(route('monitoring.index', 'projects')); ?>" class="tab <?php echo e($tab === 'projects' ? 'active' : ''); ?>">پروژه‌ها</a>
    <a href="<?php echo e(route('monitoring.index', 'tasks')); ?>" class="tab <?php echo e($tab === 'tasks' ? 'active' : ''); ?>">وظایف</a>
    <a href="<?php echo e(route('monitoring.index', 'customers')); ?>" class="tab <?php echo e($tab === 'customers' ? 'active' : ''); ?>">مشتریان</a>
    <a href="<?php echo e(route('monitoring.index', 'meetings')); ?>" class="tab <?php echo e($tab === 'meetings' ? 'active' : ''); ?>">صورتجلسات</a>
    <a href="<?php echo e(route('monitoring.index', 'members')); ?>" class="tab <?php echo e($tab === 'members' ? 'active' : ''); ?>">اعضای تیم</a>
</nav>


<?php if($tab === 'projects'): ?>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="projChart" height="220"></canvas></div></div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">جزئیات پروژه‌ها</h2></div>
            <div class="card-body task-table">
                <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="task-table-row">
                        <div class="task-table-main">
                            <div class="task-row-title"><?php echo e($p->name); ?></div>
                            <div class="task-table-meta">
                                <?php echo e(fa_num($p->done_tasks_count)); ?>/<?php echo e(fa_num($p->tasks_count)); ?> انجام‌شده
                                <?php if($p->late_tasks_count): ?> · <span class="text-danger"><?php echo e(fa_num($p->late_tasks_count)); ?> تأخیردار</span> <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge badge-soft"><?php echo e(fa_num($p->tasks_count ? round($p->done_tasks_count * 100 / $p->tasks_count) : 0)); ?>٪</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <script id="projChart" data-chart type="application/json"><?php echo json_script(['labels' => $chart['labels'], 'done' => $chart['done'], 'open' => $chart['open']]); ?></script>


<?php elseif($tab === 'tasks'): ?>
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num"><?php echo e(fa_num($stats['total'])); ?></div><div class="stat-cap">کل وظایف</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#16a34a"><?php echo e(fa_num($stats['done'])); ?></div><div class="stat-cap">انجام‌شده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#2563eb"><?php echo e(fa_num($stats['doing'])); ?></div><div class="stat-cap">در حال انجام</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#d97706"><?php echo e(fa_num($stats['todo'])); ?></div><div class="stat-cap">انجام‌نشده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#dc2626"><?php echo e(fa_num($stats['late'])); ?></div><div class="stat-cap">تأخیردار</div></div>
    </div>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="taskChart" height="220"></canvas></div></div>
        <div class="card"><div class="card-body"><canvas id="labelChart" height="220"></canvas></div></div>
    </div>
    <script id="taskChart" data-chart type="application/json"><?php echo json_script(['status' => $chart['status']]); ?></script>
    <script id="labelChart" data-chart type="application/json"><?php echo json_script(['labels' => $chart['labelNames'], 'counts' => $chart['labelCounts'], 'colors' => $chart['labelColors']]); ?></script>


<?php elseif($tab === 'customers'): ?>
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num" style="color:#dc2626"><?php echo e(format_amount($unpaidTotal)); ?></div><div class="stat-cap">تومان معوق</div></div>
    </div>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="groupChart" height="220"></canvas></div></div>
        <div class="card"><div class="card-body"><canvas id="oppChart" height="220"></canvas></div></div>
    </div>
    <script id="groupChart" data-chart type="application/json"><?php echo json_script(['labels' => $chart['groupNames'], 'counts' => $chart['groupCounts']]); ?></script>
    <script id="oppChart" data-chart type="application/json"><?php echo json_script(['stages' => $stageCounts]); ?></script>


<?php elseif($tab === 'meetings'): ?>
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num" style="color:#2563eb"><?php echo e(fa_num($plannedCount)); ?></div><div class="stat-cap">برنامه‌ریزی‌شده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#16a34a"><?php echo e(fa_num($heldCount)); ?></div><div class="stat-cap">برگزارشده</div></div>
    </div>
    <div class="card">
        <div class="card-header"><h2 class="card-title">آخرین جلسات و وضعیت امضا</h2></div>
        <div class="card-body task-table">
            <?php $__currentLoopData = $meetings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="task-table-row">
                    <div class="task-table-main">
                        <div class="task-row-title"><?php echo e($m->title); ?></div>
                        <div class="task-table-meta"><?php echo e(jdate($m->meeting_date, 'j F')); ?> <?php if($m->project): ?> · <?php echo e($m->project->name); ?> <?php endif; ?></div>
                    </div>
                    <span class="badge <?php echo e($m->signed_count === $m->attendees_count && $m->attendees_count > 0 ? 'badge-success' : 'badge-soft'); ?>">
                        <?php echo e(fa_num($m->signed_count)); ?>/<?php echo e(fa_num($m->attendees_count)); ?> امضا
                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>


<?php elseif($tab === 'members'): ?>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="memberChart" height="220"></canvas></div></div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">عملکرد اعضا</h2></div>
            <div class="card-body task-table">
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="task-table-row">
                        <div class="task-table-main">
                            <div class="task-row-title"><?php echo e($member->name); ?></div>
                            <div class="task-table-meta">
                                <?php echo e(fa_num($member->open_count)); ?> کار باز
                                <?php if($member->late_count): ?> · <span class="text-danger"><?php echo e(fa_num($member->late_count)); ?> تأخیردار</span> <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge badge-soft"><?php echo e(fa_num($member->done_count)); ?> انجام‌شده</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <script id="memberChart" data-chart type="application/json"><?php echo json_script(['labels' => $chart['names'], 'open' => $chart['open'], 'done' => $chart['done']]); ?></script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('assets/js/monitoring.js')); ?>?v=2"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/monitoring/index.blade.php ENDPATH**/ ?>