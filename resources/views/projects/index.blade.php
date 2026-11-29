@extends('layouts.app')
@section('title', 'پروژه‌ها')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">پروژه‌ها</h1>
        <p class="page-sub">{{ fa_num($activeProjects->count()) }} پروژهٔ فعال</p>
    </div>
    @can('create', \App\Models\Project::class)
        <button type="button" class="btn btn-primary" data-modal-open="projectModal">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            پروژهٔ جدید
        </button>
    @endcan
</div>

@if ($activeProjects->isEmpty())
    <div class="card"><div class="card-body empty">هنوز پروژه‌ای ساخته نشده است. اولین پروژه را بسازید!</div></div>
@endif

<div class="project-grid">
    @foreach ($activeProjects as $project)
        <a href="{{ route('projects.show', $project) }}" class="project-card">
            <span class="project-bar" style="background: {{ $project->color }}"></span>
            <div class="project-card-head">
                <h3>{{ $project->name }}</h3>
                @if ($project->deadline)
                    <span class="badge {{ $project->deadline->isPast() ? 'badge-danger' : 'badge-soft' }}">
                        مهلت: {{ jdate($project->deadline, 'Y/m/d') }}
                    </span>
                @endif
            </div>
            <p class="project-card-desc">{{ \Illuminate\Support\Str::limit($project->description, 90) }}</p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $project->progressPercent() }}%; background: {{ $project->color }}"></div>
            </div>
            <div class="project-card-foot">
                <span class="text-muted">{{ fa_num($project->done_tasks_count) }} از {{ fa_num($project->tasks_count) }} وظیفه</span>
                <div class="avatar-stack">
                    @foreach ($project->members->take(4) as $member)
                        @include('components.avatar', ['user' => $member])
                    @endforeach
                    @if ($project->members->count() > 4)
                        <span class="avatar avatar-sm avatar-more">+{{ fa_num($project->members->count() - 4) }}</span>
                    @endif
                </div>
            </div>
        </a>
    @endforeach
</div>

@if ($archivedProjects->isNotEmpty())
    <h2 class="section-title">آرشیو</h2>
    <div class="project-grid">
        @foreach ($archivedProjects as $project)
            <div class="project-card is-archived">
                <span class="project-bar" style="background: {{ $project->color }}"></span>
                <div class="project-card-head"><h3>{{ $project->name }}</h3><span class="badge badge-soft">آرشیو</span></div>
                <div class="project-card-foot">
                    @can('manage', $project)
                        <form method="POST" action="{{ route('projects.restore', $project) }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">خروج از آرشیو</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- مودال ساخت پروژه --}}
<div class="modal-backdrop" id="projectModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="پروژهٔ جدید">
        <div class="modal-head">
            <h3>پروژهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            @include('projects.partials.project-form')
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ایجاد پروژه</button>
            </div>
        </form>
    </div>
</div>
@endsection
