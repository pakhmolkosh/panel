{{-- سرصفحهٔ مشترک همهٔ سربرگ‌های پروژه: نام + تب‌ها --}}
@php $currentRoute = request()->route()->getName(); @endphp

<div class="project-head">
    <a href="{{ route('projects.index') }}" class="icon-btn only-mobile" aria-label="بازگشت">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
    </a>
    <span class="project-dot" style="background: {{ $project->color }}"></span>
    <h1 class="page-title">{{ $project->name }}</h1>
    @if ($project->deadline)
        <span class="badge badge-soft">مهلت: {{ jdate($project->deadline, 'Y/m/d') }}</span>
    @endif
</div>

<nav class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab {{ $tab === 'overview' ? 'active' : '' }}">داشبورد</a>
    <a href="{{ route('projects.tasks', $project) }}" class="tab {{ $tab === 'tasks' ? 'active' : '' }}">وظایف</a>
    <a href="{{ route('projects.board', $project) }}" class="tab {{ $tab === 'board' ? 'active' : '' }}">بورد</a>
    <a href="{{ route('projects.calendar', $project) }}" class="tab {{ $tab === 'calendar' ? 'active' : '' }}">تقویم</a>
    <a href="{{ route('projects.gantt', $project) }}" class="tab {{ $tab === 'gantt' ? 'active' : '' }}">گانت</a>
    <a href="{{ route('projects.group-chat', $project) }}" class="tab {{ $tab === 'chat' ? 'active' : '' }}">گروه پروژه</a>
</nav>
