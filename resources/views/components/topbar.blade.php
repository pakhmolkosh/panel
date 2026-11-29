{{-- نوار بالای صفحه: جستجو، زنگ اعلان‌ها، آواتار پروفایل --}}
@php $route = request()->route()->getName(); @endphp

<header class="topbar">
    <button type="button" class="icon-btn only-mobile" id="mobileMenuBtn" aria-label="منو">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <div class="topbar-title only-mobile">{{ config('app.name') }}</div>

    <form class="topbar-search" action="{{ route('projects.index') }}" method="GET" role="search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" class="search-input" placeholder="جستجو در پروژه‌ها…" value="{{ request('q') }}">
    </form>

    <div class="topbar-actions">
        {{-- زنگ اعلان‌ها --}}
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

        {{-- آواتار و پروفایل --}}
        <a href="{{ route('settings.profile') }}" class="topbar-user" title="پروفایل">
            <span class="avatar avatar-sm" style="background: {{ auth()->user()->avatar_color }}">{{ auth()->user()->initials() }}</span>
            <span class="topbar-username only-desktop">{{ auth()->user()->name }}</span>
        </a>
    </div>
</header>

{{-- منوی کشویی موبایل (سایدبار کامل) --}}
<div class="drawer-backdrop" id="menuBackdrop" hidden></div>
<aside class="mobile-menu" id="mobileMenu" aria-label="منوی اصلی" hidden>
    <div class="mobile-menu-head">
        <span class="avatar avatar-sm" style="background: {{ auth()->user()->avatar_color }}">{{ auth()->user()->initials() }}</span>
        <div>
            <div class="mobile-menu-name">{{ auth()->user()->name }}</div>
            <div class="mobile-menu-sub">{{ auth()->user()->workspace->name }}</div>
        </div>
    </div>
    <nav class="mobile-menu-nav">
        <a href="{{ route('settings.profile') }}">پروفایل من</a>
        <a href="{{ route('meetings.index') }}">صورتجلسه‌ها</a>
        <a href="{{ route('notes.index') }}">یادداشت‌ها</a>
        <a href="{{ route('monitoring.index') }}">مانیتورینگ</a>
        <a href="{{ route('settings.workspace') }}">تنظیمات میزکار</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('settings.members') }}">مدیریت اعضا</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-menu-logout">خروج از حساب</button>
        </form>
    </nav>
</aside>
