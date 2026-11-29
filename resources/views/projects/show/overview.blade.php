@extends('layouts.app')
@section('title', $project->name)

@section('content')
@include('projects.partials.tabs')

<div class="grid-dashboard">

    <section class="card">
        <div class="card-header"><h2 class="card-title">وضعیت وظایف پروژه</h2></div>
        <div class="card-body stat-row">
            <div class="stat-box">
                <div class="stat-num" style="color:#16a34a">{{ fa_num($stats['done']) }}</div>
                <div class="stat-cap">انجام‌شده</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#dc2626">{{ fa_num($stats['late']) }}</div>
                <div class="stat-cap">تأخیردار</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#2563eb">{{ fa_num($stats['onTime']) }}</div>
                <div class="stat-cap">دارای زمان</div>
            </div>
            <div class="stat-box">
                <div class="stat-num" style="color:#6b7280">{{ fa_num($stats['unscheduled']) }}</div>
                <div class="stat-cap">زمان‌بندی‌نشده</div>
            </div>
        </div>
        <div class="card-body">
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $project->progressPercent() }}%; background: {{ $project->color }}"></div>
            </div>
            <div class="text-muted mt-1">پیشرفت کل: {{ fa_num($project->progressPercent()) }}٪</div>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">پیشرفت اعضا</h2></div>
        <div class="card-body task-list">
            @forelse ($memberProgress as $row)
                <div class="colleague-row">
                    @include('components.avatar', ['user' => $row['user']])
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $row['user']->name }}</div>
                        <div class="progress-bar progress-thin">
                            <div class="progress-fill" style="width: {{ $row['percent'] }}%"></div>
                        </div>
                        <div class="task-row-sub">{{ fa_num($row['done']) }} از {{ fa_num($row['total']) }} کار انجام‌شده</div>
                    </div>
                </div>
            @empty
                <div class="empty">این پروژه عضوی ندارد.</div>
            @endforelse
        </div>
    </section>

    {{-- تنظیمات پروژه — فقط مدیر پروژه/میزکار --}}
    @if ($canManage)
        <section class="card span-2">
            <div class="card-header"><h2 class="card-title">تنظیمات پروژه</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')
                    @include('projects.partials.project-form', [
                        'formProject' => $project,
                        'workspaceMembers' => auth()->user()->workspace->users()->where('is_active', true)->orderBy('name')->get(),
                        'formMembers' => $project->members->pluck('users.id')->all(),
                    ])
                    <div class="btn-row">
                        <button type="submit" class="btn btn-primary">ذخیرهٔ تنظیمات</button>
                    </div>
                </form>

                <hr class="divider">

                <div class="btn-row">
                    @if ($project->status === 'active')
                        <form method="POST" action="{{ route('projects.archive', $project) }}" onsubmit="return confirm('پروژه به آرشیو برود؟')">
                            @csrf
                            <button class="btn btn-ghost">آرشیو کردن</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('حذف پروژه همهٔ وظایف و پیام‌هایش را هم پاک می‌کند. مطمئنید؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">حذف پروژه</button>
                    </form>
                </div>
            </div>
        </section>
    @endif

</div>
@endsection
