@extends('layouts.app')
@section('title', 'بورد — '.$project->name)

@section('content')
@include('projects.partials.tabs')

<div class="toolbar">
    <span class="text-muted">کارت‌ها را بکشید و در ستون دیگر رها کنید (در موبایل: نگه‌داشتن و کشیدن)</span>
    <button type="button" class="btn btn-primary" data-modal-open="taskModal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        وظیفهٔ جدید
    </button>
</div>

<div class="board" id="kanbanBoard" data-project="{{ $project->id }}">
    @php
        $columns = [
            'todo' => ['انجام‌نشده', $todo],
            'doing' => ['در حال انجام', $doing],
            'done' => ['انجام‌شده', $done],
        ];
    @endphp

    @foreach ($columns as $status => [$title, $colTasks])
        <div class="board-col" data-status="{{ $status }}">
            <div class="board-col-head">
                <h3>{{ $title }}</h3>
                <span class="badge badge-soft">{{ fa_num($colTasks->count()) }}</span>
            </div>
            <div class="board-cards" data-status="{{ $status }}">
                @foreach ($colTasks as $t)
                    @include('tasks.partials.board-card', ['t' => $t])
                @endforeach
            </div>
            <button type="button" class="board-add" data-modal-open="taskModal" data-preset-status="{{ $status }}">+ وظیفهٔ جدید</button>
        </div>
    @endforeach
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
            <input type="hidden" name="redirect" value="projects.board">
            <input type="hidden" name="status" id="presetStatusField" value="todo">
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
    // انتخاب وضعیت از پیش‌تعیین‌شده هنگام باز کردن مودال از ستون
    document.querySelectorAll('[data-preset-status]').forEach(btn => {
        btn.addEventListener('click', () => {
            const field = document.getElementById('presetStatusField');
            if (field) field.value = btn.dataset.presetStatus;
        });
    });
</script>
@endpush
