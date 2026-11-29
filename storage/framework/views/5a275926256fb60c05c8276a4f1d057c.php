
<?php
    $route = request()->route()->getName();
    // [برچسب، نام مسیر، آیکون، پیشوند فعال‌بودن]
    $nav = [
        ['داشبورد', 'dashboard', 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10', 'dashboard'],
        ['پروژه‌ها', 'projects.index', 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z', 'projects'],
        ['گفتگو', 'chat.index', 'M8 12h8M8 8h8m-8 8h5l3 3v-3h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h2v-4z', 'chat'],
        ['مشتریان (CRM)', 'crm.index', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3', 'crm'],
        ['صورتجلسه‌ها', 'meetings.index', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'meetings'],
        ['یادداشت‌ها', 'notes.index', 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 112.8 2.8L11 17H8v-3l8.6-8.4z', 'notes'],
        ['مانیتورینگ', 'monitoring.index', 'M9 17v-6m4 6V7m4 10v-3M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z', 'monitoring'],
    ];
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-dot" style="background: <?php echo e(auth()->user()->workspace->color ?? '#2563eb'); ?>"></span>
        <div>
            <div class="brand-name"><?php echo e(auth()->user()->workspace->name); ?></div>
            <div class="brand-role"><?php echo e(auth()->user()->job_title ?: 'عضو تیم'); ?></div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $routeName, $path, $prefix]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($routeName)); ?>" class="nav-link <?php echo e(str_starts_with($route, $prefix) ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo e($path); ?>"/></svg>
                <span><?php echo e($label); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?php echo e(route('settings.workspace')); ?>" class="nav-link <?php echo e(str_starts_with($route, 'settings') ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33h0a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51h0a1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82v0a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
            <span>تنظیمات</span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-link nav-link-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>خروج</span>
            </button>
        </form>
    </div>
</aside>
<?php /**PATH /home/mbsjir/panel/resources/views/components/sidebar.blade.php ENDPATH**/ ?>