@extends('layouts.app')
@section('title', 'تقویم — '.$project->name)

@section('content')
@include('projects.partials.tabs')

@php
    $prev = $jm === 1 ? [$jy - 1, 12] : [$jy, $jm - 1];
    $next = $jm === 12 ? [$jy + 1, 1] : [$jy, $jm + 1];
@endphp

<div class="calendar-head">
    <a class="icon-btn" href="{{ route('projects.calendar', array_merge(['project' => $project->id], ['jy' => $prev[0], 'jm' => $prev[1]])) }}" aria-label="ماه قبل">‹</a>
    <h2 class="calendar-title">{{ $monthName }} {{ fa_num($jy) }}</h2>
    <a class="icon-btn" href="{{ route('projects.calendar', array_merge(['project' => $project->id], ['jy' => $next[0], 'jm' => $next[1]])) }}" aria-label="ماه بعد">›</a>
    <a class="link-btn" href="{{ route('projects.calendar', $project) }}">ماه جاری</a>
</div>

<div class="card">
    <div class="calendar-grid">
        <div class="cal-weekday">شنبه</div>
        <div class="cal-weekday">یکشنبه</div>
        <div class="cal-weekday">دوشنبه</div>
        <div class="cal-weekday">سه‌شنبه</div>
        <div class="cal-weekday">چهارشنبه</div>
        <div class="cal-weekday">پنجشنبه</div>
        <div class="cal-weekday">جمعه</div>

        @for ($i = 0; $i < $firstWeekday; $i++)
            <div class="cal-cell cal-empty"></div>
        @endfor

        @for ($day = 1; $day <= $daysInMonth; $day++)
            @php
                // تاریخ میلادی این روز شمسی برای تطبیق وظایف
                $g = \App\Support\Jalali::toGregorian($jy, $jm, $day);
                $key = $g->format('Y-m-d');
                $dayTasks = $tasks->get($key, collect());
                $isToday = implode('/', jago()) === fa_num($jy).'/'.fa_num($jm).'/'.fa_num($day);
            @endphp
            <div class="cal-cell {{ $isToday ? 'cal-today' : '' }}">
                <div class="cal-day">{{ fa_num($day) }}</div>
                <div class="cal-tasks">
                    @foreach ($dayTasks->take(3) as $t)
                        <button type="button" class="cal-task status-{{ $t->status }}" data-task-detail="{{ $t->id }}"
                                title="{{ $t->title }}">{{ \Illuminate\Support\Str::limit($t->title, 18) }}</button>
                    @endforeach
                    @if ($dayTasks->count() > 3)
                        <span class="cal-more">+{{ fa_num($dayTasks->count() - 3) }}</span>
                    @endif
                </div>
            </div>
        @endfor
    </div>
</div>
@endsection
