
<nav class="bottom-nav" aria-label="ناوبری موبایل">
    <?php $r = request()->route()->getName(); ?>

    <a href="<?php echo e(route('dashboard')); ?>" class="bn-item <?php echo e($r === 'dashboard' ? 'active' : ''); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10"/></svg>
        <span>خانه</span>
    </a>
    <a href="<?php echo e(route('projects.index')); ?>" class="bn-item <?php echo e(str_starts_with($r, 'projects') ? 'active' : ''); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        <span>پروژه‌ها</span>
    </a>
    <a href="<?php echo e(route('chat.index')); ?>" class="bn-item <?php echo e(str_starts_with($r, 'chat') ? 'active' : ''); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 12h8M8 8h8m-8 8h5l3 3v-3h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h2v-4z"/></svg>
        <span>گفتگو</span>
    </a>
    <a href="<?php echo e(route('crm.index')); ?>" class="bn-item <?php echo e(str_starts_with($r, 'crm') ? 'active' : ''); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>
        <span>مشتریان</span>
    </a>
    <button type="button" class="bn-item" id="moreBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        <span>بیشتر</span>
    </button>
</nav>
<?php /**PATH /home/mbsjir/panel/resources/views/components/mobile-nav.blade.php ENDPATH**/ ?>