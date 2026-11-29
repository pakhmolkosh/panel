@extends('layouts.app')
@section('title', 'گانت — '.$project->name)

@push('head')
    <script src="{{ asset('assets/js/chart.umd.min.js') }}" defer></script>
@endpush

@section('content')
@include('projects.partials.tabs')

@php
    // ساخت دادهٔ JSON گانت — درصد پیشرفت: چک‌لیست یا وضعیت
    $ganttTasks = function ($task) {
        $percent = 0;
        if ($task->status === 'done') {
            $percent = 100;
        } elseif ($task->status === 'doing') {
            $total = $task->checklistItems->count();
            $percent = $total ? (int) round($task->checklistItems->where('is_done', true)->count() * 100 / $total) : 50;
        }
        return [
            'id' => $task->id,
            'title' => $task->title,
            'start' => $task->start_date?->format('Y-m-d'),
            'due' => $task->due_date?->format('Y-m-d'),
            'color' => $task->ganttColor(),
            'percent' => $percent,
            'deps' => $task->dependsOn->pluck('id')->all(),
        ];
    };
@endphp

<div class="toolbar">
    <span class="text-muted">نمای زمانی وظایف، فازها و وابستگی‌ها — مخصوص مدیر پروژه</span>
    <button type="button" class="btn btn-ghost" data-modal-open="phaseModal">+ فاز جدید</button>
</div>

@if ($phases->isEmpty() && $independentTasks->isEmpty())
    <div class="card"><div class="card-body empty">
        برای نمایش گانت، وظیفه‌ها باید «تاریخ شروع» و «مهلت» داشته باشند.
    </div></div>
@endif

{{-- دادهٔ گانت برای JS --}}
<script id="ganttData" type="application/json">{!! json_script([
    'phases' => $phases->map(fn ($phase) => [
        'id' => $phase->id,
        'name' => $phase->name,
        'tasks' => $phase->tasks->map($ganttTasks)->values(),
    ])->values(),
    'tasks' => $independentTasks->map($ganttTasks)->values(),
    'dependencies' => $dependencies,
    'today' => now(config('app.timezone'))->format('Y-m-d'),
]) !!}</script>

<div class="card">
    <div class="card-body">
        <div class="gantt" id="ganttRoot"></div>
    </div>
</div>

@if ($phases->isNotEmpty())
    <h2 class="section-title">مدیریت فازها</h2>
    <div class="card">
        <div class="card-body task-list">
            @foreach ($phases as $phase)
                <div class="phase-row">
                    <span class="phase-dot"></span>
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $phase->name }}</div>
                        <div class="task-row-sub">{{ fa_num($phase->tasks->count()) }} وظیفه</div>
                    </div>
                    <form method="POST" action="{{ route('phases.destroy', $phase) }}"
                          onsubmit="return confirm('حذف فاز؛ وظیفه‌ها فقط از فاز خارج می‌شوند. مطمئنید؟')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-sm">حذف</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- مودال فاز جدید --}}
<div class="modal-backdrop" id="phaseModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="فاز جدید">
        <div class="modal-head">
            <h3>فاز جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('phases.store', $project) }}">
            @csrf
            <div class="field">
                <label class="label">نام فاز</label>
                <input type="text" name="name" class="input" required maxlength="120">
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ایجاد فاز</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/gantt.js') }}"></script>
@endpush
