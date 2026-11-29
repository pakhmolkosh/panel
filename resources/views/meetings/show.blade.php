@extends('layouts.app')
@section('title', $meeting->title)

@section('content')
<div class="project-head">
    <a href="{{ route('meetings.index') }}" class="icon-btn only-mobile" aria-label="بازگشت">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
    </a>
    <div>
        <h1 class="page-title">{{ $meeting->title }}</h1>
        <p class="page-sub">
            {{ jdate($meeting->meeting_date, 'l j F Y') }}
            @if ($meeting->project) · {{ $meeting->project->name }} @endif
            · ثبت‌کننده: {{ $meeting->creator?->name ?? '—' }}
        </p>
    </div>
    <span class="badge {{ $meeting->status === 'held' ? 'badge-success' : 'badge-info' }}">
        {{ $meeting->status === 'held' ? 'برگزارشده' : 'برنامه‌ریزی‌شده' }}
    </span>
</div>

<div class="grid-dashboard">

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">دستور جلسه و مصوبات</h2>
            @can('manage', $meeting)
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="editMeeting">ویرایش</button>
            @endcan
        </div>
        <div class="card-body">
            <h3 class="drawer-cap">دستور جلسه</h3>
            <p class="pre-wrap">{{ $meeting->agenda ?: '—' }}</p>
            <h3 class="drawer-cap mt-3">مصوبات</h3>
            <p class="pre-wrap">{{ $meeting->decisions ?: '—' }}</p>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">امضای اعضا ({{ fa_num($meeting->signedCount()) }}/{{ fa_num($meeting->attendees->count()) }})</h2></div>
        <div class="card-body task-list">
            @foreach ($meeting->attendees as $attendee)
                @php $signed = $attendee->pivot->signed_at !== null; @endphp
                <div class="colleague-row">
                    @include('components.avatar', ['user' => $attendee])
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $attendee->name }}</div>
                        <div class="task-row-sub">
                            @if ($signed)
                                ✍ امضا: {{ jdate($attendee->pivot->signed_at, 'Y/m/d H:i') }}
                            @else
                                <span class="text-muted">امضا نشده</span>
                            @endif
                        </div>
                    </div>
                    @if ($attendee->id === auth()->id() && ! $signed)
                        <form method="POST" action="{{ route('meetings.sign', $meeting) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm">امضای من</button>
                        </form>
                    @elseif ($signed)
                        <span class="badge badge-success">امضا شد</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

</div>

{{-- مودال ویرایش --}}
<div class="modal-backdrop" id="editMeeting" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="ویرایش صورتجلسه">
        <div class="modal-head">
            <h3>ویرایش صورتجلسه</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('meetings.update', $meeting) }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">دستور جلسه</label>
                <textarea name="agenda" class="textarea" rows="3">{{ $meeting->agenda }}</textarea>
            </div>
            <div class="field">
                <label class="label">مصوبات</label>
                <textarea name="decisions" class="textarea" rows="3">{{ $meeting->decisions }}</textarea>
            </div>
            <div class="field">
                <label class="label">وضعیت</label>
                <select name="status" class="select">
                    <option value="planned" @selected($meeting->status === 'planned')>برنامه‌ریزی‌شده</option>
                    <option value="held" @selected($meeting->status === 'held')>برگزارشده</option>
                </select>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ذخیره</button>
            </div>
        </form>
    </div>
</div>
@endsection
