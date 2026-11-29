@extends('layouts.app')
@section('title', 'صورتجلسه‌ها')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">صورتجلسه‌ها</h1>
        <p class="page-sub">ثبت جلسات، مصوبات و امضای اعضا</p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="meetingModal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        صورتجلسهٔ جدید
    </button>
</div>

<div class="card">
    <div class="task-table">
        @forelse ($meetings as $meeting)
            <a href="{{ route('meetings.show', $meeting) }}" class="task-table-row">
                <span class="badge {{ $meeting->status === 'held' ? 'badge-success' : 'badge-info' }}">
                    {{ $meeting->status === 'held' ? 'برگزارشده' : 'برنامه‌ریزی‌شده' }}
                </span>
                <div class="task-table-main">
                    <div class="task-row-title">{{ $meeting->title }}</div>
                    <div class="task-table-meta">
                        {{ jdate($meeting->meeting_date, 'l j F Y') }}
                        @if ($meeting->project) · {{ $meeting->project->name }} @endif
                        · {{ fa_num($meeting->signed_count) }}/{{ fa_num($meeting->attendees->count()) }} امضا
                    </div>
                </div>
                <div class="avatar-stack">
                    @foreach ($meeting->attendees->take(3) as $attendee)
                        @include('components.avatar', ['user' => $attendee, 'size' => 'avatar-xs'])
                    @endforeach
                </div>
            </a>
        @empty
            <div class="empty p-4">هنوز صورتجلسه‌ای ثبت نشده است.</div>
        @endforelse
    </div>
</div>

{{-- مودال صورتجلسه جدید --}}
<div class="modal-backdrop" id="meetingModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="صورتجلسهٔ جدید">
        <div class="modal-head">
            <h3>صورتجلسهٔ جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('meetings.store') }}">
            @csrf
            <div class="field">
                <label class="label">عنوان جلسه</label>
                <input type="text" name="title" class="input" required maxlength="150">
            </div>
            <div class="field-row">
                <div class="field">
                    <label class="label">تاریخ جلسه (شمسی)</label>
                    <input type="text" name="meeting_date_j" class="input ltr-input" placeholder="1405/08/25" dir="ltr" required>
                </div>
                <div class="field">
                    <label class="label">پروژهٔ مرتبط</label>
                    <select name="project_id" class="select">
                        <option value="">— بدون پروژه —</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="label">دستور جلسه</label>
                <textarea name="agenda" class="textarea" rows="3" maxlength="5000"></textarea>
            </div>
            <div class="field">
                <label class="label">مصوبات</label>
                <textarea name="decisions" class="textarea" rows="3" maxlength="5000"></textarea>
            </div>
            <div class="field">
                <label class="label">حاضران جلسه</label>
                <div class="checkbox-grid">
                    @foreach ($members as $member)
                        <label class="checkbox-row">
                            <input type="checkbox" name="attendees[]" value="{{ $member->id }}">
                            <span class="avatar avatar-xs" style="background: {{ $member->avatar_color }}">{{ $member->initials() }}</span>
                            {{ $member->name }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت صورتجلسه</button>
            </div>
        </form>
    </div>
</div>
@endsection
