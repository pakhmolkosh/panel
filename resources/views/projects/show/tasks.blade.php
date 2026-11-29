@extends('layouts.app')
@section('title', 'وظایف — '.$project->name)

@section('content')
@include('projects.partials.tabs')

<div class="toolbar">
    <div class="filter-chips">
        <a href="{{ route('projects.tasks', $project) }}" class="chip {{ ! request('status') ? 'chip-active' : '' }}">همه</a>
        <a href="{{ route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'todo'])) }}"
           class="chip {{ request('status') === 'todo' ? 'chip-active' : '' }}">انجام‌نشده</a>
        <a href="{{ route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'doing'])) }}"
           class="chip {{ request('status') === 'doing' ? 'chip-active' : '' }}">در حال انجام</a>
        <a href="{{ route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['status' => 'done'])) }}"
           class="chip {{ request('status') === 'done' ? 'chip-active' : '' }}">انجام‌شده</a>
    </div>
    <select class="select select-inline" onchange="window.location=this.value">
        <option value="{{ route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['assignee' => null])) }}">همهٔ افراد</option>
        @foreach ($projectMembers as $pm)
            <option value="{{ route('projects.tasks', array_merge(['project' => $project->id], request()->query(), ['assignee' => $pm->id])) }}"
                    @selected(request('assignee') == $pm->id)>{{ $pm->name }}</option>
        @endforeach
    </select>
    <button type="button" class="btn btn-primary" data-modal-open="taskModal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        وظیفهٔ جدید
    </button>
</div>

<div class="card">
    <div class="task-table">
        @forelse ($tasks as $t)
            <div class="task-table-row">
                <button type="button" class="task-status-btn" data-task-id="{{ $t->id }}"
                        title="تغییر وضعیت سریع"
                        data-cycle-status="{{ $t->status === 'todo' ? 'doing' : ($t->status === 'doing' ? 'done' : 'todo') }}">
                    <span class="status-dot status-{{ $t->status }}"></span>
                </button>
                <button type="button" class="task-table-main" data-task-detail="{{ $t->id }}">
                    <div class="task-row-title {{ $t->status === 'done' ? 'line-through' : '' }}">{{ $t->title }}</div>
                    <div class="task-table-meta">
                        @foreach ($t->labels as $label)
                            <span class="badge" style="background: {{ $label->color }}1a; color: {{ $label->color }}">{{ $label->name }}</span>
                        @endforeach
                        @if ($t->priority === 'high') <span class="badge badge-danger">اولویت زیاد</span> @endif
                        @if ($t->recurring !== 'none') <span class="badge badge-soft">↻ تکرارشونده</span> @endif
                        @if ($t->due_date)
                            <span class="badge {{ $t->isLate() ? 'badge-danger' : 'badge-soft' }}">{{ jdate($t->due_date, 'j F') }}</span>
                        @endif
                        @if ($t->checklistItems->count())
                            <span class="text-muted">✓ {{ fa_num($t->checklistItems->where('is_done', true)->count()) }}/{{ fa_num($t->checklistItems->count()) }}</span>
                        @endif
                    </div>
                </button>
                <div class="avatar-stack">
                    @foreach ($t->assignees->take(3) as $a)
                        @include('components.avatar', ['user' => $a, 'size' => 'avatar-xs'])
                    @endforeach
                </div>
            </div>
        @empty
            <div class="empty p-4">وظیفه‌ای با این فیلترها نیست.</div>
        @endforelse
    </div>
</div>

{{-- مودال وظیفهٔ جدید --}}
<div class="modal-backdrop" id="taskModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="وظیفهٔ جدید">
        <div class="modal-head">
            <h3>وظیفهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('tasks.store', $project) }}">
            @csrf
            <input type="hidden" name="redirect" value="projects.tasks">
            @include('tasks.partials.form')
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت وظیفه</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // تغییر وضعیت سریع از لیست (سه‌گانهٔ todo → doing → done)
    document.querySelectorAll('[data-cycle-status]').forEach(btn => {
        btn.addEventListener('click', () => {
            fetch('/tasks/' + btn.dataset.taskId + '/move', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: btn.dataset.cycleStatus })
            }).then(r => { if (r.ok) location.reload(); });
        });
    });
</script>
@endpush
