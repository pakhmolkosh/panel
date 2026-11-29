@extends('layouts.app')
@section('title', 'داشبورد')

@section('content')
<div class="page-head">
    <h1 class="page-title">سلام {{ auth()->user()->name }} 👋</h1>
    <p class="page-sub">امروز {{ jdate(now(), 'l j F Y') }} — {{ $doneCountToday }} کار امروز انجام دادی.</p>
</div>

<div class="grid-dashboard">

    {{-- کارهای من --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">کارهای من</h2>
            <span class="badge badge-soft">{{ fa_num($myTasks->count()) }}</span>
        </div>
        <div class="card-body task-list">
            @forelse ($myTasks as $task)
                <button type="button" class="task-row" data-task-detail="{{ $task->id }}">
                    <span class="task-dot" style="background: {{ $task->status === 'doing' ? '#2563eb' : ($task->isLate() ? '#dc2626' : '#d97706') }}"></span>
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $task->title }}</div>
                        <div class="task-row-sub">
                            {{ $task->project->name }}
                            @if ($task->due_date)
                                · {{ $task->isLate() ? '⚠ تأخیر: ' : 'مهلت: ' }}{{ jdate($task->due_date, 'j F') }}
                            @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="empty">هیچ کار بازی نداری 🎉</div>
            @endforelse
        </div>
    </section>

    {{-- پیگیری از دیگران --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">پیگیری از دیگران</h2>
            <span class="badge badge-soft">{{ fa_num($followingTasks->count()) }}</span>
        </div>
        <div class="card-body task-list">
            @forelse ($followingTasks as $task)
                <button type="button" class="task-row" data-task-detail="{{ $task->id }}">
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $task->title }}</div>
                        <div class="task-row-sub">
                            {{ $task->project->name }}
                            @if ($task->assignees->isNotEmpty())
                                · {{ $task->assignees->pluck('name')->join('، ') }}
                            @else
                                · بدون انجام‌دهنده
                            @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="empty">وظیفه‌ای برای پیگیری نیست.</div>
            @endforelse
        </div>
    </section>

    {{-- همکارانم --}}
    <section class="card">
        <div class="card-header"><h2 class="card-title">همکارانم</h2></div>
        <div class="card-body task-list">
            @forelse ($colleagues as $colleague)
                <div class="colleague-row">
                    @include('components.avatar', ['user' => $colleague])
                    <div class="task-row-main">
                        <div class="task-row-title">
                            {{ $colleague->name }}
                            @if ($colleague->is_birthday) <span class="birthday">🎉 تولدشه!</span> @endif
                        </div>
                        <div class="task-row-sub">
                            {{ $colleague->job_title ?: 'عضو تیم' }} · {{ fa_num($colleague->open_tasks) }} کار باز
                        </div>
                    </div>
                    <button type="button" class="icon-btn" data-chat-with="{{ $colleague->id }}" title="گفتگوی شخصی">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 12h8M8 8h8m-8 8h5l3 3v-3h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h2v-4z"/></svg>
                    </button>
                </div>
            @empty
                <div class="empty">هنوز همکاری نداری.</div>
            @endforelse
        </div>
    </section>

    {{-- بخش مدیران: پیشرفت پروژه‌ها + درآمد معوقه --}}
    @if (auth()->user()->isAdmin())
        <section class="card">
            <div class="card-header"><h2 class="card-title">وضعیت پروژه‌ها</h2></div>
            <div class="card-body">
                @forelse ($projectProgress as $project)
                    <div class="progress-row">
                        <div class="progress-labels">
                            <span>{{ $project->name }}</span>
                            <span class="text-muted">{{ fa_num($project->done_tasks_count) }} از {{ fa_num($project->tasks_count) }}</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $project->tasks_count ? round($project->done_tasks_count * 100 / $project->tasks_count) : 0 }}%; background: {{ $project->color }}"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty">پروژه‌ای ثبت نشده است.</div>
                @endforelse
            </div>
        </section>

        <section class="card stat-card">
            <div class="card-body">
                <div class="stat-value">{{ format_amount($unpaidTotal) }}</div>
                <div class="stat-label">تومان درآمد معوقه (اسناد تسویه‌نشده)</div>
                <a class="link-btn" href="{{ route('crm.index') }}">مشاهده CRM ←</a>
            </div>
        </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
    // گفتگوی شخصی سریع از داشبورد
    document.querySelectorAll('[data-chat-with]').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            fetch('/chat/private/' + btn.dataset.chatWith, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
            }).then(r => { if (r.redirected) location.href = r.url; else location.reload(); });
        });
    });
</script>
@endpush
