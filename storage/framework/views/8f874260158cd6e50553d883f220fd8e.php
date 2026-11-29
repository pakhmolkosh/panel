
<?php $route = request()->route()->getName(); ?>

<header class="topbar">
    <button type="button" class="icon-btn only-mobile" id="mobileMenuBtn" aria-label="منو">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <div class="topbar-title only-mobile"><?php echo e(config('app.name')); ?></div>

    <form class="topbar-search" action="<?php echo e(route('projects.index')); ?>" method="GET" role="search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" class="search-input" placeholder="جستجو در پروژه‌ها…" value="<?php echo e(request('q')); ?>">
    </form>

    <div class="topbar-actions">
        
        <div class="notif-wrap">
            <button type="button" class="icon-btn" id="notifBtn" aria-label="اعلان‌ها">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0"/></svg>
                <span class="notif-badge" id="notifBadge" hidden></span>
            </button>
            <div class="dropdown notif-dropdown" id="notifDropdown" hidden>
                <div class="dropdown-head">
                    <span>اعلان‌ها</span>
                    <button type="button" class="link-btn" id="notifReadAll">خواندن همه</button>
                </div>
                <div class="dropdown-body" id="notifList">
                    <div class="notif-empty">بارگذاری…</div>
                </div>
            </div>
        </div>

        
        <a href="<?php echo e(route('settings.profile')); ?>" class="topbar-user" title="پروفایل">
            <span class="avatar avatar-sm" style="background: <?php echo e(auth()->user()->avatar_color); ?>"><?php echo e(auth()->user()->initials()); ?></span>
            <span class="topbar-username only-desktop"><?php echo e(auth()->user()->name); ?></span>
        </a>
    </div>
</header>


<div class="drawer-backdrop" id="menuBackdrop" hidden></div>
<aside class="mobile-menu" id="mobileMenu" aria-label="منوی اصلی" hidden>
    <div class="mobile-menu-head">
        <span class="avatar avatar-sm" style="background: <?php echo e(auth()->user()->avatar_color); ?>"><?php echo e(auth()->user()->initials()); ?></span>
        <div>
            <div class="mobile-menu-name"><?php echo e(auth()->user()->name); ?></div>
            <div class="mobile-menu-sub"><?php echo e(auth()->user()->workspace->name); ?></div>
        </div>
    </div>
    <nav class="mobile-menu-nav">
        <a href="<?php echo e(route('settings.profile')); ?>">پروفایل من</a>
        <a href="<?php echo e(route('meetings.index')); ?>">صورتجلسه‌ها</a>
        <a href="<?php echo e(route('notes.index')); ?>">یادداشت‌ها</a>
        <a href="<?php echo e(route('monitoring.index')); ?>">مانیتورینگ</a>
        <a href="<?php echo e(route('settings.workspace')); ?>">تنظیمات میزکار</a>
        <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('settings.members')); ?>">مدیریت اعضا</a>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="mobile-menu-logout">خروج از حساب</button>
        </form>
    </nav>
</aside>
<?php /**PATH /home/mbsjir/panel/resources/views/components/topbar.blade.php ENDPATH**/ ?>